<?php

use App\Http\Controllers\PublicSite\ArticleController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\SitemapController;
use App\Http\Controllers\PublicSite\UsahaController;
use App\Http\Controllers\PublicSite\ProdukController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Visitor — tanpa auth)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/usaha', [UsahaController::class, 'index'])->name('usaha.index');
Route::get('/usaha/{slug}', [UsahaController::class, 'show'])->name('usaha.show');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/{article:slug}', [ArticleController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| SEO Routes
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

/*
|--------------------------------------------------------------------------
| Admin & Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__ . '/admin.php';
require __DIR__ . '/settings.php';
