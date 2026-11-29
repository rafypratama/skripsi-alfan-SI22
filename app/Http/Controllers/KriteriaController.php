<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $totalBobot = $kriteria->sum('bobot');

        return view('admin.kriteria.index', compact('kriteria', 'totalBobot'));
    }

    public function create()
    {
        return view('admin.kriteria.create');
    }

    public function store(Request $request)
    {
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

        Kriteria::create([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut,
            'bobot' => $request->bobot,
        ]);

        return redirect('/admin/kriteria')->with('success', 'Data kriteria berhasil disimpan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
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

        $kriteria->update([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut,
            'bobot' => $request->bobot,
        ]);

        return redirect('/admin/kriteria')->with('success', 'Data kriteria berhasil diubah.');
    }

    public function destroy(Kriteria $kriteria)
    {
        if ($kriteria->penilaian()->exists()) {
            return redirect('/admin/kriteria')->with('error', 'Kriteria tidak dapat dihapus karena sudah digunakan pada data penilaian.');
        }

        $kriteria->delete();

        return redirect('/admin/kriteria')->with('success', 'Data kriteria berhasil dihapus.');
    }
}
