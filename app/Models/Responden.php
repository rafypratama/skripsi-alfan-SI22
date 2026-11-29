<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_responden', 'id_responden');
    }
}
