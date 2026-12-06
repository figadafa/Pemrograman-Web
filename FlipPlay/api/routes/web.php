<?php

use App\Http\Controllers\Web\CollectionPageController;
use App\Http\Controllers\Web\MediaPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('media.index'));

Route::get('/media', [MediaPageController::class, 'index'])->name('media.index');
Route::get('/media/create', [MediaPageController::class, 'create'])->name('media.create');
Route::post('/media', [MediaPageController::class, 'store'])->name('media.store');
Route::get('/media/{media}', [MediaPageController::class, 'show'])->name('media.show');

Route::get('/koleksi', [CollectionPageController::class, 'index'])->name('collection.index');
Route::post('/media/{media}/koleksi', [CollectionPageController::class, 'add'])->name('collection.add');
Route::delete('/media/{media}/koleksi/{user}', [CollectionPageController::class, 'remove'])->name('collection.remove');
