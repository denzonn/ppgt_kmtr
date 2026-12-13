<?php

use App\Models\Bidang;
use App\Models\DataAnggota;
use App\Models\Jemaat;
use App\Models\Pengurus;
use App\Models\Periode;
use App\Models\User;

test('bidang periode lain tidak bisa dibuka lewat periode sendiri', function () {
    $a = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $milikB = $b->bidangs()->create(['nama' => 'Spiritualitas']);
    $user = User::factory()->untukPeriode($a)->create();
    $this->actingAs($user)->getJson("/kepengurusan/{$a->id}/bidang/{$milikB->id}")->assertNotFound();
    $this->actingAs($user)->deleteJson("/kepengurusan/{$a->id}/bidang/{$milikB->id}")->assertNotFound();
});

test('nama bidang boleh sama antarperiode tapi unik dalam periode', function () {
    $a = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $admin = User::factory()->admin()->create();
    $data = ['nama' => 'Umum', 'jumlah_anggota' => 4];
    $this->actingAs($admin)->postJson("/kepengurusan/{$a->id}/bidang", $data)->assertOk();
    $this->actingAs($admin)->postJson("/kepengurusan/{$a->id}/bidang", $data)->assertUnprocessable();
    $this->actingAs($admin)->postJson("/kepengurusan/{$b->id}/bidang", $data)->assertOk();
});

test('jumlah anggota bidang wajib angka minimal 1', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $admin = User::factory()->admin()->create();
    foreach ([null, 0, 'empat', 1000] as $nilai) {
        $this->actingAs($admin)->postJson("/kepengurusan/{$p->id}/bidang", ['nama' => 'Umum', 'jumlah_anggota' => $nilai])
            ->assertUnprocessable()->assertJsonValidationErrors('jumlah_anggota');
    }
    $this->actingAs($admin)->postJson("/kepengurusan/{$p->id}/bidang", ['nama' => 'Umum', 'jumlah_anggota' => '4'])->assertOk();
    expect(Bidang::first()->jumlah_anggota)->toBe(4);
});

test('jumlah anggota tidak bisa lebih kecil dari pengurus yang sudah ada', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = $p->bidangs()->create(['nama' => 'Umum', 'jumlah_anggota' => 4]);
    $j = $p->jabatans()->create(['nama' => 'Anggota']);
    $jemaat = Jemaat::create(['nama' => 'Jemaat Satu']);
    foreach (['Budi', 'Ani'] as $nama) {
        $a = DataAnggota::create(['jemaat_id' => $jemaat->id, 'nama' => $nama]);
        Pengurus::create(['periode_id' => $p->id, 'jabatan_id' => $j->id, 'bidang_id' => $b->id, 'data_anggota_id' => $a->id]);
    }
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->putJson("/kepengurusan/{$p->id}/bidang/{$b->id}", ['nama' => 'Umum', 'jumlah_anggota' => 1])
        ->assertUnprocessable()->assertJsonValidationErrors('jumlah_anggota');
    $this->actingAs($admin)->putJson("/kepengurusan/{$p->id}/bidang/{$b->id}", ['nama' => 'Umum', 'jumlah_anggota' => 2])->assertOk();
    $this->actingAs($admin)->getJson("/kepengurusan/{$p->id}/bidang/data")
        ->assertJsonPath('data.0.pengurus_count', 2)->assertJsonPath('data.0.jumlah_anggota', 2);
});

test('periode yang punya bidang tidak bisa dihapus', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $p->bidangs()->create(['nama' => 'Umum']);
    $this->actingAs(User::factory()->admin()->create())->deleteJson("/periode/{$p->id}")->assertUnprocessable();
});

test('jabatan cukup nama, unik dalam satu periode tapi boleh sama antarperiode', function () {
    $a = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->postJson("/kepengurusan/{$a->id}/jabatan", ['nama' => 'Ketua'])->assertOk();
    $this->actingAs($admin)->postJson("/kepengurusan/{$a->id}/jabatan", ['nama' => 'Ketua'])
        ->assertUnprocessable()->assertJsonValidationErrors('nama');
    $this->actingAs($admin)->postJson("/kepengurusan/{$b->id}/jabatan", ['nama' => 'Ketua'])->assertOk();
    $this->actingAs($admin)->postJson("/kepengurusan/{$a->id}/jabatan", ['nama' => ''])
        ->assertUnprocessable()->assertJsonValidationErrors('nama');

    $this->actingAs($admin)->getJson("/kepengurusan/{$a->id}/jabatan/data")
        ->assertJsonCount(1, 'data')->assertJsonPath('data.0.nama', 'Ketua')->assertJsonPath('data.0.pengurus', [])->assertJsonPath('terisi', 0)
        ->assertJsonMissingPath('data.0.bidang_id');
});

