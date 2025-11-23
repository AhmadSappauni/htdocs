<?php

// use App\Http\Controllers\Todo\TodoController;
// use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

use App\Http\Controllers\Todo\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todo.index');
Route::post('/store', [TodoController::class, 'store'])->name('todo.store');
Route::get('/edit/{id}', [TodoController::class, 'edit'])->name('todo.edit');
Route::put('/update/{id}', [TodoController::class, 'update'])->name('todo.update');
// Route::delete('/delete/{id}', [TodoController::class, 'destroy'])->name('todo.destroy');


// Simpan data proyek di array
$portofolio = [
    'laravel' => [
        'nama_proyek' => 'Projek-Laravel',
        'judul' => 'Web Laravel Company Profile',
        'tahun' => 2023,
        'deskripsi' => 'Sebuah web profil perusahaan menggunakan Laravel dan Bootstrap.',
        'tools' => 'Laravel, Bootstrap, MySQL',
    ],
    'flutter' => [
        'nama_proyek' => 'Projek-Mobile Flutter',
        'judul' => 'Aplikasi Mobile',
        'tahun' => 2022,
        'deskripsi' => 'Membuat aplikasi manajemen tugas berbasis Android dan iOS.',
        'tools' => 'Flutter CLI, DevTools',
    ],
    'uiux' => [
        'nama_proyek' => 'Projek-UIUX',
        'judul' => 'UI/UX Redesign Website Sekolah',
        'tahun' => 2024,
        'deskripsi' => 'Melakukan desain ulang website sekolah berbasis Figma.',
        'tools' => 'Figma',
    ],
];

// Route::get('/greeting', function () {
//     return 'Hello World';
// });
// Route::get('/film', [filmController::class, 'index']);

// Route::get('/todo', function (): View {
//     return view('todo.app');
// })->name('todo');

Route::get('/todo',  [TodoController::class, 'index'])->name('todo');
Route::post('/todo',  [TodoController::class, 'store'])->name('todo.post');

// Halaman utama
Route::view('/', 'home')->name('home');
Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/kontak', 'kontak')->name('kontak');

// Tampilkan semua portofolio
Route::get('/portofolio', function () use ($portofolio): View {
    return view('portofolio', compact('portofolio'));
})->name('portofolio');

// Detail proyek
Route::get('/portofolio/{slug}', function ($slug) use ($portofolio): View {
    if (!array_key_exists($slug, $portofolio)) {
        abort(404);
    }
    $proyek = $portofolio[$slug];
    return view('portofolio-detail', compact('proyek', 'slug'));
})->name('portofolio.detail');

