<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Category;
use App\Services\CreateCover;
use Illuminate\Http\Request;
use Validator;

class ArtistsController extends Controller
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

            $artists = Artist::where('id', $query)
                ->orWhere('name', 'like', "%{$query}%")
                ->limit(30)
                ->get();
        } else {
            $artists = Artist::orderByDesc('id')->paginate(30);
        }

        return view('panel.artists.index', compact('artists'));
    }

    public function add(Request $req)
    {
        return view('panel.artists.add');
    }

    public function edit()
    {
        $artist = Artist::where('id', request('id'))->firstOrFail();

        return view('panel.artists.edit', compact('artist'));
    }

    public function delete()
    {
        $genre = Artist::find(request('id'));

        if ($genre) {
            $genre->delete();
            return redirect()->route('panel.categories')->with('success', 'Исполнитель удален');
        }


        return redirect()->route('panel.categories')->with('error', 'Исполнитель удален');
    }

    public function save(Request $req)
    {
        $string = [
            'name' => ['required'],
            'file' => 'image|mimes:jpg,png,webp,gif|max:30000000'
        ];

        $customMessages = [
            'name.required' => 'Поле "Имя" обязательно к заполнению!',
            'file.image' => 'Для загрузки доступны только файлы с разширением jpg,png,webp,gif',
            'file.max' => 'Для загрузки доступны файлы с размером до 30мб',
        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $slug = empty(request('slug')) ? slug(request('name')) : request('slug');

        $page = request('id') ? Artist::find(request('id')) : new Artist();
        if ($page->slug != $slug) {
            $page->slug = $slug;
        }
        if ($page->name != request('name')) {
            if (!$req->hasFile('file')) {
                if ($page->cover == 'yes' and file_exists(public_path(getCover($page, 'artists', 'big')))) {
                    $upload = CreateCover::create(public_path(getCover($page, 'artists', 'big')), request('name'), null, 'artists', ['mini', 'big', 'mid']);
                    if ($upload) {
                        $page->cover = str_replace('_big', '', $upload);
                    }
                }
            }
        }

        if ($req->hasFile('file')) {
            $fileUpload = $req->file('file');
            $fileName = $fileUpload->getClientOriginalName();
            $fileUpload->move(storage_path('app/tmp'), $fileName);

            $upload = CreateCover::create(storage_path('app/tmp/' . $fileName), request('name'), null, 'artists', ['mini', 'big', 'mid']);
            if ($upload) {
                $page->cover = str_replace('_big', '', $upload);

                unlink(storage_path('app/tmp/' . $fileName));
            }
        }
        $page->name = request('name');
        $page->songs = request('songs');
        $page->alternate_name = request('alternate_name');
        $page->save();

        return response()->json(['status' => 'success', 'text' => 'Исполнитель успешно сохранен']);
    }
}
