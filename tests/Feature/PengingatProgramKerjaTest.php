<?php

use App\Models\Periode;
use App\Models\ProgramKerja;
use App\Support\PengingatProgramKerja;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $bidang = Periode::create(['tahun_mulai' => 2026, 'tahun_selesai' => 2027])->bidangs()->create(['nama' => 'Bidang Umum']);
    $pk26 = ProgramKerja::create(['bidang_id' => $bidang->id, 'tahun' => 2026, 'nama' => 'Perlawatan']);
    $pk27 = ProgramKerja::create(['bidang_id' => $bidang->id, 'tahun' => 2027, 'nama' => 'Ibadah']);
    $pk26->kegiatans()->create(['deskripsi' => '-', 'nama' => 'Natal <PPGT>', 'bulan' => [12], 'anggaran' => 1500000]);
    $pk26->kegiatans()->create(['deskripsi' => '-', 'nama' => 'Retret', 'bulan' => [3], 'anggaran' => 0]);
    $pk27->kegiatans()->create(['deskripsi' => '-', 'nama' => 'Ibadah Awal Tahun', 'bulan' => [1], 'anggaran' => 0]);
    $pk26->kegiatans()->create(['deskripsi' => '-', 'nama' => 'Pekan Pemuda', 'bulan' => [11, 12], 'anggaran' => 500000]);
});

test('pesan berisi kegiatan bulan ini dan dua bulan berikutnya, lintas tahun', function () {
    $teks = implode("\n", PengingatProgramKerja::pesan(CarbonImmutable::create(2026, 11, 1)));

    expect($teks)->toContain('November – Januari 2027')
        ->toContain('Natal &lt;PPGT&gt;')
        ->toContain('Rp 1.500.000')
        ->toContain('Ibadah Awal Tahun')
        ->toContain('Pelaksanaan: Nov, Des')
        ->toContain('Total kegiatan: <b>3</b>')
        ->toContain('Total anggaran: <b>Rp 2.000.000</b>')
        ->not->toContain('Retret');

    expect(implode(PengingatProgramKerja::pesan(CarbonImmutable::create(2026, 1, 1))))->toContain('Belum ada kegiatan terjadwal.');
});

test('perintah mengirim pengingat ke setiap chat tujuan', function () {
    config(['services.telegram.token' => 'abc', 'services.telegram.pengingat' => '111, -222']);
    Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);

    $this->artisan('program-kerja:pengingat')->assertSuccessful();

    Http::assertSentCount(2);
    Http::assertSent(fn ($r) => $r['chat_id'] === '-222' && $r['parse_mode'] === 'HTML');
});

test('perintah gagal bila chat tujuan belum diisi', function () {
    config(['services.telegram.token' => 'abc', 'services.telegram.pengingat' => '']);

    $this->artisan('program-kerja:pengingat')->assertFailed();
});
