<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel alternatif (daftar e-wallet yang dievaluasi)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatif', function (Blueprint $table) {
            $table->increments('id_alternatif');     // Primary key auto increment
            $table->string('kode_alternatif', 5);    // Kode singkat, misal A1, A2, A3, A4
            $table->string('nama_alternatif', 50);   // Nama e-wallet, misal DANA, OVO, GoPay
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatif');
    }
};
