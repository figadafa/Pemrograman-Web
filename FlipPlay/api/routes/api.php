<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CreatorMediaController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// PUBLIC
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('login', [AuthController::class, 'login'])->name('api.auth.login');

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('api.auth.me');
        Route::post('logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    });
});

Route::get('media', [MediaController::class, 'index'])->name('api.media.index');
Route::get('media/{media}', [MediaController::class, 'show'])->name('api.media.show');

// PROTECTED: koleksi user yang login
Route::middleware('auth:api')->group(function () {
    Route::get('users/{user}/collection', [UserController::class, 'collection'])->name('api.collection.index');
    Route::post('users/{user}/collection', [UserController::class, 'addToCollection'])->name('api.collection.add');
    Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection'])->name('api.collection.remove');
});

// PROTECTED: Creator Studio
Route::prefix('creator')
    ->middleware(['auth:api', 'role:creator'])
    ->group(function () {
        Route::apiResource('media', CreatorMediaController::class)
            ->parameters(['media' => 'media'])
            ->names('api.creator.media');
    });
