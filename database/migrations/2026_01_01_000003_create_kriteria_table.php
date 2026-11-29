<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->increments('id_kriteria');
            $table->string('kode_kriteria', 5);
            $table->string('nama_kriteria', 100);
            $table->enum('atribut', ['benefit', 'cost']);
            $table->decimal('bobot', 5, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};
