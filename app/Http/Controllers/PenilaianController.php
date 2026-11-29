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
    public function index()
    {
        $responden = Responden::orderBy('id_responden')->get();

        return view('admin.penilaian.index', compact('responden'));
    }

    public function show($id_responden)
    {
        $responden = Responden::findOrFail($id_responden);
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        $penilaian = Penilaian::where('id_responden', $responden->id_responden)->get();
        $nilaiMap = [];
        foreach ($penilaian as $p) {
            $nilaiMap[$p->id_alternatif][$p->id_kriteria] = $p->nilai;
        }

        return view('admin.penilaian.edit', compact('responden', 'alternatif', 'kriteria', 'nilaiMap'));
    }

    public function update(Request $request, $id_responden)
    {
        $responden = Responden::findOrFail($id_responden);
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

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

            if ($responden->tgl_isi === null) {
                $responden->update(['tgl_isi' => now()]);
            }
        });

        return redirect('/admin/penilaian/' . $responden->id_responden)->with('success', 'Data penilaian berhasil diubah.');
    }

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
