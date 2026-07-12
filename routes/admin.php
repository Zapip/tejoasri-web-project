<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UsahaController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Route group untuk dashboard operator. Semua route di file ini
| otomatis mendapat prefix 'admin' dan middleware 'auth'.
|
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Usaha (BUMDes + UMKM)
    Route::resource('usaha', UsahaController::class);

    // Produk (nested under Usaha, shallow)
    Route::resource('usaha.produk', ProdukController::class)->shallow();

    // Kegiatan Ekonomi
    Route::resource('kegiatan', ArticleController::class);

    // Slide Hero
    Route::resource('slider', SliderController::class);

    // User Management (Operator)
    Route::resource('user', UserController::class);

    // Site Settings (single-record, edit + update only)
    Route::get('setting', [SettingController::class, 'edit'])->name('setting.edit');
    Route::put('setting', [SettingController::class, 'update'])->name('setting.update');

    // Media Management
    Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
});
