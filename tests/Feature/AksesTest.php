<?php

use App\Models\Periode;
use App\Models\Role;
use App\Models\User;

function roleDengan(array $menus): Role
{
    return Role::create(['nama' => 'Role '.uniqid(), 'is_admin' => false, 'menus' => $menus]);
}

test('role admin bisa membuka semua menu', function () {
    $admin = User::factory()->admin()->create();
    foreach (['/dashboard', '/data-anggota', '/data-peminjaman', '/generator-qr-link'] as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

test('menu inventaris membuka periode pengguna, atau periode terbaru untuk admin', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get('/inventaris')->assertNotFound();

    $lama = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $baru = Periode::create(['tahun_mulai' => 2025, 'tahun_selesai' => 2027]);
    $this->actingAs($admin)->get('/inventaris')->assertRedirect(url("/kepengurusan/{$baru->id}/inventaris"));

    $user = User::factory()->untukPeriode($lama)->create(['role_id' => roleDengan(['inventaris'])->id]);
    $this->actingAs($user)->get('/inventaris')->assertRedirect(url("/kepengurusan/{$lama->id}/inventaris"));
    $this->actingAs($user)->get("/kepengurusan/{$lama->id}/inventaris")->assertOk();
});

test('role tanpa centang ditolak dan diizinkan setelah dicentang', function () {
    $role = roleDengan([]);
    $user = User::factory()->create(['role_id' => $role->id]);
    $this->actingAs($user)->get('/data-anggota')->assertForbidden();
    $role->update(['menus' => ['data_anggota']]);
    $this->actingAs($user->fresh())->get('/data-anggota')->assertOk();
});

test('pengurus periode yang sudah lengkap melihat ringkasan periodenya di dashboard', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $user = User::factory()->untukPeriode($p)->create();
    $this->actingAs($user)->get('/dashboard')
        ->assertOk()->assertSee('Periode 2020-2022')->assertSee('Agenda 3 bulan ke depan')->assertSee('id="ringkasanPeriode"', false)->assertDontSee('id="langkahAwal"', false);
});

test('pengguna periode ditolak dari periode lain', function () {
    $a = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $b = Periode::create(['tahun_mulai' => 2023, 'tahun_selesai' => 2025]);
    $user = User::factory()->untukPeriode($a)->create();
    $this->actingAs($user)->get("/kepengurusan/{$b->id}/program-kerja")->assertForbidden();
    $this->actingAs($user)->get("/kepengurusan/{$a->id}/program-kerja")->assertOk();
});

test('pengguna tanpa menu yang bisa dibuka diarahkan ke halaman pesan', function () {
    $user = User::factory()->create(['role_id' => roleDengan(['bidang', 'absen'])->id]); // role kepengurusan tanpa periode_id
    $this->actingAs($user)->get('/dashboard')->assertRedirect(route('akses.kosong'));
    $this->actingAs($user)->get(route('akses.kosong'))->assertOk()->assertSee('Hubungi admin');
});

test('login mengabaikan intended ke halaman terlarang', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $user = User::factory()->untukPeriode($p)->create();
    $this->get('/inventaris')->assertRedirect('/login');
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));
});

test('peminjaman publik tetap terbuka tanpa login', function () {
    $this->get('/peminjaman')->assertOk();
});

test('sidebar hanya menampilkan menu yang dimiliki', function () {
    $p = Periode::create(['tahun_mulai' => 2025, 'tahun_selesai' => 2027]);
    $user = User::factory()->untukPeriode($p)->create(['role_id' => roleDengan(['inventaris'])->id]);
    $this->actingAs($user)->get("/kepengurusan/{$p->id}/inventaris")->assertOk()
        ->assertSee(route('inventaris.index'), false)
        ->assertDontSee(route('data_anggota.index'), false)
        ->assertDontSee(route('peminjaman-admin'), false)
        ->assertDontSee(route('generate_qr.index'), false);
});

test('gate per menu di dalam kepengurusan', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $role = roleDengan(['bidang']);
    $user = User::factory()->untukPeriode($p)->create(['role_id' => $role->id]);
    $this->actingAs($user)->get("/kepengurusan/{$p->id}/pengurus")->assertForbidden();
    $this->actingAs($user)->get("/kepengurusan/{$p->id}/bidang")->assertOk();
    $role->update(['menus' => ['bidang', 'pengurus']]);
    $this->actingAs($user->fresh())->get("/kepengurusan/{$p->id}/pengurus")->assertOk();
});

