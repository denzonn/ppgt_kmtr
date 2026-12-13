<?php

use App\Models\Absen;
use App\Models\Linktree;
use App\Models\Periode;
use App\Models\QRCodeLink;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->travelTo('2026-11-12');
    $this->lama = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $this->baru = Periode::create(['tahun_mulai' => 2026, 'tahun_selesai' => 2028]);
    $this->pengurusLama = User::factory()->untukPeriode($this->lama)->create();
    $this->pengurusBaru = User::factory()->untukPeriode($this->baru)->create();
    $this->admin = User::factory()->admin()->create();
});

function absenMilik(Periode $periode, string $nama): Absen
{
    return Absen::create(['nama' => $nama, 'token' => uniqid(), 'jabatan' => ['Anggota'], 'periode_id' => $periode->id]);
}

test('pengurus klasis mendapat menu layanan', function () {
    $this->actingAs($this->pengurusBaru)->get('/data-absen')
        ->assertOk()
        ->assertSee(route('absen.index'), false)
        ->assertSee(route('linktree.index'), false)
        ->assertSee(route('generate_qr.index'), false);
});

test('absen dan QR baru tersimpan untuk periode pembuatnya', function () {
    $this->actingAs($this->pengurusBaru)->postJson('/data-absen', ['nama' => 'Ibadah', 'jabatan' => 'Anggota'])->assertOk();
    $this->actingAs($this->pengurusBaru)->postJson('/generator-qr-link', ['nama' => 'Warta', 'link' => 'https://ppgt.id'])->assertOk();

    expect(Absen::first()->periode_id)->toBe($this->baru->id);
    expect(QRCodeLink::first()->periode_id)->toBe($this->baru->id);
});

test('pengurus hanya melihat absen dan QR periodenya sendiri', function () {
    absenMilik($this->lama, 'Absen Lama');
    absenMilik($this->baru, 'Absen Baru');
    QRCodeLink::create(['nama' => 'QR Lama', 'link' => 'https://a.id', 'periode_id' => $this->lama->id]);

    $this->actingAs($this->pengurusBaru)->getJson('/data-absen/data')
        ->assertJsonCount(1, 'data')->assertJsonPath('data.0.nama', 'Absen Baru');
    $this->actingAs($this->pengurusBaru)->getJson('/generator-qr-link/data')->assertJsonCount(0, 'data');
});

test('data periode lain tidak bisa dibuka atau diubah', function () {
    $absen = absenMilik($this->lama, 'Absen Lama');
    $qr = QRCodeLink::create(['nama' => 'QR Lama', 'link' => 'https://a.id', 'periode_id' => $this->lama->id]);

    $this->actingAs($this->pengurusBaru);
    $this->getJson("/data-absen/{$absen->id}/peserta")->assertNotFound();
    $this->putJson("/data-absen/{$absen->id}", ['nama' => 'X', 'jabatan' => 'A'])->assertNotFound();
    $this->deleteJson("/data-absen/{$absen->id}")->assertNotFound();
    $this->deleteJson("/generator-qr-link/{$qr->id}")->assertNotFound();

    expect(Absen::count())->toBe(1);
    expect(QRCodeLink::count())->toBe(1);
});

test('admin melihat semua periode dan bisa menyaring per periode', function () {
    absenMilik($this->lama, 'Absen Lama');
    absenMilik($this->baru, 'Absen Baru');

    $this->actingAs($this->admin)->getJson('/data-absen/data')
        ->assertJsonCount(2, 'data')->assertJsonPath('data.0.periode_nama', '2026-2028');
    $this->actingAs($this->admin)->getJson("/data-absen/data?periode_id={$this->lama->id}")
        ->assertJsonCount(1, 'data')->assertJsonPath('data.0.nama', 'Absen Lama');
});

test('admin hanya melihat, tidak bisa menambah, mengubah, atau menghapus', function () {
    $absen = absenMilik($this->baru, 'Absen Baru');
    $qr = QRCodeLink::create(['nama' => 'QR', 'link' => 'https://a.id', 'periode_id' => $this->baru->id]);
    $link = Linktree::create(['nama' => 'Warta', 'link' => 'https://a.id']);

    $this->actingAs($this->admin);
    $this->get('/data-absen')->assertOk()->assertDontSee('onclick="tambahAbsen()"', false);
    $this->getJson("/data-absen/{$absen->id}/peserta")->assertOk();
    $this->postJson('/data-absen', ['nama' => 'X', 'jabatan' => 'A'])->assertForbidden();
    $this->deleteJson("/data-absen/{$absen->id}")->assertForbidden();
    $this->getJson("/generator-qr-link/{$qr->id}/download")->assertOk();
    $this->deleteJson("/generator-qr-link/{$qr->id}")->assertForbidden();
    $this->deleteJson("/data-linktree/{$link->id}")->assertForbidden();

    expect(Absen::count())->toBe(1);
    expect(QRCodeLink::count())->toBe(1);
    expect(Linktree::count())->toBe(1);
});

test('periode yang sudah serah terima hanya bisa melihat datanya', function () {
    $absen = absenMilik($this->lama, 'Absen Lama');

    $this->actingAs($this->pengurusLama);
    $this->getJson('/data-absen/data')->assertJsonCount(1, 'data');
    $this->postJson('/data-absen', ['nama' => 'X', 'jabatan' => 'A'])->assertForbidden();
    $this->deleteJson("/data-absen/{$absen->id}")->assertForbidden();
});

