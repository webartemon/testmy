<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Cache;
use Carbon\Carbon;


class HomeController extends Controller
{
    public function post()
    {
        $tracks = Cache::remember('mainPopularSongsday', Carbon::now()->addMinutes(config('cache.time')), fn() => Page::find(2)->songs()->where('published', 1)->orderBy('created_at', 'desc')->limit(8)->get());

        if(request('sort') != 'day') {
            $tracks = Cache::remember('mainPopularSongs'.request('sort'), Carbon::now()->addMinutes(config('cache.time')), fn() => Page::find(2)->songs()->where('published', 1)->inRandomOrder()->limit(8)->get());
        }

        $html = view('layouts.tracks', [
            'tracks' => $tracks
        ])->render();

        return response()->json([
            'html' => $html
        ]);
    }
}
