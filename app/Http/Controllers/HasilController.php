<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilSaw;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Responden;
use Illuminate\Support\Facades\DB;

class HasilController extends Controller
{
    // Menampilkan halaman hasil perankingan SAW (matriks X, matriks R, nilai V, dan kesimpulan)
    public function index()
    {
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $hasil = HasilSaw::with('alternatif')->orderBy('peringkat')->get();

        $matriksX = [];
        $matriksR = [];

        // Jika sudah ada hasil SAW dan data penilaian, hitung matriks X dan R untuk ditampilkan di halaman
        if ($hasil->isNotEmpty() && Penilaian::exists()) {
            // Langkah 1: Susun matriks keputusan X (rata-rata nilai responden per alternatif dan kriteria)
            foreach ($alternatif as $a) {
                foreach ($kriteria as $k) {
                    $rata = Penilaian::where('id_alternatif', $a->id_alternatif)
                        ->where('id_kriteria', $k->id_kriteria)
                        ->avg('nilai');
                    $matriksX[$a->id_alternatif][$k->id_kriteria] = round((float) $rata, 4);
                }
            }

            // Langkah 2: Susun matriks normalisasi R berdasarkan atribut benefit atau cost
            foreach ($kriteria as $k) {
                $kolom = [];
                foreach ($alternatif as $a) {
                    $kolom[] = $matriksX[$a->id_alternatif][$k->id_kriteria] ?? 0;
                }

                $max = !empty($kolom) ? max($kolom) : 0;
                $min = !empty($kolom) ? min($kolom) : 0;

                foreach ($alternatif as $a) {
                    $xij = $matriksX[$a->id_alternatif][$k->id_kriteria] ?? 0;
                    if ($k->atribut === 'benefit') {
                        // Rumus benefit: rij = xij / max(xj)
                        $rij = $max > 0 ? $xij / $max : 0;
                    } else {
                        // Rumus cost: rij = min(xj) / xij
                        $rij = $xij > 0 ? $min / $xij : 0;
                    }
                    $matriksR[$a->id_alternatif][$k->id_kriteria] = round($rij, 4);
                }
            }
        }

        return view('hasil.index', compact('alternatif', 'kriteria', 'hasil', 'matriksX', 'matriksR'));
    }

    // Menjalankan proses perhitungan metode SAW dan menyimpan hasilnya ke tabel hasil_saw
    public function hitung()
    {
        // 1. Cek apakah sudah ada minimal 1 responden yang mengisi kuesioner
        $jumlahIsi = Responden::whereNotNull('tgl_isi')->count();
        if ($jumlahIsi < 1) {
            return redirect('/hasil')->with('error', 'Perhitungan dibatalkan. Belum ada responden yang mengisi kuesioner.');
        }

        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();

        // 2. Cek apakah total bobot seluruh kriteria sama dengan 100
        $totalBobot = round((float) $kriteria->sum('bobot'), 2);
        if ($totalBobot != 100.00) {
            return redirect('/hasil')->with('error', 'Perhitungan dibatalkan. Total bobot kriteria harus 100%.');
        }

        // 3. Hitung matriks keputusan X (rata-rata nilai seluruh responden)
        $matriksX = [];
        foreach ($alternatif as $a) {
            foreach ($kriteria as $k) {
                $rata = Penilaian::where('id_alternatif', $a->id_alternatif)
                    ->where('id_kriteria', $k->id_kriteria)
                    ->avg('nilai');
                $matriksX[$a->id_alternatif][$k->id_kriteria] = (float) $rata;
            }
        }

        // 4. Normalisasi matriks R
        $matriksR = [];
        foreach ($kriteria as $k) {
            $kolom = [];
            foreach ($alternatif as $a) {
                $kolom[] = $matriksX[$a->id_alternatif][$k->id_kriteria];
            }

            $max = max($kolom);
            $min = min($kolom);

            foreach ($alternatif as $a) {
                $xij = $matriksX[$a->id_alternatif][$k->id_kriteria];
                if ($k->atribut === 'benefit') {
                    // Kriteria benefit: semakin besar nilai semakin baik
                    $rij = $max > 0 ? $xij / $max : 0;
                } else {
                    // Kriteria cost: semakin kecil nilai semakin baik
                    $rij = $xij > 0 ? $min / $xij : 0;
                }
                $matriksR[$a->id_alternatif][$k->id_kriteria] = $rij;
            }
        }

        // 5. Hitung nilai preferensi Vi = jumlah dari (wj x rij), dengan wj = bobot / 100
        $skor = [];
        foreach ($alternatif as $a) {
            $vi = 0;
            foreach ($kriteria as $k) {
                $wj = $k->bobot / 100;
                $rij = $matriksR[$a->id_alternatif][$k->id_kriteria];
                $vi += $wj * $rij;
            }
            $skor[] = [
                'id_alternatif' => $a->id_alternatif,
                'nilai_preferensi' => round($vi, 4), // Bulatkan 4 angka di belakang koma
            ];
        }

        // 6. Urutkan dari nilai preferensi terbesar ke terkecil untuk menentukan peringkat
        usort($skor, function ($a, $b) {
            return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
        });

        // 7. Hapus hasil perhitungan lama agar tidak dobel, lalu simpan hasil baru
        DB::transaction(function () use ($skor) {
            HasilSaw::query()->delete();
            $waktu = now();

            foreach ($skor as $index => $item) {
                HasilSaw::create([
                    'id_alternatif' => $item['id_alternatif'],
                    'nilai_preferensi' => $item['nilai_preferensi'],
                    'peringkat' => $index + 1,
                    'tgl_hitung' => $waktu,
                ]);
            }
        });

        return redirect('/hasil')->with('success', 'Perhitungan SAW berhasil dijalankan.');
    }
}
