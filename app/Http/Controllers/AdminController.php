<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Responden;

class AdminController extends Controller
{
    // Menampilkan halaman beranda admin beserta ringkasan jumlah data
    public function index()
    {
        // Hitung jumlah alternatif e-wallet
        $jumlahAlternatif = Alternatif::count();
        // Hitung jumlah kriteria penilaian
        $jumlahKriteria = Kriteria::count();
        // Hitung jumlah mahasiswa yang terdaftar sebagai responden
        $jumlahResponden = Responden::count();
        // Hitung total bobot semua kriteria (harus 100%)
        $totalBobot = Kriteria::sum('bobot');

        return view('admin.index', compact('jumlahAlternatif', 'jumlahKriteria', 'jumlahResponden', 'totalBobot'));
    }
}
