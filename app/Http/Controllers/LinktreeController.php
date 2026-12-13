<?php

namespace App\Http\Controllers;

use App\Models\Linktree;
use Illuminate\Support\Facades\DB;

class LinktreeController extends Controller
{
    public function index()
    {
        // Query builder, bukan model: hitungan kunjungan tidak perlu masuk audit log.
        $hariIni = now()->toDateString();
        DB::table('linktree_kunjungan')->insertOrIgnore(['tanggal' => $hariIni, 'jumlah' => 0]);
        DB::table('linktree_kunjungan')->where('tanggal', $hariIni)->increment('jumlah');

        return view('pages.linktree', ['links' => Linktree::terurut()->get()]);
    }

    public function klik(Linktree $linktree)
    {
        abort_if($linktree->link === null, 404);

        Linktree::whereKey($linktree->id)->increment('klik');

        return response()->noContent();
    }
}
