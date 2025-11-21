<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SawitController; 
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\LombaController; 
use App\Http\Controllers\MagangController; 
use App\Http\Controllers\PenelitianController;
use App\Http\Controllers\LowonganKerjaController;
use App\Http\Controllers\KolaborasiController;

// =========================================================
// --- 1. Authentication Routes (Akses Login, Post, Logout) ---
// =========================================================

// Route untuk menampilkan form login. Diberi nama 'login' agar bisa dipanggil dari mana saja.
// Dapat diakses melalui: http://127.0.0.1:8000/
Route::get('/', [SawitController::class, 'showLoginForm'])->name('login');

// SOLUSI MethodNotAllowed: Mengizinkan user mengakses /login secara langsung (GET).
// Ini juga akan mengarah ke form login.
Route::get('/login', [SawitController::class, 'showLoginForm']);

// Route untuk memproses data login (form action). Harus menggunakan POST.
Route::post('/login', [SawitController::class, 'login'])->name('login.post');

// Route untuk proses logout. Menggunakan GET untuk sederhana, tapi POST lebih aman.
Route::get('/logout', [SawitController::class, 'logout'])->name('logout');


// =========================================================
// --- 2. Authenticated Routes (Membutuhkan User Login) ---
// =========================================================

// Grup ini memastikan semua route di dalamnya hanya bisa diakses oleh user yang sudah login.
Route::middleware(['auth'])->group(function () {

    // Halaman Dashboard Admin
    Route::get('/dashboard', [SawitController::class, 'index'])->name('dashboard');

    // Anda bisa menambahkan route admin lainnya di sini, contoh:
    // Route::get('/mahasiswa', [SawitController::class, 'dataMahasiswa'])->name('data.mahasiswa');

});

// Membuat semua rute: index, create, store, show, edit, update, destroy
Route::resource('mahasiswas', MahasiswaController::class);


Route::middleware(['auth'])->group(function () {
    // Rute CRUD Mahasiswa yang sudah ada
    Route::resource('mahasiswas', MahasiswaController::class);

    // Rute CRUD Beasiswa BPDPKS yang baru
    Route::resource('beasiswa', BeasiswaController::class);
});

Route::resource('lomba', LombaController::class);
Route::resource('magang', MagangController::class);
// Lanjutkan untuk LowonganKerjaController, PenelitianController (jika belum), dan KolaborasiController
Route::resource('penelitian', PenelitianController::class);
Route::resource('lowongan', LowonganKerjaController::class);
Route::resource('kolaborasi', KolaborasiController::class);