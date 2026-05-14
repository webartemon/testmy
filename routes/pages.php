<?php

use App\Http\Controllers\PageController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::group([], function () {
    $pagesRoute = Page::select('method', 'route', 'slug')->get();

    foreach ($pagesRoute as $route) {

        Route::get($route->slug . '/sort/{sort}', [PageController::class, $route->method])
            ->name($route->route . '.sort');

        Route::get($route->slug, [PageController::class, $route->method])
            ->name($route->route);

        Route::paginate($route->slug, [PageController::class, $route->method]);

        Route::paginate($route->slug . '/sort/{sort}', [PageController::class, $route->method]);
    }
});
