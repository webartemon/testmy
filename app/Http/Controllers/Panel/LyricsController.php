<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Lyric;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Services\CreateCover;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Validator;

class LyricsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (request()->exists('query')) {
            $query = request('query');

            if(empty($query)){
                return redirect()->back();
            }

            $lyrics = Lyric::query();

            if (is_numeric($query)) {
                $lyrics->where('id', $query);
            } elseif (str_contains($query, ' - ')) {
                [$artist, $title] = array_map('trim', explode('-', $query, 2));

                $lyrics->where(function ($q) use ($artist, $title) {
                    if ($artist !== '') {
                        $q->where('artist', 'like', "%{$artist}%");
                    }
                    if ($title !== '') {
                        $q->where('title', 'like', "%{$title}%");
                    }
                });
            } else {
                $lyrics->where('artist', 'like', "%{$query}%")
                    ->orWhere('title', 'like', "%{$query}%");
            }
            $lyrics = $lyrics->get();
        } else {
            $lyrics = Lyric::orderBy('created_at', 'desc')->paginate(30);
        }

        return view('panel.lyrics.index', compact('lyrics'));
    }

    public function add(Request $req)
    {
        return view('panel.sites.add');
    }

    public function edit()
    {

        $lyric = Lyric::where('id', request('id'))->firstOrFail();
        $file = Post::find($lyric->post_id);

        return view('panel.lyrics.edit', compact('file', 'lyric'));
    }

    public function delete()
    {
        $file = Lyric::find(request('id'));

        if ($file) {
            $file->delete();
            return redirect()->route('panel.lyrics')->with('success', 'Текст удалён!');
        }


        return redirect()->route('panel.lyrics')->with('error', 'Текст не найден');
    }

    public function save(Request $req)
    {

        $string = [
            'post_id' => ['required'],
            'text' => ['required'],
        ];

        $customMessages = [
            'post_id.required' => 'Файл не найден!',
            'text.required' => 'Укажите текст песни',
        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = Post::where('id', request('post_id'))->firstOrFail();

        Lyric::updateOrCreate(
            ['post_id' => $file->id],
            [
                'text' => request('text'),
                'artist' => $file->artist,
                'title' => $file->title
            ]
        );

        return response()->json(['status' => 'success', 'text' => 'Текст успешно сохранен']);
    }
}
