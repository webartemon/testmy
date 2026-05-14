<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Cache;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class MusicController extends Controller
{
    public function index(string $slug)
    {
        $track = $this->cacheRemember("query_" . md5(request()->url()), config('cache.time'), fn() => Post::where('slug', $slug)->where('published', 1)->firstOrFail());

       // $categories = $this->cacheRemember("queryCategoryList_" . md5(request()->url()), config('cache.time'), fn() => $track->CategoryListSlug()->get());
        $genres = $this->cacheRemember("queryGenreList_" . md5(request()->url()), config('cache.time'), fn() => $track->GenreListSlug()->get());

        $list = Cache::remember("queryList_" . md5(request()->url()), Carbon::now()->addMinutes(config('cache.time')), function () use ($track) {
            $artistList = $track->ArtistListSlug()->withCount('songs')->get();

            $topArtist = $artistList->sortByDesc('songs_count')->first();

            return [
                'artists' => $artistList->map(function ($artist) {
                    return $artist->songs_count >= 3
                        ? '<a style="color:var(--accent);font-weight:700" href="' . route('view.artist', $artist->slug) . '">' . e($artist->name) . '</a>'
                        : e($artist->name);
                })->toArray(),
                'slug' => ($topArtist)
                    ? route('view.artist', $topArtist->slug)
                    : false,

                'related_artists' => $artistList->flatMap(function ($artist) use ($track) {
                    return $artist->songs()
                        ->where('id', '!=', $track->id)
                        ->with('ArtistListSlug')
                        ->get()
                        ->map(function ($relatedTrack) {
                            $relatedTrack->related_artists = $relatedTrack->ArtistListSlug
                                ? $relatedTrack->ArtistListSlug->map(function ($artist) {
                                    return [
                                        'slug' => $artist->slug,
                                        'name' => $artist->name,
                                    ];
                                })->toArray()
                                : [];
                            return $relatedTrack;
                        });
                })->unique('id')->values()->take(5),

            ];
        });

        $page = $track->PageListSlug()->first();

        $relatedSongs = Cache::remember("related_" . md5(request()->url()), Carbon::now()->addMinutes(config('cache.time')), function () use ($track) {
            $id = $track->id;

            $greater = Post::where('id', '>', $id)->orderBy('id')->take(7)->get();
            $lesser = Post::where('id', '<', $id)->orderByDesc('id')->take(7 - $greater->count())->get();

            if ($lesser->count() < 7) {
                $greater = Post::where('id', '>', $id)->orderBy('id')->take(7 - $lesser->count())->get();
            }

            return $lesser->reverse()->merge($greater);
        });

        $this->incrementViews($track);

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.artists'), 'title' => 'Исполнители'],
            ['url' => url()->current(), 'title' => $track->artist . ' - ' . $track->title],
        ];

        return response()->view('music', compact('track', 'breadcrumbs', 'genres', 'list', 'relatedSongs', 'page'));
    }

    private function cacheRemember(string $key, int $minutes, \Closure $callback)
    {
        return Cache::remember($key, Carbon::now()->addMinutes($minutes), $callback);
    }

    private function incrementViews($song): void
    {
        if (Session::get('view') != $song->id) {
            $song->increment('views');
            Session::put('view', $song->id);
        }
    }
    public function like(Request $request, Post $post)
    {
        $userId = $this->getUserId($request);

        $liked = $post->likes()->where('user_id', $userId)->exists();

        if ($liked) {
            $post->likes()->where('user_id', $userId)->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => $userId]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $post->likesCount(),
        ]);
    }

    // Проверка лайка
    public function likeStatus(Request $request, Post $post)
    {
        $userId = $request->cookie('track_user_id');
        $liked = $userId ? $post->likedByUser($userId) : false;

        return response()->json([
            'liked' => $liked,
            'likes_count' => $post->likesCount(),
        ]);
    }
    protected function getUserId(Request $request)
    {
        $cookieName = 'track_user_id';
        $userId = $request->cookie($cookieName);

        if (!$userId) {
            $userId = Str::uuid()->toString();
            cookie()->queue($cookieName, $userId, 60*24*365); // 1 год
        }

        return $userId;
    }
}
