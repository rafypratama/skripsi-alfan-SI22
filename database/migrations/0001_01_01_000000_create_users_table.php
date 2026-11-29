<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel users (menyimpan akun login admin dan mahasiswa)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');         // Primary key auto increment
            $table->string('nama', 100);            // Nama lengkap user
            $table->string('username', 50)->unique(); // Username unik untuk login
            $table->string('password', 255);         // Password terenkripsi (bcrypt)
            $table->enum('role', ['admin', 'mahasiswa']); // Role menentukan hak akses
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
