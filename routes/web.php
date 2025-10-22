<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardPostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// == HALAMAN FRONTEND (Publik) ==
// Semua rute di bagian ini dapat diakses oleh siapa saja.

// Rute Beranda: Titik masuk utama aplikasi.
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rute Statis: Untuk halaman sederhana seperti 'About' dan 'Contact'.
Route::view('/about', 'about', ['title' => 'About'])->name('about');
Route::view('/contact', 'contact', ['title' => 'Contact'])->name('contact');

// Rute Blog: Mengelola semua yang terkait dengan tampilan postingan.
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

// Rute Filter: Rute ini akan ditangkap oleh PostController dan dialihkan
// ke halaman posts.index dengan filter yang sesuai. Ini adalah pendekatan yang efisien.
Route::get('/categories/{category:slug}', [PostController::class, 'category'])->name('categories.show');
Route::get('/authors/{user:username}', [PostController::class, 'author'])->name('authors.show');


// == AUTENTIKASI ==
// Rute ini dikelompokkan dan hanya bisa diakses oleh pengguna yang BELUM login (guest).
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});


// == HALAMAN BACKEND / DASHBOARD ==
// Seluruh rute di grup ini dilindungi oleh middleware 'auth', artinya hanya pengguna
// yang SUDAH login yang dapat mengaksesnya. Prefix '/dashboard' juga ditambahkan secara otomatis.
Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Resource routes: Cara Laravel yang efisien untuk membuat semua rute CRUD (Create, Read, Update, Delete).
    // Rute untuk manajemen Banner.
    Route::resource('/banners', BannerController::class)->except(['show']);
    
    // Rute untuk manajemen Postingan di dashboard.
    // .names() digunakan untuk memberi awalan pada nama rute (e.g., dashboard.posts.index)
    // agar tidak bentrok dengan rute frontend. Ini adalah praktik yang sangat baik.
    Route::resource('/posts', DashboardPostController::class)->names('dashboard.posts');
});

// == FITUR UTILITAS ==
// Rute untuk mengganti tema (light/dark mode).
Route::get('/theme/toggle', [ThemeController::class, 'toggle'])->name('theme.toggle');