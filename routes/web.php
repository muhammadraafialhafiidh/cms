<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\ContactController;

Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/layanan', [PublicController::class, 'layanan'])->name('layanan');
Route::get('/layanan/{slug}', [PublicController::class, 'detailLayanan'])->name('layanan.detail');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');

// Auth Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('bidang/reorder', [BidangController::class, 'reorder'])->name('bidang.reorder');
    Route::resource('bidang', BidangController::class);
    
    Route::post('layanan/reorder', [LayananController::class, 'reorder'])->name('layanan.reorder');
    Route::resource('layanan', LayananController::class);
    Route::get('beranda', [PageContentController::class, 'edit'])->name('beranda.edit');
    Route::put('beranda', [PageContentController::class, 'update'])->name('beranda.update');
    Route::delete('beranda/image/{media}', [PageContentController::class, 'destroyImage'])->name('beranda.image.destroy');
    Route::get('kontak', [ContactController::class, 'edit'])->name('kontak.edit');
    Route::put('kontak', [ContactController::class, 'update'])->name('kontak.update');
    
    // Super Admin Routes
    Route::middleware('super_admin')->group(function () {
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show']);
        
        // Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
