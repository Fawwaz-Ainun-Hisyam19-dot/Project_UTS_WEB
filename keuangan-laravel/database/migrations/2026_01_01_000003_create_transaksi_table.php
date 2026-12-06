<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('dompet_id')->constrained('dompet')->restrictOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal');
            $table->string('keterangan', 255)->nullable();
            $table->string('bukti_transaksi', 255)->nullable();
            $table->timestamps();

            $table->index('tanggal', 'idx_transaksi_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
