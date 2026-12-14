<?php

use App\Http\Controllers\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/blog', [RouteController::class, 'blog'])->name('user.blog');
Route::get('/newblog', [RouteController:: class, 'newblog'])->name('user.newblog');

Route::post('/newblog', [RouteController::class, 'storeblog'])->name('user.storeblog');


Route::group(['prefix' => 'users'], function (){
    Route::get('/', [RouteController::class, 'userlist'])->name('user.list');
    Route::get('/create', [RouteController::class, 'users'])->name('user.users');
    Route::post('/create', [RouteController::class, 'store'])->name('user.store');
});