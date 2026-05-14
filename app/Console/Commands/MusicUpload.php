<?php

namespace App\Console\Commands;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Post;
use App\Services\AudioAnalyzer;
use App\Services\CreateCover;
use App\Services\FtpConnect;
use Cache;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MusicUpload extends Command
{
    protected $signature = 'files:upload {--categories=} {--genres=} {--pages=}';
    protected $description = 'Загрузка MP3 файлов';

    public function handle()
    {
        $categories = $this->option('categories') ?? false;
        $genres = $this->option('genres') ?? false;
        $pages = $this->option('pages') ?? false;

        $mp3Files = \Storage::disk('local')->files('uploads');

        $files = array_filter($mp3Files, function ($file) {
            return strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'mp3';
        });

        $total = count($files);

		shuffle($files);

        $tmpDir = storage_path('/app/tmp/');

		if (!app()->runningInConsole()) {
			Cache::put('upload_progress', [
				'current' => 0,
				'total' => $total,
				'errors' => [],
				'status' => ($total == 0 ? 'done' : 'running'),
			]);
		}

        foreach ($files as $i => $file) {
			if (!app()->runningInConsole()) {
				if (Cache::get('upload_progress.stop', true)) {
					$progress = Cache::get('upload_progress');
					$progress['status'] = 'stopped';
					Cache::put('upload_progress', $progress);
					Cache::put('upload_progress.stop', false);

					$this->info("Загрузка остановлена пользователем");
					return;
				}
			}

            try {
                $genresList = false;

                $lyricFile = storage_path('app/uploads/' .pathinfo($file, PATHINFO_FILENAME).'.lrc');

                $mp3 = AudioAnalyzer::analyze(storage_path('app/' . $file), 'tags');

                $mp3['artist'] = clearArtist($mp3['artist']);
                $mp3['title'] = clearTitle($mp3['title']);

                $slug = slug($mp3['artist'] . '-' . $mp3['title']);

                if (!empty($mp3['artist']) and !empty($mp3['title'])) {

                    $check = Post::where('slug', $slug);
                    if (!$check->exists()) {
                        $id_artist = [];

                    foreach (explode(' & ', $mp3['artist']) as $artist_one) {
                        $artist_one = trim($artist_one);

                        $alter_result = DB::table('artists')
                            ->whereRaw("LOWER(CONCAT(',', REPLACE(alternate_name, ', ', ','), ',')) LIKE ?", ['%,' . strtolower($artist_one) . ',%'])
                            ->first(['name']);

                        if ($alter_result) {
                            $mp3['artist'] = preg_replace(
                                '/\b' . preg_quote($artist_one, '/') . '\b/u',
                                $alter_result->name,
                                $mp3['artist']
                            );
                            $artist_one = $alter_result->name;
                        }

                        $artist_put = Artist::updateOrCreate(
                            [
                                'slug' => slug($artist_one),
                            ],
                            [
                                'name' => $artist_one,
                                'songs' => DB::raw('songs + 1'),
                            ]
                        );

                        $id_artist[] = (int)$artist_put->id;
                    }

                        $row_song = new Post();
                        $row_song->slug = $slug;
                        $row_song->artist = $mp3['artist'];
                        $row_song->title = $mp3['title'];
                        $row_song->filename = $slug . '.mp3';
                        $row_song->bitrate = $mp3['bitrate'];
                        $row_song->size = $mp3['size'];
                        $row_song->duration = $mp3['duration'];
                        $row_song->rating = mt_rand(3, 5);
                        $row_song->golos = mt_rand(3, 10);

                        if (file_exists('cover/music/' . slug($mp3['artist'] . '-' . $mp3['title']) . '/' . slug($mp3['artist'] . '-' . $mp3['title']) . '_big.webp')) {
                            $row_song->cover = 'yes';
                            $images = url('cover/music/' . slug($mp3['artist'] . '-' . $mp3['title']) . '/' . slug($mp3['artist'] . '-' . $mp3['title']) . '_big.webp');
                        } else {
                            if (!empty($mp3['cover'])) {
                                $imgSlug = $tmpDir . $slug . '.' . str_replace('image/', '', $mp3['mime']);
                                file_put_contents($imgSlug, $mp3['cover']);

                                if (file_exists($imgSlug)) {
                                    $coverUrl = CreateCover::create($imgSlug, $mp3['artist'], $mp3['title'], 'music', ['mini', 'big', 'mid']);
                                    if ($coverUrl) {
                                        $row_song->cover = 'yes';
                                        $images = url('cover/music/' . slug($mp3['artist'] . '-' . $mp3['title']) . '/' . $coverUrl);
                                    }
                                }
                                unlink($imgSlug);
                            }
                        }

                        $row_song->save();

                        $row_song->artistSync()->syncWithoutDetaching(array_map('intval', $id_artist));

                        if ($genres) {
                            $row_song->genreSync()->syncWithoutDetaching(array_map('intval', explode(',', $genres)));
                        }

                        if ($categories) {
                            $row_song->categorySync()->syncWithoutDetaching(array_map('intval', explode(',', $categories)));
                        }

                        if ($pages) {
                            $row_song->pageSync()->syncWithoutDetaching(array_map('intval', explode(',', $pages)));
                        }

                        if(file_exists($lyricFile)){
                            $lrcText = $this->parseLrc(file_get_contents($lyricFile));

                            Lyric::firstOrCreate(
                                ['post_id' => $row_song->id],
                                [
                                    'text' => $lrcText['lyrics'],
                                    'artist' => $row_song->artist,
                                    'title' => $row_song->title
                                ]
                            );

                            unlink($lyricFile);
                        }

                        $this->uploadToServer($row_song, $file);

						if (app()->runningInConsole()) {
							$this->info(str_pad($mp3['artist'] . ' - ' . $mp3['title'], 30) . '|<fg=yellow>' . str_pad($mp3['bitrate'] . ' kbps', 10) . '</>|<fg=cyan>' . str_pad(formatSize($mp3['size']), 10) . '</>|<bg=' . ($row_song->cover == 'yes' ? 'green' : 'red') . ';fg=' . ($row_song->cover == 'yes' ? 'black' : 'white') . '>' . str_pad($row_song->cover ?? 'no', 1) . '</>');
						}
                    } else {
                        $post = $check->first();

                        if (file_exists('cover/music/' . slug($post->artist . '-' . $post->title) . '/' . slug($post->artist . '-' . $post->title) . '_big.webp')) {
                            $images = url('cover/music/' . slug($post->artist . '-' . $post->title) . '/' . slug($post->artist . '-' . $post->title) . '_big.webp');
                        }

                        if ($genres) {
                            $post->genreSync()->syncWithoutDetaching(array_map('intval', explode(',', $genres)));
                        }

                        if ($categories) {
                            $post->categorySync()->syncWithoutDetaching(array_map('intval', explode(',', $categories)));
                        }

                        if ($pages) {
                            $post->pageSync()->syncWithoutDetaching(array_map('intval', explode(',', $pages)));
                        }

                        if(file_exists($lyricFile)){
                            $lrcText = $this->parseLrc(file_get_contents($lyricFile));

                            Lyric::firstOrCreate(
                                ['post_id' => $post->id],
                                [
                                    'text' => $lrcText['lyrics'],
                                    'artist' => $post->artist,
                                    'title' => $post->title
                                ]
                            );

                            unlink($lyricFile);
                        }

                        unlink(storage_path('app/' . $file));

						if (app()->runningInConsole()) {
							$this->warn(str_pad($post->artist . ' - ' . $post->title, 30) . '|<fg=yellow>' . str_pad($post->bitrate . ' kbps', 10) . '</>|<fg=cyan>' . str_pad(formatSize($post->size), 10) . '</>|<bg=' . ($post->cover == 'yes' ? 'green' : 'red') . ';fg=' . ($post->cover == 'yes' ? 'black' : 'white') . '>' . str_pad($post->cover, 1) . '</>');
						}
                    }

                    if ($genres) {
                        $genresList = Genre::whereIn('id', explode(',', $genres))->pluck('slug')->toArray();
                    }

                    $this->sendToApi([
                        'slug' => $slug,
                        'artist' => $mp3['artist'],
                        'title' => $mp3['title'],
                        'filename' => $slug . '.mp3',
                        'bitrate' => $mp3['bitrate'],
                        'size' => $mp3['size'],
                        'duration' => $mp3['duration'],
                        'cover' => $images ?? false,
                        'genres' => ($genresList ? implode(',', $genresList) : false)
                    ]);

                } else {
					$this->warn('<fg=red>' . str_pad('Файл "'.$file.'" не содержит названия исполнителя или трека', 30) . '|<fg=yellow>' . str_pad('0 kbps', 10) . '</>|<fg=cyan>' . str_pad(formatSize(0), 10) . '</>|<bg=red;fg=white>' . str_pad('no', 1) . '</>');

                    throw new Exception("Файл '$file' не содержит названия исполнителя или трека");
                }
            } catch (Exception $e) {
                Log::error($e->getMessage());

				if (!app()->runningInConsole()) {
					$progress = Cache::get('upload_progress');
					$progress['errors'][] = $file;
					Cache::put('upload_progress', $progress);
				}
                unlink(storage_path('app/' . $file));
            }
			if (!app()->runningInConsole()) {
				$progress = Cache::get('upload_progress');
				$progress['current'] = $i + 1;
				Cache::put('upload_progress', $progress);
			}
        }

		if (!app()->runningInConsole()) {
			$progress = Cache::get('upload_progress');
			$progress['status'] = 'done';

			Cache::put('upload_progress', $progress);
		}

        $this->info("Загрузка завершена");
    }

    private function uploadToServer($file, $path)
    {
        $settings = json_decode(file_get_contents(storage_path('app/settings.json')));

        if ($settings->method == 'ftp') {
            FtpConnect::upload(storage_path('app/' . $path), $file->slug);
        } else {
            copy(storage_path('app/' . $path), public_path('mp3/' . $file->filename));
        }

        unlink(storage_path('app/' . $path));
    }

    private function sendToApi($array)
    {
        $api = json_decode(file_get_contents(storage_path('app/api.json')));

        try {
            foreach ($api as $site) {

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . base64_encode($site->key),
                ])->get(trim($site->api) . 'send', $array);
                if ($response->successful()) {
                    $data = $response->json();

                    if ($data['status'] == 'error') {
                        throw new Exception($data['message']);
                    }
                } else {
                    $data = $response->json();
                    if (isset($data['message'])) {
                        throw new Exception('"' . $site->site . '" ошибка: ' . $data['message']);
                    } else {
                        throw new Exception("API '$site->site' не отвечает или произошла ошибка!");
                    }
                }
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }
    }

    private function parseLrc(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $text);

        $result = [
            'title'  => null,
            'artist' => null,
            'lyrics' => [],
        ];

        $seenLines = [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            // Title
            if (preg_match('/^\[ti:\s*(.+)]$/i', $line, $m)) {
                $result['title'] = trim($m[1]);
                continue;
            }

            // Artist
            if (preg_match('/^\[ar:\s*(.+)]$/i', $line, $m)) {
                $result['artist'] = trim($m[1]);
                continue;
            }

            // ❗ Удаляем все служебные LRC-теги [al:], [by:], [offset:] и т.д.
            if (preg_match('/^\[(al|by|offset):.*]$/i', $line)) {
                continue;
            }

            // Убираем таймкоды [00:00.250]
            $line = preg_replace('/\[\d{2}:\d{2}(?:\.\d{1,3})?]/', '', $line);

            // Очистка мусора
            $line = str_replace(['♪', '♫', '…'], '', $line);
            $line = preg_replace('/\.{2,}/', '.', $line);
            $line = preg_replace('/\s{2,}/', ' ', $line);

            $line = trim($line);

            if ($line === '' || mb_strlen($line) < 2) {
                continue;
            }

            // Убираем дубликаты
            $hash = mb_strtolower($line);
            if (isset($seenLines[$hash])) {
                continue;
            }
            $seenLines[$hash] = true;

            $result['lyrics'][] = $line;
        }

        $result['lyrics'] = implode("\n", $result['lyrics']);

        return $result;
    }

}
