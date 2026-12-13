<?php

namespace App\Http\Controllers;

use App\Support\FileUpload;
use App\Models\Inventaris;
use App\Models\InventarisKondisi;
use App\Models\PeminjamanDetail;
use App\Models\PeminjamanInventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{

    public function index()
    {
        $inventaris = Inventaris::with('kondisi')
            ->orderBy('nama')
            ->get();

        $tersedia = $this->hitungTersedia();

        $jemaats = \App\Models\Jemaat::orderBy('nama')->pluck('nama');

        return view('pages.peminjaman', compact('inventaris', 'tersedia', 'jemaats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam'      => 'required|string|max:255',
            'asal_peminjam'      => 'required|string|max:255',
            'foto_pengambilan'   => 'required|image|max:4096',
            'inventaris'         => 'required|array|min:1',
            'inventaris.*.id'    => ['required', Rule::exists('inventaris', 'id')->whereNull('deleted_at')],
            'inventaris.*.jumlah' => 'required|integer|min:1',
        ]);

        $tersedia = $this->hitungTersedia();

        // Jumlah yang diminta tidak boleh melebihi unit yang tersedia.
        foreach ($request->inventaris as $item) {

            $id = (int) $item['id'];
            $jumlah = (int) $item['jumlah'];

            if (!isset($tersedia[$id])) {
                continue;
            }

            if ($jumlah > $tersedia[$id]) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Jumlah peminjaman melebihi unit yang tersedia. Silakan perbarui halaman.',
                ], 422);
            }
        }

        $namaFoto = FileUpload::simpan($request->file('foto_pengambilan'), 'peminjaman');

        $periode = \App\Models\Periode::berjalan();

        $pinjam = DB::transaction(function () use ($request, $namaFoto, $periode) {

            // Peminjaman dari form publik menunggu validasi pengurus.
            $pinjam = PeminjamanInventaris::create([
                'periode_id'         => $periode?->id,
                'nama_peminjam'      => $request->nama_peminjam,
                'asal_peminjam'      => $request->asal_peminjam,
                'foto_pengambilan'   => $namaFoto,
                'tanggal_peminjaman' => now(),
                'status'             => 'menunggu',
            ]);

            foreach ($request->inventaris as $item) {

                PeminjamanDetail::create([
                    'id_peminjaman' => $pinjam->id,
                    'id_inventaris' => $item['id'],
                    'jumlah'        => $item['jumlah'],
                ]);
            }

            return $pinjam;
        });

        \App\Support\Notifikasi::kirim(
            \App\Support\Notifikasi::pengurusPeriode($periode, 'peminjaman'),
            'Peminjaman baru perlu divalidasi',
            "{$pinjam->nama_peminjam} ({$pinjam->asal_peminjam}) mengajukan peminjaman ".count($request->inventaris).' jenis barang.',
            route('peminjaman-admin', ['status' => 'menunggu']),
            'fa-hand-holding'
        );

        return response()->json([
            'status' => true,
            'message' => 'Peminjaman terkirim dan menunggu validasi pengurus.',
        ]);
    }

    /**
     * Unit yang masih bisa dipinjam per inventaris.
     *
     * Key = id inventaris. Inventaris tanpa data kondisi tidak masuk daftar,
     * karena jumlahnya tidak diketahui dan tidak boleh dibatasi.
     */
    private function hitungTersedia(): array
    {
        $adaKondisi = InventarisKondisi::pluck('id_inventaris')->unique();

        $unit = InventarisKondisi::whereIn('kondisi', ['Baik', 'Kurang Baik'])
            ->selectRaw('id_inventaris, SUM(CAST(jumlah AS UNSIGNED)) as total')
            ->groupBy('id_inventaris')
            ->pluck('total', 'id_inventaris');

        $dipinjam = DB::table('peminjaman_detail')
            ->join(
                'peminjaman_inventaris',
                'peminjaman_inventaris.id',
                '=',
                'peminjaman_detail.id_peminjaman'
            )
            ->whereIn('peminjaman_inventaris.status', PeminjamanInventaris::STATUS_MEMAKAI_STOK)
            ->selectRaw('peminjaman_detail.id_inventaris, SUM(peminjaman_detail.jumlah) as total')
            ->groupBy('peminjaman_detail.id_inventaris')
            ->pluck('total', 'id_inventaris');

        $result = [];

        foreach ($adaKondisi as $id) {
            $result[$id] = max(0, (int) ($unit[$id] ?? 0) - (int) ($dipinjam[$id] ?? 0));
        }

        return $result;
    }
}
