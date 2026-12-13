<?php

namespace App\Http\Controllers\Kepengurusan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Periode;
use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProgramKerjaController extends Controller
{
    public function index(Periode $periode)
    {
        return view('pages.admin.program-kerja', [
            'periode' => $periode,
            'bidangs' => $periode->bidangs()->orderBy('id')->get(['id', 'nama']),
            'tahuns' => range($periode->tahun_mulai, $periode->tahun_selesai),
            'tahunBerjalan' => $periode->tahunBerjalan(),
            'tahunDepan' => $this->tahunDepan($periode),
        ]);
    }

    public function getData(Request $request, Periode $periode)
    {
        $query = ProgramKerja::milikPeriode($periode)
            ->when($request->filled('tahun'), fn ($q) => $q->where('tahun', (int) $request->input('tahun')))
            ->when($request->filled('bidang_id'), fn ($q) => $q->where('bidang_id', (int) $request->input('bidang_id')));

        // Dihitung dari semua hasil saringan, bukan hanya halaman yang tampil.
        $kegiatan = Kegiatan::whereIn('program_kerja_id', (clone $query)->select('id'));

        $paginator = $query
            ->with(['bidang:id,nama', 'kegiatans'])
            ->orderBy('bidang_id')
            ->orderByDesc('tahun')
            ->orderBy('nama')
            ->paginate(25);

        return response()->json([
            'data' => $paginator->items(),
            'total' => $paginator->total(),
            'ringkasan' => [
                'kegiatan' => (clone $kegiatan)->count(),
                'anggaran' => (int) (clone $kegiatan)->sum('anggaran'),
            ],
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'tahun_depan' => $this->tahunDepan($periode),
        ]);
    }

    /** Bulan mulai dibukanya input program tahun berikutnya. */
    private const BULAN_BUKA_TAHUN_DEPAN = 11;

    /**
     * Program tahun berikutnya boleh diinput mulai November, asal masih dalam periode
     * dan semua bidang sudah punya program tahun berjalan.
     */
    private function tahunDepan(Periode $periode): array
    {
        $berjalan = $periode->tahunBerjalan();
        $tahun = $berjalan + 1;
        $mulai = now()->setDate($berjalan, self::BULAN_BUKA_TAHUN_DEPAN, 1)->startOfDay();

        if ($tahun > $periode->tahun_selesai) {
            return ['tahun' => $tahun, 'buka' => false, 'terakhir' => true, 'sudah_waktunya' => false, 'mulai' => $mulai->toDateString(), 'kurang' => []];
        }

        $kurang = $periode->bidangs()->orderBy('id')
            ->whereDoesntHave('programKerjas', fn ($q) => $q->where('tahun', $berjalan))
            ->pluck('nama')->all();
        $adaBidang = $periode->bidangs()->exists();
        $sudahWaktunya = now()->greaterThanOrEqualTo($mulai);

        return [
            'tahun' => $tahun,
            'buka' => $sudahWaktunya && $adaBidang && $kurang === [],
            'terakhir' => false,
            'sudah_waktunya' => $sudahWaktunya,
            'mulai' => $mulai->toDateString(),
            'kurang' => $kurang,
        ];
    }

    private function tahunBaru(Request $request, Periode $periode): int
    {
        $berjalan = $periode->tahunBerjalan();
        $tahun = $request->filled('tahun') ? (int) $request->input('tahun') : $berjalan;

        if ($tahun === $berjalan) {
            return $tahun;
        }

        $depan = $this->tahunDepan($periode);

        if ($tahun !== $depan['tahun']) {
            throw ValidationException::withMessages(['tahun' => "Program hanya bisa diinput untuk tahun {$berjalan}" . ($depan['terakhir'] ? '.' : " atau {$depan['tahun']}.")]);
        }

        if (! $depan['buka']) {
            throw ValidationException::withMessages(['tahun' => $depan['sudah_waktunya']
                ? "Program tahun {$tahun} baru bisa diinput setelah semua bidang punya program tahun {$berjalan}. Belum: " . implode(', ', $depan['kurang']) . '.'
                : "Program tahun {$tahun} baru bisa diinput mulai 1 November {$berjalan}."]);
        }

        return $tahun;
    }

    /** Tahun program baru: tahun berjalan, atau tahun berikutnya bila sudah dibuka (lihat tahunDepan). */
    private function validated(Request $request, Periode $periode, int $tahun, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'bidang_id' => ['required', 'integer', Rule::exists('bidangs', 'id')->where('periode_id', $periode->id)],
            'nama' => ['required', 'string', 'max:255',
                Rule::unique('program_kerjas', 'nama')
                    ->where('bidang_id', $request->input('bidang_id'))
                    ->where('tahun', $tahun)
                    ->ignore($ignoreId)],
        ], ['bidang_id.required' => 'Bidang wajib dipilih.',
            'bidang_id.integer' => 'Bidang tidak valid.',
            'bidang_id.exists' => 'Bidang tidak ditemukan pada periode ini.',
            'nama.required' => 'Nama program wajib diisi.',
            'nama.max' => 'Nama program maksimal 255 karakter.',
            'nama.unique' => 'Program dengan nama tersebut sudah ada pada bidang dan tahun ini.']);

        return $data + ['tahun' => $tahun];
    }

    public function store(Request $request, Periode $periode)
    {
        try {
            $tahun = $this->tahunBaru($request, $periode);
        } catch (ValidationException $e) {
            // Kesalahan isian (bidang, nama) dilaporkan dulu, baru soal tahun.
            $this->validated($request, $periode, $periode->tahunBerjalan());
            throw $e;
        }

        ProgramKerja::create($this->validated($request, $periode, $tahun));

        return response()->json(['status' => true, 'message' => 'Program kerja berhasil ditambahkan.']);
    }

    public function show(Periode $periode, $id)
    {
        return response()->json(ProgramKerja::milikPeriode($periode)->findOrFail($id));
    }

    public function update(Request $request, Periode $periode, $id)
    {
        $program = ProgramKerja::milikPeriode($periode)->findOrFail($id);
        $program->update($this->validated($request, $periode, $program->tahun, $program->id));

        return response()->json(['status' => true, 'message' => 'Program kerja berhasil diperbarui.']);
    }

    public function destroy(Periode $periode, $id)
    {
        $program = ProgramKerja::milikPeriode($periode)->findOrFail($id);

        if ($program->kegiatans()->exists()) {
            return response()->json(['status' => false, 'message' => 'Program kerja tidak bisa dihapus karena masih memiliki kegiatan.'], 422);
        }

        $program->delete();

        return response()->json(['status' => true, 'message' => 'Program kerja berhasil dihapus.']);
    }
}
