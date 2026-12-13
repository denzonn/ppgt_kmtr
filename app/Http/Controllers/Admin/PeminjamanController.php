<?php

namespace App\Http\Controllers\Admin;

use App\Support\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\PeminjamanDetail;
use App\Models\PeminjamanInventaris;
use App\Models\Periode;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('pages.admin.peminjaman', [
            'bolehKelola' => $user->bolehKelolaLayanan(),
            'periodes' => $user->isAdmin() ? Periode::orderByDesc('tahun_mulai')->get() : collect(),
        ]);
    }

    /** Peminjaman dipisah per periode: pengurus melihat periodenya, admin semua periode (bisa disaring). */
    private function milikPengguna(Request $request)
    {
        return PeminjamanInventaris::terlihatOleh($request->user(), $request->integer('periode_id'));
    }

    public function getData(Request $request)
    {
        $peminjaman = $this->milikPengguna($request);

        if ($request->filled('search')) {

            $peminjaman->where(function ($q) use ($request) {

                $q->where('nama_peminjam', 'like', "%{$request->search}%")
                    ->orWhere('asal_peminjam', 'like', "%{$request->search}%")

                    ->orWhereHas('details.inventaris', function ($q2) use ($request) {

                        $q2->where('nama', 'like', "%{$request->search}%")
                            ->orWhere('kode_inventaris', 'like', "%{$request->search}%");
                    });
            });
        }

        if ($request->filled('status')) {

            $peminjaman->where('status', $request->status);
        }

        $data = $peminjaman
            ->with([
                'details.inventaris'
            ])
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $data->items(),
            'total' => $data->total(),
            'from' => $data->firstItem(),
            'to' => $data->lastItem(),
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage(),
            'per_page' => $data->perPage(),
            'stats' => $this->getStats($request),
        ]);
    }

    /**
     * Ringkasan peminjaman untuk kartu statistik.
     */
    private function getStats(Request $request): array
    {
        $jumlah = $this->milikPengguna($request)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'total_peminjaman' => $jumlah->sum(),
            'menunggu' => (int) ($jumlah['menunggu'] ?? 0),
            'dipinjam' => (int) ($jumlah['dipinjam'] ?? 0),
            'dikembalikan' => (int) ($jumlah['dikembalikan'] ?? 0),
            'ditolak' => (int) ($jumlah['ditolak'] ?? 0),
            'total_barang' => (int) PeminjamanDetail::whereIn('id_peminjaman', $this->milikPengguna($request)->select('id'))->sum('jumlah'),
        ];
    }

    public function pengembalian(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:peminjaman_inventaris,id',
            'foto_pengembalian' => 'required|image'
        ]);

        $peminjaman = PeminjamanInventaris::findOrFail($request->id);
        $peminjaman->pastikanBoleh($request->user(), ubah: true);

        if ($peminjaman->status !== 'dipinjam') {
            return response()->json(['status' => false, 'message' => 'Hanya peminjaman yang sedang dipinjam yang bisa dikembalikan.'], 422);
        }

        // Hapus foto lama jika ada
        if ($peminjaman->foto_pengembalian) {
            FileUpload::hapus($peminjaman->foto_pengembalian);
        }


        $filename = FileUpload::simpan($request->file('foto_pengembalian'), 'pengembalian');

        $peminjaman->update([
            'foto_pengembalian'   => $filename,
            'tanggal_pengembalian' => now(),
            'status'              => 'dikembalikan'
        ]);

        return response()->json($peminjaman);
    }

    /** Pengurus memeriksa pengajuan dari form publik: barang boleh diambil. */
    public function setujui(Request $request, PeminjamanInventaris $peminjaman)
    {
        $this->pastikanMenunggu($request, $peminjaman);

        $peminjaman->update(['status' => 'dipinjam', 'divalidasi_oleh' => $request->user()->id, 'divalidasi_pada' => now()]);

        return response()->json(['status' => true, 'message' => 'Peminjaman disetujui. Barang boleh diambil.']);
    }

    public function tolak(Request $request, PeminjamanInventaris $peminjaman)
    {
        $data = $request->validate(['alasan' => 'required|string|max:255'], ['alasan.required' => 'Alasan penolakan wajib diisi.']);
        $this->pastikanMenunggu($request, $peminjaman);

        $peminjaman->update(['status' => 'ditolak', 'alasan_tolak' => $data['alasan'], 'divalidasi_oleh' => $request->user()->id, 'divalidasi_pada' => now()]);

        return response()->json(['status' => true, 'message' => 'Peminjaman ditolak.']);
    }

    private function pastikanMenunggu(Request $request, PeminjamanInventaris $peminjaman): void
    {
        $peminjaman->pastikanBoleh($request->user(), ubah: true);

        abort_if($peminjaman->status !== 'menunggu', 422, 'Peminjaman ini sudah divalidasi.');
    }
}
