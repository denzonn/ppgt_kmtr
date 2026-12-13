<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Riwayat reshuffle (pindah posisi) dan PAW (pergantian antar waktu) pengurus. */
    public function up(): void
    {
        Schema::create('pengurus_mutasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes')->cascadeOnDelete();
            $table->foreignId('pengurus_id')->nullable()->constrained('pengurus')->nullOnDelete();
            $table->string('jenis', 10);
            // Teks salinan supaya riwayat tetap terbaca walau bidang, jabatan, atau anggota berubah/dihapus.
            $table->string('nama');
            $table->string('nama_pengganti')->nullable();
            $table->string('posisi_lama');
            $table->string('posisi_baru');
            $table->date('tanggal');
            $table->text('alasan');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengurus_mutasi');
    }
};
