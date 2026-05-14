<?php

namespace App\Console\Commands;

use App\Models\Artist;
use App\Models\Post;
use App\Models\Post2;
use App\Services\ArtistCover;
use App\Services\AudioCover;
use App\Services\RelatedPosts;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class test extends Command
{
    protected $signature = 'test:test';

    public function handle()
    {



exit;
        $start = Carbon::parse('2025-12-09');
        $end = Carbon::parse('2026-03-20');

        $all = DB::table('posts2')->inRandomOrder()->get();

        foreach ($all as $post) {
            $mp3['artist'] = clearArtist($post->artist);
            $mp3['title'] = clearTitle($post->title);

            $slug = slug($mp3['artist'] . '-' . $mp3['title']);

            $title1 = $this->normalize('beatwizzies-feel-the-pulse-rising');
            $title2 = $this->normalize('beatwizzies-feel-feat-testtest-the-pulse-rising');

           similar_text($title1, $title2, $percent);

            dd($percent);


            if (!Post::where('slug', $slug)->exists()) {

                $randomDate = Carbon::createFromTimestamp(rand($start->timestamp, $end->timestamp));

                if (!empty($mp3['artist']) and !empty($mp3['title'])) {
                    $id_artist = [];
                    foreach (explode(' & ', $mp3['artist']) as $artist_one) {
                        $artist_one = trim($artist_one);

                        $alter_result = DB::table('artists')
                            ->whereRaw("LOWER(CONCAT(',', REPLACE(alternate_name, ', ', ','), ',')) LIKE ?", ['%,' . strtolower($artist_one) . ',%'])
                            ->first(['name']);
                        if ($alter_result) {
                            $mp3['artist'] = preg_replace('/\b' . preg_quote($artist_one, '/') . '\b/u', $alter_result->name, $mp3['artist']);
                            $artist_one = $alter_result->name;
                        }
                        $artist_put = Artist::updateOrCreate(['slug' => slug($artist_one)], ['name' => $artist_one, 'songs' => DB::raw('songs + 1')]);

                        if (file_exists(public_path('cover/old/artists/' . slug($artist_one) . '/' . slug($artist_one) . '_big.webp'))) {
                            $coverUrl = ArtistCover::createCover(public_path('cover/old/artists/' . slug($artist_one) . '/' . slug($artist_one) . '_big.webp'), $artist_put, ['250x250', '90x90', '60x60']);

                            if ($coverUrl) {
                                $artist_put->update(['cover' => $coverUrl]);
                            }
                        }

                        $id_artist[] = (int)$artist_put->id;
                    }

                    $row_song = new Post();
                    $row_song->slug = $slug;
                    $row_song->artist = $mp3['artist'];
                    $row_song->title = $mp3['title'];
                    $row_song->filename = $slug . '.mp3';
                    $row_song->bitrate = $post->bitrate;
                    $row_song->size = $post->size;
                    $row_song->year = $post->year;
                    $row_song->duration = $post->duration;
                    $row_song->cover = 'no';
                    $row_song->rating = mt_rand(3, 5);
                    $row_song->golos = mt_rand(3, 10);
                    $row_song->created_at = $randomDate->toDateString();
                    $row_song->save();

                    if (file_exists(public_path('cover/old/music/' . slug($post->artist . '-' . $post->title) . '/' . slug($post->artist . '-' . $post->title) . '_big.webp'))) {
                        $coverUrl = AudioCover::createCover(public_path('cover/old/music/' . slug($post->artist . '-' . $post->title) . '/' . slug($post->artist . '-' . $post->title) . '_big.webp'), $row_song, ['250x250', '90x90', '60x60']);

                        if ($coverUrl) {
                            Post::whereKey($row_song->id)->update(['cover' => 'yes']);
                        }
                    }

                    generateRating($row_song->id);
                    RelatedPosts::generateRelatedPosts($row_song);

                    $row_song->artists()->syncWithoutDetaching(array_map('intval', $id_artist));

                }
            }
        }
    }

    private function normalize($string)
    {
        // $title1 = $this->normalize($tracks[$i]->title);
        // $title2 = $this->normalize($tracks[$j]->title);

        // similar_text($title1, $title2, $percent);

        $string = mb_strtolower($string);

        // убираем скобки
        $string = preg_replace('/\s*\(.*?\)\s*/', '', $string);
        $string = preg_replace('/\s*\[.*?\]\s*/', '', $string);

        // убираем мусор
        $string = str_replace([
            'official video',
            'official audio',
            'original mix',
            'midland remix',
            'radio mix',
            'lyrics',
            'hd',
            '4k',
            'remix',
            'feat.',
            'ft.',
        ], '', $string);

        // лишние пробелы
        $string = preg_replace('/\s+/', ' ', $string);

        return trim($string);
    }
}
