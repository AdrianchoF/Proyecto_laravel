<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostsController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return 'Hello Admin';
// })->name('dashboard');

// Route::get('/cursos', function () {
//     return 'Admin Users';
// })->name('cursos');

Route::resource('categories', CategoryController::class);
Route::resource('posts', PostsController::class);