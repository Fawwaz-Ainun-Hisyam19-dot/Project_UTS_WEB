<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->enum('tipe', ['pemasukan', 'pengeluaran']);
            $table->timestamps();

            $table->unique(['nama', 'tipe'], 'uq_kategori_nama_tipe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
