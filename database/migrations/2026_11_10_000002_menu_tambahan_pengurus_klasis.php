<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Pengurus Klasis mendapat menu Data Anggota (hanya baca, lihat User::bolehUbahAnggota), Inventaris, dan Peminjaman.
return new class extends Migration
{
    private const MENU = ['data_anggota', 'inventaris', 'peminjaman'];

    public function up(): void
    {
        $this->ubah(fn (array $menus) => array_values(array_unique([...$menus, ...self::MENU])));
    }

    public function down(): void
    {
        $this->ubah(fn (array $menus) => array_values(array_diff($menus, self::MENU)));
    }

    private function ubah(callable $ubah): void
    {
        $role = DB::table('roles')->where('nama', 'Pengurus Klasis')->first();

        if ($role) {
            DB::table('roles')->where('id', $role->id)->update([
                'menus' => json_encode($ubah(json_decode($role->menus ?? '[]', true) ?: [])),
            ]);
        }
    }
};
