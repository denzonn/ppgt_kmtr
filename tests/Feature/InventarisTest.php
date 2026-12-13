<?php

use App\Models\Inventaris;
use App\Models\InventarisRiwayat;
use App\Models\Periode;
use App\Models\User;

function isianBarang(array $kondisi, array $tambahan = []): array
{
    return $tambahan + ['jenis' => 'PPL', 'nama' => 'Kursi', 'tanggal_perolehan' => '2026-01-01', 'harga' => 1000, 'kondisi' => $kondisi];
}

beforeEach(function () {
    Illuminate\Support\Facades\Storage::fake('public');
    $this->admin = User::factory()->admin()->create();
    $this->lama = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $this->url = "/kepengurusan/{$this->lama->id}/inventaris";
});

test('tambah, ubah kondisi, dan hapus tercatat di riwayat periode beserta laporannya', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 10])))->assertOk();
    $item = Inventaris::first();

    // Perubahan data barang tanpa perubahan kondisi tetap dicatat (inventaris diwariskan antarperiode).
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 10], ['nama' => 'Kursi Lipat']))->assertOk();
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 7, 'Rusak' => 2, 'Hilang' => 1], ['keterangan' => 'Retreat']))->assertOk();

    $this->actingAs($this->admin)->deleteJson("{$this->url}/{$item->id}")->assertUnprocessable()->assertJsonValidationErrors('keterangan');
    $this->actingAs($this->admin)->deleteJson("{$this->url}/{$item->id}", ['keterangan' => 'Dibuang'])->assertOk();

    expect(InventarisRiwayat::orderBy('id')->pluck('aksi')->all())->toBe(['ditambah', 'diubah', 'diubah', 'dihapus']);
    expect(InventarisRiwayat::where('aksi', 'diubah')->first()->perubahan)->toEqual(['nama' => ['lama' => 'Kursi', 'baru' => 'Kursi Lipat']]);
    expect(InventarisRiwayat::where('aksi', 'diubah')->latest('id')->first())
        ->kondisi_sebelum->toBe(['Baik' => 10])
        ->keterangan->toBe('Retreat');

    $res = $this->actingAs($this->admin)->getJson("{$this->url}/data")->assertOk();
    expect($res->json('total'))->toBe(0);
    expect($res->json('laporan'))->toEqual(['ditambah' => 1, 'dihapus' => 1, 'perubahan' => ['Baik' => -3, 'Rusak' => 2, 'Hilang' => 1]]);

    // Barang terhapus tetap ada dan riwayatnya bisa dibuka.
    expect($this->actingAs($this->admin)->getJson("{$this->url}/data?status=dihapus")->json('data.0.id'))->toBe($item->id);
    expect($this->actingAs($this->admin)->getJson("{$this->url}/riwayat?inventaris={$item->id}")->json('*.aksi'))
        ->toBe(['dihapus', 'diubah', 'diubah', 'ditambah']);
});

test('periode lama hanya bisa melihat setelah ada periode baru, barangnya lanjut ke periode baru', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 5])))->assertOk();
    $item = Inventaris::first();

    $baru = Periode::create(['tahun_mulai' => 2025, 'tahun_selesai' => 2027]);
    $urlBaru = "/kepengurusan/{$baru->id}/inventaris";

    $this->actingAs($this->admin)->get($this->url)->assertOk()->assertSee('hanya bisa dilihat')->assertDontSee('id="btnTambahInventaris"', false);
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 1])))->assertForbidden();
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 1]))->assertForbidden();
    $this->actingAs($this->admin)->deleteJson("{$this->url}/{$item->id}", ['keterangan' => 'x'])->assertForbidden();

    expect($this->actingAs($this->admin)->getJson("{$urlBaru}/data")->json('data.0.id'))->toBe($item->id);
    $this->actingAs($this->admin)->putJson("{$urlBaru}/{$item->id}", isianBarang(['Baik' => 4, 'Hilang' => 1], ['keterangan' => 'Hilang']))->assertOk();

    // Perubahan masuk ke laporan periode baru, laporan periode lama tetap utuh.
    expect($this->actingAs($this->admin)->getJson("{$urlBaru}/data")->json('laporan.perubahan'))->toEqual(['Baik' => -1, 'Hilang' => 1]);
    expect($this->actingAs($this->admin)->getJson("{$this->url}/data")->json('laporan'))->toEqual(['ditambah' => 1, 'dihapus' => 0, 'perubahan' => []]);
});

test('barang terhapus tidak bisa dipinjam dan kodenya tidak dipakai ulang', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 5])))->assertOk();
    $item = Inventaris::first();
    $this->actingAs($this->admin)->deleteJson("{$this->url}/{$item->id}", ['keterangan' => 'Dibuang'])->assertOk();

    $this->get('/peminjaman')->assertOk()->assertDontSee($item->kode_inventaris);
    $this->postJson('/peminjaman', ['nama_peminjam' => 'Budi', 'inventaris' => [['id' => $item->id, 'jumlah' => 1]]])
        ->assertJsonValidationErrors('inventaris.0.id');

    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 1])))->assertOk();
    expect(Inventaris::latest('id')->first()->kode_inventaris)->toStartWith('002/PPL/');
});

test('kondisi di luar daftar ditolak', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Bagus' => 5])))->assertJsonValidationErrors('kondisi');
});

