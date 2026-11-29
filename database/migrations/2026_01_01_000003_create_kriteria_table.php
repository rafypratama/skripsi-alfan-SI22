<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel kriteria (menyimpan kriteria penilaian SAW beserta bobotnya)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->increments('id_kriteria');       // Primary key auto increment
            $table->string('kode_kriteria', 5);      // Kode singkat, misal C1, C2, C3, C4, C5
            $table->string('nama_kriteria', 100);    // Nama kriteria penilaian
            $table->enum('atribut', ['benefit', 'cost']); // Jenis kriteria: benefit (makin besar makin baik) atau cost (makin kecil makin baik)
            $table->decimal('bobot', 5, 2);          // Bobot kriteria dalam persen (total semua harus 100)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};
