<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Request;
use Validator;

class PagesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $pages = Page::all();

        return view('panel.pages.index', compact('pages'));
    }
    public function add(Request $req)
    {
        return view('panel.pages.add');
    }

    public function edit()
    {
        $page = Page::where('id', request('id'))->firstOrFail();

        return view('panel.pages.edit', compact('page'));
    }
    public function delete()
    {
        $file = Page::find(request('id'));

        if ($file) {
            $file->delete();
            return redirect()->route('panel.pages')->with('success', 'Страница удалена!');
        }


        return redirect()->route('panel.pages')->with('error', 'Страница не найдена');
    }

    public function save(Request $req)
    {
        $string = [
            'name' => ['required'],
            'h1' => ['required'],
            'meta_title' => ['required'],
            'meta_description' => ['required'],
            'view_file' => ['required'],
            'method' => ['required'],
            'route' => ['required'],
        ];

        $customMessages = [
            'name.required' => 'Поле "Название" обязательно к заполнению!',
            'h1.required' => 'Поле "H1" обязательно к заполнению!',
            'meta_title.required' => 'Поле "Meta Title" обязательно к заполнению!',
            'meta_description.required' => 'Meta Description" обязательно к заполнению!',
            'view_file.required' => 'Поле "Файл шаблона" обязательно к заполнению!',
            'method.required' => 'Поле "Метод контроллера" обязательно к заполнению!',
            'route.required' => 'Поле "Название роутера" обязательно к заполнению!',


        ];

        $validator = Validator::make($req->all(), $string, $customMessages);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $page = request('id') ? Page::find(request('id')): new Page;
        $page->slug = empty(request('slug')) ? slug(request('name')) : request('slug');
        $page->name = request('name');
        $page->h1 = request('h1');
        $page->meta_title = request('meta_title');
        $page->meta_description = request('meta_description');
        $page->seo_text = request('seo_text');
        $page->view_file = request('view_file');
        $page->method = request('method');
        $page->route = request('route');
        $page->save();

        return response()->json(['status' => 'success', 'text' => 'Страница успешно сохранена']);
    }
}
