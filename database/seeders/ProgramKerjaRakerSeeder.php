<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\Periode;
use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Program kerja dari Keputusan Rapat Kerja I (2026) dan Buku Kerja / Rapat Kerja II (2027).
 * Aman dijalankan ulang: program & kegiatan yang namanya sudah ada dilewati, data lama tidak diubah.
 * php artisan db:seed --class=ProgramKerjaRakerSeeder
 */
class ProgramKerjaRakerSeeder extends Seeder
{
    // kunci bidang => kata kunci nama bidang di DB
    private const BIDANG = [
        'spiritualitas' => 'Spiritualitas',
        'kaderisasi' => 'Kaderisasi',
        'sdm' => 'SDM',
        'sosial' => 'Sosial',
        'umum' => 'Umum',
    ];

    public function run(): void
    {
        $tambahProgram = $tambahKegiatan = $lewat = 0;

        DB::transaction(function () use (&$tambahProgram, &$tambahKegiatan, &$lewat) {
            foreach ($this->data() as $tahun => $perBidang) {
                $periode = Periode::where('tahun_mulai', '<=', $tahun)->where('tahun_selesai', '>=', $tahun)->firstOrFail();

                foreach ($perBidang as $kunci => $programs) {
                    $bidang = Bidang::where('periode_id', $periode->id)
                        ->where('nama', 'like', '%'.self::BIDANG[$kunci].'%')->firstOrFail();

                    foreach ($programs as $namaProgram => $kegiatans) {
                        $program = $this->cari(ProgramKerja::where('bidang_id', $bidang->id)->where('tahun', $tahun)->get(), $namaProgram);
                        if (! $program) {
                            $program = ProgramKerja::create(['bidang_id' => $bidang->id, 'tahun' => $tahun, 'nama' => $namaProgram]);
                            $tambahProgram++;
                        }

                        foreach ($kegiatans as [$nama, $anggaran, $bulan]) {
                            if ($this->cari($program->kegiatans()->get(), $nama)) {
                                $lewat++;
                                continue;
                            }
                            Kegiatan::create([
                                'program_kerja_id' => $program->id,
                                'nama' => $nama,
                                'deskripsi' => '',
                                'anggaran' => $anggaran,
                                'bulan' => $bulan,
                            ]);
                            $tambahKegiatan++;
                        }
                    }
                }
            }
        });

        $this->command?->info("Program baru: $tambahProgram, kegiatan baru: $tambahKegiatan, dilewati (sudah ada): $lewat");
    }

    // cocokkan nama tanpa peduli huruf besar/kecil dan spasi ganda
    private function cari($koleksi, string $nama)
    {
        $rapi = fn ($s) => mb_strtolower(preg_replace('/\s+/', ' ', trim($s)));

        return $koleksi->first(fn ($m) => $rapi($m->nama) === $rapi($nama));
    }

