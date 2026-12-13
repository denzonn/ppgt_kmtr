<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absen;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AbsenController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('pages.admin.absen', [
            'bolehKelola' => $user->bolehKelolaLayanan(),
            'periodes' => $user->isAdmin() ? Periode::orderByDesc('tahun_mulai')->get() : collect(),
        ]);
    }

    public function getData(Request $request)
    {
        $data = Absen::terlihatOleh($request->user(), $request->integer('periode_id'))
            ->with('periode')
            ->withCount('peserta')
            ->when($request->filled('search'), fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->latest('id')
            ->paginate(12);

        return response()->json([
            'status' => true,
            'data' => collect($data->items())->map(fn (Absen $absen) => $absen->toArray() + [
                'link' => route('absen.isi', $absen->token),
                'qr_url' => route('absen.qr', $absen),
                'periode_nama' => $absen->periode?->nama,
            ]),
            'total' => $data->total(),
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->bolehKelolaLayanan(), 403, User::PESAN_HANYA_LIHAT);

        Absen::create($this->validasi($request) + ['token' => Str::random(16), 'periode_id' => $user->periode_id]);

        return response()->json(['status' => true, 'message' => 'Absen berhasil dibuat.']);
    }

    public function show(Request $request, Absen $absen)
    {
        $absen->pastikanBoleh($request->user());

        return response()->json($absen);
    }

    public function update(Request $request, Absen $absen)
    {
        $absen->pastikanBoleh($request->user(), ubah: true);

        // Token tidak diubah supaya QR yang sudah dibagikan tetap berlaku.
        $absen->update($this->validasi($request));

        return response()->json(['status' => true, 'message' => 'Absen berhasil diperbarui.']);
    }

    public function destroy(Request $request, Absen $absen)
    {
        $absen->pastikanBoleh($request->user(), ubah: true);

        $absen->delete();

        return response()->json(['status' => true, 'message' => 'Absen berhasil dihapus.']);
    }

    // QR dibuat saat diminta, jadi selalu mengikuti alamat web yang sedang dibuka.
    public function qr(Request $request, Absen $absen)
    {
        $absen->pastikanBoleh($request->user());

        $svg = QrCode::format('svg')
            ->size(500)
            ->margin(2)
            ->errorCorrection('H')
            ->generate(route('absen.isi', $absen->token));

        return response((string) $svg)->header('Content-Type', 'image/svg+xml');
    }

    public function peserta(Request $request, Absen $absen)
    {
        $absen->pastikanBoleh($request->user());

        return response()->json([
            'status' => true,
            'data' => $absen->peserta()->latest('id')->get(['nama', 'jenis_kelamin', 'asal_jemaat', 'alamat', 'jabatan']),
        ]);
    }

    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama kegiatan wajib diisi.',
            'nama.max' => 'Nama kegiatan maksimal 150 karakter.',
            'jabatan.required' => 'Pilihan jabatan wajib diisi.',
            'jabatan.max' => 'Pilihan jabatan maksimal 1.000 karakter.',
        ]);

        $jabatan = collect(explode(',', $validated['jabatan']))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        if ($jabatan->isEmpty() || $jabatan->contains(fn ($item) => mb_strlen($item) > 100)) {
            throw ValidationException::withMessages([
                'jabatan' => 'Isi minimal satu jabatan, masing-masing maksimal 100 karakter.',
            ]);
        }

        return ['nama' => $validated['nama'], 'jabatan' => $jabatan->all()];
    }
}
