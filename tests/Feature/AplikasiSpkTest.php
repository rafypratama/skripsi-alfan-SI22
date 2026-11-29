<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\HasilSaw;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Responden;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AplikasiSpkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_mahasiswa_isi_kuesioner_satu_kali_dan_isian_kosong_ditolak(): void
    {
        $this->post('/daftar', [
            'nama' => 'Siti Aminah',
            'npm' => '2102010002',
            'program_studi' => 'Sistem Informasi',
            'fakultas' => 'Teknik',
            'username' => 'siti_test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/login');

        $this->post('/login', [
            'username' => 'siti_test',
            'password' => 'rahasia123',
        ])->assertRedirect('/kuesioner');

        // Isian kosong harus ditolak
        $this->post('/kuesioner', [])->assertSessionHasErrors();

        // Isi semua 20 kombinasi alternatif x kriteria
        $alternatif = Alternatif::orderBy('kode_alternatif')->get();
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $nilai = [];
        foreach ($alternatif as $a) {
            foreach ($kriteria as $k) {
                $nilai[$a->id_alternatif][$k->id_kriteria] = 4;
            }
        }

        $this->post('/kuesioner', ['nilai' => $nilai])
            ->assertRedirect('/kuesioner')
            ->assertSessionHas('success');

        $user = User::where('username', 'siti_test')->first();
        $this->assertNotNull($user->responden->tgl_isi);
        $this->assertEquals(20, Penilaian::where('id_responden', $user->responden->id_responden)->count());

        // Coba isi lagi harus ditolak
        $this->post('/kuesioner', ['nilai' => $nilai])
            ->assertRedirect('/kuesioner')
            ->assertSessionHas('error');
    }

    public function test_hapus_alternatif_dan_kriteria_yang_sudah_dinilai_ditolak(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Buat responden dan penilaian untuk A1 dan C1
        $user = User::create([
            'nama' => 'Tester',
            'username' => 'tester_relasi',
            'password' => bcrypt('123456'),
            'role' => 'mahasiswa',
        ]);
        $responden = Responden::create([
            'id_user' => $user->id_user,
            'nama_responden' => 'Tester',
            'npm' => '2102010099',
            'program_studi' => 'TI',
            'fakultas' => 'FT',
            'tgl_isi' => now(),
        ]);

        $alt = Alternatif::first();
        $krit = Kriteria::first();

        Penilaian::create([
            'id_responden' => $responden->id_responden,
            'id_alternatif' => $alt->id_alternatif,
            'id_kriteria' => $krit->id_kriteria,
            'nilai' => 5,
        ]);

        $this->delete('/admin/alternatif/' . $alt->id_alternatif)
            ->assertRedirect('/admin/alternatif')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('alternatif', ['id_alternatif' => $alt->id_alternatif]);

        $this->delete('/admin/kriteria/' . $krit->id_kriteria)
            ->assertRedirect('/admin/kriteria')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kriteria', ['id_kriteria' => $krit->id_kriteria]);
    }

    public function test_hitung_saw_gagal_jika_belum_ada_responden_atau_bobot_bukan_100(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Pastikan belum ada responden yang mengisi
        Responden::query()->update(['tgl_isi' => null]);
        $this->post('/admin/hitung')
            ->assertRedirect('/hasil')
            ->assertSessionHas('error');

        // Buat 1 responden yang sudah mengisi
        $user = User::create([
            'nama' => 'Responden 1',
            'username' => 'resp_bobot',
            'password' => bcrypt('123456'),
            'role' => 'mahasiswa',
        ]);
        $responden = Responden::create([
            'id_user' => $user->id_user,
            'nama_responden' => 'Responden 1',
            'npm' => '2102010088',
            'program_studi' => 'TI',
            'fakultas' => 'FT',
            'tgl_isi' => now(),
        ]);

        $alternatif = Alternatif::all();
        $kriteria = Kriteria::all();
        foreach ($alternatif as $a) {
            foreach ($kriteria as $k) {
                Penilaian::create([
                    'id_responden' => $responden->id_responden,
                    'id_alternatif' => $a->id_alternatif,
                    'id_kriteria' => $k->id_kriteria,
                    'nilai' => 4,
                ]);
            }
        }

        // Ubah bobot C1 sehingga total bukan 100
        $c1 = Kriteria::where('kode_kriteria', 'C1')->first();
        $c1->update(['bobot' => 50]);

        $this->post('/admin/hitung')
            ->assertRedirect('/hasil')
            ->assertSessionHas('error');
    }

    public function test_hitung_saw_end_to_end_sesuai_contoh_uji_dan_tidak_dobel(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $user = User::create([
            'nama' => 'Responden Uji',
            'username' => 'resp_uji',
            'password' => bcrypt('123456'),
            'role' => 'mahasiswa',
        ]);
        $responden = Responden::create([
            'id_user' => $user->id_user,
            'nama_responden' => 'Responden Uji',
            'npm' => '2102010077',
            'program_studi' => 'TI',
            'fakultas' => 'FT',
            'tgl_isi' => now(),
        ]);

        $matriksUji = [
            'A1' => ['C1' => 4, 'C2' => 4, 'C3' => 4, 'C4' => 2, 'C5' => 4],
            'A2' => ['C1' => 3, 'C2' => 3, 'C3' => 4, 'C4' => 2, 'C5' => 3],
            'A3' => ['C1' => 5, 'C2' => 4, 'C3' => 3, 'C4' => 3, 'C5' => 5],
            'A4' => ['C1' => 4, 'C2' => 5, 'C3' => 5, 'C4' => 4, 'C5' => 3],
        ];

        $alternatifMap = Alternatif::all()->keyBy('kode_alternatif');
        $kriteriaMap = Kriteria::all()->keyBy('kode_kriteria');

        foreach ($matriksUji as $kodeAlt => $kolom) {
            foreach ($kolom as $kodeKrit => $nilai) {
                Penilaian::create([
                    'id_responden' => $responden->id_responden,
                    'id_alternatif' => $alternatifMap[$kodeAlt]->id_alternatif,
                    'id_kriteria' => $kriteriaMap[$kodeKrit]->id_kriteria,
                    'nilai' => $nilai,
                ]);
            }
        }

        // Hitung pertama
        $this->post('/admin/hitung')
            ->assertRedirect('/hasil')
            ->assertSessionHas('success');

        // Hitung kedua kali berturut-turut (hasil lama harus tertimpa, tidak dobel)
        $this->post('/admin/hitung')
            ->assertRedirect('/hasil')
            ->assertSessionHas('success');

        $hasil = HasilSaw::with('alternatif')->orderBy('peringkat')->get();
        $this->assertCount(4, $hasil);

        $this->assertEquals('A3', $hasil[0]->alternatif->kode_alternatif);
        $this->assertEquals(0.8367, (float) $hasil[0]->nilai_preferensi);
        $this->assertEquals(1, $hasil[0]->peringkat);

        $this->assertEquals('A4', $hasil[1]->alternatif->kode_alternatif);
        $this->assertEquals(0.8300, (float) $hasil[1]->nilai_preferensi);
        $this->assertEquals(2, $hasil[1]->peringkat);

        $this->assertEquals('A1', $hasil[2]->alternatif->kode_alternatif);
        $this->assertEquals(0.8200, (float) $hasil[2]->nilai_preferensi);
        $this->assertEquals(3, $hasil[2]->peringkat);

        $this->assertEquals('A2', $hasil[3]->alternatif->kode_alternatif);
        $this->assertEquals(0.6800, (float) $hasil[3]->nilai_preferensi);
        $this->assertEquals(4, $hasil[3]->peringkat);

        // Cek halaman /hasil menampilkan kesimpulan dan tombol cetak
        $this->get('/hasil')
            ->assertStatus(200)
            ->assertSee('A3 GoPay')
            ->assertSee('window.print()');
    }
}
