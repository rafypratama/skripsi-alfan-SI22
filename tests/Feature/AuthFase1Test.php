<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthFase1Test extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_bisa_login_dan_diarahkan_ke_halaman_admin(): void
    {
        $response = $this->post('/login', [
            'username' => env('ADMIN_USERNAME'),
            'password' => env('ADMIN_PASSWORD'),
        ]);

        $response->assertRedirect('/admin');
        $this->get('/admin')->assertStatus(200)->assertSee('Beranda Admin');
        $this->get('/kuesioner')->assertStatus(403);
    }

    public function test_login_salah_ditolak(): void
    {
        $response = $this->post('/login', [
            'username' => env('ADMIN_USERNAME'),
            'password' => 'salah123',
        ]);

        $response->assertSessionHas('error', 'Username atau password salah.');
    }

    public function test_mahasiswa_bisa_daftar_dan_login(): void
    {
        $daftar = $this->post('/daftar', [
            'nama' => 'Budi Santoso',
            'npm' => '2102010001',
            'program_studi' => 'Informatika',
            'fakultas' => 'Teknik',
            'username' => 'budi_test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $daftar->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'username' => 'budi_test',
            'role' => 'mahasiswa',
        ]);
        $this->assertDatabaseHas('responden', [
            'npm' => '2102010001',
            'nama_responden' => 'Budi Santoso',
        ]);

        $login = $this->post('/login', [
            'username' => 'budi_test',
            'password' => 'rahasia123',
        ]);

        $login->assertRedirect('/kuesioner');
        $this->get('/kuesioner')->assertStatus(200);
        $this->get('/admin')->assertStatus(403);
    }

    public function test_admin_bisa_mendaftarkan_akun_mahasiswa_baru(): void
    {
        $admin = \App\Models\User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/mahasiswa/create')
            ->assertStatus(200)
            ->assertSee('Daftarkan Akun Mahasiswa');

        $response = $this->actingAs($admin)->post('/admin/mahasiswa', [
            'nama' => 'Siti Aminah',
            'npm' => '2202010099',
            'program_studi' => 'Sistem Informasi',
            'fakultas' => 'Teknik',
            'username' => 'siti_admin_test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/admin/mahasiswa');
        $this->assertDatabaseHas('users', [
            'username' => 'siti_admin_test',
            'role' => 'mahasiswa',
        ]);
        $this->assertDatabaseHas('responden', [
            'npm' => '2202010099',
            'nama_responden' => 'Siti Aminah',
        ]);
    }
}
