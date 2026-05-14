<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Page;
use Illuminate\Http\Request;
use Validator;

class GenresController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $genres = Genre::all();

        return view('panel.genres.index', compact('genres'));
    }
    public function add(Request $req)
    {
        return view('panel.genres.add');
    }

    public function edit()
    {
        $genre = Genre::where('id', request('id'))->firstOrFail();

        return view('panel.genres.edit', compact('genre'));
    }
    public function delete()
    {
        $genre = Genre::find(request('id'));

        if ($genre) {
            $genre->delete();
            return redirect()->route('panel.genres')->with('success', 'Жанр удален');
        }


        return redirect()->route('panel.genres')->with('error', 'Жанр не найден');
    }

    public function save(Request $req)
    {
        $string = [
            'name' => ['required'],
            'h1' => ['required'],
        ];

        $customMessages = [
            'name.required' => 'Поле "Название" обязательно к заполнению!',
            'h1.required' => 'Поле "H1" обязательно к заполнению!',
        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $page = request('id') ? Genre::find(request('id')): new Genre();
        $page->slug = empty(request('slug')) ? slug(request('name')) : request('slug');
        $page->name = request('name');
        $page->h1 = request('h1');
        $page->meta_title = request('meta_title');
        $page->meta_description = request('meta_description');
        $page->save();

        return response()->json(['status' => 'success', 'text' => 'Жанр успешно сохранен']);
    }
}
