<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\StatsController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/stats', [StatsController::class, 'index']);

    Route::apiResource('posts', PostController::class);
    Route::patch('/posts/{id}/publish', [PostController::class, 'publish']);

    Route::apiResource('pages', PageController::class);
    Route::patch('/pages/{id}/publish', [PageController::class, 'publish']);

    Route::get('/media', [MediaController::class, 'index']);
    Route::post('/media/upload', [MediaController::class, 'store']);
    Route::get('/categories', [App\Http\Controllers\Api\CategoryController::class, 'index']);
    Route::delete('/media/{id}', [MediaController::class, 'destroy']);
});
