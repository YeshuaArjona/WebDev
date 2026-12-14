<?php

use App\Http\Controllers\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/blog', [RouteController::class, 'blog'])->name('user.blog');
Route::get('/newblog', [RouteController:: class, 'newblog'])->name('user.newblog');

Route::post('/newblog', [RouteController::class, 'storeblog'])->name('user.storeblog');


Route::group(['prefix' => 'users'], function () {
    Route::get('/', [RouteController::class, 'userlist'])->name('user.list');
    Route::get('/create', [RouteController::class, 'create'])->name('user.users');
    Route::post('/', [RouteController::class, 'store'])->name('user.store');
    Route::get('/{id}/edit', [RouteController::class, 'edit'])->name('user.edit');
    Route::put('/{id}', [RouteController::class, 'update'])->name('user.update');
    Route::delete('/{id}', [RouteController::class, 'destroy'])->name('user.destroy');
});