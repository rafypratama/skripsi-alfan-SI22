<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->increments('id_penilaian');
            $table->unsignedInteger('id_responden');
            $table->unsignedInteger('id_alternatif');
            $table->unsignedInteger('id_kriteria');
            $table->tinyInteger('nilai');

            $table->unique(['id_responden', 'id_alternatif', 'id_kriteria']);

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
