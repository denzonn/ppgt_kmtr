<?php

use App\Models\Artikel;
use App\Models\Inventaris;
use App\Models\InventarisKondisi;
use App\Models\Jemaat;
use App\Models\PeminjamanInventaris;
use App\Models\Periode;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->periode = Periode::create(['tahun_mulai' => now()->year - 1, 'tahun_selesai' => now()->year + 1]);
    $this->pengurus = User::factory()->untukPeriode($this->periode)->create(['role_id' => Role::firstWhere('nama', 'Pengurus Klasis')?->id ?? Role::create(['nama' => 'Pengurus Klasis', 'is_admin' => false, 'menus' => ['bidang', 'jabatan', 'pengurus', 'program_kerja', 'peminjaman', 'inventaris', 'persetujuan_artikel']])->id]);
    $this->admin = User::factory()->admin()->create();
    $this->barang = Inventaris::create(['kode_inventaris' => '001/PPL/1', 'jenis' => 'PPL', 'nama' => 'Kursi', 'tanggal_perolehan' => '2026-01-01', 'harga' => 1]);
    InventarisKondisi::create(['id_inventaris' => $this->barang->id, 'kondisi' => 'Baik', 'jumlah' => 5]);
});

function ajukanPinjam($test, int $jumlah = 2)
{
    return $test->post('/peminjaman', [
        'nama_peminjam' => 'Budi', 'asal_peminjam' => 'Jemaat Sudiang',
        'foto_pengambilan' => UploadedFile::fake()->image('a.jpg'),
        'inventaris' => [['id' => $test->barang->id, 'jumlah' => $jumlah]],
    ], ['Accept' => 'application/json']);
}

test('peminjaman publik menunggu validasi dan pengurus mendapat notifikasi', function () {
    ajukanPinjam($this)->assertOk();
    $pinjam = PeminjamanInventaris::first();

    expect($pinjam->status)->toBe('menunggu')
        ->and($this->pengurus->notifications()->count())->toBe(1)
        ->and($this->pengurus->notifications->first()->data['judul'])->toBe('Peminjaman baru perlu divalidasi')
        ->and($this->admin->notifications()->count())->toBe(0);

    // Yang menunggu ikut menahan stok, jadi sisa 3 unit.
    ajukanPinjam($this, 4)->assertUnprocessable();

    // Admin hanya melihat, pengurus yang memvalidasi.
    $this->actingAs($this->admin)->postJson("/data-peminjaman/{$pinjam->id}/setujui")->assertForbidden();
    $this->actingAs($this->pengurus)->postJson("/data-peminjaman/{$pinjam->id}/tolak")->assertJsonValidationErrors('alasan');
    $this->actingAs($this->pengurus)->postJson("/data-peminjaman/{$pinjam->id}/tolak", ['alasan' => 'Data tidak jelas'])->assertOk();
    expect($pinjam->fresh())->status->toBe('ditolak')->alasan_tolak->toBe('Data tidak jelas')->divalidasi_oleh->toBe($this->pengurus->id);

    // Yang ditolak tidak bisa divalidasi lagi dan stoknya kembali.
    $this->actingAs($this->pengurus)->postJson("/data-peminjaman/{$pinjam->id}/setujui")->assertStatus(422);
    ajukanPinjam($this, 5)->assertOk();
});

test('lonceng menampilkan, membuka, dan menandai notifikasi dibaca', function () {
    ajukanPinjam($this)->assertOk();

    $this->actingAs($this->pengurus)->get('/dashboard')->assertSee('id="tombolNotifikasi"', false);
    $res = $this->actingAs($this->pengurus)->getJson('/notifikasi')->assertJsonPath('belum_dibaca', 1);
    $this->actingAs($this->pengurus)->get('/notifikasi/'.$res->json('data.0.id'))->assertRedirect(route('peminjaman-admin', ['status' => 'menunggu']));
    $this->actingAs($this->pengurus)->getJson('/notifikasi')->assertJsonPath('belum_dibaca', 0);

    // Notifikasi milik orang lain tidak bisa dibuka.
    $this->actingAs($this->admin)->get('/notifikasi/'.$res->json('data.0.id'))->assertNotFound();
});

test('artikel dikirim dan diperiksa memberi notifikasi ke pihak yang tepat', function () {
    $jemaat = Jemaat::create(['nama' => 'Sudiang']);
    $roleJemaat = Role::create(['nama' => 'Pengurus Jemaat Uji', 'is_admin' => false, 'menus' => ['artikel']]);
    $penulis = User::factory()->create(['role_id' => $roleJemaat->id, 'jemaat_id' => $jemaat->id]);

    $this->actingAs($penulis)->post('/jemaat-saya/artikel', [
        'judul' => 'Ibadah Pemuda', 'penulis' => 'Budi', 'isi' => '<p>Isi artikel yang cukup panjang untuk lolos validasi isi.</p>',
        'foto' => UploadedFile::fake()->image('a.jpg'),
    ], ['Accept' => 'application/json'])->assertOk();

    expect($this->admin->notifications()->count())->toBe(1)
        ->and($this->pengurus->notifications()->count())->toBe(1)
        ->and($penulis->notifications()->count())->toBe(0);

    $artikel = Artikel::first();
    $this->actingAs($this->pengurus)->postJson("/persetujuan-artikel/{$artikel->id}/tolak", ['alasan' => 'Foto kurang jelas', 'versi' => $artikel->updated_at->toISOString()])->assertOk();

    expect($penulis->notifications()->first()->data)->judul->toBe('Artikel ditolak');
});

test('barang rusak atau hilang dan inventaris dihapus memberi tahu admin', function () {
    $this->barang->update(['foto' => 'http://localhost/storage/inventaris/a.jpg']);
    $url = "/kepengurusan/{$this->periode->id}/inventaris/{$this->barang->id}";
    $isian = ['jenis' => 'PPL', 'nama' => 'Kursi', 'tanggal_perolehan' => '2026-01-01', 'harga' => 1];

    $this->actingAs($this->pengurus)->putJson($url, $isian + ['kondisi' => ['Baik' => 3, 'Rusak' => 2], 'keterangan' => 'Patah'])->assertOk();
    $this->actingAs($this->pengurus)->deleteJson($url, ['keterangan' => 'Dibuang'])->assertOk();

    expect($this->admin->notifications()->pluck('data')->pluck('judul')->all())->toEqualCanonicalizing(['Barang rusak atau hilang', 'Inventaris dihapus'])
        ->and($this->pengurus->notifications()->count())->toBe(0);
});

test('periode baru memberi tahu pengurus periode lama soal serah terima', function () {
    $this->actingAs($this->admin)->postJson('/periode', ['tahun_mulai' => now()->year + 2, 'tahun_selesai' => now()->year + 4, 'bidangs' => [App\Models\Bidang::DEFAULT_NAMA[0]]])->assertOk();

    expect($this->pengurus->notifications()->first()->data['judul'])->toBe('Serah terima periode');
});
