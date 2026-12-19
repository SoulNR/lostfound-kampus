<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klaim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_barang')->constrained('barang_temuan')->cascadeOnDelete();
            $table->foreignId('id_pengklaim')->constrained('users')->cascadeOnDelete();
            $table->string('bukti_kepemilikan', 255);
            $table->text('deskripsi_klaim');
            $table->string('kontak_klaim', 50);
            $table->enum('status_klaim', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->dateTime('tanggal_klaim');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klaim');
    }
};
