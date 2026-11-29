<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel penilaian (menyimpan skor 1-5 dari responden untuk tiap alternatif dan kriteria)
class Penilaian extends Model
{
    protected $table = 'penilaian';
    protected $primaryKey = 'id_penilaian';
    public $timestamps = false;

    protected $fillable = [
        'id_responden',
        'id_alternatif',
        'id_kriteria',
        'nilai',
    ];

    // Relasi ke tabel responden
    public function responden()
    {
        return $this->belongsTo(Responden::class, 'id_responden', 'id_responden');
    }

    // Relasi ke tabel alternatif
    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class, 'id_alternatif', 'id_alternatif');
    }

    // Relasi ke tabel kriteria
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }
}
