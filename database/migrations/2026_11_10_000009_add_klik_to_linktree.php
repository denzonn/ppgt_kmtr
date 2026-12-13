<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('linktree', function (Blueprint $table) {
            $table->unsignedInteger('klik')->default(0)->after('urutan');
        });

        // Satu baris per hari: jumlah kunjungan halaman /links.
        Schema::create('linktree_kunjungan', function (Blueprint $table) {
            $table->date('tanggal')->primary();
            $table->unsignedInteger('jumlah')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('linktree_kunjungan');

        Schema::table('linktree', function (Blueprint $table) {
            $table->dropColumn('klik');
        });
    }
};
