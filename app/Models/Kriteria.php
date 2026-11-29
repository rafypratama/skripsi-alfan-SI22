<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel kriteria (menyimpan kriteria penilaian, atribut benefit/cost, dan bobot)
class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';
    public $timestamps = false;

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'atribut',
        'bobot',
    ];

    // Relasi 1-ke-banyak ke tabel penilaian (untuk cek apakah kriteria sudah dipakai)
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_kriteria', 'id_kriteria');
    }
}
