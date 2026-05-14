<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CreateCover;
use Illuminate\Http\Request;
use Validator;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $categories = Category::all();

        return view('panel.categories.index', compact('categories'));
    }

    public function add(Request $req)
    {
        return view('panel.categories.add');
    }

    public function edit()
    {
        $category = Category::where('id', request('id'))->firstOrFail();

        return view('panel.categories.edit', compact('category'));
    }

    public function delete()
    {
        $genre = Category::find(request('id'));

        if ($genre) {
            $genre->delete();
            return redirect()->route('panel.categories')->with('success', 'Подборка удалена');
        }


        return redirect()->route('panel.categories')->with('error', 'Подборка не найдена');
    }

    public function save(Request $req)
    {
        $string = [
            'name' => ['required'],
            'h1' => ['required'],
            'file' => 'image|mimes:jpg,png,webp,gif|max:30000000'
        ];

        $customMessages = [
            'name.required' => 'Поле "Название" обязательно к заполнению!',
            'h1.required' => 'Поле "H1" обязательно к заполнению!',
            'file.image' => 'Для загрузки доступны только файлы с разширением jpg,png,webp,gif',
            'file.max' => 'Для загрузки доступны файлы с размером до 30мб',
        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $slug = empty(request('slug')) ? slug(request('name')) : request('slug');

        $page = request('id') ? Category::find(request('id')) : new Category();
        if ($page->slug != $slug) {
            $page->slug = $slug;
        }
        if ($page->name != request('name')) {
            if (!$req->hasFile('file')) {
                if ($page->cover == 'yes' and file_exists(public_path(getCover($page, 'categories', 'big')))) {
                    $upload = CreateCover::create(public_path(getCover($page, 'categories', 'big')), request('name'), null, 'categories', ['mini', 'big', 'mid']);
                    if ($upload) {
                        $page->cover = 'yes';
                        $page->images = $upload;
                    } else {
                        $page->cover = 'no';
                    }
                }
            }
        }

        if ($req->hasFile('file')) {
            $fileUpload = $req->file('file');
            $fileName = $fileUpload->getClientOriginalName();
            $fileUpload->move(storage_path('app/tmp'), $fileName);

            $upload = CreateCover::create(storage_path('app/tmp/' . $fileName), request('name'), null, 'categories', ['mini', 'big', 'mid']);
            if ($upload) {
                $page->cover = 'yes';
                $page->images = $upload;

                unlink(storage_path('app/tmp/' . $fileName));
            } else {
                $page->cover = 'no';
            }
        }
        $page->name = request('name');
        $page->h1 = request('h1');
        $page->meta_title = request('meta_title');
        $page->meta_description = request('meta_description');
        $page->save();

        return response()->json(['status' => 'success', 'text' => 'Подборка успешно сохранена']);
    }
}
