<?php

namespace App\Http\Controllers\Kepengurusan;

use App\Support\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\DataAnggota;
use App\Models\Pengurus;
use App\Models\PengurusMutasi;
use App\Models\Periode;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengurusController extends Controller
{
    public function index(Periode $periode)
    {
        $bidangs = $periode->bidangs()->withCount('pengurus')->orderBy('id')->get();

        return view('pages.admin.pengurus', [
            'periode' => $periode,
            'bidangs' => $bidangs,
            'jabatans' => $periode->jabatans()->orderBy('nama')->get(['id', 'nama']),
            'bidangInfo' => $bidangs->map->only(['id', 'nama', 'foto', 'jumlah_anggota', 'pengurus_count'])->values(),
            // Untuk pilihan "tukar dengan" saat reshuffle.
            'semuaPengurus' => $periode->pengurus()->with(['jabatan:id,nama', 'bidang:id,nama', 'anggota:id,nama'])->get()
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'nama' => $p->anggota->nama,
                    'bidang_id' => $p->bidang_id,
                    'jabatan_id' => $p->jabatan_id,
                    'posisi' => ($p->bidang?->nama ?? '-') . ' · ' . $p->jabatan->nama,
                ])->sortBy('nama')->values(),
        ]);
    }

    public function getData(Request $request, Periode $periode)
    {
        $search = trim((string) $request->input('search', ''));

        $paginator = $periode->pengurus()
            ->with(['jabatan:id,nama', 'bidang:id,nama', 'anggota:id,nama,no_anggota'])
            ->when($search !== '', fn ($q) => $q->whereHas('anggota', fn ($a) => $a->where('nama', 'like', '%' . $search . '%')))
            ->when($request->filled('bidang_id'), fn ($q) => $q->where('bidang_id', $request->input('bidang_id')))
            ->orderBy('bidang_id')
            ->orderBy('jabatan_id')
            ->orderBy('id')
            ->paginate(25);

        return response()->json([
            'data' => collect($paginator->items())->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->anggota->nama,
                'no_anggota' => $p->anggota->no_anggota,
                'jabatan' => $p->jabatan->nama,
                'bidang_id' => $p->bidang_id,
                'bidang' => $p->bidang?->nama,
                'foto' => $p->foto,
            ])->values(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
        ]);
    }

    public function anggota(Request $request, Periode $periode)
    {
        $search = trim((string) $request->input('search', ''));

        $rows = DataAnggota::with('jemaat:id,nama')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', '%' . $search . '%')
                ->orWhere('no_anggota', 'like', '%' . $search . '%')))
            ->orderBy('nama')
            ->limit(20)
            ->get();

        // Kolom string `jemaat` menimpa relasi, jadi relasi dibaca lewat getRelation.
        return response()->json($rows->map(fn ($a) => [
            'id' => $a->id,
            'nama' => $a->nama,
            'no_anggota' => $a->no_anggota,
            'jemaat' => $a->getRelation('jemaat')?->nama,
        ])->values());
    }

    private function validated(Request $request, Periode $periode, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'bidang_id' => ['required', 'integer', Rule::exists('bidangs', 'id')->where('periode_id', $periode->id)],
            'jabatan_id' => ['required', 'integer', Rule::exists('jabatans', 'id')->where('periode_id', $periode->id)],
            'data_anggota_id' => ['required', 'integer', 'exists:data_anggota,id',
                Rule::unique('pengurus', 'data_anggota_id')->where('periode_id', $periode->id)->ignore($ignoreId)],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ], [
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau GIF.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'data_anggota_id.required' => 'Anggota wajib dipilih.',
            'data_anggota_id.integer' => 'Anggota tidak valid.',
            'data_anggota_id.exists' => 'Anggota tidak ditemukan.',
            'data_anggota_id.unique' => 'Anggota ini sudah menjadi pengurus di periode ini.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'jabatan_id.integer' => 'Jabatan tidak valid.',
            'jabatan_id.exists' => 'Jabatan tidak ditemukan pada periode ini.',
            'bidang_id.required' => 'Bidang wajib dipilih.',
            'bidang_id.integer' => 'Bidang tidak valid.',
            'bidang_id.exists' => 'Bidang tidak ditemukan pada periode ini.',
        ]);

        $this->pastikanMuat($periode->bidangs()->findOrFail($data['bidang_id']), $ignoreId);

        unset($data['foto']);

        return $data;
    }

    public function store(Request $request, Periode $periode)
    {
        $data = $this->validated($request, $periode);

        if ($request->hasFile('foto')) {
            $data['foto'] = FileUpload::simpan($request->file('foto'), 'pengurus');
        }

        $periode->pengurus()->create($data);

        return response()->json(['status' => true, 'message' => 'Pengurus berhasil ditambahkan.']);
    }

    public function show(Periode $periode, $id)
    {
        $p = $periode->pengurus()->with('anggota:id,nama,no_anggota')->findOrFail($id);

        return response()->json([
            'id' => $p->id,
            'jabatan_id' => $p->jabatan_id,
            'bidang_id' => $p->bidang_id,
            'data_anggota_id' => $p->data_anggota_id,
            'nama' => $p->anggota->nama,
            'no_anggota' => $p->anggota->no_anggota,
            'foto' => $p->foto,
        ]);
    }

    public function update(Request $request, Periode $periode, $id)
    {
        $pengurus = $periode->pengurus()->findOrFail($id);
        $data = $this->validated($request, $periode, $pengurus->id);
        $fotoLama = $pengurus->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = FileUpload::simpan($request->file('foto'), 'pengurus');
        } elseif ($request->boolean('hapus_foto')) {
            $data['foto'] = null;
        }

        $pengurus->update($data);

        if ($fotoLama && $fotoLama !== $pengurus->foto) {
            FileUpload::hapus($fotoLama);
        }

        return response()->json(['status' => true, 'message' => 'Pengurus berhasil diperbarui.']);
    }

    public function destroy(Periode $periode, $id)
    {
        $pengurus = $periode->pengurus()->findOrFail($id);
        $pengurus->delete();

        if ($pengurus->foto) {
            FileUpload::hapus($pengurus->foto);
        }

        return response()->json(['status' => true, 'message' => 'Pengurus berhasil dihapus.']);
    }

    /**
     * Reshuffle: satu orang atau beberapa sekaligus (misalnya rotasi A→C, B→A, C→B).
     * Kuota bidang dicek pada susunan akhir, jadi rotasi antar bidang yang penuh tetap bisa.
     */
    public function reshuffle(Request $request, Periode $periode)
    {
        $data = $request->validate([
            'perpindahan' => ['required', 'array', 'min:1'],
            'perpindahan.*.id' => ['required', 'integer', 'distinct', Rule::exists('pengurus', 'id')->where('periode_id', $periode->id)],
            'perpindahan.*.bidang_id' => ['required', 'integer', Rule::exists('bidangs', 'id')->where('periode_id', $periode->id)],
            'perpindahan.*.jabatan_id' => ['required', 'integer', Rule::exists('jabatans', 'id')->where('periode_id', $periode->id)],
        ] + $this->aturanMutasi(), [
            'perpindahan.required' => 'Pilih pengurus yang dipindah.',
            'perpindahan.*.id.distinct' => 'Satu pengurus hanya boleh muncul sekali.',
            'perpindahan.*.id.exists' => 'Pengurus tidak ditemukan pada periode ini.',
            'perpindahan.*.bidang_id.required' => 'Bidang tujuan wajib dipilih.',
            'perpindahan.*.bidang_id.exists' => 'Bidang tidak ditemukan pada periode ini.',
            'perpindahan.*.jabatan_id.required' => 'Jabatan tujuan wajib dipilih.',
            'perpindahan.*.jabatan_id.exists' => 'Jabatan tidak ditemukan pada periode ini.',
        ] + $this->pesanMutasi());

        $pengurus = $periode->pengurus()->with('jabatan', 'bidang', 'anggota')
            ->whereIn('id', array_column($data['perpindahan'], 'id'))->get()->keyBy('id');

        $pindah = collect($data['perpindahan'])->filter(fn ($r) => (int) $r['bidang_id'] !== $pengurus[$r['id']]->bidang_id
            || (int) $r['jabatan_id'] !== $pengurus[$r['id']]->jabatan_id);

        if ($pindah->isEmpty()) {
            throw ValidationException::withMessages(['perpindahan' => 'Belum ada yang berubah posisi.']);
        }

        // Hitung isi tiap bidang setelah semua perpindahan.
        $bidangs = $periode->bidangs()->withCount('pengurus')->get()->keyBy('id');
        $akhir = $bidangs->map->pengurus_count->all();
        foreach ($pindah as $r) {
            $akhir[$pengurus[$r['id']]->bidang_id]--;
            $akhir[(int) $r['bidang_id']]++;
        }

        $lewat = $bidangs->filter(fn ($b) => $b->jumlah_anggota !== null
            && $akhir[$b->id] > $b->jumlah_anggota && $akhir[$b->id] > $b->pengurus_count);

        if ($lewat->isNotEmpty()) {
            throw ValidationException::withMessages(['perpindahan' => $lewat->map(fn ($b) => "{$b->nama} akan berisi {$akhir[$b->id]} orang, melebihi kuota {$b->jumlah_anggota}. Pindahkan juga salah satu pengurusnya ke bidang lain.")->values()->all()]);
        }

        $jabatans = $periode->jabatans()->pluck('nama', 'id');

        DB::transaction(function () use ($request, $pindah, $pengurus, $bidangs, $jabatans, $data) {
            foreach ($pindah as $r) {
                $p = $pengurus[$r['id']];
                $this->catatMutasi($request, $p, 'reshuffle', $bidangs[$r['bidang_id']]->nama . ' · ' . $jabatans[$r['jabatan_id']], $data);
                $p->update(['bidang_id' => (int) $r['bidang_id'], 'jabatan_id' => (int) $r['jabatan_id']]);
            }
        });

        return response()->json(['status' => true, 'message' => $pindah->count() > 1
            ? "Reshuffle {$pindah->count()} pengurus berhasil disimpan." : 'Reshuffle berhasil disimpan.']);
    }

    /** PAW: posisi tetap, orangnya diganti anggota baru. */
    public function paw(Request $request, Periode $periode, $id)
    {
        $pengurus = $periode->pengurus()->with('jabatan', 'bidang', 'anggota')->findOrFail($id);

        $data = $request->validate([
            'data_anggota_id' => ['required', 'integer', 'exists:data_anggota,id',
                Rule::unique('pengurus', 'data_anggota_id')->where('periode_id', $periode->id)],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ] + $this->aturanMutasi(), [
            'data_anggota_id.required' => 'Anggota pengganti wajib dipilih.',
            'data_anggota_id.exists' => 'Anggota tidak ditemukan.',
            'data_anggota_id.unique' => 'Anggota ini sudah menjadi pengurus di periode ini. Pakai reshuffle untuk memindahkannya.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau GIF.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ] + $this->pesanMutasi());

        $fotoLama = $pengurus->foto;
        $pengganti = DataAnggota::findOrFail($data['data_anggota_id']);

        DB::transaction(function () use ($request, $pengurus, $pengganti, $data) {
            $this->catatMutasi($request, $pengurus, 'paw', $this->posisi($pengurus), $data, $pengganti->nama);
            $pengurus->update([
                'data_anggota_id' => $pengganti->id,
                'foto' => $request->hasFile('foto') ? FileUpload::simpan($request->file('foto'), 'pengurus') : null,
            ]);
        });

        if ($fotoLama) {
            FileUpload::hapus($fotoLama);
        }

        return response()->json(['status' => true, 'message' => "PAW berhasil: {$pengurus->anggota->nama} digantikan {$pengganti->nama}."]);
    }

    public function riwayat(Periode $periode)
    {
        $data = PengurusMutasi::where('periode_id', $periode->id)->with('user:id,name')
            ->orderByDesc('tanggal')->orderByDesc('id')->get()
            ->map(fn ($m) => [
                'jenis' => $m->jenis,
                'nama' => $m->nama,
                'nama_pengganti' => $m->nama_pengganti,
                'posisi_lama' => $m->posisi_lama,
                'posisi_baru' => $m->posisi_baru,
                'tanggal' => $m->tanggal->toDateString(),
                'alasan' => $m->alasan,
                'oleh' => $m->user?->name,
            ]);

        return response()->json(['data' => $data]);
    }

    // ponytail: tanpa lock, dua penyimpanan serentak bisa melewati batas; pakai lockForUpdate kalau pengisinya banyak.
    private function pastikanMuat(Bidang $bidang, ?int $kecuali = null): void
    {
        $terisi = $bidang->pengurus()->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))->count();

        if ($bidang->jumlah_anggota !== null && $terisi >= $bidang->jumlah_anggota) {
            throw ValidationException::withMessages([
                'bidang_id' => "{$bidang->nama} sudah penuh ({$bidang->jumlah_anggota} orang). Pindahkan juga salah satu pengurusnya lewat Reshuffle.",
            ]);
        }
    }

    private function posisi(Pengurus $p): string
    {
        return ($p->bidang?->nama ?? '-') . ' · ' . $p->jabatan->nama;
    }

    private function catatMutasi(Request $request, Pengurus $p, string $jenis, string $posisiBaru, array $data, ?string $pengganti = null): void
    {
        PengurusMutasi::create([
            'periode_id' => $p->periode_id,
            'pengurus_id' => $p->id,
            'jenis' => $jenis,
            'nama' => $p->anggota->nama,
            'nama_pengganti' => $pengganti,
            'posisi_lama' => $this->posisi($p),
            'posisi_baru' => $posisiBaru,
            'tanggal' => $data['tanggal'],
            'alasan' => $data['alasan'],
            'user_id' => $request->user()->id,
        ]);
    }

    private function aturanMutasi(): array
    {
        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'alasan' => ['required', 'string', 'max:500'],
        ];
    }

    private function pesanMutasi(): array
    {
        return [
            'tanggal.required' => 'Tanggal berlaku wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'alasan.required' => 'Alasan wajib diisi.',
            'alasan.max' => 'Alasan maksimal 500 karakter.',
        ];
    }
}
