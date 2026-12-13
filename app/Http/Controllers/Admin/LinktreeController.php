<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Linktree;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LinktreeController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.admin.linktree', ['bolehKelola' => $request->user()->bolehKelolaLinktree()]);
    }

    public function getData()
    {
        return response()->json([
            'status' => true,
            'data' => Linktree::terurut()->get(),
            'kunjungan' => (int) DB::table('linktree_kunjungan')->sum('jumlah'),
        ]);
    }

    /** Linktree diwariskan antarperiode, jadi siapa yang mengubah dan kapan ditampilkan ke semua yang membuka halaman ini. */
    public function riwayat()
    {
        $log = AuditLog::where('model', 'Linktree')->latest('id')->limit(50)
            ->get(['user_nama', 'aksi', 'label', 'perubahan', 'created_at']);

        return response()->json(['status' => true, 'data' => $log]);
    }

    public function store(Request $request)
    {
        $this->pastikanBoleh($request);

        $data = $this->validasi($request, $request->input('jenis') === 'judul');
        $posisi = $request->validate(['posisi' => ['nullable', 'integer', 'min:1']])['posisi'] ?? null;

        DB::transaction(function () use ($data, $posisi) {
            $baru = Linktree::create($data + ['urutan' => (int) Linktree::max('urutan') + 1]);

            if ($posisi === null) {
                return;
            }

            // Sisipkan di posisi yang dipilih lalu nomori ulang. Query builder supaya
            // pergeseran urutan tidak membanjiri riwayat perubahan.
            $ids = Linktree::terurut()->whereKeyNot($baru->id)->pluck('id')->all();
            array_splice($ids, min((int) $posisi - 1, count($ids)), 0, [$baru->id]);

            foreach ($ids as $i => $id) {
                Linktree::whereKey($id)->update(['urutan' => $i + 1]);
            }
        });

        return response()->json(['status' => true, 'message' => 'Berhasil ditambahkan.']);
    }

    public function update(Request $request, Linktree $linktree)
    {
        $this->pastikanBoleh($request);

        $linktree->update($this->validasi($request, $linktree->link === null));

        return response()->json(['status' => true, 'message' => 'Berhasil diperbarui.']);
    }

    public function destroy(Request $request, Linktree $linktree)
    {
        $this->pastikanBoleh($request);

        $linktree->delete();

        return response()->json(['status' => true, 'message' => 'Berhasil dihapus.']);
    }

    public function urutan(Request $request)
    {
        $this->pastikanBoleh($request);

        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'distinct', 'exists:linktree,id'],
        ], [
            'ids.*.distinct' => 'Daftar urutan tidak valid.',
            'ids.*.exists' => 'Ada item yang sudah dihapus. Silakan muat ulang halaman.',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['ids'] as $posisi => $id) {
                Linktree::find($id)->update(['urutan' => $posisi + 1]);
            }
        });

        return response()->json(['status' => true, 'message' => 'Urutan berhasil disimpan.']);
    }

    private function pastikanBoleh(Request $request): void
    {
        abort_unless($request->user()->bolehKelolaLinktree(), 403, User::PESAN_HANYA_LIHAT);
    }

    private function validasi(Request $request, bool $judul): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            // Link tampil di halaman publik, jadi hanya http dan https yang boleh.
            'link' => $judul ? [] : ['required', 'url:http,https', 'max:2048'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 150 karakter.',
            'link.required' => 'Link wajib diisi.',
            'link.url' => 'Masukkan URL yang valid, misalnya https://contoh.com.',
            'link.max' => 'Link maksimal 2.048 karakter.',
        ]);

        return ['nama' => $validated['nama'], 'link' => $judul ? null : $validated['link']];
    }
}
