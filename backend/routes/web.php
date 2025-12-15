<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::redirect('/admin', 'http://localhost:5173');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PublicController::class, 'post'])->name('blog.show');
Route::get('/{slug}', [PublicController::class, 'page'])->name('page.show');
