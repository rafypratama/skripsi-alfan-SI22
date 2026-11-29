<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KuesionerController extends Controller
{
    // Menampilkan halaman kuesioner untuk mahasiswa yang sedang login
    public function index()
    {
        // Ambil data responden milik user yang login
        $responden = Auth::user()->responden;
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        return view('kuesioner.index', compact('responden', 'alternatif', 'kriteria'));
    }

    // Menyimpan jawaban kuesioner mahasiswa (hanya boleh mengisi satu kali)
    public function store(Request $request)
    {
        $responden = Auth::user()->responden;

        // Cek apakah mahasiswa sudah pernah mengisi kuesioner (tgl_isi tidak null)
        if (!$responden || $responden->tgl_isi !== null) {
            return redirect('/kuesioner')->with('error', 'Anda sudah mengisi kuesioner.');
        }

        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        // Siapkan aturan validasi untuk setiap kombinasi alternatif x kriteria (nilai 1-5)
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

        // Simpan seluruh nilai ke tabel penilaian dan catat waktu pengisian (tgl_isi)
        DB::transaction(function () use ($request, $responden, $alternatif, $kriteria) {
            foreach ($alternatif as $a) {
                foreach ($kriteria as $k) {
                    $nilai = $request->input("nilai.{$a->id_alternatif}.{$k->id_kriteria}");
                    Penilaian::create([
                        'id_responden' => $responden->id_responden,
                        'id_alternatif' => $a->id_alternatif,
                        'id_kriteria' => $k->id_kriteria,
                        'nilai' => $nilai,
                    ]);
                }
            }

            // Tandai bahwa responden ini sudah mengisi kuesioner
            $responden->update([
                'tgl_isi' => now(),
            ]);
        });

        return redirect('/kuesioner')->with('success', 'Terima kasih, kuesioner berhasil dikirim.');
    }
}
