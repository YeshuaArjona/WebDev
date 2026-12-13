<?php

use App\Http\Controllers\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', [RouteController::class, 'Users'])->name('user.users');
Route::get('/blog', [RouteController::class, 'blog'])->name('user.blog');
Route::get('/newblog', [RouteController:: class, 'newblog'])->name('user.newblog');
Route::post('/users', [RouteController::class, 'store'])->name('user.store');
Route::post('/newblog', [RouteController::class, 'storeblog'])->name('user.storeblog');