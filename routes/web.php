<?php

use Illuminate\Support\Facades\Route;

Route::middleware('PageCache')->group(function () {
    Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('web.home');

    Route::get('/track/{slug}', [\App\Http\Controllers\MusicController::class, 'index'])->name('web.music');

    /*Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('web.categories');
    Route::paginate('/categories', [\App\Http\Controllers\CategoryController::class, 'index']);

    Route::get('/category/{url}', [\App\Http\Controllers\CategoryController::class, 'getSong'])->name('view.category');
    Route::paginate('/category/{url}', [\App\Http\Controllers\CategoryController::class, 'getSong']);*/

    Route::get('/artists', [\App\Http\Controllers\ArtistController::class, 'index'])->name('web.artists');
    Route::paginate('/artists', [\App\Http\Controllers\ArtistController::class, 'index']);

    Route::get('/artists/{sort}', [\App\Http\Controllers\ArtistController::class, 'index'])->name('web.artists.sort');
    Route::paginate('/artists/{sort}', [\App\Http\Controllers\ArtistController::class, 'index']);

    Route::get('/artist-page/{url}', [\App\Http\Controllers\ArtistController::class, 'getSong'])->name('view.artist');
    Route::paginate('/artist-page/{url}', [\App\Http\Controllers\ArtistController::class, 'getSong']);

    Route::get('/artist-page/{url}/{sort}', [\App\Http\Controllers\ArtistController::class, 'getSong'])->name('view.artist.sort');
    Route::paginate('/artist-page/{url}/{sort}', [\App\Http\Controllers\ArtistController::class, 'getSong']);

    Route::get('/genres', [\App\Http\Controllers\GenreController::class, 'index'])->name('web.genres');
    Route::paginate('/genres', [\App\Http\Controllers\GenreController::class, 'index']);

    Route::get('/genre-page/{url}', [\App\Http\Controllers\GenreController::class, 'getSong'])->name('view.genre');
    Route::paginate('/genre-page/{url}', [\App\Http\Controllers\GenreController::class, 'getSong']);

    Route::get('/genre-page/{url}/{sort}', [\App\Http\Controllers\GenreController::class, 'getSong'])->name('view.genre.sort');
    Route::paginate('/genre-page/{url}/{sort}', [\App\Http\Controllers\GenreController::class, 'getSong']);
});

Route::get('/favorite', [\App\Http\Controllers\FavoriteController::class, 'index'])->name('view.favorite');
Route::paginate('/favorite', [\App\Http\Controllers\FavoriteController::class, 'index']);


Route::get('/search/{query}', [\App\Http\Controllers\SearchController::class, 'view'])->name('web.search');
Route::post('/search', [\App\Http\Controllers\SearchController::class, 'search'])->name('web.searchSend');


Route::get('/api-track/download/{file}', function ($file) {
    return downloadFile($file, 'download');
})->name('music.download');

Route::get('/api-track/play/{file}', function ($file) {
    return downloadFile($file, 'play');
})->name('music.play');

Route::get('/posts/{post}/like-status', [\App\Http\Controllers\MusicController::class, 'likeStatus']);
Route::post('/posts/{post}/like', [\App\Http\Controllers\MusicController::class, 'like']);

Route::get('/contacts', function () {
    return view('static.contacts');
})->name('web.contacts');

Route::get('/dmca', function () {
    return view('static.dmca');
})->name('web.dmca');

Route::get('/terms', function () {
    return view('static.terms');
})->name('web.terms');

Route::get('/privacy', function () {
    return view('static.privacy');
})->name('web.privacy');

Route::post('/contact-send', [\App\Http\Controllers\ContactController::class, 'send'])->name('web.contactSend');
Route::post('/dmca-send', [\App\Http\Controllers\ContactController::class, 'sendDmca'])->name('web.dmcaSend');

Route::post('/favorite/check', [\App\Http\Controllers\FavoriteController::class, 'check']);
Route::post('/favorite/set', [\App\Http\Controllers\FavoriteController::class, 'addFavorite']);

Route::get('/test', function () {
    $test = \App\Models\Page::all();
    foreach ($test as $page) {
        echo $page->name.'<br>';
    }
});

Auth::routes(['register' => false]);

include __DIR__ . '/panel.php';
require __DIR__ . '/pages.php';
