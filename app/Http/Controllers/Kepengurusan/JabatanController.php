<?php

namespace App\Http\Controllers\Kepengurusan;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Jabatan hanya nama (Ketua, Sekretaris, ...) per periode; bidangnya dipilih saat menetapkan pengurus. */
class JabatanController extends Controller
{
    public function index(Periode $periode)
    {
        return view('pages.admin.jabatan', ['periode' => $periode]);
    }

    /** Semua jabatan periode ini beserta nama pengurusnya (jumlah jabatan per periode kecil, jadi tanpa paginasi). */
    public function getData(Periode $periode)
    {
        $data = $periode->jabatans()
            ->with(['pengurus' => fn ($q) => $q->with('anggota:id,nama')->orderBy('id')])
            ->orderBy('nama')
            ->get()
            ->map(fn ($j) => [
                'id' => $j->id,
                'nama' => $j->nama,
                'pengurus' => $j->pengurus->map(fn ($p) => $p->anggota?->nama)->filter()->values(),
            ]);

        return response()->json([
            'data' => $data,
            'total' => $data->count(),
            'terisi' => $data->filter(fn ($j) => $j['pengurus']->isNotEmpty())->count(),
        ]);
    }

    private function validated(Request $request, Periode $periode, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255',
                Rule::unique('jabatans', 'nama')->where('periode_id', $periode->id)->ignore($ignoreId)],
        ], [
            'nama.required' => 'Nama jabatan wajib diisi.',
            'nama.max' => 'Nama jabatan maksimal 255 karakter.',
            'nama.unique' => 'Jabatan dengan nama tersebut sudah ada pada periode ini.',
        ]);
    }

    public function store(Request $request, Periode $periode)
    {
        $periode->jabatans()->create($this->validated($request, $periode));

        return response()->json(['status' => true, 'message' => 'Jabatan berhasil ditambahkan.']);
    }

    public function show(Periode $periode, $id)
    {
        return response()->json($periode->jabatans()->findOrFail($id));
    }

    public function update(Request $request, Periode $periode, $id)
    {
        $jabatan = $periode->jabatans()->findOrFail($id);
        $jabatan->update($this->validated($request, $periode, $jabatan->id));

        return response()->json(['status' => true, 'message' => 'Jabatan berhasil diperbarui.']);
    }

    public function destroy(Periode $periode, $id)
    {
        $item = $periode->jabatans()->findOrFail($id);

        if ($item->pengurus()->exists()) {
            return response()->json(['status' => false, 'message' => 'Jabatan tidak bisa dihapus karena sudah dipakai pengurus.'], 422);
        }

        $item->delete();

        return response()->json(['status' => true, 'message' => 'Jabatan berhasil dihapus.']);
    }
}
