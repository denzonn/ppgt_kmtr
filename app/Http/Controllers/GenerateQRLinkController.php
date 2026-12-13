<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\QRCodeLink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GenerateQRLinkController extends Controller
{
    // QR dengan koreksi kesalahan tinggi (H) hanya memuat sekitar 1.270 karakter.
    private const MAKS_LINK = 1200;

    public function index(Request $request)
    {
        $user = $request->user();

        return view('pages.admin.generate-qr', [
            'bolehKelola' => $user->bolehKelolaLayanan(),
            'periodes' => $user->isAdmin() ? Periode::orderByDesc('tahun_mulai')->get() : collect(),
        ]);
    }

    public function getData(Request $request)
    {
        $query = QRCodeLink::terlihatOleh($request->user(), $request->integer('periode_id'))->with('periode');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('link', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->paginate(12);

        $items = collect($data->items())->map(function ($item) {
            $item->qr_code = $this->getQrUrl($item);
            $item->periode_nama = $item->periode?->nama;

            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $items->values(),
            'total' => $data->total(),
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage(),
            'per_page' => $data->perPage(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->bolehKelolaLayanan(), 403, User::PESAN_HANYA_LIHAT);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'link' => ['required', 'url:http,https', 'max:' . self::MAKS_LINK],
        ], [
            'nama.required' => 'Nama QR Code wajib diisi.',
            'nama.max' => 'Nama QR Code maksimal 150 karakter.',
            'link.required' => 'Link tujuan wajib diisi.',
            'link.url' => 'Masukkan URL yang valid, misalnya https://contoh.com.',
            'link.max' => 'Link maksimal ' . self::MAKS_LINK . ' karakter.',
        ]);

        $item = QRCodeLink::create([
            'nama' => $validated['nama'],
            'link' => $validated['link'],
            'periode_id' => $request->user()->periode_id,
        ]);

        try {
            $this->generateQrCode($item);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete(
                'qr-codes/' . $item->id . '.svg'
            );

            $item->delete();

            report($e);

            return response()->json([
                'status' => false,
                'message' => 'QR Code gagal dibuat. Silakan coba kembali.',
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'QR Code berhasil dibuat.',
            'data' => $item->fresh(),
        ]);
    }

    public function show($id)
    {
        $item = $this->cari($id);

        $item->qr_code = $this->getQrUrl($item);

        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = $this->cari($id, ubah: true);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'link' => ['required', 'url:http,https', 'max:' . self::MAKS_LINK],
        ], [
            'nama.required' => 'Nama QR Code wajib diisi.',
            'nama.max' => 'Nama QR Code maksimal 150 karakter.',
            'link.required' => 'Link tujuan wajib diisi.',
            'link.url' => 'Masukkan URL yang valid, misalnya https://contoh.com.',
            'link.max' => 'Link maksimal ' . self::MAKS_LINK . ' karakter.',
        ]);

        $item->nama = $validated['nama'];
        $item->link = $validated['link'];

        try {
            $this->generateQrCode($item);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'status' => false,
                'message' => 'QR Code gagal diperbarui. Silakan coba kembali.',
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'QR Code berhasil diperbarui.',
            'data' => $item->fresh(),
        ]);
    }

    public function download($id)
    {
        $item = $this->cari($id);

        $path = $this->getQrPath($item->qr_code);

        if (!$path || !Storage::disk('public')->exists($path)) {
            $this->generateQrCode($item);
            $item->refresh();
        }

        return response()->json([
            'status' => true,
            'url' => $this->getQrUrl($item),
            'nama' => $item->nama,
        ]);
    }

    public function destroy($id)
    {
        $item = $this->cari($id, ubah: true);

        $path = $this->getQrPath($item->qr_code);

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'QR Code berhasil dihapus.',
        ]);
    }

    private function cari($id, bool $ubah = false): QRCodeLink
    {
        $item = QRCodeLink::findOrFail($id);
        $item->pastikanBoleh(request()->user(), $ubah);

        return $item;
    }

    /**
     * Membuat file QR dan menyimpan path relatifnya, supaya tidak terikat ke alamat web tertentu.
     */
    private function generateQrCode(QRCodeLink $item): void
    {
        $path = 'qr-codes/' . $item->id . '.svg';

        $svg = QrCode::format('svg')
            ->size(500)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($item->link);

        Storage::disk('public')->put($path, (string) $svg);

        $item->qr_code = $path;
        $item->save();
    }

    /**
     * URL gambar mengikuti alamat web yang sedang dibuka. Versi mencegah gambar lama dari cache browser.
     */
    private function getQrUrl(QRCodeLink $item): ?string
    {
        $path = $this->getQrPath($item->qr_code);

        return $path ? asset('storage/' . $path) . '?v=' . $item->updated_at?->timestamp : null;
    }

    /**
     * Mengambil path relatif, termasuk dari data lama yang menyimpan URL lengkap.
     */
    private function getQrPath(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $path = parse_url($value, PHP_URL_PATH) ?: $value;
        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        // Batasi operasi file hanya pada folder QR Code.
        if (!str_starts_with($path, 'qr-codes/')) {
            return null;
        }

        return $path;
    }
}