test('linktree sama untuk semua periode dan hanya diubah periode berjalan', function () {
    Linktree::create(['nama' => 'Warta', 'link' => 'https://a.id']);

    $this->actingAs($this->pengurusLama)->getJson('/data-linktree/data')->assertJsonCount(1, 'data');
    $this->actingAs($this->pengurusLama)->postJson('/data-linktree', ['nama' => 'X', 'link' => 'https://b.id'])->assertForbidden();
    $this->actingAs($this->pengurusBaru)->postJson('/data-linktree', ['nama' => 'X', 'link' => 'https://b.id'])->assertOk();

    expect(Linktree::count())->toBe(2);
});

test('link absen yang sudah dibagikan tetap bisa diisi', function () {
    $absen = absenMilik($this->lama, 'Absen Lama');

    $this->get("/absen/{$absen->token}")->assertOk()->assertSee('Absen Lama');
});

test('periode yang masih punya absen tidak bisa dihapus', function () {
    $kosong = Periode::create(['tahun_mulai' => 2030, 'tahun_selesai' => 2032]);
    absenMilik($kosong, 'Absen');

    $this->actingAs($this->admin)->deleteJson("/periode/{$kosong->id}")->assertUnprocessable();
});

test('pengurus klasis mendapat menu data anggota, inventaris, dan peminjaman', function () {
    $menus = Role::firstWhere('nama', 'Pengurus Klasis')->menus;
    expect($menus)->toContain('data_anggota', 'inventaris', 'peminjaman');

    $p = Periode::create(['tahun_mulai' => 2030, 'tahun_selesai' => 2032]);
    $user = User::factory()->untukPeriode($p)->create();
    $this->actingAs($user)->get('/data-anggota')->assertOk();
    $this->actingAs($user)->get('/data-peminjaman')->assertOk();
    $this->actingAs($user)->get('/inventaris')->assertRedirect(url("/kepengurusan/{$p->id}/inventaris"));
    $this->actingAs($user)->get("/kepengurusan/{$p->id}/inventaris")->assertOk();
});

test('peminjaman tercatat di periode berjalan dan hanya terlihat oleh pengurus periodenya', function () {
    [$lama, $berjalan, $pengurusLama, $pengurus] = [$this->lama, $this->baru, $this->pengurusLama, $this->pengurusBaru];
    $pinjamLama = App\Models\PeminjamanInventaris::create(['nama_peminjam' => 'Lama', 'tanggal_peminjaman' => now(), 'status' => 'dipinjam', 'periode_id' => $lama->id]);
    App\Models\PeminjamanInventaris::create(['nama_peminjam' => 'Baru', 'tanggal_peminjaman' => now(), 'status' => 'dipinjam', 'periode_id' => Periode::berjalan()->id]);

    expect(Periode::berjalan()->id)->toBe($berjalan->id); // 2026-2028 mencakup tahun ini

    $this->actingAs($pengurus)->getJson('/data-peminjaman/data')
        ->assertJsonCount(1, 'data')->assertJsonPath('data.0.nama_peminjam', 'Baru')->assertJsonPath('stats.total_peminjaman', 1);
    $this->actingAs($pengurusLama)->getJson('/data-peminjaman/data')->assertJsonPath('data.0.nama_peminjam', 'Lama');

    // Periode lain tidak bisa memproses; periode yang sudah serah terima dan admin hanya melihat.
    $kembali = fn ($user) => $this->actingAs($user)->postJson('/data-peminjaman/pengembalian', ['id' => $pinjamLama->id, 'foto_pengembalian' => Illuminate\Http\UploadedFile::fake()->image('k.jpg')]);
    $kembali($pengurus)->assertNotFound();
    $kembali($pengurusLama)->assertForbidden();
    $admin = User::factory()->admin()->create();
    $kembali($admin)->assertForbidden();

    $this->actingAs($admin)->getJson('/data-peminjaman/data')->assertJsonCount(2, 'data');
    $this->actingAs($admin)->getJson("/data-peminjaman/data?periode_id={$lama->id}")->assertJsonCount(1, 'data');
});

test('perubahan data inventaris dicatat beserta siapa yang mengubah', function () {
    [$p, $user] = [$this->baru, $this->pengurusBaru];
    $item = App\Models\Inventaris::create(['kode_inventaris' => '001/PPL/1234', 'jenis' => 'PPL', 'nama' => 'Kursi', 'tanggal_perolehan' => '2026-01-01', 'harga' => 1000]);
    App\Models\InventarisKondisi::create(['id_inventaris' => $item->id, 'kondisi' => 'Baik', 'jumlah' => 2]);

    $this->actingAs($user)->postJson("/kepengurusan/{$p->id}/inventaris/{$item->id}", [
        '_method' => 'PUT', 'jenis' => 'PPL', 'nama' => 'Kursi Lipat', 'tanggal_perolehan' => '2026-01-01', 'harga' => 1000,
        'kondisi' => ['Baik' => 2, 'Kurang Baik' => 0, 'Rusak' => 0, 'Hilang' => 0],
        'foto' => Illuminate\Http\UploadedFile::fake()->image('kursi.jpg'),
    ])->assertOk();

    // Riwayat hanya dibuka admin, tapi tetap mencatat pengurus yang mengubah.
    $this->actingAs(App\Models\User::factory()->admin()->create())->getJson("/kepengurusan/{$p->id}/inventaris/riwayat?inventaris={$item->id}")
        ->assertJsonPath('0.aksi', 'diubah')
        ->assertJsonPath('0.user', $user->name)
        ->assertJsonPath('0.perubahan.nama.lama', 'Kursi')->assertJsonPath('0.perubahan.nama.baru', 'Kursi Lipat');
});
