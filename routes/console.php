<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Untuk komputer lokal yang tidak bisa menerima webhook: ambil pesan bot secara berkala.
Artisan::command('pendampingan:telegram {--sekali : Ambil sekali saja lalu berhenti}', function () {
    if (! App\Support\BotPendampingan::aktif()) {
        $this->error('TELEGRAM_BOT_TOKEN belum diisi di .env.');

        return 1;
    }

    $this->info('Menunggu pesan rekap dari bot Telegram. Tekan Ctrl+C untuk berhenti.');

    do {
        $offset = (int) Illuminate\Support\Facades\Cache::get('telegram_offset', 0);
        $jawaban = Illuminate\Support\Facades\Http::timeout(40)->get(App\Support\BotPendampingan::alamat('getUpdates'), [
            'offset' => $offset,
            'timeout' => $this->option('sekali') ? 0 : 30,
            'allowed_updates' => json_encode(['message', 'edited_message']),
        ]);

        if (! $jawaban->ok()) {
            $this->error('Telegram menolak: '.$jawaban->json('description', 'tanpa keterangan').'. Kalau webhook terpasang, hapus dulu dengan deleteWebhook.');

            return 1;
        }

        foreach ($jawaban->json('result', []) as $update) {
            App\Support\BotPendampingan::proses($update);
            Illuminate\Support\Facades\Cache::forever('telegram_offset', $update['update_id'] + 1);
            $this->line('Pesan diproses: '.($update['update_id']));
        }
    } while (! $this->option('sekali'));

    return 0;
})->purpose('Ambil rekap pendampingan dari bot Telegram');

// Tiap tanggal 1 jam 07.00 WITA: kirim agenda program kerja bulan ini dan dua bulan berikutnya ke Telegram.
Artisan::command('program-kerja:pengingat', function () {
    $tujuan = App\Support\PengingatProgramKerja::tujuan();

    if (! App\Support\BotPendampingan::aktif() || $tujuan === []) {
        $this->error('Isi TELEGRAM_BOT_TOKEN dan TELEGRAM_CHAT_PENGINGAT di .env.');

        return 1;
    }

    $gagal = 0;
    foreach ($tujuan as $chat) {
        foreach (App\Support\PengingatProgramKerja::pesan() as $teks) {
            $gagal += App\Support\BotPendampingan::kirim($chat, $teks, html: true) ? 0 : 1;
        }
    }

    $gagal ? $this->error("{$gagal} pesan gagal terkirim.") : $this->info('Pengingat program kerja terkirim.');

    return $gagal ? 1 : 0;
})->purpose('Kirim agenda program kerja 3 bulan ke depan ke Telegram');

Illuminate\Support\Facades\Schedule::command('program-kerja:pengingat')->monthlyOn(1, '07:00')->timezone('Asia/Makassar');

// Tiap tanggal 1: notifikasi di aplikasi berisi jumlah kegiatan program kerja bulan ini untuk pengurus periode berjalan.
Artisan::command('notifikasi:agenda', function () {
    $periode = App\Models\Periode::berjalan();
    $bulan = now()->month;

    $kegiatan = $periode ? App\Models\Kegiatan::whereHas('programKerja', fn ($q) => $q->milikPeriode($periode)->where('tahun', now()->year))
        ->get()->filter(fn ($k) => in_array($bulan, $k->bulan ?? [], true)) : collect();

    if ($kegiatan->isEmpty()) {
        $this->info('Tidak ada kegiatan bulan ini.');

        return 0;
    }

    App\Support\Notifikasi::kirim(
        App\Support\Notifikasi::pengurusPeriode($periode, 'program_kerja'),
        'Agenda '.now()->locale('id')->translatedFormat('F Y'),
        $kegiatan->count().' kegiatan dijadwalkan bulan ini: '.$kegiatan->pluck('nama')->take(3)->join(', ').($kegiatan->count() > 3 ? ', dan lainnya.' : '.'),
        route('kepengurusan.program_kerja.index', $periode),
        'fa-calendar-check'
    );

    $this->info('Notifikasi agenda terkirim.');

    return 0;
})->purpose('Kirim notifikasi agenda program kerja bulan ini');

Illuminate\Support\Facades\Schedule::command('notifikasi:agenda')->monthlyOn(1, '07:00')->timezone('Asia/Makassar');
