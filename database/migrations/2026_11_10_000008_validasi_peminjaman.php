<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Peminjaman dari form publik menunggu validasi pengurus dulu: menunggu -> dipinjam / ditolak -> dikembalikan.
    public function up(): void
    {
        DB::statement("ALTER TABLE peminjaman_inventaris MODIFY status VARCHAR(20) NOT NULL DEFAULT 'menunggu'");

        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->string('alasan_tolak')->nullable()->after('status');
            $table->foreignId('divalidasi_oleh')->nullable()->after('alasan_tolak')->constrained('users')->nullOnDelete();
            $table->timestamp('divalidasi_pada')->nullable()->after('divalidasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->dropConstrainedForeignId('divalidasi_oleh');
            $table->dropColumn(['alasan_tolak', 'divalidasi_pada']);
        });

        DB::table('peminjaman_inventaris')->whereIn('status', ['menunggu', 'ditolak'])->update(['status' => 'dikembalikan']);
        DB::statement("ALTER TABLE peminjaman_inventaris MODIFY status ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }
};
