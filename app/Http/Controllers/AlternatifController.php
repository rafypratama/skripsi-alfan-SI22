<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();

        return view('admin.alternatif.index', compact('alternatif'));
    }

    public function create()
    {
        return view('admin.alternatif.create');
    }

    public function store(Request $request)
    {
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

        Alternatif::create([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_alternatif' => $request->nama_alternatif,
        ]);

        return redirect('/admin/alternatif')->with('success', 'Data alternatif berhasil disimpan.');
    }

    public function edit(Alternatif $alternatif)
    {
        return view('admin.alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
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

        $alternatif->update([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_alternatif' => $request->nama_alternatif,
        ]);

        return redirect('/admin/alternatif')->with('success', 'Data alternatif berhasil diubah.');
    }

    public function destroy(Alternatif $alternatif)
    {
        if ($alternatif->penilaian()->exists()) {
            return redirect('/admin/alternatif')->with('error', 'Alternatif tidak dapat dihapus karena sudah digunakan pada data penilaian.');
        }

        $alternatif->delete();

        return redirect('/admin/alternatif')->with('success', 'Data alternatif berhasil dihapus.');
    }
}
