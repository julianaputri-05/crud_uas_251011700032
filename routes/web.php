<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu-kami', [HomeController::class, 'menu'])->name('menu');
Route::get('/promo', [HomeController::class, 'promo'])->name('promo');
Route::get('/ulasan', [HomeController::class, 'ulasan'])->name('ulasan');
Route::post('/ulasan', [HomeController::class, 'storeUlasan'])->name('ulasan.store')->middleware('throttle:10,1');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

// Auth (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/storage/{path}', function ($path) {
    $base = realpath(storage_path('app/public'));
    $file = realpath(storage_path('app/public/' . $path));

    if (!$base || !$file || !is_file($file) || !str_starts_with($file, $base . DIRECTORY_SEPARATOR)) {
        abort(404);
    }

    return response()->file($file);
})->where('path', '.*');

// Backend admin (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [MenuController::class, 'dashboard'])->name('dashboard');
    Route::get('/menu/export/pdf', [MenuController::class, 'exportPdf'])->name('menu.exportPdf');
    Route::resource('menu', MenuController::class);
    Route::resource('promo', PromoController::class);
    Route::resource('ulasan', UlasanController::class)->only(['index', 'show', 'destroy']);
    Route::patch('/ulasan/{ulasan}/toggle-tampil', [UlasanController::class, 'toggleTampil'])->name('ulasan.toggleTampil');
    Route::patch('/ulasan/{ulasan}/balasan', [UlasanController::class, 'reply'])->name('ulasan.reply');
    Route::resource('users', UserController::class);
    Route::resource('contacts', ContactController::class);
});