    private function data(): array
    {
        $r = fn ($a, $b) => range($a, $b);

        return [
            2026 => [
                'spiritualitas' => [
                    'Penyusunan Bahan Khotbah PPGT KMTr' => [
                        ['Workshop Penulisan Bahan Khotbah PPGT KMTr', 2500000, [1]],
                        ['Penyusunan Bahan Khotbah PPGT KMTr (2026 & 2027)', 6000000, [1, 11]],
                    ],
                    'Pertemuan Bulanan PPGT KMTr' => [
                        ['Pertemuan Bulanan', 2700000, $r(2, 10)],
                    ],
                    'Jam Doa Pengurus PPGT KMTr' => [
                        ['Jam Doa Pengurus PPGT KMTr', 2000000, $r(2, 11)],
                    ],
                    'Pelayanan ke Jemaat Seklasis Makassar Timur' => [
                        ['Pelayanan ke Jemaat Seklasis Makassar Timur', 900000, $r(2, 10)],
                    ],
                    'Tim Konseling PPGT KMTr' => [
                        ['PPGT Share and Care', 3000000, $r(2, 11)],
                    ],
                    'Perayaan Hari Raya Gerejawi' => [
                        ['Melaksanakan Paskah', 8500000, [5]],
                        ['Melaksanakan Perayaan Natal', 8000000, [12]],
                    ],
                ],
                'kaderisasi' => [
                    'Pendampingan' => [
                        ['Pendampingan Kegiatan Pembinaan', 7000000, $r(1, 12)],
                    ],
                    'Pembinaan' => [
                        ['Pertemuan Berkala Bidang Kaderisasi & Organisasi', 600000, [2, 8]],
                        ['Melaksanakan Pembinaan Pengurus KMTr', 4000000, [1]],
                        ['Training of Trainers (TOT)', 4000000, [8, 9]],
                        ['Tim Penyelarasan Pedoman Pembinaan', 2000000, $r(7, 10)],
                    ],
                    'Dies Natalis PPGT' => [
                        ['Melaksanakan Dies Natalis Disesuaikan dengan Juknis PP PPGT', 3000000, [12]],
                    ],
                ],
                'sdm' => [
                    'Pelatihan Profesionalisme' => [
                        ['Kelas Pelatihan Profesionalisme', 8000000, [3]],
                    ],
                    'Workshop Ekonomi Kreatif' => [
                        ['Pelatihan Teknik Dasar Digital & Sesi Idea Pitching', 3000000, [6]],
                    ],
                    'Bimbingan Belajar' => [
                        ['Try Out dan Kelas Inspirasi', 6000000, [4]],
                    ],
                    'Creative HUB' => [
                        ['Pembentukan Tim/Komisi Kreatif', 7000000, $r(1, 12)],
                        ['Konten Kreatif PPGT KMTr melalui Youtube PPGT KMT', 4500000, [4, 7, 10]],
                    ],
                ],
                'sosial' => [
                    'Tim Tanggap Bencana PPGT KMTr' => [
                        ['Membentuk Tim Tanggap Bencana PPGT Klasis Makassar Timur', 15000000, $r(1, 12)],
                    ],
                    'Gerakan Cinta Budaya' => [
                        ['Melaksanakan Bulan Budaya', 1000000, [8]],
                    ],
                    'Gerakan Sayang Bumi' => [
                        ['PPGT Cinta Lingkungan', 2000000, [3, 9]],
                    ],
                    'Pembinaan Berbasis Kemasyarakatan' => [
                        ['Melaksanakan Sosialisasi Program PEMKOT', 2000000, [3]],
                    ],
                    'Moderasi Beragama' => [
                        ['Berkolaborasi dengan Program Gerakan Sayang Bumi', 500000, [3]],
                    ],
                    'Pembinaan Hukum dan Gender' => [
                        ['Seminar Hukum dan Gender', 2000000, [5]],
                    ],
                    'Diakonia' => [
                        ['Perkunjungan Orang Sakit', 6250000, $r(1, 12)],
                        ['Ungkapan Belasungkawa', 2500000, $r(1, 12)],
                        ['Ungkapan Sukacita', 2500000, $r(1, 12)],
                    ],
                ],
                'umum' => [
                    'Perawatan' => [
                        ['Perawatan ke Jemaat', 2500000, [7]],
                    ],
                    'Diskusi Tematik' => [
                        ['Bincang Santai', 2500000, [3, 6, 8]],
                    ],
                    'Website PPGT' => [
                        ['Website PPGT & Literasi Digital', 1500000, $r(1, 12)],
                    ],
                    'Dompet Digital PPGT Klasis Makassar' => [
                        ['Dompet Digital', 0, [1]],
                    ],
                    'Pembinaan Bidang Manajemen' => [
                        ['Pembinaan Bidang Manajemen', 4500000, [3]],
                    ],
                    'Pakaian Dinas Harian & Lencana' => [
                        ['Pengadaan PDH & Lencana', 3570000, [1]],
                    ],
                    'Pengelolaan Kesekretariatan & Database Sisfo' => [
                        ['Pengelolaan Kesekretariatan & Database Sisfo', 1000000, $r(1, 12)],
                    ],
                    'Pengadaan Fasilitas Pelayanan' => [
                        ['Papan Potensi, Papan Struktur & Perlengkapan Sekretariat', 5000000, [1, 6, 10]],
                    ],
                    'Rapat-Rapat' => [
                        ['Rapat Bidang', 2000000, [3, 6, 9, 12]],
                        ['Rapat Koordinasi', 1800000, $r(1, 12)],
                        ['Rapat Pleno Pengurus', 3000000, [3, 6, 9, 12]],
                        ['Rapat Pleno Pengurus Diperluas', 3000000, [1, 2, 6, 9]],
                        ['Rapat Kerja II', 4500000, [11]],
                    ],
                    'Kegiatan Tingkat Luas' => [
                        ['Raker IV PP PPGT, Kegiatan Tingkat Luas & Pekabaran Injil Sisopak', 11000000, [7, 9]],
                    ],
                ],
            ],
            2027 => [
                'spiritualitas' => [
                    'Gerakan Cinta Alkitab' => [
                        ['GCA Kelas Berbuah Tingkat Klasis & Micro Teaching', 9500000, [6, 7, 8]],
                    ],
                    'Penyusunan Bahan Khotbah PPGT KMTr' => [
                        ['Penyusunan & Pendistribusian Bahan Khotbah PPGT KMTr', 5000000, [1, 2]],
                    ],
                    'Ibadah Berkala' => [
                        ['Pertemuan Bulanan PPGT Klasis Makassar Timur', 2400000, [2, 3, 5, 6, 7, 8, 9, 10]],
                    ],
                    'Pembinaan & Pelatihan Berbasis Iman Kristen dan Kepribadian' => [
                        ['Jam Doa Pengurus', 1800000, $r(2, 10)],
                        ['Pelayanan ke Jemaat', 0, $r(2, 10)],
                        ['Pertemuan Bidang Spiritualitas Se-KMTr', 1000000, [2]],
                    ],
                    'Perayaan Hari Raya Gerejawi' => [
                        ['Paskah PPGT KMTr', 2500000, [4]],
                        ['Natal PPGT KMTr', 8000000, [12]],
                    ],
                    'Tim Konseling PPGT KMTr' => [
                        ['PPGT Share and Care', 8000000, $r(2, 10)],
                    ],
                ],
                'kaderisasi' => [
                    'Pendampingan' => [
                        ['Pendampingan Kegiatan Pembinaan', 7000000, $r(1, 12)],
                        ['Pertemuan Berkala Bidang Kaderisasi & Organisasi', 800000, [2, 8]],
                        ['Training of Trainers (TOT)', 0, [2, 3]],
                    ],
                    'Dies Natalis' => [
                        ['Dies Natalis ke-65', 3000000, [12]],
                    ],
                    'Pedoman Pembinaan' => [
                        ['Sosialisasi Pedoman Pembinaan', 1500000, [3, 4]],
                    ],
                ],
                'sdm' => [
                    'Pelatihan Profesionalisme' => [
                        ['Kelas Pelatihan Profesionalisme', 3500000, [3]],
                    ],
                    'Workshop Ekonomi Kreatif' => [
                        ['Kunjungan Industri Usaha/UMKM', 3500000, [8]],
                    ],
                    'Porseni' => [
                        ['Pra-Praya', 4000000, [4]],
                    ],
                    'Bimbingan Belajar' => [
                        ['Try Out dan Kelas Inspirasi', 6000000, [3, 4]],
                    ],
                    'Creative HUB' => [
                        ['Pembentukan Tim/Komisi Kreatif', 5500000, $r(2, 9)],
                        ['Konten Kreatif PPGT KMTr melalui Youtube PPGT KMT', 2250000, $r(1, 9)],
                    ],
                ],
                'sosial' => [
                    'Tim Tanggap Bencana PPGT KMTr' => [
                        ['Pengembangan & Pemberdayaan Tim Tanggap Bencana PPGT Klasis Makassar Timur', 14200000, $r(1, 9)],
                    ],
                    'Gerakan Sayang Bumi' => [
                        ['PPGT Cinta Lingkungan', 900000, [5]],
                    ],
                    'Pembinaan Berbasis Kemasyarakatan' => [
                        ['Edukasi Terhadap Tantangan Krisis Identitas', 3000000, [7, 8, 9]],
                    ],
                    'Pembinaan/Pendidikan Politik dan Kebangsaan' => [
                        ['PPGT Melek Politik', 0, [8]],
                    ],
                    'Moderasi Beragama' => [
                        ['Pembinaan Pemuda dalam Menyikapi Tantangan Kebebasan Beribadah', 1500000, [3]],
                    ],
                    'Diakonia' => [
                        ['Perkunjungan Orang Sakit', 3500000, $r(1, 9)],
                        ['Ungkapan Belasungkawa', 2500000, $r(1, 9)],
                        ['Ungkapan Sukacita', 2500000, $r(1, 9)],
                    ],
                ],
                'umum' => [
                    'Perawatan' => [
                        ['Perawatan ke Jemaat', 2000000, [6]],
                    ],
                    'Diskusi Tematik' => [
                        ['Bincang Santai', 2000000, $r(2, 9)],
                    ],
                    'Website PPGT' => [
                        ['Website PPGT & Literasi Digital', 0, $r(1, 10)],
                    ],
                    'Pembinaan Bidang Manajemen' => [
                        ['Pembinaan Bidang Manajemen', 4500000, [2]],
                    ],
                    'Upgrading Pengurus dan Komisi' => [
                        ['Upgrading Pengurus dan Komisi', 1500000, [2]],
                    ],
                    'Lencana Pengurus' => [
                        ['Pengadaan Lencana Pengurus', 500000, [1]],
                    ],
                    'Pengelolaan Kesekretariatan & Database Sisfo' => [
                        ['Pengelolaan Kesekretariatan & Database Sisfo', 1000000, $r(1, 9)],
                    ],
                    'Pengadaan Fasilitas Pelayanan' => [
                        ['Pengadaan Fasilitas Pelayanan Pengurus PPGT KMTr', 5200000, $r(1, 9)],
                    ],
                    'Rapat-Rapat' => [
                        ['Rapat Bidang', 1500000, [3, 6, 9]],
                        ['Rapat Koordinasi', 1500000, $r(1, 9)],
                        ['Rapat Pleno Pengurus', 2000000, [3, 6, 9, 10]],
                        ['Rapat Pleno Pengurus Diperluas', 4500000, $r(2, 9)],
                        ['Rapat Kerja I', 4500000, [11]],
                    ],
                    'Konferensi VI' => [
                        ['Konferensi VI', 15500000, [10]],
                    ],
                    'Pertemuan Raya' => [
                        ['Pertemuan Raya XII PPGT', 19000000, [7, 8]],
                    ],
                    'Kegiatan Tingkat Luas' => [
                        ['Rapat Kerja V PPGT', 5000000, [9]],
                        ['Mengikuti Kegiatan Tingkat Lebih Luas', 5000000, [9]],
                    ],
                ],
            ],
        ];
    }
}
