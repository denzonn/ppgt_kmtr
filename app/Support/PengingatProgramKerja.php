<?php

namespace App\Support;

use App\Models\Kegiatan;
use Carbon\CarbonImmutable;

/**
 * Menyusun pesan Telegram berisi kegiatan program kerja untuk bulan ini dan dua bulan berikutnya.
 * Contoh: dijalankan 1 Februari 2026 → kegiatan Februari, Maret, April 2026.
 */
class PengingatProgramKerja
{
    public const JUMLAH_BULAN = 3;

    /** Pesan dipecah per bagian bulan supaya tidak melewati batas 4.096 karakter Telegram. */
    private const BATAS = 4000;

    /** @return list<string> pesan berformat HTML Telegram, siap dikirim berurutan */
    public static function pesan(?CarbonImmutable $hari = null): array
    {
        $awal = ($hari ?? CarbonImmutable::now('Asia/Makassar'))->locale('id')->startOfMonth();
        $daftarBulan = collect(range(0, self::JUMLAH_BULAN - 1))->map(fn ($i) => $awal->addMonths($i));

        $kegiatan = Kegiatan::with('programKerja.bidang')
            ->whereHas('programKerja', fn ($q) => $q->whereIn('tahun', $daftarBulan->map->year->unique()))
            ->orderBy('nama')
            ->get();

        $terjadwal = collect();
        $bagian = $daftarBulan->map(function (CarbonImmutable $bulan) use ($kegiatan, $terjadwal) {
            $isi = $kegiatan->filter(fn ($k) => $k->programKerja->tahun === $bulan->year && in_array($bulan->month, $k->bulan, true));
            $isi->each(fn ($k) => $terjadwal->put($k->id, $k));

            $teks = '🗓 <b>'.mb_strtoupper($bulan->translatedFormat('F Y')).'</b>';

            if ($isi->isEmpty()) {
                return $teks."\n<i>Belum ada kegiatan terjadwal.</i>";
            }

            $teks .= " — {$isi->count()} kegiatan";

            foreach ($isi->groupBy(fn ($k) => $k->programKerja->bidang->nama)->sortKeys() as $bidang => $daftar) {
                $teks .= "\n\n🏷 <b>".self::e($bidang).'</b>';

                foreach ($daftar as $k) {
                    $teks .= "\n• <b>".self::e($k->nama).'</b>'
                        ."\n    📌 Program: ".self::e($k->programKerja->nama);

                    if (count($k->bulan) > 1) {
                        $teks .= "\n    📆 Pelaksanaan: ".self::namaBulan($k->bulan);
                    }
                    if ($k->anggaran) {
                        $teks .= "\n    💰 Anggaran: ".self::rupiah($k->anggaran);
                    }
                }
            }

            return $teks;
        });

        $rentang = $daftarBulan->first()->translatedFormat('F').' – '.$daftarBulan->last()->translatedFormat('F Y');
        $judul = "📢 <b>AGENDA PROGRAM KERJA PPGT KMTr</b>\n"
            ."Periode {$rentang}\n\n"
            ."Shalom rekan-rekan pengurus 🙏\nBerikut kegiatan yang dijadwalkan tiga bulan ke depan:";
        // Kegiatan yang berlangsung beberapa bulan dihitung sekali di ringkasan.
        $total = $terjadwal->count();
        $anggaran = $terjadwal->sum('anggaran');
        $penutup = "📊 <b>Ringkasan</b>\n"
            ."Total kegiatan: <b>{$total}</b>\n"
            .($anggaran ? 'Total anggaran: <b>'.self::rupiah($anggaran)."</b>\n" : '')
            ."\nMohon bidang terkait mempersiapkan kegiatannya. Tuhan Yesus memberkati ✨";

        $garis = "\n\n━━━━━━━━━━━━━━━\n\n";
        $pesan = [];
        $sekarang = $judul;

        foreach ([...$bagian, $penutup] as $potong) {
            // ponytail: satu bagian bulan yang sendirian lebih dari 4.000 karakter tetap dikirim utuh dan bisa ditolak Telegram.
            if (mb_strlen($sekarang.$garis.$potong) > self::BATAS) {
                $pesan[] = $sekarang;
                $sekarang = $potong;
            } else {
                $sekarang .= $garis.$potong;
            }
        }
        $pesan[] = $sekarang;

        return $pesan;
    }

    /** @return list<string> */
    public static function tujuan(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) config('services.telegram.pengingat')))));
    }

    private static function namaBulan(array $bulan): string
    {
        return collect($bulan)->map(fn ($b) => CarbonImmutable::create(2000, $b, 1)->locale('id')->translatedFormat('M'))->join(', ');
    }

    private static function rupiah(int $angka): string
    {
        return 'Rp '.number_format($angka, 0, ',', '.');
    }

    private static function e(string $teks): string
    {
        return htmlspecialchars($teks, ENT_NOQUOTES);
    }
}
