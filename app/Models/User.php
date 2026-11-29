<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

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
}
