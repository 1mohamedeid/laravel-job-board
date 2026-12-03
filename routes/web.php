<?php

use App\Http\Controllers\IndexConrtoller;
use App\Http\Controllers\JobControler;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexConrtoller::class, 'index']);
Route::get('/about', [IndexConrtoller::class, 'about']);
Route::get('/contact', [IndexConrtoller::class, 'contact']);
Route::get('/me', [IndexConrtoller::class, 'me']);
Route::get('/job', [JobControler::class, 'index']);

Route::get('/blog', [PostController::class, 'index']);
Route::get('/blog/create', [PostController::class, 'create']);
Route::get('/blog/{id}', [PostController::class, 'show']);
