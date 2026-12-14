<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SaranaController;

// Halaman publik tanpa login
Route::get('/', [SaranaController::class, 'publicIndex'])
    ->name('public.sarana');

// Login dan logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Halaman administrator
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [SaranaController::class, 'dashboard'])
    ->name('admin.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

        Route::get('/admin/sarana/laporan/pdf', [SaranaController::class, 'laporanPdf'])
    ->name('sarana.laporan.pdf');

    Route::resource('admin/sarana', SaranaController::class)
        ->names('sarana');
});

