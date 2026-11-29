<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin diambil dari .env
        $adminUsername = env('ADMIN_USERNAME');
        $adminPassword = env('ADMIN_PASSWORD');

        if ($adminUsername && $adminPassword) {
            User::updateOrCreate(
                ['username' => $adminUsername],
                [
                    'nama' => 'Administrator',
                    'password' => Hash::make($adminPassword),
                    'role' => 'admin',
                ]
            );
        }

        // Data awal 4 alternatif e-wallet
        $alternatif = [
            ['kode_alternatif' => 'A1', 'nama_alternatif' => 'DANA'],
            ['kode_alternatif' => 'A2', 'nama_alternatif' => 'OVO'],
            ['kode_alternatif' => 'A3', 'nama_alternatif' => 'GoPay'],
            ['kode_alternatif' => 'A4', 'nama_alternatif' => 'ShopeePay'],
        ];

        foreach ($alternatif as $item) {
            Alternatif::updateOrCreate(
                ['kode_alternatif' => $item['kode_alternatif']],
                ['nama_alternatif' => $item['nama_alternatif']]
            );
        }

        // Data awal 5 kriteria (bobot placeholder, total 100)
        $kriteria = [
            ['kode_kriteria' => 'C1', 'nama_kriteria' => 'Kemudahan Penggunaan', 'atribut' => 'benefit', 'bobot' => 30],
            ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Manfaat/Fitur', 'atribut' => 'benefit', 'bobot' => 25],
            ['kode_kriteria' => 'C3', 'nama_kriteria' => 'Keamanan & Privasi', 'atribut' => 'benefit', 'bobot' => 20],
            ['kode_kriteria' => 'C4', 'nama_kriteria' => 'Biaya Admin', 'atribut' => 'cost', 'bobot' => 10],
            ['kode_kriteria' => 'C5', 'nama_kriteria' => 'Promo & Cashback', 'atribut' => 'benefit', 'bobot' => 15],
        ];

        foreach ($kriteria as $item) {
            Kriteria::updateOrCreate(
                ['kode_kriteria' => $item['kode_kriteria']],
                [
                    'nama_kriteria' => $item['nama_kriteria'],
                    'atribut' => $item['atribut'],
                    'bobot' => $item['bobot'],
                ]
            );
        }
    }
}
