<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Page;
use Cache;
use Carbon\Carbon;
use App\Models\Favorite;


class HomeController extends Controller
{
    public function index()
    {
        $tracks = Cache::remember('mainPopularSongs', Carbon::now()->addMinutes(config('cache.time')), fn() => Page::find(2)->songs()->where('published', 1)->orderBy('created_at', 'desc')->limit(10)->get());
        // $trackNews = Cache::remember('mainNewsSongs', Carbon::now()->addMinutes(config('cache.time')), fn() => Page::find(1)->songs()->where('published', 1)->orderBy('created_at', 'desc')->limit(7)->get());

        $artists = Cache::remember('mainArtists', Carbon::now()->addMinutes(config('cache.time')),
            fn() => Artist::select('slug', 'name', 'cover')->withSum('songs', 'views')
                ->whereIn('id', [4126, 25378, 11229, 23379, 23375, 8525, 25276, 25186, 23827, 25322, 23859, 23474])
                ->get()
        );

        $genres = Cache::remember('mainGenres', Carbon::now()->addMinutes(config('cache.time')),
            fn() => Genre::select('slug', 'name', 'icons')
                ->withCount('songs')
                ->withSum('songs', 'views')
                ->whereIn('id', [1, 3, 7, 8])
                ->get()
        );

        return view('main', compact('tracks', 'artists', 'genres'));
    }
}
