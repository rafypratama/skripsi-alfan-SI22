<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel alternatif (daftar e-wallet seperti DANA, OVO, GoPay, ShopeePay)
class Alternatif extends Model
{
    protected $table = 'alternatif';
    protected $primaryKey = 'id_alternatif';
    public $timestamps = false;

    protected $fillable = [
        'kode_alternatif',
        'nama_alternatif',
    ];

    // Relasi 1-ke-banyak ke tabel penilaian (untuk cek apakah alternatif sudah dinilai)
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_alternatif', 'id_alternatif');
    }

    // Relasi 1-ke-banyak ke tabel hasil_saw
    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class, 'id_alternatif', 'id_alternatif');
    }
}
