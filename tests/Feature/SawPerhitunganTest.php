<?php

namespace Tests\Feature;

use Tests\TestCase;

class SawPerhitunganTest extends TestCase
{
    public function test_contoh_uji_perhitungan_saw_bagian_9(): void
    {
        // Bobot sesuai bagian 9: C1=30, C2=25, C3=20, C4=10, C5=15
        $bobot = [
            'C1' => 30,
            'C2' => 25,
            'C3' => 20,
            'C4' => 10,
            'C5' => 15,
        ];

        $atribut = [
            'C1' => 'benefit',
            'C2' => 'benefit',
            'C3' => 'benefit',
            'C4' => 'cost',
            'C5' => 'benefit',
        ];

        // Matriks X sesuai contoh uji bagian 9 (tanpa membaca dari tabel responden)
        $matriksX = [
            'A1 DANA' => ['C1' => 4, 'C2' => 4, 'C3' => 4, 'C4' => 2, 'C5' => 4],
            'A2 OVO' => ['C1' => 3, 'C2' => 3, 'C3' => 4, 'C4' => 2, 'C5' => 3],
            'A3 GoPay' => ['C1' => 5, 'C2' => 4, 'C3' => 3, 'C4' => 3, 'C5' => 5],
            'A4 ShopeePay' => ['C1' => 4, 'C2' => 5, 'C3' => 5, 'C4' => 4, 'C5' => 3],
        ];

        // Normalisasi R
        $matriksR = [];
        foreach (array_keys($bobot) as $k) {
            $kolom = array_column($matriksX, $k);
            $max = max($kolom);
            $min = min($kolom);

            foreach ($matriksX as $alt => $nilai) {
                $xij = $nilai[$k];
                $matriksR[$alt][$k] = $atribut[$k] === 'benefit' ? $xij / $max : $min / $xij;
            }
        }

        // Hitung preferensi Vi
        $hasil = [];
        foreach ($matriksR as $alt => $baris) {
            $v = 0;
            foreach ($bobot as $k => $w) {
                $v += ($w / 100) * $baris[$k];
            }
            $hasil[$alt] = round($v, 4);
        }

        arsort($hasil);
        $peringkat = array_keys($hasil);

        $this->assertEquals(['A3 GoPay', 'A4 ShopeePay', 'A1 DANA', 'A2 OVO'], $peringkat);
        $this->assertEquals(0.8367, $hasil['A3 GoPay']);
        $this->assertEquals(0.8300, $hasil['A4 ShopeePay']);
        $this->assertEquals(0.8200, $hasil['A1 DANA']);
        $this->assertEquals(0.6800, $hasil['A2 OVO']);
    }
}
