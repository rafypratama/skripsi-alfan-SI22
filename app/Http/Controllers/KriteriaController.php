<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    // Menampilkan daftar semua kriteria beserta total bobotnya
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        // Hitung jumlah seluruh bobot untuk memastikan totalnya 100%
        $totalBobot = $kriteria->sum('bobot');

        return view('admin.kriteria.index', compact('kriteria', 'totalBobot'));
    }

    // Menampilkan form untuk menambah kriteria baru
    public function create()
    {
        return view('admin.kriteria.create');
    }

    // Menyimpan data kriteria baru ke database
    public function store(Request $request)
    {
        // Validasi kode, nama, atribut (benefit/cost), dan bobot (0-100)
        $request->validate([
            'kode_kriteria' => 'required|string|max:5|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required|string|max:100',
            'atribut' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:100',
        ], [
            'kode_kriteria.required' => 'Kode kriteria wajib diisi.',
            'kode_kriteria.max' => 'Kode kriteria maksimal 5 karakter.',
            'kode_kriteria.unique' => 'Kode kriteria sudah digunakan.',
            'nama_kriteria.required' => 'Nama kriteria wajib diisi.',
            'atribut.required' => 'Atribut wajib dipilih.',
            'atribut.in' => 'Atribut harus benefit atau cost.',
            'bobot.required' => 'Bobot wajib diisi.',
            'bobot.numeric' => 'Bobot harus berupa angka.',
            'bobot.min' => 'Bobot minimal 0.',
            'bobot.max' => 'Bobot maksimal 100.',
        ]);

        // Simpan ke tabel kriteria
        Kriteria::create([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut,
            'bobot' => $request->bobot,
        ]);

        return redirect('/admin/kriteria')->with('success', 'Data kriteria berhasil disimpan.');
    }

    // Menampilkan form untuk mengubah data dan bobot kriteria
    public function edit(Kriteria $kriteria)
    {
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    // Memperbarui data dan bobot kriteria di database
    public function update(Request $request, Kriteria $kriteria)
    {
        // Validasi kode unik (kecuali milik kriteria yang sedang diubah)
        $request->validate([
            'kode_kriteria' => 'required|string|max:5|unique:kriteria,kode_kriteria,' . $kriteria->id_kriteria . ',id_kriteria',
            'nama_kriteria' => 'required|string|max:100',
            'atribut' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:100',
        ], [
            'kode_kriteria.required' => 'Kode kriteria wajib diisi.',
            'kode_kriteria.max' => 'Kode kriteria maksimal 5 karakter.',
            'kode_kriteria.unique' => 'Kode kriteria sudah digunakan.',
            'nama_kriteria.required' => 'Nama kriteria wajib diisi.',
            'atribut.required' => 'Atribut wajib dipilih.',
            'atribut.in' => 'Atribut harus benefit atau cost.',
            'bobot.required' => 'Bobot wajib diisi.',
            'bobot.numeric' => 'Bobot harus berupa angka.',
            'bobot.min' => 'Bobot minimal 0.',
            'bobot.max' => 'Bobot maksimal 100.',
        ]);

        // Update data kriteria
        $kriteria->update([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut,
            'bobot' => $request->bobot,
        ]);

        return redirect('/admin/kriteria')->with('success', 'Data kriteria berhasil diubah.');
    }

    // Menghapus kriteria jika belum pernah digunakan dalam penilaian
    public function destroy(Kriteria $kriteria)
    {
        // Tolak penghapusan jika kriteria sudah dipakai di tabel penilaian
        if ($kriteria->penilaian()->exists()) {
            return redirect('/admin/kriteria')->with('error', 'Kriteria tidak dapat dihapus karena sudah digunakan pada data penilaian.');
        }

        $kriteria->delete();

        return redirect('/admin/kriteria')->with('success', 'Data kriteria berhasil dihapus.');
    }
}
