<?php

use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media'])
    ->names('api.media');

Route::get('users/{user}/collection', [UserController::class, 'collection'])->name('api.collection.index');
Route::post('users/{user}/collection', [UserController::class, 'addToCollection'])->name('api.collection.add');
Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection'])->name('api.collection.remove');
