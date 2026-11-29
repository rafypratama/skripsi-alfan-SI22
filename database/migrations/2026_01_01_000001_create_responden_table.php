<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responden', function (Blueprint $table) {
            $table->increments('id_responden');
            $table->unsignedInteger('id_user')->unique();
            $table->string('nama_responden', 100);
            $table->string('npm', 20);
            $table->string('program_studi', 50);
            $table->string('fakultas', 50);
            $table->dateTime('tgl_isi')->nullable();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responden');
    }
};