test('nama jabatan yang sudah dipakai pengurus tetap bisa diubah', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $umum = $p->bidangs()->create(['nama' => 'Umum']);
    $j = $p->jabatans()->create(['nama' => 'Ketua']);
    $a = DataAnggota::create(['jemaat_id' => Jemaat::create(['nama' => 'Jemaat Satu'])->id, 'nama' => 'Budi']);
    Pengurus::create(['periode_id' => $p->id, 'jabatan_id' => $j->id, 'bidang_id' => $umum->id, 'data_anggota_id' => $a->id]);

    $this->actingAs(User::factory()->admin()->create())
        ->putJson("/kepengurusan/{$p->id}/jabatan/{$j->id}", ['nama' => 'Ketua Umum'])->assertOk();
    expect($j->fresh()->nama)->toBe('Ketua Umum');
});

test('bidang yang masih punya pengurus tidak bisa dihapus', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = $p->bidangs()->create(['nama' => 'Umum']);
    $j = $p->jabatans()->create(['nama' => 'Ketua']);
    $a = DataAnggota::create(['jemaat_id' => Jemaat::create(['nama' => 'Jemaat Satu'])->id, 'nama' => 'Budi']);
    Pengurus::create(['periode_id' => $p->id, 'jabatan_id' => $j->id, 'bidang_id' => $b->id, 'data_anggota_id' => $a->id]);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->deleteJson("/kepengurusan/{$p->id}/bidang/{$b->id}")->assertUnprocessable();

    // Jabatan tidak lagi terikat bidang, jadi bidang tanpa pengurus bisa dihapus walau jabatannya ada.
    $kosong = $p->bidangs()->create(['nama' => 'Sosial']);
    $this->actingAs($admin)->deleteJson("/kepengurusan/{$p->id}/bidang/{$kosong->id}")->assertOk();
});

test('foto bidang opsional, bisa diganti dan dihapus beserta filenya', function () {
    Illuminate\Support\Facades\Storage::fake('public');
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $admin = User::factory()->admin()->create();
    $url = "/kepengurusan/{$p->id}/bidang";

    $this->actingAs($admin)->postJson($url, ['nama' => 'Umum', 'jumlah_anggota' => 3])->assertOk();
    expect(Bidang::first()->foto)->toBeNull();

    $b = Bidang::first();
    $this->actingAs($admin)->post("{$url}/{$b->id}", ['_method' => 'PUT', 'nama' => 'Umum', 'jumlah_anggota' => 3,
        'foto' => Illuminate\Http\UploadedFile::fake()->image('umum.jpg')], ['Accept' => 'application/json'])->assertOk();
    $lama = $b->fresh()->foto;
    expect($lama)->toStartWith(asset('storage/bidang/'));
    $this->actingAs($admin)->getJson("{$url}/data")->assertJsonPath('data.0.foto', $lama);

    $this->actingAs($admin)->post("{$url}/{$b->id}", ['_method' => 'PUT', 'nama' => 'Umum', 'jumlah_anggota' => 3,
        'foto' => Illuminate\Http\UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')], ['Accept' => 'application/json'])
        ->assertUnprocessable()->assertJsonValidationErrors('foto');

    $this->actingAs($admin)->putJson("{$url}/{$b->id}", ['nama' => 'Umum', 'jumlah_anggota' => 3, 'hapus_foto' => 1])->assertOk();
    expect($b->fresh()->foto)->toBeNull();
    Illuminate\Support\Facades\Storage::disk('public')->assertMissing(\App\Support\FileUpload::path($lama));
});

test('daftar jabatan menampilkan nama pengurusnya dan ringkasan terisi', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = $p->bidangs()->create(['nama' => 'Umum']);
    $ketua = $p->jabatans()->create(['nama' => 'Ketua']);
    $p->jabatans()->create(['nama' => 'Bendahara']);
    $a = DataAnggota::create(['jemaat_id' => Jemaat::create(['nama' => 'Jemaat Satu'])->id, 'nama' => 'Sefnice']);
    Pengurus::create(['periode_id' => $p->id, 'jabatan_id' => $ketua->id, 'bidang_id' => $b->id, 'data_anggota_id' => $a->id]);

    $this->actingAs(User::factory()->admin()->create())->getJson("/kepengurusan/{$p->id}/jabatan/data")
        ->assertJsonPath('total', 2)->assertJsonPath('terisi', 1)
        ->assertJsonPath('data.0.nama', 'Bendahara')->assertJsonPath('data.0.pengurus', [])
        ->assertJsonPath('data.1.pengurus', ['Sefnice']);
});
