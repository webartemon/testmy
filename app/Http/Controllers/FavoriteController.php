<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post;

class FavoriteController extends Controller
{
    public function index()
    {
        $favQuery = DB::table('song_user')->where('user_id', getId());

        $favoriteIds = $favQuery->pluck('song_id')->toArray();



        $tracks = Post::whereIn('id', $favoriteIds)
            ->orderByRaw('FIELD(id, ' . implode(',', $favoriteIds) . ')')
            ->paginate(20);

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => url()->current(), 'title' => 'Моя музыка'],
        ];

        return view('favorite', compact('tracks', 'breadcrumbs'));
    }

    public function check(Request $request)
    {

        $specificSongUsers = DB::table('song_user')->where('user_id', getId())
            ->whereIn('song_id', $request->input('list'))
            ->pluck('song_id');

        return response()->json([
            'success' => $specificSongUsers,
        ]);
    }

    public function addFavorite(Request $request)
    {

        $userId = getId();
        $songId = $request->input('id');

        $exists = DB::table('song_user')
            ->where('user_id', $userId)
            ->where('song_id', $songId)
            ->exists();

        if ($exists) {
            DB::table('song_user')
                ->where('user_id', $userId)
                ->where('song_id', $songId)
                ->delete();
            $type = 'delete';
        } else {
            DB::table('song_user')->insert([
                'user_id' => $userId,
                'song_id' => $songId,
            ]);

            $type = 'add';
        }

        return response()->json([
            'success' => true,
            'type' => $type,
        ]);
    }
}
