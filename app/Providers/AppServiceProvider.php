<?php

namespace App\Providers;

use App\Models\Genre;
use App\Models\Post;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Models\Page;
use PaginateRoute;
use Carbon\Carbon;
use Cache;
use View;
use Illuminate\Routing\UrlGenerator;
use App\Routing\UrlGenerator as CustomUrlGenerator;
use App\Console\Commands\ShufflePosts; // Добавлено

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->extend(UrlGenerator::class, function ($service, $app) {
            return new CustomUrlGenerator(
                $app['router']->getRoutes(),
                $app['request']
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceScheme('https');

        PaginateRoute::registerMacros();

        URL::macro('slash', function ($name, $parameters = [], $absolute = true) {
            $url = URL::route($name, $parameters, $absolute);
            return str_ends_with($url, '/') ? $url : $url . '/';
        });

        $sidebarPages = Cache::remember('sidebarPages', Carbon::now()->addMinutes(config('cache.time')), fn() => Page::orderBy('positions', 'asc')->get());

        $sidebarGenres = Cache::remember('sidebarGenres', Carbon::now()->addMinutes(config('cache.time')), fn() => Genre::orderBy('positions', 'DESC')->limit(9)->get());

        $sidebarNews = Cache::remember('sidebarNews', Carbon::now()->addMinutes(config('cache.time')), fn() => Post::orderBy('created_at', 'desc')->limit(7)->get());

        View::share(compact('sidebarPages', 'sidebarGenres', 'sidebarNews'));

        $this->commands([
            ShufflePosts::class,
        ]);
    }
}
