<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABEL = ['absen', 'qr_code_link'];

    private const MENU = ['absen', 'linktree', 'generator_qr'];

    public function up(): void
    {
        // Data yang sudah ada dianggap milik periode yang sedang berjalan.
        $tahun = now()->year;
        $periodeId = DB::table('periodes')->where('tahun_mulai', '<=', $tahun)->where('tahun_selesai', '>=', $tahun)
            ->orderByDesc('tahun_mulai')->value('id')
            ?? DB::table('periodes')->orderByDesc('tahun_mulai')->value('id');

        foreach (self::TABEL as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->foreignId('periode_id')->nullable()->constrained('periodes')->restrictOnDelete();
            });

            DB::table($tabel)->update(['periode_id' => $periodeId]);
        }

        $this->ubahMenuPengurusKlasis(fn (array $menus) => array_values(array_unique([...$menus, ...self::MENU])));
    }

    public function down(): void
    {
        $this->ubahMenuPengurusKlasis(fn (array $menus) => array_values(array_diff($menus, self::MENU)));

        foreach (self::TABEL as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->dropConstrainedForeignId('periode_id');
            });
        }
    }

    private function ubahMenuPengurusKlasis(callable $ubah): void
    {
        $role = DB::table('roles')->where('nama', 'Pengurus Klasis')->first();

        if ($role) {
            DB::table('roles')->where('id', $role->id)->update([
                'menus' => json_encode($ubah(json_decode($role->menus ?? '[]', true) ?: [])),
            ]);
        }
    }
};
