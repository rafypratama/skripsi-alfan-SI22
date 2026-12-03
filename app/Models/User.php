<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Model untuk tabel users (menyimpan akun login admin dan mahasiswa)
class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false; // Tabel tidak menggunakan kolom created_at & updated_at

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
    ];

    // Sembunyikan password saat data model diubah ke array/JSON
    protected $hidden = [
        'password',
    ];

    // Relasi 1-ke-1: satu akun user mahasiswa memiliki satu data responden
    public function responden()
    {
        return $this->hasOne(Responden::class, 'id_user', 'id_user');
    }

    /**
     * Membuat akun login mahasiswa beserta data respondennya dalam satu transaksi database.
     */
    public static function buatAkunMahasiswa(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $user = self::create([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => 'mahasiswa',
            ]);

            Responden::create([
                'id_user' => $user->id_user,
                'nama_responden' => $data['nama'],
                'npm' => $data['npm'],
                'program_studi' => $data['program_studi'],
                'fakultas' => $data['fakultas'],
                'tgl_isi' => null,
            ]);

            return $user;
        });
    }
}
