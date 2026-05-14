<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Post;
use App\Models\Lyric;
use Illuminate\Http\Request;
use App\Services\CreateCover;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Validator;

class FilesController extends Controller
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

            $files = Post::query();

            if (is_numeric($query)) {
                $files->where('id', $query);
            } elseif (str_contains($query, ' - ')) {
                [$artist, $title] = array_map('trim', explode('-', $query, 2));

                $files->where(function ($q) use ($artist, $title) {
                    if ($artist !== '') {
                        $q->where('artist', 'like', "%{$artist}%");
                    }
                    if ($title !== '') {
                        $q->where('title', 'like', "%{$title}%");
                    }
                });
            } else {
                $files->where('artist', 'like', "%{$query}%")
                    ->orWhere('title', 'like', "%{$query}%");
            }
            $files = $files->get();
        } else {
            $files = Post::orderBy('created_at', 'desc')->paginate(30);
        }

        return view('panel.files.index', compact('files'));
    }

    public function add(Request $req)
    {
        return view('panel.sites.add');
    }

    public function edit()
    {

        $file = Post::where('id', request('id'))->firstOrFail();

        $genres = $file->GenreListSlug()->pluck('name')->toArray();
        $categories = $file->CategoryListSlug()->pluck('name')->toArray();
        $pages = $file->PageListSlug()->pluck('name')->toArray();

        return view('panel.files.edit', compact('file', 'genres', 'categories', 'pages'));
    }

    public function delete()
    {
        $file = Post::find(request('id'));

        if ($file) {
            $file->delete();
            return redirect()->route('panel.files')->with('success', 'Файл удален!');
        }


        return redirect()->route('panel.files')->with('error', 'Файл не найден');
    }

    public function save(Request $req)
    {

        $string = [
            'id' => ['required'],
            'artist' => ['required'],
            'title' => ['required'],
            'filename' => ['required'],
            'size' => ['required', 'integer'],
            'bitrate' => ['required', 'integer', 'max:320', 'min:120'],
            'duration' => ['required'],
            'file' => 'image|mimes:jpg,png,webp,gif|max:30000000'
        ];

        $customMessages = [
            'id.required' => 'Файл не найден!',
            'artist.required' => 'Поле "Исполнитель" обязательно к заполнению!',
            'title.required' => 'Поле "Название" обязательно к заполнению!',
            'filename.required' => 'Поле "MP3 файл" обязательно к заполнению!',
            'size.required' => 'Поле "Размер" обязательно к заполнению!',
            'size.integer' => 'Размер должен быть целым числом!',
            'bitrate.required' => 'Поле "Битрейт" обязательно к заполнению!',
            'bitrate.integer' => 'Битрейт должен быть целым числом!',
            'bitrate.max' => 'Максимальный битрейт не должен превышать 320 kbps',
            'bitrate.min' => 'Минимальный битрейт не должен быть меньше 120 kbps',
            'duration.required' => 'Поле "Продолжительность" обязательно к заполнению!',
            'file.image' => 'Для загрузки доступны только файлы с разширением jpg,png,webp,gif',
            'file.max' => 'Для загрузки доступны файлы с размером до 30мб',

        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $id_artist = [];
        $mp3['artist'] = clearArtist(request('artist'));

        foreach (explode(' & ', $mp3['artist']) as $artist_one) {
            $alter_result = DB::table('artists')
                ->whereRaw("FIND_IN_SET(?, alternate_name) > 0", [$artist_one])
                ->first('name');

            if ($alter_result) {
                $mp3['artist'] = str_replace($artist_one, $alter_result->name, $mp3['artist']);
                $artist_one = $alter_result->name;
            }
            $artist_put = Artist::updateOrCreate([
                'slug' => Str::slug($artist_one),
                'name' => $artist_one,
            ], ['songs' => DB::raw('songs + 1')]);

            array_push($id_artist, (int)$artist_put->id);
        }

        $slug = slug($mp3['artist'] . '-' . request('title'));

        $file = Post::find(request('id'));
        if ($file->slug != $slug) {
            $file->slug = $slug;

            if (!$req->hasFile('file')) {
                if ($file->cover == 'yes' and file_exists(public_path(getCover($file, 'music', 'big')))) {
                    if (CreateCover::create(public_path(getCover($file, 'music', 'big')), $mp3['artist'], request('title'), 'music', ['mini', 'big', 'mid'])) {
                        $file->cover = 'yes';
                    } else {
                        $file->cover = 'no';
                    }
                }
            }
        }

        $file->artist = $mp3['artist'];
        $file->title = request('title');
        $file->filename = request('filename');
        $file->size = request('size');
        $file->bitrate = request('bitrate');
        $file->duration = request('duration');
        $file->year = request('year');
        if ($req->hasFile('file')) {
            $fileUpload = $req->file('file');
            $fileName = $fileUpload->getClientOriginalName();
            $fileUpload->move(storage_path('app/tmp'), $fileName);

            if (CreateCover::create(storage_path('app/tmp/' . $fileName), $mp3['artist'], request('title'), 'music', ['mini', 'big', 'mid'])) {
                $file->cover = 'yes';

                unlink(storage_path('app/tmp/' . $fileName));
            }
        }
        $file->save();

        $file->artistSync()->sync(array_map('intval', $id_artist));

        if (!empty(request('genres'))) {
            $file->genreSync()->sync(request('genres'));
        }
        if (!empty(request('pages'))) {
            $file->pageSync()->sync(request('pages'));
        }
        if (!empty(request('categories'))) {
            $file->categorySync()->sync(request('categories'));
        }

        if (!empty(request('text'))) {
            Lyric::updateOrCreate(
                ['post_id' => $file->id],
                [
                    'text' => request('text'),
                    'artist' => $file->artist,
                    'title' => $file->title
                ]
            );
        }

        return response()->json(['status' => 'success', 'text' => 'Файл успешно сохранен']);
    }
}
