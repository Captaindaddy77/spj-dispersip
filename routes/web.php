<?php

use App\Http\Controllers\Admin\AdminSpjController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Bendahara\BendaharaSpjController;
use App\Http\Controllers\Bidang\PengajuanSpjController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Verifikator\VerifikatorSpjController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Laporan SPJ Dispersip Banjarmasin
|--------------------------------------------------------------------------
*/

// Halaman Utama: Langsung ke login (atau dashboard jika sudah login)
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

// Rute Tamu (Hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Rute Terproteksi Auth (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ================= RUTE ADMINISTRATOR =================
    Route::middleware('role:Administrator')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
        Route::post('users/{user}/reset-password', [App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
        
        Route::get('/spj', [AdminSpjController::class, 'index'])->name('spj.index');
        Route::get('/spj/history', [AdminSpjController::class, 'history'])->name('spj.history');
        Route::get('/spj/{id}', [AdminSpjController::class, 'show'])->name('spj.show');
        Route::delete('/spj/{id}', [AdminSpjController::class, 'destroy'])->name('spj.destroy');
    });

    // ================= RUTE USER BIDANG =================
    Route::middleware('role:bidang')->prefix('bidang')->name('bidang.')->group(function () {
        Route::get('/spj', [PengajuanSpjController::class, 'index'])->name('spj.index');
        Route::get('/spj/history', [PengajuanSpjController::class, 'history'])->name('spj.history');
        Route::get('/spj/create', [PengajuanSpjController::class, 'create'])->name('spj.create');
        Route::post('/spj', [PengajuanSpjController::class, 'store'])->name('spj.store');
        Route::get('/spj/{id}', [PengajuanSpjController::class, 'show'])->name('spj.show');
        Route::get('/spj/{id}/edit', [PengajuanSpjController::class, 'edit'])->name('spj.edit');
        Route::put('/spj/{id}', [PengajuanSpjController::class, 'update'])->name('spj.update');
        Route::delete('/spj/{id}', [PengajuanSpjController::class, 'destroy'])->name('spj.destroy');
        Route::post('/spj/{id}/kirim', [PengajuanSpjController::class, 'kirim'])->name('spj.kirim');
    });

    // ================= RUTE VERIFIKATOR =================
    Route::middleware('role:Verifikator')->prefix('verifikator')->name('verifikator.')->group(function () {
        Route::get('/spj', [VerifikatorSpjController::class, 'index'])->name('spj.index');
        Route::get('/spj/history', [VerifikatorSpjController::class, 'history'])->name('spj.history');
        Route::get('/spj/{id}', [VerifikatorSpjController::class, 'show'])->name('spj.show');
        Route::post('/spj/{id}/approve', [VerifikatorSpjController::class, 'approve'])->name('spj.approve');
        Route::post('/spj/{id}/revisi', [VerifikatorSpjController::class, 'revisi'])->name('spj.revisi');
    });

    // ================= RUTE BENDAHARA =================
    Route::middleware('role:Bendahara')->prefix('bendahara')->name('bendahara.')->group(function () {
        Route::get('/spj', [BendaharaSpjController::class, 'index'])->name('spj.index');
        Route::get('/spj/history', [BendaharaSpjController::class, 'history'])->name('spj.history');
        Route::get('/spj/{id}', [BendaharaSpjController::class, 'show'])->name('spj.show');
        Route::post('/spj/{id}/selesai', [BendaharaSpjController::class, 'selesai'])->name('spj.selesai');
    });

    // ================= RUTE LAPORAN & CETAK (SEMUA ROLE TERAUTENTIKASI) =================
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/hasil', [LaporanController::class, 'hasil'])->name('hasil');
        Route::get('/lembar-kendali/{id}', [LaporanController::class, 'lembarKendali'])->name('lembar-kendali');
        Route::get('/{jenis}', [LaporanController::class, 'show'])->name('show');
    });
});
