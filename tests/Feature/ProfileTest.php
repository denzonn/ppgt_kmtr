<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

test('halaman profil terbuka dan ada di menu akun', function () {
    $user = User::factory()->create(['name' => 'Budi Profil']);

    $this->actingAs($user)->get('/profil')->assertOk()->assertSee('Budi Profil')->assertSee('Ganti Password');
    $this->actingAs($user)->get('/profil')->assertSee('href="' . route('profile.edit') . '"', false);
});

test('profil butuh login', function () {
    $this->get('/profil')->assertRedirect('/login');
});

test('nama, email, dan foto bisa diubah lalu fotonya dihapus', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)->put('/profil', [
        'name' => 'Nama Baru',
        'email' => 'baru@contoh.com',
        'foto' => UploadedFile::fake()->image('saya.jpg'),
    ])->assertSessionHasNoErrors()->assertRedirect('/profil');

    $user->refresh();
    expect($user->name)->toBe('Nama Baru')->and($user->email)->toBe('baru@contoh.com')->and($user->foto)->not->toBeNull();
    Storage::disk('public')->assertExists(\App\Support\FileUpload::path($user->foto));

    $path = \App\Support\FileUpload::path($user->foto);
    $this->actingAs($user)->put('/profil', ['name' => 'Nama Baru', 'email' => 'baru@contoh.com', 'hapus_foto' => 1]);

    expect($user->fresh()->foto)->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('email yang dipakai akun lain ditolak', function () {
    User::factory()->create(['email' => 'dipakai@contoh.com']);
    $user = User::factory()->create();

    $this->actingAs($user)->from('/profil')
        ->put('/profil', ['name' => 'X', 'email' => 'dipakai@contoh.com'])
        ->assertSessionHasErrors(['email' => 'Email ini sudah dipakai akun lain.']);
});

test('ganti password memperbarui password yang dilihat admin juga', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from('/profil')->put('/password', [
        'current_password' => 'password',
        'password' => 'rahasia-baru',
        'password_confirmation' => 'rahasia-baru',
    ])->assertSessionHasNoErrors()->assertRedirect('/profil');

    expect(Hash::check('rahasia-baru', $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->password_view)->toBe('rahasia-baru');
});

test('password lama yang salah ditolak', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from('/profil')->put('/password', [
        'current_password' => 'salah',
        'password' => 'rahasia-baru',
        'password_confirmation' => 'rahasia-baru',
    ])->assertSessionHasErrorsIn('updatePassword', ['current_password' => 'Password lama salah.']);
});
