<?php

namespace App\Http\Controllers;

use App\Support\FileUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pages.profil', ['user' => $request->user()->load('role', 'periode', 'jemaat')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'foto' => ['nullable', 'image', 'max:2048'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.lowercase' => 'Email harus huruf kecil semua.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $isi = ['name' => $data['name'], 'email' => $data['email']];

        if ($request->hasFile('foto') || $request->boolean('hapus_foto')) {
            FileUpload::hapus($user->foto);
            $isi['foto'] = $request->hasFile('foto') ? FileUpload::simpan($request->file('foto'), 'user') : null;
        }

        $user->update($isi);

        return redirect()->route('profile.edit')->with('toast_success', 'Profil berhasil diperbarui.');
    }
}
