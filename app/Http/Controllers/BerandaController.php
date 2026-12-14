<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\DataAnggota;
use App\Models\Jemaat;
use App\Models\Periode;

class BerandaController extends Controller
{
    public function index()
    {
        // Saat dua periode bertemu di satu tahun, yang terbaru dipakai.
        $periode = Periode::where('tahun_mulai', '<=', now()->year)->orderByDesc('tahun_mulai')->first();

        $bidangs = $periode
            ? $periode->bidangs()->orderBy('id')
                ->with(['pengurus' => fn ($q) => $q->with(['jabatan:id,nama', 'anggota:id,nama'])->orderBy('jabatan_id')->orderBy('id')])
                ->get()
            : collect();

        return view('pages.beranda', [
            'periode' => $periode,
            'bidangs' => $bidangs,
            'jemaats' => Jemaat::orderBy('nama')->pluck('nama'),
            'artikels' => Artikel::tayang()->with('jemaat:id,nama')->terbaru()->take(3)->get(),
            'anggotaAktif' => DataAnggota::where('status_anggota', 'Aktif')->count(),
        ]);
    }
}
