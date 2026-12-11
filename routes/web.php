<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Halaman awal selalu ke login
Route::get('/', fn () => redirect()->route('login'));

// Login TANPA middleware 'guest'
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('proses_login');

// Hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-guru', [GuruController::class, 'index'])->name('data_guru');
    Route::resource('data-guru', GuruController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['data-guru' => 'guru'])
        ->names([
            'create' => 'data_guru.create',
            'store' => 'data_guru.store',
            'edit' => 'data_guru.edit',
            'update' => 'data_guru.update',
            'destroy' => 'data_guru.destroy',
        ]);
    Route::get('/about', [PageController::class, 'about'])->name('about');

    Route::get('/ubah-password', [AuthController::class, 'showChangePassword'])->name('ubah_password');
    Route::put('/ubah-password', [AuthController::class, 'changePassword'])->name('ubah_password.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
