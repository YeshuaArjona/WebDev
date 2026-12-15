<?php

use App\Http\Controllers\RouteController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/blog', [RouteController::class, 'blog'])->name('user.blog');
Route::get('/newblog', [RouteController::class, 'newblog'])->name('user.newblog');
Route::post('/newblog', [RouteController::class, 'storeblog'])->name('user.storeblog');
Route::get('/blog/{id}', [RouteController::class, 'showblog'])->name('blog.show');
Route::get('/blog/{id}/edit', [RouteController::class, 'editblog'])->name('blog.edit');
Route::put('/blog/{id}', [RouteController::class, 'updateblog'])->name('blog.update');
Route::delete('/blog/{id}', [RouteController::class, 'destroyBlog'])->name('blog.destroy');
Route::post('/blog/{id}/comments', [RouteController::class, 'storecomment'])->name('comment.store');
Route::delete('/comments/{id}', [RouteController::class, 'destroycomment'])->name('comment.destroy');

Route::group(['prefix' => 'users'], function () {
    Route::get('/', [RouteController::class, 'userlist'])->name('user.list');
    Route::get('/create', [RouteController::class, 'create'])->name('user.users');
    Route::post('/', [RouteController::class, 'store'])->name('user.store');
    Route::get('/{id}/edit', [RouteController::class, 'edit'])->name('user.edit');
    Route::put('/{id}', [RouteController::class, 'update'])->name('user.update');
    Route::delete('/{id}', [RouteController::class, 'destroy'])->name('user.destroy');
});

Route::prefix('trash')->name('trash.')->group(function () {
    Route::get('/', [TrashController::class, 'index'])->name('index');
    Route::patch('/{type}/{id}/restore', [TrashController::class, 'restore'])->name('restore');
    Route::delete('/{type}/{id}/force', [TrashController::class, 'forceDelete'])->name('force');
});