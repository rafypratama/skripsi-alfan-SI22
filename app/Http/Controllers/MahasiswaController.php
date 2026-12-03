<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaRequest;
use App\Models\User;

/**
 * Mengelola daftar dan pendaftaran akun mahasiswa dari panel admin.
 */
class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar akun mahasiswa beserta data responden terkait.
     */
    public function index()
    {
        $mahasiswa = User::with('responden')
            ->where('role', 'mahasiswa')
            ->orderByDesc('id_user')
            ->get();

        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Menampilkan form pendaftaran akun mahasiswa baru oleh admin.
     */
    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    /**
     * Menyimpan akun mahasiswa baru beserta data respondennya.
     */
    public function store(StoreMahasiswaRequest $request)
    {
        User::buatAkunMahasiswa($request->validated());

        return redirect('/admin/mahasiswa')->with('success', 'Akun mahasiswa berhasil didaftarkan.');
    }
}
