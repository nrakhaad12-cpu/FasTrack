
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SaranaController;

// ==========================================
// HALAMAN PUBLIK
// ==========================================

// Halaman utama tanpa login
Route::get('/', [SaranaController::class, 'publicIndex'])
    ->name('public.sarana');

// Menampilkan gambar sarana tanpa login
Route::get('/media/{path}', [SaranaController::class, 'image'])
    ->where('path', '.*')
    ->name('sarana.image');


// ==========================================
// LOGIN DAN LOGOUT
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// ==========================================
// HALAMAN ADMINISTRATOR
// ==========================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [SaranaController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Laporan PDF
    Route::get('/admin/sarana/laporan/pdf', [SaranaController::class, 'laporanPdf'])
        ->name('sarana.laporan.pdf');

    // CRUD data sarana
    Route::resource('admin/sarana', SaranaController::class)
        ->names('sarana');

});

