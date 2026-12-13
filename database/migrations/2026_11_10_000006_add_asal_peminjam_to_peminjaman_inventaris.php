<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Asal peminjam (jemaat, kelompok, atau instansi). Data lama dibiarkan kosong.
    public function up(): void
    {
        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->string('asal_peminjam')->nullable()->after('nama_peminjam');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->dropColumn('asal_peminjam');
        });
    }
};
