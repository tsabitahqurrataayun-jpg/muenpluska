<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;

// Beranda (halaman utama website)
Route::view('/', 'site.beranda')->name('home');

// Formulir pendaftaran online
Route::view('/formulir', 'site.formulir')->name('formulir');

// Artikel / berita (diambil dari database)
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');

// Login admin (panel pengelola, tidak ditampilkan di web utama)
Route::get('/pengelola/masuk', [AdminLoginController::class, 'show'])->name('login');
Route::post('/pengelola/masuk', [AdminLoginController::class, 'store'])->name('login.store');
