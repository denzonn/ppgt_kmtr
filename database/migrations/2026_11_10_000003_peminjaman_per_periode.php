<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rincian perubahan data barang (nama, harga, dll.) di riwayat inventaris, bukan hanya kondisinya.
        Schema::table('inventaris_riwayat', function (Blueprint $table) {
            $table->json('perubahan')->nullable()->after('kondisi_sesudah');
        });

        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->foreignId('periode_id')->nullable()->constrained('periodes')->restrictOnDelete();
        });

        // Peminjaman lama masuk ke periode yang mencakup tahun peminjamannya, atau periode terbaru.
        $periodes = DB::table('periodes')->orderByDesc('tahun_mulai')->get();

        DB::table('peminjaman_inventaris')->orderBy('id')->each(function ($pinjam) use ($periodes) {
            $tahun = (int) substr((string) ($pinjam->tanggal_peminjaman ?? $pinjam->created_at), 0, 4);
            $periode = $periodes->first(fn ($p) => $p->tahun_mulai <= $tahun && $tahun <= $p->tahun_selesai) ?? $periodes->first();

            DB::table('peminjaman_inventaris')->where('id', $pinjam->id)->update(['periode_id' => $periode?->id]);
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->dropConstrainedForeignId('periode_id');
        });

        Schema::table('inventaris_riwayat', function (Blueprint $table) {
            $table->dropColumn('perubahan');
        });
    }
};
