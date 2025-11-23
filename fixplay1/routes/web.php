<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\BosDashBoardController;
use App\Http\Controllers\KaryawanDashBoardController;

// Redirect awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Redirect dashboard berdasarkan role
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'bos') {
        return redirect()->route('bos.dashboard');
    }

    if ($user->role === 'karyawan') {
        return redirect()->route('karyawan.dashboard');
    }

    abort(403);
})->middleware('auth')->name('dashboard');


// ============================
// BOS ONLY
// ============================
Route::middleware(['auth', 'role:bos'])->group(function () {

    Route::get('/bos/dashboard', [BosDashBoardController::class, 'index'])
        ->name('bos.dashboard');

    Route::resource('karyawan', KaryawanController::class);
});

// ============================
// KARYAWAN ONLY
// ============================
Route::middleware(['auth', 'role:karyawan'])->group(function () {

    Route::get('/karyawan/dashboard', [KaryawanDashBoardController::class, 'index'])
        ->name('karyawan.dashboard');
});

require __DIR__ . '/auth.php';
