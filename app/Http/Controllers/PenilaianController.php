<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Responden;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    // Menampilkan daftar seluruh responden dan status pengisian kuesionernya
    public function index()
    {
        $responden = Responden::orderBy('id_responden')->get();

        return view('admin.penilaian.index', compact('responden'));
    }

    // Menampilkan detail nilai kuesioner milik satu responden untuk dilihat/diubah admin
    public function show($id_responden)
    {
        $responden = Responden::findOrFail($id_responden);
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        // Susun nilai penilaian ke dalam array 2 dimensi [id_alternatif][id_kriteria] agar mudah ditampilkan
        $penilaian = Penilaian::where('id_responden', $responden->id_responden)->get();
        $nilaiMap = [];
        foreach ($penilaian as $p) {
            $nilaiMap[$p->id_alternatif][$p->id_kriteria] = $p->nilai;
        }

        return view('admin.penilaian.edit', compact('responden', 'alternatif', 'kriteria', 'nilaiMap'));
    }

    // Menyimpan perubahan nilai penilaian responden yang diubah oleh admin
    public function update(Request $request, $id_responden)
    {
        $responden = Responden::findOrFail($id_responden);
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        // Validasi semua input nilai harus angka 1 sampai 5
        $rules = [];
        $messages = [];

        foreach ($alternatif as $a) {
            foreach ($kriteria as $k) {
                $field = "nilai.{$a->id_alternatif}.{$k->id_kriteria}";
                $rules[$field] = 'required|integer|min:1|max:5';
                $messages["{$field}.required"] = "Nilai untuk {$a->nama_alternatif} - {$k->nama_kriteria} wajib diisi.";
                $messages["{$field}.integer"] = "Nilai harus berupa angka 1 sampai 5.";
                $messages["{$field}.min"] = "Nilai minimal 1.";
                $messages["{$field}.max"] = "Nilai maksimal 5.";
            }
        }

        $request->validate($rules, $messages);

        // Simpan atau perbarui nilai di tabel penilaian menggunakan updateOrCreate
        DB::transaction(function () use ($request, $responden, $alternatif, $kriteria) {
            foreach ($alternatif as $a) {
                foreach ($kriteria as $k) {
                    $nilai = $request->input("nilai.{$a->id_alternatif}.{$k->id_kriteria}");
                    Penilaian::updateOrCreate(
                        [
                            'id_responden' => $responden->id_responden,
                            'id_alternatif' => $a->id_alternatif,
                            'id_kriteria' => $k->id_kriteria,
                        ],
                        [
                            'nilai' => $nilai,
                        ]
                    );
                }
            }

            // Jika sebelumnya responden belum mengisi, catat tanggal pengisiannya sekarang
            if ($responden->tgl_isi === null) {
                $responden->update(['tgl_isi' => now()]);
            }
        });

        return redirect('/admin/penilaian/' . $responden->id_responden)->with('success', 'Data penilaian berhasil diubah.');
    }

    // Menghapus semua data penilaian milik satu responden dan mereset tgl_isi
    public function destroy($id_responden)
    {
        $responden = Responden::findOrFail($id_responden);

        DB::transaction(function () use ($responden) {
            Penilaian::where('id_responden', $responden->id_responden)->delete();
            $responden->update(['tgl_isi' => null]);
        });

        return redirect('/admin/penilaian')->with('success', 'Data penilaian berhasil dihapus.');
    }
}
