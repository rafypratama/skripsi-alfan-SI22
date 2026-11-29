<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel hasil_saw (menyimpan nilai preferensi akhir, peringkat, dan waktu hitung SAW)
class HasilSaw extends Model
{
    protected $table = 'hasil_saw';
    protected $primaryKey = 'id_hasil';
    public $timestamps = false;

    protected $fillable = [
        'id_alternatif',
        'nilai_preferensi',
        'peringkat',
        'tgl_hitung',
    ];

    // Relasi ke tabel alternatif untuk mengambil kode dan nama e-wallet
    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class, 'id_alternatif', 'id_alternatif');
    }
}
