<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jemaat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JemaatController extends Controller
{
    // Tabel yang memakai jemaat; jemaat yang masih dipakai tidak boleh dihapus.
    private const DIPAKAI = [
        'data_anggota' => 'anggota',
        'users' => 'akun',
        'jemaat_bidang' => 'bidang jemaat',
        'kelompok' => 'kelompok',
        'artikels' => 'artikel',
        'pemilihan' => 'pemilihan',
        'pemilihan_peserta' => 'peserta pemilihan',
    ];

    public function index()
    {
        return view('pages.admin.jemaat');
    }

    public function getData()
    {
        return response()->json(
            Jemaat::withCount(['anggota', 'users'])->orderBy('nama')->get(['id', 'nama'])
        );
    }

    private function validated(Request $request, ?Jemaat $jemaat = null): array
    {
        $request->merge(['nama' => trim(preg_replace('/\s+/', ' ', (string) $request->input('nama')))]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('jemaat', 'nama')->ignore($jemaat)],
        ], [
            'nama.required' => 'Nama jemaat wajib diisi.',
            'nama.max' => 'Nama jemaat maksimal 255 karakter.',
            'nama.unique' => 'Jemaat dengan nama tersebut sudah ada.',
        ]);
    }

    public function store(Request $request)
    {
        Jemaat::create($this->validated($request));

        return response()->json(['message' => 'Jemaat berhasil ditambahkan.']);
    }

    public function update(Request $request, Jemaat $jemaat)
    {
        $jemaat->update($this->validated($request, $jemaat));

        return response()->json(['message' => 'Jemaat berhasil diperbarui.']);
    }

    public function destroy(Jemaat $jemaat)
    {
        foreach (self::DIPAKAI as $tabel => $label) {
            if (DB::table($tabel)->where('jemaat_id', $jemaat->id)->exists()) {
                return response()->json(['message' => "Jemaat ini masih punya data {$label}, jadi tidak bisa dihapus."], 422);
            }
        }

        $jemaat->delete();

        return response()->json(['message' => 'Jemaat berhasil dihapus.']);
    }
}
