<?php

use Illuminate\Support\Facades\Route;

// Import Controller yang sudah ada
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ProdukController;

// --- JAWABAN TANTANGAN TUGAS EKSPERIMEN 5b (Langkah 4) ---
// Import Controller baru untuk Kategori
use App\Http\Controllers\KategoriController;

// --- JAWABAN QUIZ SOAL 1 ---
// Import Controller baru untuk Quiz
use App\Http\Controllers\BukuController;


// Rute dari materi sebelumnya
Route::get('/halo', [InfoController::class, 'halo']);
Route::get('/ikmi', [InfoController::class, 'kampus']);
Route::get('/dosen', [InfoController::class, 'dosen']);
Route::get('/mahasiswa/{nama}/{nim}', [InfoController::class, 'detailMahasiswa']);


// Rute Resource untuk Produk (Modul 5d)
Route::resource('produk', ProdukController::class);

// --- JAWABAN TANTANGAN TUGAS EKSPERIMEN 5b (Langkah 4) ---
// Mendaftarkan rute Resource untuk Kategori
Route::resource('kategori', KategoriController::class);

// --- JAWABAN QUIZ SOAL 1 ---
// Mendaftarkan rute Resource untuk Koleksi Perpustakaan
Route::resource('koleksi', BukuController::class);