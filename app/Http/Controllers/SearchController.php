<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Validator;

class SearchController extends Controller
{
    public function search(Request $req)
    {
        if (empty($req->input('query')) and !$req->ajax()) {
            return redirect()->route('web.home');
        }

        $string = [
            'query' => ['required', 'min:3', 'max:150'],
        ];

        $customMessages = [
            'query.min' => 'Рядок пошуку повинен містити не менше 3-х символів',
            'query.max' => 'Рядок пошуку повинен містити не більше 150 символів',
            'query.required' => 'Ви не вказали рядок пошуку',
        ];
        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if(!$req->ajax()){
            return redirect_now(route('web.search', $req->input('query')));
        }else{
            return response()->json(['redirect' => route('web.search', $req->input('query'))]);
        }
    }

    public function view()
    {
        $query = request('query');

        if (!$query or empty($query)) {
            return redirect()->route('web.home');
        }

        $queryParts = array_map('trim', preg_split('/[-,]/', $query));

        $allTracks = collect();


        $music = Post::where('published', 1)->take(15);

        if (count($queryParts) === 2) {
            [$artist, $title] = $queryParts;
            $music->where(function ($q) use ($artist, $title) {
                $q->where('artist', 'LIKE', "%$artist%")
                    ->where('title', 'LIKE', "%$title%");
            });
        } else {
            $music->where(function ($q) use ($queryParts) {
                foreach ($queryParts as $part) {
                    $q->orWhere('artist', 'LIKE', "%$part%")
                        ->orWhere('title', 'LIKE', "%$part%");
                }
            });
        }

        $allTracks = $allTracks->merge($music->get());


        if ($allTracks->isEmpty()) {
            session()->flash('error', 'На ваш запрос ничего не найдено!');
        }

        return response()->view('search', [
            'tracks' => $allTracks,
            'query' => $query,
        ], 200);
    }

    public function ajax()
    {
        $query = request('query');

        if (!$query) {
            return response()->json([]);
        }

        $queryParts = array_map('trim', preg_split('/[-,]/', $query));
        $allTracks = collect();

        $music = Post::select('id', 'slug', 'title', 'artist', 'cover', 'bitrate', 'duration')->where('published', 1)->take(15);

        if (count($queryParts) === 2) {
            [$artist, $title] = $queryParts;
            $music->where(function ($q) use ($artist, $title) {
                $q->where('artist', 'LIKE', "%$artist%")
                    ->where('title', 'LIKE', "%$title%");
            });
        } else {
            $music->where(function ($q) use ($queryParts) {
                foreach ($queryParts as $part) {
                    $q->orWhere('artist', 'LIKE', "%$part%")
                        ->orWhere('title', 'LIKE', "%$part%");
                }
            });
        }


        $allTracks = $allTracks->merge($music->get());


        return response()->json([
            'tracks' => view('layouts.tracks', ['tracks' => $allTracks])->render(),
            'link' => route('web.search', $query)
        ]);
    }
}
