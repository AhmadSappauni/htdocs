<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\JadwalKaryawanController;

/*
|--------------------------------------------------------------------------
| GUEST (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| SEMUA USER LOGIN (boss & karyawan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard + produk
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);

    /**
     * PRESENSI & JADWAL
     * Semua user yang sudah login (bos & karyawan) boleh akses.
     */
    Route::get('/presensi', [PresensiController::class, 'index'])
        ->name('presensi.index');

    Route::post('/presensi/check-in', [PresensiController::class, 'checkIn'])
        ->name('presensi.checkin');

    Route::post('/presensi/check-out', [PresensiController::class, 'checkOut'])
        ->name('presensi.checkout');

    Route::get('/presensi/riwayat', [PresensiController::class, 'riwayat'])
        ->name('presensi.riwayat');

    Route::get('/presensi/{presensi}/edit', [PresensiController::class, 'edit'])
        ->name('presensi.edit');

    Route::put('/presensi/{presensi}', [PresensiController::class, 'update'])
        ->name('presensi.update');

    Route::delete('/presensi/{presensi}', [PresensiController::class, 'destroy'])
        ->name('presensi.destroy');

    // Jadwal mingguan karyawan
    Route::get('/jadwal', [JadwalKaryawanController::class, 'index'])
        ->name('jadwal.index');
    Route::post('/jadwal', [JadwalKaryawanController::class, 'store'])
        ->name('jadwal.store');

    /**
     * KHUSUS BOSS (laporan, manajemen karyawan, dll)
     */
    Route::middleware('role:boss')->group(function () {

        Route::resource('karyawan', KaryawanController::class);

        Route::get('/presensi/report', [PresensiController::class, 'report'])
            ->name('presensi.report');

        Route::get('/presensi/report/export-excel', [PresensiController::class, 'exportExcel'])
            ->name('presensi.report.excel');

        Route::get('/presensi/report/export-pdf', [PresensiController::class, 'exportPdf'])
            ->name('presensi.report.pdf');
    });
});
