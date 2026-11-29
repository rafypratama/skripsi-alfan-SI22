<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel responden (menyimpan biodata mahasiswa yang mengisi kuesioner)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responden', function (Blueprint $table) {
            $table->increments('id_responden');       // Primary key auto increment
            $table->unsignedInteger('id_user')->unique(); // FK ke tabel users (1 user = 1 responden)
            $table->string('nama_responden', 100);    // Nama lengkap mahasiswa
            $table->string('npm', 20);                // Nomor Pokok Mahasiswa
            $table->string('program_studi', 50);      // Program studi mahasiswa
            $table->string('fakultas', 50);            // Fakultas mahasiswa
            $table->dateTime('tgl_isi')->nullable();  // Waktu pengisian kuesioner (null = belum mengisi)

            // Foreign key: jika user dihapus, data respondennya ikut terhapus
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responden');
    }
};
