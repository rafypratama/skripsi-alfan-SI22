<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Responden;

class AdminController extends Controller
{
    public function index()
    {
        $jumlahAlternatif = Alternatif::count();
        $jumlahKriteria = Kriteria::count();
        $jumlahResponden = Responden::count();
        $totalBobot = Kriteria::sum('bobot');

        return view('admin.index', compact('jumlahAlternatif', 'jumlahKriteria', 'jumlahResponden', 'totalBobot'));
    }
}
