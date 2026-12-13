<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absen;
use App\Models\Bidang;
use App\Models\DataAnggota;
use App\Models\Inventaris;
use App\Models\Jabatan;
use App\Models\Jemaat;
use App\Models\Kegiatan;
use App\Models\PeminjamanInventaris;
use App\Models\PendampinganKegiatan;
use App\Models\Pengurus;
use App\Models\ProgramKerja;
use App\Models\QRCodeLink;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->user()->bisaMenu('dashboard')) {
            return redirect(auth()->user()->homeUrl());
        }

        if (! auth()->user()->isAdmin() && auth()->user()->periode_id) {
            return $this->pengurus(auth()->user());
        }

        $inventarisCount = Inventaris::count();
        $inventarisThisMonthCount = Inventaris::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $dipinjamCount = PeminjamanInventaris::where('status', 'dipinjam')->count();
        $dikembalikanCount = PeminjamanInventaris::where('status', 'dikembalikan')->count();
        $anggotaAktifCount = DataAnggota::where('status_anggota', 'Aktif')->count();
        $jemaatCount = Jemaat::count();

        return view('pages.admin.dashboard', compact(
            'inventarisCount',
            'inventarisThisMonthCount',
            'dipinjamCount',
            'dikembalikanCount',
            'anggotaAktifCount',
            'jemaatCount'
        ));
    }

    /** Dashboard pengurus periode: langkah awal selama belum lengkap, setelah itu ringkasan periodenya. */
    private function pengurus(User $user)
    {
        $periode = $user->periode;
        $jumlah = [
            'bidang' => Bidang::where('periode_id', $periode->id)->count(),
            'jabatan' => Jabatan::where('periode_id', $periode->id)->count(),
            'pengurus' => Pengurus::where('periode_id', $periode->id)->count(),
        ];

        if ($langkah = $user->langkahAwal()) {
            return view('pages.admin.dashboard-pengurus', compact('periode', 'jumlah', 'langkah'));
        }

        $tahun = $periode->tahunBerjalan();
        $kegiatanTahunIni = Kegiatan::with('programKerja.bidang')
            ->whereHas('programKerja', fn ($q) => $q->milikPeriode($periode)->where('tahun', $tahun))
            ->get();

        // Agenda bulan ini dan dua bulan berikutnya, sama seperti pengingat Telegram.
        $agenda = collect(range(0, 2))->map(fn ($i) => now()->startOfMonth()->addMonths($i))
            ->map(fn ($bulan) => [
                'bulan' => $bulan->locale('id')->translatedFormat('F Y'),
                'kegiatan' => $bulan->year === $tahun
                    ? $kegiatanTahunIni->filter(fn ($k) => in_array($bulan->month, $k->bulan ?? [], true))->sortBy('nama')->values()
                    : collect(),
            ]);

        $ringkasan = $jumlah + [
            'program_kerja' => ProgramKerja::milikPeriode($periode)->where('tahun', $tahun)->count(),
            'kegiatan' => $kegiatanTahunIni->count(),
            'anggaran' => $kegiatanTahunIni->sum('anggaran'),
            'absen' => Absen::where('periode_id', $periode->id)->count(),
            'qr' => QRCodeLink::where('periode_id', $periode->id)->count(),
            'pendampingan' => PendampinganKegiatan::milikPeriode($periode)->count(),
        ];

        return view('pages.admin.dashboard-pengurus', compact('periode', 'jumlah', 'ringkasan', 'agenda', 'tahun') + ['langkah' => null]);
    }
}
