<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel penilaian (menyimpan nilai 1-5 dari tiap responden per alternatif dan kriteria)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->increments('id_penilaian');       // Primary key auto increment
            $table->unsignedInteger('id_responden');  // FK ke tabel responden
            $table->unsignedInteger('id_alternatif'); // FK ke tabel alternatif
            $table->unsignedInteger('id_kriteria');   // FK ke tabel kriteria
            $table->tinyInteger('nilai');             // Nilai penilaian skala Likert 1-5

            // Satu responden hanya boleh mengisi nilai satu kali per kombinasi alternatif-kriteria
            $table->unique(['id_responden', 'id_alternatif', 'id_kriteria']);

            // Jika responden dihapus, semua nilai penilaiannya ikut terhapus
            $table->foreign('id_responden')->references('id_responden')->on('responden')->onDelete('cascade');
            $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatif');
            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