test('riwayat inventaris hanya untuk admin', function () {
    $pengurus = User::factory()->untukPeriode($this->lama)->create();
    $this->actingAs($pengurus)->get($this->url)->assertOk()->assertDontSee('id="btnRiwayatPeriode"', false);
    $this->actingAs($pengurus)->getJson("{$this->url}/riwayat")->assertForbidden();
    expect($this->actingAs($pengurus)->getJson("{$this->url}/data")->json('laporan'))->toBeNull();
    $this->actingAs($this->admin)->get($this->url)->assertSee('id="btnRiwayatPeriode"', false);
});

test('daftar inventaris bisa dipisah barang rusak dan hilang', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 8, 'Rusak' => 2], ['nama' => 'Kain Serbet', 'keterangan' => 'Sobek'])))->assertOk();
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 4, 'Hilang' => 1], ['nama' => 'Gelas', 'keterangan' => 'Hilang'])))->assertOk();
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 5], ['nama' => 'Meja'])))->assertOk();

    expect($this->actingAs($this->admin)->getJson("{$this->url}/data?status=rusak")->json('data.*.nama'))->toBe(['Kain Serbet']);
    expect($this->actingAs($this->admin)->getJson("{$this->url}/data?status=hilang")->json('data.*.nama'))->toBe(['Gelas']);
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Rusak' => 2], ['nama' => 'Piring', 'keterangan' => 'Pecah'])))->assertOk();
    expect($this->actingAs($this->admin)->getJson("{$this->url}/data?status=baik")->json('data.*.nama'))->toEqualCanonicalizing(['Kain Serbet', 'Gelas', 'Meja']);
    expect($this->actingAs($this->admin)->getJson("{$this->url}/data")->json('stats.tab'))
        ->toEqual(['baik' => 3, 'rusak' => 2, 'hilang' => 1, 'dihapus' => 0]);
});

test('keterangan wajib saat ada kurang baik, rusak, atau hilang', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 8, 'Rusak' => 2])))->assertJsonValidationErrors('keterangan');
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 10])))->assertOk();
    $item = Inventaris::first();

    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 9, 'Kurang Baik' => 1]))->assertJsonValidationErrors('keterangan');
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 9, 'Hilang' => 1], ['keterangan' => 'Tertinggal di retreat']))->assertOk();

    // Edit nama saja tidak perlu keterangan lagi.
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 9, 'Hilang' => 1], ['nama' => 'Kursi Plastik']))->assertOk();
});

test('jumlah rusak dan hilang tidak bisa dikurangi lagi', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 7, 'Rusak' => 2, 'Hilang' => 1], ['keterangan' => 'Pecah'])))->assertOk();
    $item = Inventaris::first();

    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 9, 'Hilang' => 1], ['keterangan' => 'Diperbaiki']))
        ->assertJsonValidationErrors('kondisi.Rusak');
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 8, 'Rusak' => 2], ['keterangan' => 'Ketemu']))
        ->assertJsonValidationErrors('kondisi.Hilang');
    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 6, 'Rusak' => 3, 'Hilang' => 1], ['keterangan' => 'Patah lagi']))->assertOk();
});

test('keterangan saja tetap tersimpan dan tampil di daftar', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 9, 'Hilang' => 1], ['keterangan' => 'Hilang di gudang'])))->assertOk();
    $item = Inventaris::first();

    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Baik' => 9, 'Hilang' => 1], ['keterangan' => 'Sudah dilaporkan ke ketua']))->assertOk();

    expect(InventarisRiwayat::latest('id')->value('keterangan'))->toBe('Sudah dilaporkan ke ketua');
    $this->actingAs($this->admin)->getJson("{$this->url}/data")->assertJsonPath('data.0.keterangan_terakhir', 'Sudah dilaporkan ke ketua');
});

test('barang yang semua unitnya rusak atau hilang tidak bisa diedit lagi', function () {
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Rusak' => 6, 'Hilang' => 6], ['keterangan' => 'Banjir'])))->assertOk();
    $item = Inventaris::first();

    $this->actingAs($this->admin)->putJson("{$this->url}/{$item->id}", isianBarang(['Rusak' => 6, 'Hilang' => 6], ['nama' => 'Kursi Baru']))
        ->assertUnprocessable()->assertJsonPath('message', 'Semua unit barang ini sudah rusak atau hilang, jadi hanya bisa dilihat.');
    expect($item->fresh()->nama)->toBe('Kursi');
});

test('foto wajib untuk barang baru dan barang lama yang belum punya foto', function () {
    $this->actingAs($this->admin)->postJson($this->url, isianBarang(['Baik' => 5]))->assertJsonValidationErrors('foto');

    $lama = Inventaris::create(['kode_inventaris' => '001/PPL/1111', 'jenis' => 'PPL', 'nama' => 'Kursi', 'tanggal_perolehan' => '2026-01-01', 'harga' => 1000]);
    $this->actingAs($this->admin)->putJson("{$this->url}/{$lama->id}", isianBarang(['Baik' => 5]))->assertJsonValidationErrors('foto');

    // Barang yang sudah punya foto boleh diedit tanpa unggah ulang.
    $this->actingAs($this->admin)->postJson($this->url, denganFoto(isianBarang(['Baik' => 5], ['nama' => 'Meja'])))->assertOk();
    $meja = Inventaris::firstWhere('nama', 'Meja');
    $this->actingAs($this->admin)->putJson("{$this->url}/{$meja->id}", isianBarang(['Baik' => 5], ['nama' => 'Meja Lipat']))->assertOk();
});