test('admin tanpa periode bisa membuka program kerja periode mana pun', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $this->actingAs(User::factory()->admin()->create())
        ->get("/kepengurusan/{$p->id}/program-kerja")->assertOk();
});

test('sidebar menampilkan nama role pengguna', function () {
    $p = Periode::create(['tahun_mulai' => 2020, 'tahun_selesai' => 2022]);
    $this->actingAs(User::factory()->untukPeriode($p)->create())
        ->get("/kepengurusan/{$p->id}/program-kerja")->assertOk()
        ->assertSee('Pengurus Klasis')->assertDontSee('Administrator');
});

test('pengurus wajib mengisi bidang, jabatan, lalu pengurus sebelum fitur lain terbuka', function () {
    $p = Periode::create(['tahun_mulai' => 2025, 'tahun_selesai' => 2027]);
    $user = User::factory()->untukPeriode($p, lengkap: false)->create();

    $this->actingAs($user)->get('/data-absen')
        ->assertRedirect(route('kepengurusan.bidang.index', $p))->assertSessionHas('warning');
    $this->actingAs($user)->get(route('kepengurusan.jabatan.index', $p))->assertRedirect(route('kepengurusan.bidang.index', $p));
    $this->actingAs($user)->getJson('/data-absen/data')->assertForbidden();
    $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('id="langkahAwal"', false)
        ->assertSee(route('kepengurusan.bidang.index', $p))->assertSee('Isi sekarang')->assertDontSee('Isi berurutan. Fitur lain terbuka');
    $this->actingAs($user)->get(route('kepengurusan.bidang.index', $p))->assertOk()->assertSee('Lengkapi data kepengurusan')
        ->assertSee('data-menu-terkunci', false)->assertDontSee('href="' . route('absen.index') . '"', false)->assertSee('Isi Bidang');

    $bidang = App\Models\Bidang::create(['periode_id' => $p->id, 'nama' => 'Kerohanian']);
    $this->actingAs($user)->get(route('kepengurusan.jabatan.index', $p))->assertOk();
    $this->actingAs($user)->get('/data-absen')->assertRedirect(route('kepengurusan.jabatan.index', $p));

    App\Models\Jabatan::create(['periode_id' => $p->id, 'nama' => 'Ketua', 'bidang_id' => $bidang->id]);
    $this->actingAs($user)->get('/data-absen')->assertRedirect(route('kepengurusan.pengurus.index', $p));

    $anggota = App\Models\DataAnggota::create(['jemaat_id' => App\Models\Jemaat::create(['nama' => 'Jemaat A'])->id, 'nama' => 'Budi']);
    App\Models\Pengurus::create(['periode_id' => $p->id, 'jabatan_id' => App\Models\Jabatan::value('id'), 'data_anggota_id' => $anggota->id]);
    $this->actingAs($user)->get('/data-absen')->assertOk()->assertDontSee('Lengkapi data kepengurusan')->assertDontSee('data-menu-terkunci', false);
});

test('pengurus klasis hanya bisa membaca data anggota', function () {
    $p = Periode::create(['tahun_mulai' => 2025, 'tahun_selesai' => 2027]);
    $user = User::factory()->untukPeriode($p)->create();
    $anggota = App\Models\DataAnggota::first();

    $this->actingAs($user)->get('/data-anggota')->assertOk()->assertDontSee('id="btnTambahAnggota"', false)->assertSee('hanya bisa dilihat');
    $this->actingAs($user)->getJson('/data-anggota/data')->assertOk();
    $this->actingAs($user)->getJson("/data-anggota/{$anggota->id}")->assertOk();
    $this->actingAs($user)->postJson('/data-anggota', ['nama' => 'Baru'])->assertForbidden();
    $this->actingAs($user)->getJson("/data-anggota/{$anggota->id}/edit")->assertForbidden();
    $this->actingAs($user)->putJson("/data-anggota/{$anggota->id}", ['nama' => 'Ubah'])->assertForbidden();
    $this->actingAs($user)->deleteJson("/data-anggota/{$anggota->id}")->assertForbidden();
    $this->actingAs($user)->postJson('/data-anggota/import')->assertForbidden();
});
