<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// --- BONUS POINT ---
// Tambahkan use Illuminate\View\View untuk menggunakan Type-Hinting
use Illuminate\View\View; 

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // --- BONUS POINT ---
    // Tambahkan : View di akhir nama method
    public function index(): View
    {
        // --- JAWABAN SOAL 2 ---
        // 1. Menyiapkan array minimal 3 judul buku
        $data_buku = [
            "Belajar Laravel 12 untuk Pemula",
            "Mastering Database Relasional",
            "Pemrograman Web Lanjut"
        ];

        // 2. Mengirim data ke view perpus_index
        return view('perpus_index', [
            'data_buku' => $data_buku
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // --- JAWABAN SOAL 3 ---
        // Mengembalikan teks sederhana dengan ID dinamis
        return "Anda sedang melihat detail buku dengan Kode: " . $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}