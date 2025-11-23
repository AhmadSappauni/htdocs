<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

// ================ GUEST (BELUM LOGIN) =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ================ LOGOUT (HARUS LOGIN) ================
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ================ HALAMAN WAJIB LOGIN =================
Route::middleware('auth')->group(function () {

    // Dashboard utama (bisa bos & karyawan)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD produk
    Route::resource('products', ProductController::class);
});

// ================ KHUSUS BOS SAJA =====================
Route::middleware(['auth', 'role:boss'])->group(function () {
    Route::get('/employees', function () {
        return 'Halaman manajemen karyawan (khusus bos)';
    })->name('employees.index');
});
