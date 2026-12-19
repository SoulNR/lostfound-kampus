<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serah_terima', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_klaim')->unique()->constrained('klaim')->cascadeOnDelete();
            $table->foreignId('id_petugas')->constrained('users')->restrictOnDelete();
            $table->dateTime('tanggal_serah');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terima');
    }
};
