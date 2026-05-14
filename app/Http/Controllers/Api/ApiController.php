<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Post;
use App\Services\CreateCover;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApiController extends Controller
{
    public function save(Request $request)
    {
        try {
            $id_artist = [];

            $settings = json_decode(file_get_contents(storage_path('app/settings.json')));

            $token = base64_decode(request()->bearerToken());

            if ($settings->key != $token) {
                return response()->json(['status' => 'error', 'message' => 'Invalid token'], 401);
            }

            $mp3['artist'] = $request->input('artist');
            $mp3['title'] = $request->input('title');

            $slug = slug($mp3['artist'] . '-' . $mp3['title']);

            if (!empty($mp3['artist']) and !empty($mp3['title'])) {

                $check = Post::where('slug', $slug);

                if (!$check->exists()) {

                    foreach (explode(' & ', $mp3['artist']) as $artist_one) {
                        $alter_result = DB::table('artists')
                            ->whereRaw("FIND_IN_SET(?, alternate_name) > 0", [$artist_one])
                            ->first('name');

                        if ($alter_result) {
                            $mp3['artist'] = str_replace($artist_one, $alter_result->name, $mp3['artist']);
                            $artist_one = $alter_result->name;
                        }

                        $artist_put = Artist::updateOrCreate([
                            'slug' => slug($artist_one),
                            'name' => $artist_one,
                        ], ['songs' => DB::raw('songs + 1')]);

                        if (empty($artist_put->cover)) {
                            if (file_exists('cover/artists/' . slug($artist_one) . '/' . slug($artist_one) . '_big.webp')) {
                                $artist_put = Artist::where('id', (int)$artist_put->id)->update(['cover' => slug($artist_one) . '.webp']);
                            }
                        }

                        array_push($id_artist, (int)$artist_put->id);
                    }

                    $row_song = new Post();
                    $row_song->slug = $slug;
                    $row_song->artist = $mp3['artist'];
                    $row_song->title = $mp3['title'];
                    $row_song->filename = $slug . '.mp3';
                    $row_song->bitrate = $request->input('bitrate');
                    $row_song->size = $request->input('size');
                    $row_song->duration = $request->input('duration');
                    $row_song->rating = mt_rand(3, 5);
                    $row_song->golos = mt_rand(3, 10);

                    if ($request->input('cover')) {
                        $coverUrl = CreateCover::create($request->input('cover'), $mp3['artist'], $mp3['title'], 'music', ['mini', 'big', 'mid']);
                        if ($coverUrl) {
                            $row_song->cover = 'yes';
                        }
                    }

                    $row_song->save();

                    $row_song->artistSync()->syncWithoutDetaching(array_map('intval', $id_artist));

                    if ($request->input('genres')) {
                        $genresIds = Genre::whereIn('slug', explode(',', $request->input('genres')))->pluck('id')->toArray();

                        $row_song->genreSync()->syncWithoutDetaching($genresIds);
                    }
                }else{
                    $post = $check->first();

                    if ($request->input('genres')) {
                        $genresIds = Genre::whereIn('slug', explode(',', $request->input('genres')))->pluck('id')->toArray();

                        $post->genreSync()->syncWithoutDetaching($genresIds);
                    }
                }
            }
            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }

    }
}
