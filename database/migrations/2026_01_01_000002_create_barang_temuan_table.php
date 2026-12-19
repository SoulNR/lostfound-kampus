<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_temuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelapor')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('nama_barang', 100);
            $table->text('deskripsi');
            $table->string('lokasi_temuan', 150);
            $table->dateTime('waktu_temuan');
            $table->string('foto', 255);
            $table->enum('status', [
                'Menunggu Verifikasi Laporan',
                'Laporan Ditolak',
                'Tersedia',
                'Diklaim',
                'Selesai',
            ])->default('Menunggu Verifikasi Laporan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_temuan');
    }
};
