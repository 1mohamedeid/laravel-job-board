<?php

use App\Http\Controllers\CommentContreoller;
use App\Http\Controllers\IndexConrtoller;
use App\Http\Controllers\JobControler;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexConrtoller::class, 'index']);
Route::get('/about', [IndexConrtoller::class, 'about']);
Route::get('/contact', [IndexConrtoller::class, 'contact']);
Route::get('/me', [IndexConrtoller::class, 'me']);
Route::get('/job', [JobControler::class, 'index']);

Route::get('/blog', [PostController::class, 'index']);
Route::get('/blog/create', [PostController::class, 'create']);
Route::get('/blog/delete', [PostController::class, 'delet']);
Route::get('/blog/{id}', [PostController::class, 'show']);

Route::get('/comment', [CommentContreoller::class, 'index']);
Route::get('/comment/create', [CommentContreoller::class, 'create']);

Route::get('/tags', [TagController::class, 'index']);
Route::get('/tags/create', [TagController::class, 'create']);
Route::get('/tags/test', [TagController::class, 'testManyToMany']);