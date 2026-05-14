<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    private $currentPage;
    private $fileView;

    public function __construct()
    {
        $currentRoute = Route::current();
        $staticPrefix = trim(str_replace(['{pageQuery?}', 'sort/{sort}'], '', $currentRoute->uri), '/');

        $this->currentPage = Cache::remember("queryPage_" . md5(Request::url() . $staticPrefix), Carbon::now()->addMinutes(config('cache.time')), fn() => Page::where('slug', $staticPrefix)->firstOrFail());
        $this->fileView = ($this->currentPage->view_file ?: 'main');

        $this->incrementPageViews($this->currentPage);

        if (request('sort') and !in_array(request('sort'), ['date', 'popularity', 'name'])) {
            abort(404);
        }

        $breadcrumbs = [
            ['url' => route('web.home'), 'title' => 'Главная'],
            ['url' => url()->current(), 'title' => $this->currentPage->name],
        ];

        $page = $this->currentPage;

        View::share(compact('page', 'breadcrumbs', 'staticPrefix'));
    }

    public function getMusic()
    {

        $tracks = Cache::remember(md5(urlFull()), Carbon::now()->addMinutes(config('cache.time')), function () {
            $query = $this->currentPage->songs()->where('published', 1);

            if (request('sort')) {
                if (request('sort') == 'date') {
                    $query->orderBy('created_at', 'desc');
                }
                if (request('sort') == 'popularity') {
                    $query->orderBy('views', 'desc');
                }
                if (request('sort') == 'name') {
                    $query->orderBy('title', 'asc');
                }
            } else {
                if ($this->currentPage->route == 'web.news') {
                    $query->orderBy('created_at', 'desc');
                } elseif ($this->currentPage->route == 'web.populars') {
                    $query->orderBy('views', 'desc');
                } else {
                    $query->orderBy('created_at', 'desc');
                }

            }

            return $query->paginate(20);
        });
        return view($this->fileView, compact('tracks'));
    }

    private function incrementPageViews(Page $page): void
    {
        if (Cache::get('page_static') != $page->slug) {
            $page->increment('views');
            Cache::put('page_static', $page->slug, now()->addMinutes(30));
        }
    }

}
