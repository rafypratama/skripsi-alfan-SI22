<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    // Menampilkan daftar semua alternatif e-wallet diurutkan berdasarkan kode
    public function index()
    {
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();

        return view('admin.alternatif.index', compact('alternatif'));
    }

    // Menampilkan form untuk menambah alternatif baru
    public function create()
    {
        return view('admin.alternatif.create');
    }

    // Menyimpan data alternatif baru ke database
    public function store(Request $request)
    {
        // Validasi kode harus unik dan nama wajib diisi
        $request->validate([
            'kode_alternatif' => 'required|string|max:5|unique:alternatif,kode_alternatif',
            'nama_alternatif' => 'required|string|max:50',
        ], [
            'kode_alternatif.required' => 'Kode alternatif wajib diisi.',
            'kode_alternatif.max' => 'Kode alternatif maksimal 5 karakter.',
            'kode_alternatif.unique' => 'Kode alternatif sudah digunakan.',
            'nama_alternatif.required' => 'Nama alternatif wajib diisi.',
            'nama_alternatif.max' => 'Nama alternatif maksimal 50 karakter.',
        ]);

        // Simpan ke tabel alternatif
        Alternatif::create([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_alternatif' => $request->nama_alternatif,
        ]);

        return redirect('/admin/alternatif')->with('success', 'Data alternatif berhasil disimpan.');
    }

    // Menampilkan form untuk mengubah data alternatif yang dipilih
    public function edit(Alternatif $alternatif)
    {
        return view('admin.alternatif.edit', compact('alternatif'));
    }

    // Memperbarui data alternatif di database
    public function update(Request $request, Alternatif $alternatif)
    {
        // Validasi kode unik (kecuali milik alternatif yang sedang diubah)
        $request->validate([
            'kode_alternatif' => 'required|string|max:5|unique:alternatif,kode_alternatif,' . $alternatif->id_alternatif . ',id_alternatif',
            'nama_alternatif' => 'required|string|max:50',
        ], [
            'kode_alternatif.required' => 'Kode alternatif wajib diisi.',
            'kode_alternatif.max' => 'Kode alternatif maksimal 5 karakter.',
            'kode_alternatif.unique' => 'Kode alternatif sudah digunakan.',
            'nama_alternatif.required' => 'Nama alternatif wajib diisi.',
            'nama_alternatif.max' => 'Nama alternatif maksimal 50 karakter.',
        ]);

        // Update kolom kode dan nama alternatif
        $alternatif->update([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_alternatif' => $request->nama_alternatif,
        ]);

        return redirect('/admin/alternatif')->with('success', 'Data alternatif berhasil diubah.');
    }

    // Menghapus alternatif jika belum pernah digunakan dalam penilaian
    public function destroy(Alternatif $alternatif)
    {
        // Tolak penghapusan jika alternatif sudah memiliki data di tabel penilaian
        if ($alternatif->penilaian()->exists()) {
            return redirect('/admin/alternatif')->with('error', 'Alternatif tidak dapat dihapus karena sudah digunakan pada data penilaian.');
        }

        $alternatif->delete();

        return redirect('/admin/alternatif')->with('success', 'Data alternatif berhasil dihapus.');
    }
}
