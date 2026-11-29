<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel responden (menyimpan biodata mahasiswa dan waktu isi kuesioner)
class Responden extends Model
{
    protected $table = 'responden';
    protected $primaryKey = 'id_responden';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_responden',
        'npm',
        'program_studi',
        'fakultas',
        'tgl_isi',
    ];

    // Relasi ke tabel users (pemilik akun responden)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi 1-ke-banyak: satu responden memiliki banyak baris nilai di tabel penilaian
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_responden', 'id_responden');
    }
}
