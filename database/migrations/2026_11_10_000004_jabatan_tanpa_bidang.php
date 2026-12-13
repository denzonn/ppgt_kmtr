<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Jabatan cukup nama (Ketua, Sekretaris, ...), tidak lagi per bidang.
 * Bidang seorang pengurus disimpan langsung di tabel pengurus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            $table->foreignId('bidang_id')->nullable()->after('jabatan_id')->constrained('bidangs')->restrictOnDelete();
        });

        // Bidang pengurus diambil dari jabatannya sebelum kolom itu dihapus.
        DB::table('pengurus')->orderBy('id')->each(function ($p) {
            DB::table('pengurus')->where('id', $p->id)->update([
                'bidang_id' => DB::table('jabatans')->where('id', $p->jabatan_id)->value('bidang_id'),
            ]);
        });

        // Jabatan bernama sama di bidang berbeda digabung menjadi satu per periode.
        $kembar = DB::table('jabatans')->select('periode_id', 'nama', DB::raw('MIN(id) as simpan'))
            ->groupBy('periode_id', 'nama')->havingRaw('COUNT(*) > 1')->get();

        foreach ($kembar as $k) {
            $hapus = DB::table('jabatans')->where('periode_id', $k->periode_id)->where('nama', $k->nama)->where('id', '!=', $k->simpan)->pluck('id');
            DB::table('pengurus')->whereIn('jabatan_id', $hapus)->update(['jabatan_id' => $k->simpan]);
            DB::table('jabatans')->whereIn('id', $hapus)->delete();
        }

        Schema::table('jabatans', function (Blueprint $table) {
            $table->dropForeign(['bidang_id']);
            $table->dropUnique(['bidang_id', 'nama']);
            $table->dropColumn('bidang_id');
            $table->unique(['periode_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::table('jabatans', function (Blueprint $table) {
            $table->dropUnique(['periode_id', 'nama']);
            $table->foreignId('bidang_id')->nullable()->after('periode_id')->constrained('bidangs')->restrictOnDelete();
        });

        // Jabatan yang tadi digabung tidak dipecah lagi; bidangnya diambil dari salah satu pengurus.
        DB::table('jabatans')->orderBy('id')->each(function ($j) {
            DB::table('jabatans')->where('id', $j->id)->update([
                'bidang_id' => DB::table('pengurus')->where('jabatan_id', $j->id)->whereNotNull('bidang_id')->value('bidang_id'),
            ]);
        });

        Schema::table('jabatans', function (Blueprint $table) {
            $table->unique(['bidang_id', 'nama']);
        });

        Schema::table('pengurus', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bidang_id');
        });
    }
};
