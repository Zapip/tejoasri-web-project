<?php

use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\UsahaController;
use App\Http\Controllers\PublicSite\ArticleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Visitor — tanpa auth)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/usaha', [UsahaController::class, 'index'])->name('usaha.index');
Route::get('/usaha/{usaha:slug}', [UsahaController::class, 'show'])->name('usaha.show');

Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/{article:slug}', [ArticleController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Admin & Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/admin.php';
require __DIR__.'/settings.php';
