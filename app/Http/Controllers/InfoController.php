<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InfoController extends Controller
{
    // Method dari materi sebelumnya
    public function halo()
    {
        return "Halo! Ini adalah respon dari InfoController.";
    }

    public function kampus()
    {
        return "Saya kuliah di STMIK IKMI Cirebon";
    }

    public function dosen(): View
    {
        $namaDosen = "Rudi Kurniawan, S.Kom., M.T.";
        $matkul = "Pemrograman Web Lanjut";
        // Teman sebangku sudah ditambahkan di tugas 5b
        $mahasiswa = ["Andi", "Budi", "Siti", "Dedi", "Zaki", "Rina"]; 
        $tahun = "2025/2026"; 

        return view('info_dosen', [
            'nama' => $namaDosen,
            'mata_kuliah' => $matkul,
            'list_mhs' => $mahasiswa,
            'tahun_akademik' => $tahun 
        ]);
    }

    // --- JAWABAN TUGAS EKSPERIMEN 5c ---
    /**
     * Menampilkan detail mahasiswa berdasarkan nama dan nim
     */
    public function detailMahasiswa($nama, $nim): View
    {
        // Menangkap 2 parameter dari URL dan mengirimnya ke View
        return view('detail_mahasiswa', [
            'nama_mhs' => $nama,
            'nim_mhs' => $nim // Menambahkan NIM agar bisa ditampilkan di Blade
        ]);
    }
}