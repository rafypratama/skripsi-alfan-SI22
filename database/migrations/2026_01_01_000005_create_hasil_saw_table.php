<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel hasil_saw (menyimpan nilai preferensi akhir dan peringkat dari perhitungan SAW)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->increments('id_hasil');           // Primary key auto increment
            $table->unsignedInteger('id_alternatif'); // FK ke tabel alternatif
            $table->decimal('nilai_preferensi', 10, 4); // Nilai akhir Vi dari rumus SAW (4 desimal)
            $table->integer('peringkat');              // Urutan peringkat dari terbaik ke terburuk
            $table->dateTime('tgl_hitung');            // Waktu perhitungan SAW dijalankan

            $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};
