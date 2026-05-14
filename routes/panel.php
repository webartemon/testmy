<?php

use Illuminate\Support\Facades\Route;

Route::get('/panel', [\App\Http\Controllers\Panel\HomeController::class, 'index'])->name('panel.home');
Route::paginate('/panel', [\App\Http\Controllers\Panel\HomeController::class, 'index']);

Route::get('/panel/settings', [\App\Http\Controllers\Panel\SettingsController::class, 'index'])->name('panel.settings');
Route::post('/panel/settings/save', [\App\Http\Controllers\Panel\SettingsController::class, 'save'])->name('post.settings');

Route::get('/panel/files', [\App\Http\Controllers\Panel\FilesController::class, 'index'])->name('panel.files');
Route::paginate('/panel/files', [\App\Http\Controllers\Panel\FilesController::class, 'index']);

Route::get('/panel/categories', [\App\Http\Controllers\Panel\CategoryController::class, 'index'])->name('panel.categories');
Route::paginate('/panel/categories', [\App\Http\Controllers\Panel\CategoryController::class, 'index']);
Route::get('/panel/categories/add', [\App\Http\Controllers\Panel\CategoryController::class, 'add'])->name('panel.categories.add');
Route::get('/panel/categories/edit/{id}', [\App\Http\Controllers\Panel\CategoryController::class, 'edit'])->name('panel.categories.edit');
Route::get('/panel/categories/delete/{id}', [\App\Http\Controllers\Panel\CategoryController::class, 'delete'])->name('panel.categories.delete');
Route::post('/panel/categories/save', [\App\Http\Controllers\Panel\CategoryController::class, 'save'])->name('post.categories');

Route::get('/panel/genres', [\App\Http\Controllers\Panel\GenresController::class, 'index'])->name('panel.genres');
Route::paginate('/panel/genres', [\App\Http\Controllers\Panel\GenresController::class, 'index']);
Route::get('/panel/genres/add', [\App\Http\Controllers\Panel\GenresController::class, 'add'])->name('panel.genres.add');
Route::get('/panel/genres/edit/{id}', [\App\Http\Controllers\Panel\GenresController::class, 'edit'])->name('panel.genres.edit');
Route::get('/panel/genres/delete/{id}', [\App\Http\Controllers\Panel\GenresController::class, 'delete'])->name('panel.genres.delete');
Route::post('/panel/genres/save', [\App\Http\Controllers\Panel\GenresController::class, 'save'])->name('post.genres');

Route::get('/panel/artists', [\App\Http\Controllers\Panel\ArtistsController::class, 'index'])->name('panel.artists');
Route::paginate('/panel/artists', [\App\Http\Controllers\Panel\ArtistsController::class, 'index']);
Route::get('/panel/artists/edit/{id}', [\App\Http\Controllers\Panel\ArtistsController::class, 'edit'])->name('panel.artists.edit');
Route::get('/panel/artists/delete/{id}', [\App\Http\Controllers\Panel\ArtistsController::class, 'delete'])->name('panel.artists.delete');
Route::post('/panel/artists/save', [\App\Http\Controllers\Panel\ArtistsController::class, 'save'])->name('post.artists');

Route::get('/panel/pages', [\App\Http\Controllers\Panel\PagesController::class, 'index'])->name('panel.pages');
Route::paginate('/panel/pages', [\App\Http\Controllers\Panel\PagesController::class, 'index']);
Route::get('/panel/pages/add', [\App\Http\Controllers\Panel\PagesController::class, 'add'])->name('panel.pages.add');
Route::get('/panel/pages/edit/{id}', [\App\Http\Controllers\Panel\PagesController::class, 'edit'])->name('panel.pages.edit');
Route::get('/panel/pages/delete/{id}', [\App\Http\Controllers\Panel\PagesController::class, 'delete'])->name('panel.pages.delete');
Route::post('/panel/pages/save', [\App\Http\Controllers\Panel\PagesController::class, 'save'])->name('post.pages');

Route::get('/panel/files/edit/{id}', [\App\Http\Controllers\Panel\FilesController::class, 'edit'])->name('panel.files.edit');
Route::post('/panel/files/save', [\App\Http\Controllers\Panel\FilesController::class, 'save'])->name('post.file');
Route::get('/panel/files/delete/{id}', [\App\Http\Controllers\Panel\FilesController::class, 'delete'])->name('panel.file.delete');

Route::get('/panel/lyrics', [\App\Http\Controllers\Panel\LyricsController::class, 'index'])->name('panel.lyrics');
Route::paginate('/panel/lyrics', [\App\Http\Controllers\Panel\LyricsController::class, 'index']);

Route::get('/panel/lyrics/add', [\App\Http\Controllers\Panel\LyricsController::class, 'add'])->name('panel.lyrics.add');
Route::get('/panel/lyrics/edit/{id}', [\App\Http\Controllers\Panel\LyricsController::class, 'edit'])->name('panel.lyrics.edit');
Route::post('/panel/lyrics/save', [\App\Http\Controllers\Panel\LyricsController::class, 'save'])->name('post.lyrics');
Route::get('/panel/lyrics/delete/{id}', [\App\Http\Controllers\Panel\LyricsController::class, 'delete'])->name('panel.lyrics.delete');

Route::get('/panel/comments', [\App\Http\Controllers\Panel\CommentsController::class, 'index'])->name('panel.comments');
Route::paginate('/panel/comments', [\App\Http\Controllers\Panel\CommentsController::class, 'index']);
Route::get('/panel/comments/delete/{id}', [\App\Http\Controllers\Panel\CommentsController::class, 'delete'])->name('panel.comments.delete');

Route::get('/panel/api', [\App\Http\Controllers\Panel\SitesController::class, 'index'])->name('panel.api');
Route::get('/panel/api/add', [\App\Http\Controllers\Panel\SitesController::class, 'add'])->name('panel.api.add');
Route::get('/panel/api/edit/{site}', [\App\Http\Controllers\Panel\SitesController::class, 'edit'])->name('panel.api.edit');
Route::get('/panel/api/delete/{site}', [\App\Http\Controllers\Panel\SitesController::class, 'delete'])->name('panel.api.delete');
Route::post('/panel/api/save', [\App\Http\Controllers\Panel\SitesController::class, 'save'])->name('post.api');

Route::post('/panel/upload-start', [\App\Http\Controllers\Panel\UploadController::class, 'start'])->name('panel.upload.start');
Route::get('/panel/upload-progress', [\App\Http\Controllers\Panel\UploadProgressController::class, 'index'])->name('panel.upload.progress');
Route::post('/panel/upload-stop', [\App\Http\Controllers\Panel\UploadController::class, 'stop'])->name('panel.upload.stop');
Route::get('/panel/upload/delete/{file}', [\App\Http\Controllers\Panel\HomeController::class, 'delete'])->name('panel.upload.delete');
Route::get('/panel/upload/edit/{file}', [\App\Http\Controllers\Panel\HomeController::class, 'edit'])->name('panel.upload.edit');
Route::post('/panel/upload/save', [\App\Http\Controllers\Panel\HomeController::class, 'save'])->name('post.upload.save');


Route::get('/api/send', [\App\Http\Controllers\Api\ApiController::class, 'save']);
