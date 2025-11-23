<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\CuacaController;
use function PHPUnit\Framework\returnSelf;
use App\Http\Controllers\Todo\TodoController;
use App\Http\Controllers\product\ProductController;

$portofolio = [
    'projek-1' => [
        'judul' => 'Web Laravel Company Profile',
        'tahun' => 2023,
        'deskripsi' => 'Sebuah web profil perusahaan menggunakan Laravel dan Bootstrap',
        'tools' => ['Laravel', 'Bootstrap', 'MySQL']
    ],
    'projek-2' => [
        'judul' => 'Aplikasi Mobile Flutter',
        'tahun' => 2022,
        'deskripsi' => 'Membuat aplikasi manajemen tugas berbasis Android dan iOS.',
        'tools' => ['Laravel', 'Vue.js']
    ],
    'projek-3' => [
        'judul' =>'UI/UX Redesign Website Sekolah',
        'tahun' => 2024,
        'deskripsi' => 'Melakukan desain ulang website sekolah berbasis Figma.',
        'tools' => ['Laravel', 'Bootstrap', 'MySQL']
    ],
    'projek-4' => [
        'judul' =>'Toko kelontong sederhana',
        'tahun' => 2025,
        'deskripsi' => 'Membuat sebuah program toko sederhana',
        'tools' => ['Laravel', 'Bootstrap', 'MySQL']
    ]
];


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/tentang',function(){
    return view('tentang');
})->name('tentang');

Route::get('/kontak',function(){
    return view('kontak');
})->name('kontak');
// Portofolio list
Route::get('/portofolio', function () use ($portofolio) {
    return view('portofolio', compact('portofolio'));
})->name('portofolio');

// Portofolio detail
Route::get('/portofolio/{slug}', function ($slug) use ($portofolio) {
    if (!array_key_exists($slug, $portofolio)) {
        abort(404);
    }
    $proyek = $portofolio[$slug];
    return view('portofolio-detail', compact('proyek', 'slug'));
})->name('portofolio.detail');

// Route::get('/todo',function(){
//     return view('todo.app');
// })->name('todo');
Route::get('/todo',[TodoController::class,'index'])->name('todo');
Route::post('/todo',[TodoController::class,'store'])->name('todo.post');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth','checkRole:penjaga'])->group(function(){
    Route::get('/product', [ProductController::class, 'index'])->name('product');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit',[ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}',[ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

Route::middleware(['auth','checkRole:admin'])->group(function(){
    Route::get('/admin',function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth','checkRole:pembeli'])->group(function(){
    Route::get('/pembeli',function(){
        return view('pembeli.dashboard');
    })->name('pembeli.dashboard');
});

Route::get('/cuaca', [CuacaController::class, 'index'])->name('cuaca');;