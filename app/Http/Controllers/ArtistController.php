<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

class ArtistController extends Controller
{
    public function index()
    {
        $sort = request('sort');

        if ($sort && !in_array($sort, ['name', 'tracks'])) {
            abort(404);
        }

        $artists = Cache::remember(
            "artists_" . md5(Request::fullUrl()),

            Carbon::now()->addMinutes(config('cache.time')),
            function () use ($sort) {

                $query = Artist::withCount('songs')
                    ->withSum('songs', 'views')
                    ->having('songs_count', '>=', 3)
                    ->orderByRaw('CASE WHEN cover IS NULL THEN 1 ELSE 0 END');

                switch ($sort) {
                    case 'name':
                        $query->orderByRaw("
                            CASE
                                WHEN name REGEXP '^[A-Za-zА-Яа-яЁёЇїІіЄє]' THEN 0
                                WHEN name REGEXP '^[0-9]' THEN 1
                                ELSE 2
                            END
                        ")->orderBy('name');
                        break;

                    case 'tracks':
                        $query->orderByDesc('songs_count');
                        break;

                    default:
                        $query->orderByDesc('songs_sum_views');
                        break;
                }

                return $query->paginate(35);
            }
        );

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.artists'), 'title' => 'Исполнители'],
        ];

        return view('artists', compact('breadcrumbs', 'artists'));
    }

    public function getSong(string $slug)
    {
        if (request('sort') and !in_array(request('sort'), ['date', 'popularity', 'name'])) {
            abort(404);
        }

        $artist = Cache::remember("queryArtist_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), fn() => Artist::where('slug', $slug)->withCount('songs')->firstOrFail());

        $tracks = Cache::remember("resultFiles_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), function () use ($artist) {
            $query = $artist->songs()
                ->where('published', 1);

            if (request('sort')) {
                if (request('sort') == 'popularity') {
                    $query->orderBy('views', 'desc');
                }
                if (request('sort') == 'name') {
                    $query->orderBy('title', 'asc');
                }
            } else {
                $query->orderBy('created_at', 'desc');
            }

            return $query->paginate(20);
        });

        $relatedArtist = Cache::remember("related_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), function () use ($artist) {
            $id = $artist->id;

            $greater = Artist::withCount('songs')->having('songs_count', '>=', 3)->where('id', '>', $id)->orderBy('id')->take(10)->get();
            $lesser = Artist::withCount('songs')->having('songs_count', '>=', 3)->where('id', '<', $id)->orderByDesc('id')->take(10 - $greater->count())->get();

            if ($lesser->count() < 10) {
                $greater = Artist::withCount('songs')->having('songs_count', '>=', 3)->where('id', '>', $id)->orderBy('id')->take(10 - $lesser->count())->get();
            }

            return $lesser->reverse()->merge($greater);
        });

        $this->updateViews($artist);

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.artists'), 'title' => 'Исполнители'],
            ['url' => url()->current(), 'title' => $artist->name],
        ];

        return view('artist', compact('tracks', 'artist', 'breadcrumbs', 'relatedArtist'));
    }

    private function updateViews($artist)
    {
        if (Session::get('view_artist') != $artist->id) {
            $artist->increment('views');
            Session::put('view_artist', $artist->id);
        }
    }

}
