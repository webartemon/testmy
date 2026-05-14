<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Cache::remember("Category_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')),
            fn() => Category::orderBy('id', 'desc')->paginate(35)
        );

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.categories'), 'title' => 'Подборки'],
        ];

        return view('categories', compact('breadcrumbs', 'categories'));
    }

    public function getSong(string $slug)
    {
        $category = Cache::remember("queryCategory_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), fn() => Category::where('slug', $slug)->firstOrFail());

        $tracks = Cache::remember("resultFiles_" . md5(Request::url()), Carbon::now()->addMinutes(config('cache.time')), function () use ($category) {
            return $category->songs()
                ->where('published', 1)
                ->orderByDesc('id')
                ->paginate(20);
        });

        $this->updateViews($category);

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => route('web.categories'), 'title' => 'Подборки'],
            ['url' => url()->current(), 'title' => $category->name],
        ];

        return view('category', compact('tracks', 'category', 'breadcrumbs'));
    }

    private function updateViews($category)
    {
        if (Session::get('view_category') != $category->id) {
            $category->increment('views');
            Session::put('view_category', $category->id);
        }
    }

}
