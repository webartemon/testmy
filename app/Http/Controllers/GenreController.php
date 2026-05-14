<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Cache::remember("Genres_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')),
            fn() => Genre::orderBy('id')
                ->withCount('songs')
                ->withSum('songs', 'views')
                ->get()
        );

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.genres'), 'title' => 'Жанры'],
        ];

        return view('genres', compact('breadcrumbs', 'genres'));
    }

    public function getSong(string $slug)
    {
        if (request('sort') and !in_array(request('sort'), ['date', 'popularity', 'name'])) {
            abort(404);
        }

        $genre = Cache::remember("queryGenre_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), fn() => Genre::where('slug', $slug)->firstOrFail());

        $tracks = Cache::remember("resultFiles_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), function () use ($genre) {
            $query = $genre->songs()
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

        $this->updateViews($genre);

        $relatedGenre = Cache::remember(md5(urlFull()).'-related', Carbon::now()->addMinutes(config('cache.time')), function () use ($genre) {
            $id = $genre->id;

            $greater = Genre::where('id', '>', $id)->orderBy('id')->take(6)
                ->withCount('songs')
                ->get();
            $lesser = Genre::where('id', '<', $id)->orderByDesc('id')->take(6 - $greater->count())
                ->withCount('songs')
                ->get();

            if ($lesser->count() < 6) {
                $greater = Genre::where('id', '>', $id)->orderBy('id')->take(6 - $lesser->count())
                    ->withCount('songs')
                    ->get();
            }

            return $lesser->reverse()->merge($greater);
        });

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.genres'), 'title' => 'Жанры'],
            ['url' => url()->current(), 'title' => $genre->name],
        ];

        return view('genre', compact('tracks', 'genre', 'breadcrumbs', 'relatedGenre'));
    }

    private function updateViews($genre)
    {
        if (Session::get('view_genre') != $genre->id) {
            $genre->increment('views');
            Session::put('view_genre', $genre->id);
        }
    }

}
