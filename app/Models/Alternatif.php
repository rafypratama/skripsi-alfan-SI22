<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $table = 'alternatif';
    protected $primaryKey = 'id_alternatif';
    public $timestamps = false;

    protected $fillable = [
        'kode_alternatif',
        'nama_alternatif',
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_alternatif', 'id_alternatif');
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class, 'id_alternatif', 'id_alternatif');
    }
}
