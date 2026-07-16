<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Mahasiswa;
use App\Models\Nilai;

/**
 * Controller yang menangani halaman dashboard aplikasi.
 *
 * Controller ini berfungsi untuk menyiapkan data-data yang akan
 * ditampilkan pada halaman dashboard, seperti jumlah program studi,
 * jumlah mahasiswa, jumlah nilai, mahasiswa aktif, daftar mahasiswa
 * terbaru, dan statistik mahasiswa per program studi.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     *
     * Method ini dipanggil ketika route mengarah ke halaman dashboard.
     * Di dalamnya dilakukan pengambilan data dari model dan pengiriman
     * data tersebut ke view dashboard agar bisa ditampilkan ke pengguna.
     */
    public function index()
    {
        // Menghitung total jumlah program studi yang tersedia
        $totalProdi = Prodi::count();

        // Menghitung total jumlah mahasiswa yang terdaftar
        $totalMahasiswa = Mahasiswa::count();

        // Menghitung total jumlah data nilai
        $totalNilai = Nilai::count();

        // Menghitung jumlah mahasiswa dengan status aktif
        $mahasiswaAktif = Mahasiswa::where('status', 'aktif')->count();

        // Mengambil 5 mahasiswa terbaru beserta data prodi mereka
        $mahasiswaTerbaru = Mahasiswa::with('prodi')
            ->latest()
            ->take(5)
            ->get();

        // Mengambil statistik jumlah mahasiswa per program studi
        $statistikProdi = Prodi::withCount('mahasiswas')
            ->orderByDesc('mahasiswas_count')
            ->get();

        // Mengirim semua data ke view dashboard
        return view('dashboard', compact(
            'totalProdi',
            'totalMahasiswa',
            'totalNilai',
            'mahasiswaAktif',
            'mahasiswaTerbaru',
            'statistikProdi'
        ));
    }
}