<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->increments('id_hasil');
            $table->unsignedInteger('id_alternatif');
            $table->decimal('nilai_preferensi', 10, 4);
            $table->integer('peringkat');
            $table->dateTime('tgl_hitung');

            $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};
