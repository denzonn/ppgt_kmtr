<?php

use App\Models\Bidang;
use App\Models\Jemaat;
use App\Models\DataAnggota;
use App\Models\Jabatan;
use App\Models\Periode;
use App\Models\Pengurus;

test('beranda tetap terbuka saat data masih kosong', function () {
    $this->get('/')->assertOk()->assertSee('Belum ada data kepengurusan');
});

test('beranda menampilkan isi resmi dari AD/ART', function () {
    $this->get('/')->assertOk()
        ->assertSee('Bersekutu, bersaksi,')
        ->assertSee('dan melayani.')
        ->assertSee('memuliakan Tuhan, memberitakan kebaikan-Nya')
        ->assertSee('11 Desember 1962')
        ->assertSee('Bintang delapan')
        ->assertSee('15–35 tahun');
});

test('beranda tidak menampilkan tombol login', function () {
    $this->get('/')->assertOk()->assertDontSee(route('login'));
});
test('beranda menampilkan pengurus periode berjalan per bidang beserta foto bersamanya', function () {
    $tahun = now()->year;
    $lama = Periode::create(['tahun_mulai' => $tahun - 3, 'tahun_selesai' => $tahun]);
    $kini = Periode::create(['tahun_mulai' => $tahun, 'tahun_selesai' => $tahun + 2]);
    $jemaat = Jemaat::create(['nama' => 'Jemaat Contoh']);

    Bidang::create(['periode_id' => $lama->id, 'nama' => 'Bidang Periode Lama', 'jumlah_anggota' => 1]);
    $bidang = Bidang::create(['periode_id' => $kini->id, 'nama' => 'Bidang Periode Kini', 'jumlah_anggota' => 2, 'foto' => 'https://contoh.test/foto-bersama.jpg']);
    $kosong = Bidang::create(['periode_id' => $kini->id, 'nama' => 'Bidang Tanpa Foto', 'jumlah_anggota' => 1]);
    $ketua = Jabatan::create(['periode_id' => $kini->id, 'nama' => 'Ketua Bidang']);

    $anggota = DataAnggota::create([
        'jemaat_id' => $jemaat->id, 'nama' => 'BUDI SANTOSO', 'no_anggota' => 'A-1',
        'nik' => '7371000000000001', 'alamat' => 'Jl. Rahasia', 'telepon' => '08123456789',
    ]);
    Pengurus::create(['periode_id' => $kini->id, 'jabatan_id' => $ketua->id, 'bidang_id' => $bidang->id, 'data_anggota_id' => $anggota->id]);

    $this->get('/')->assertOk()
        ->assertSee('Bidang Periode Kini')
        ->assertDontSee('Bidang Periode Lama')
        ->assertSee('https://contoh.test/foto-bersama.jpg')
        ->assertSee('Budi Santoso')
        ->assertSee('Ketua Bidang')
        ->assertSee('BS')
        ->assertSee('Pengurus belum dicantumkan')
        ->assertDontSee('7371000000000001')
        ->assertDontSee('08123456789');
});
