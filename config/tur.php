<?php

/*
| Langkah coachmark per halaman, dengan kunci = @section('page').
| Tiap langkah: [selector CSS, judul, isi]. Langkah yang elemennya tidak terlihat (misalnya tombol
| yang tidak muncul untuk akun hanya-lihat) dilewati. Langkah tombol Panduan ditambahkan otomatis di akhir.
*/

$cari = fn (string $selector, string $apa) => [$selector, 'Cari data', "Ketik {$apa} untuk menemukan data dengan cepat."];

return [
    'dashboard' => [
        ['#sidebar nav', 'Menu utama', 'Semua fitur yang bisa Anda buka ada di sini. Menu bergembok terbuka setelah langkah sebelumnya selesai.'],
        ['#langkahAwal', 'Tiga langkah awal', 'Isi Bidang, Jabatan, lalu Pengurus secara berurutan. Tombol "Isi sekarang" membuka langkah yang harus dikerjakan.'],
        ['#ringkasanPeriode', 'Ringkasan periode', 'Jumlah bidang, jabatan, pengurus, program kerja, kegiatan, dan anggaran tahun ini. Klik kartu untuk membuka datanya.'],
        ['#agendaPeriode', 'Agenda', 'Kegiatan program kerja bulan ini dan dua bulan berikutnya.'],
        ['#layananPeriode', 'Layanan', 'Pintasan ke rekap pendampingan, absen, QR Code, dan linktree.'],
        ['main h2', 'Ringkasan', 'Dashboard menampilkan ringkasan data inventaris, peminjaman, dan anggota.'],
    ],

    'bidang' => [
        ['[onclick="tambahBidang()"]', 'Tambah bidang', 'Langkah pertama kepengurusan: buat bidang-bidang periode ini beserta jumlah orangnya.'],
        $cari('#searchBidang', 'nama bidang'),
        ['#gridBidang > :first-child', 'Kartu bidang', 'Tiap kartu menunjukkan berapa pengurus yang sudah terisi dari jumlah orang yang direncanakan. Ubah atau hapus lewat tombol di kartu.'],
    ],
    'jabatan' => [
        ['#formJabatanBaru', 'Tambah jabatan', 'Langkah kedua: ketik nama jabatan, misalnya Ketua, Sekretaris, atau Anggota Bidang, lalu klik Tambah. Bidangnya dipilih nanti saat menetapkan pengurus.'],
        ['#ringkasJabatan', 'Ringkasan', 'Jumlah jabatan, yang sudah terisi pengurus, dan yang masih kosong.'],
        ['#daftarJabatan > article', 'Kartu jabatan', 'Tiap kartu menampilkan nama pengurus yang memegang jabatan ini. Buka "Ubah / hapus" untuk mengganti nama atau menghapusnya.'],
    ],
    'pengurus' => [
        ['[onclick="tambahPengurus()"]', 'Tambah pengurus', 'Langkah ketiga: pilih anggota, bidang, dan jabatannya. Setelah ini semua fitur terbuka.'],
        ['#filterBidangPengurus', 'Saring per bidang', 'Tampilkan pengurus satu bidang saja.'],
        ['#daftarPengurus', 'Daftar pengurus', 'Pensil untuk membetulkan data yang salah ketik. Reshuffle memindahkan pengurus ke bidang atau jabatan lain, bisa beberapa orang sekaligus untuk rotasi atau tukar posisi, PAW mengganti orangnya dengan anggota baru. Keduanya tercatat dengan tanggal dan alasan.'],
        ['#btnRiwayatPengurus', 'Riwayat reshuffle & PAW', 'Semua reshuffle dan PAW di periode ini: siapa, dari posisi mana ke mana, kapan, dan alasannya.'],
    ],
    'program_kerja' => [
        ['[onclick="tambahProgram()"]', 'Tambah program kerja', 'Buat program kerja untuk satu bidang, lalu isi kegiatan-kegiatannya.'],
        ['#filterTahun', 'Pilih tahun', 'Program kerja disusun per tahun dalam periode.'],
        ['#infoTahunDepan', 'Program tahun berikutnya', 'Mulai 1 November, program tahun berikutnya bisa diinput, asal semua bidang sudah punya program tahun berjalan. Info ini menunjukkan kapan dibuka dan bidang mana yang belum.'],
        ['#filterBidang', 'Saring per bidang', 'Tampilkan program kerja satu bidang saja.'],
        ['#daftarProgram', 'Program dan kegiatan', 'Buka program untuk menambah kegiatan, anggaran, dan dokumentasi.'],
    ],
    'pendampingan' => [
        ['#teksRekap', 'Tempel rekap', 'Salin rekap pendampingan dari WhatsApp lalu tempel di sini. Nama hadir dan sambutan dibaca otomatis.'],
        ['section[aria-label="Daftar kegiatan"]', 'Daftar kegiatan', 'Kegiatan dikelompokkan per tanggal. Perbaiki daftar hadir atau hapus kegiatan dari sini.'],
    ],
    'inventaris' => [
        ['#btnTambahInventaris', 'Tambah inventaris', 'Catat barang baru beserta jenis, jumlah, dan kondisinya.'],
        ['#btnRiwayatPeriode', 'Riwayat periode', 'Lihat perubahan inventaris selama periode ini. Hanya admin yang bisa melihat riwayat.'],
        ['#tabStatus', 'Barang rusak dan hilang', 'Pisahkan daftar: barang yang masih baik, yang ada rusaknya, yang ada hilangnya, atau yang sudah dihapus. Rusak dan hilang hanya bisa dilihat.'],
        $cari('#search', 'nama atau kode barang'),
        ['#panelData', 'Daftar inventaris', 'Ubah atau hapus tiap barang.'],
    ],
    'peminjaman' => [
        $cari('#search', 'nama peminjam'),
        ['#filterStatus', 'Saring status', 'Tampilkan peminjaman yang masih dipinjam atau sudah dikembalikan.'],
        ['#panelData', 'Daftar peminjaman', 'Proses pengembalian barang lewat tombol di tiap baris.'],
    ],

    'anggota' => [
        ['#btnTambahAnggota', 'Tambah anggota', 'Isi data anggota baru. Nomor anggota dibuat otomatis.'],
        ['#btnImportAnggota', 'Import Excel', 'Masukkan banyak anggota sekaligus dari file Excel.'],
        $cari('#search', 'nama, NIK, atau nomor anggota'),
        ['#filterJemaat', 'Saring', 'Saring anggota per jemaat, kelompok, atau wilayah.'],
        ['#tableAnggota', 'Daftar anggota', 'Klik ikon mata untuk melihat detail anggota.'],
    ],
    'jemaat_kelompok' => [
        ['[onclick="tambahKelompok()"]', 'Tambah kelompok', 'Buat kelompok di jemaat Anda, lalu masukkan anggotanya.'],
        $cari('#cariKelompok', 'nama kelompok'),
        ['#daftarKelompok', 'Daftar kelompok', 'Lihat jumlah anggota tiap kelompok dan ubah datanya.'],
    ],
    'jemaat_bidang' => [
        ['[onclick="tambahBidang()"]', 'Tambah bidang', 'Buat bidang kepengurusan jemaat Anda.'],
        ['#daftarBidang', 'Daftar bidang', 'Ubah atau hapus bidang dari sini.'],
    ],
    'jemaat_pengurus' => [
        ['#btnTambahPengurus', 'Tambah pengurus', 'Pilih anggota jemaat lalu tetapkan bidang dan jabatannya.'],
        ['#daftarPengurus', 'Daftar pengurus', 'Ubah atau hapus pengurus dari sini.'],
    ],
    'artikel' => [
        ['a[href$="/artikel/tulis"]', 'Tulis artikel', 'Tulis artikel baru. Artikel tampil di website setelah disetujui Pengurus Klasis.'],
        ['#tabStatus', 'Status artikel', 'Pisahkan artikel yang masih draf, menunggu, disetujui, atau ditolak.'],
        ['#daftarArtikel', 'Daftar artikel', 'Buka artikel untuk mengubah atau melihat alasan penolakan.'],
        ['#artikel_judul', 'Judul artikel', 'Isi judul, sampul, dan isi artikel, lalu simpan.'],
    ],
    'jemaat_pemilihan' => [
        ['main form', 'Buat pemilihan', 'Beri nama pemilihan lalu simpan. Setelah itu atur peserta dan jabatan yang dipilih.'],
        ['#formPeserta', 'Peserta', 'Tambahkan peserta yang punya hak suara. Tiap peserta mendapat kode untuk memilih.'],
    ],
    'pemilihan' => [
        ['main form', 'Buat pemilihan', 'Beri nama pemilihan lalu simpan. Setelah itu atur peserta dan jabatan yang dipilih.'],
        ['#formPeserta', 'Peserta', 'Tambahkan peserta yang punya hak suara. Tiap peserta mendapat kode untuk memilih.'],
    ],
    'persetujuan_artikel' => [
        ['#tabStatus', 'Status', 'Pilih artikel yang menunggu persetujuan, sudah disetujui, atau ditolak.'],
        ['#daftarPersetujuan', 'Periksa artikel', 'Buka artikel untuk membaca isinya, lalu setujui atau tolak dengan alasan.'],
    ],
    'tim_tanggap' => [
        ['#statistikDarah', 'Ringkasan', 'Jumlah anggota per golongan darah.'],
        ['#filterGolongan', 'Saring golongan darah', 'Cari pendonor yang cocok berdasarkan golongan darah dan rhesus.'],
        ['#daftarDarah', 'Daftar pendonor', 'Hubungi anggota langsung lewat WhatsApp dari daftar ini.'],
    ],

    'absen' => [
        ['#btnBuatAbsen', 'Buat absen kegiatan', 'Isi nama kegiatan dan pilihan jabatan peserta. Setiap absen otomatis punya QR Code sendiri.'],
        $cari('#searchAbsen', 'nama kegiatan'),
        ['#periodeAbsen', 'Saring per periode', 'Absen dicatat per periode kepengurusan. Pilih periode untuk melihat absen milik periode itu saja.'],
        ['#gridAbsen > :first-child', 'Bagikan dan pantau', 'Unduh QR atau salin link untuk dibagikan ke peserta, lalu buka daftar peserta untuk melihat siapa saja yang sudah mengisi.'],
    ],
    'profil' => [
        ['#formProfil', 'Data akun', 'Ubah nama, email untuk login, dan foto profil, lalu klik Simpan Profil.'],
        ['#formPassword', 'Ganti password', 'Masukkan password lama, lalu password baru dua kali. Klik ikon mata untuk melihat yang diketik.'],
    ],
    'linktree' => [
        ['#btnTambahLink', 'Tambah link', 'Isi nama dan alamat link. Link langsung tampil di halaman publik untuk semua orang.'],
        ['#statLink', 'Jumlah pengunjung', 'Berapa kali halaman link dibuka dan berapa kali link di dalamnya diklik.'],
        ['#btnTambahJudul', 'Kelompokkan dengan sub-judul', 'Sub-judul memisahkan link per kelompok, misalnya "Pedoman" atau "Media Sosial".'],
        ['#daftarLink', 'Atur urutan', 'Pakai tombol panah untuk menaikkan atau menurunkan link. Arahkan kursor di antara dua link lalu klik + untuk menyisipkan link atau sub-judul tepat di situ. Angka kecil di samping alamat adalah jumlah kliknya.'],
        ['#btnRiwayatLink', 'Riwayat perubahan', 'Linktree dipakai turun-temurun antarperiode, jadi setiap perubahan dicatat: siapa yang mengubah dan kapan. Klik tombol ini untuk melihatnya.'],
    ],
    'generator_qr' => [
        ['#btnBuatQR', 'Buat QR Code', 'Masukkan nama dan link tujuan. QR Code langsung dibuat dan siap diunduh.'],
        ['#periodeQR', 'Saring per periode', 'QR Code dicatat per periode kepengurusan. Pilih periode untuk melihat QR milik periode itu saja.'],
        $cari('#searchQR', 'nama atau link tujuan'),
        ['#gridQR > :first-child', 'Unduh dan kelola', 'Unduh QR dalam format PNG untuk dicetak atau dibagikan. Tombol pensil mengubah, tombol tempat sampah menghapus.'],
    ],

    'role' => [
        ['[onclick="tambahRole()"]', 'Tambah role', 'Buat role lalu centang menu yang boleh dibuka role tersebut.'],
        $cari('#searchRole', 'nama role'),
        ['#tableRole', 'Daftar role', 'Ubah menu tiap role atau hapus role yang tidak dipakai.'],
    ],
    'periode' => [
        ['[onclick="tambahPeriode()"]', 'Tambah periode', 'Buat periode kepengurusan baru. Periode lama otomatis menjadi hanya-lihat (serah terima).'],
        ['#gridPeriode', 'Daftar periode', 'Ubah atau hapus periode yang belum memiliki data.'],
    ],
    'master_jemaat' => [
        ['#formJemaatBaru', 'Tambah jemaat', 'Hanya admin yang bisa menambah jemaat. Jemaat ini dipakai di data anggota, akun, dan pemilihan.'],
        $cari('#searchJemaat', 'nama jemaat'),
        ['#daftarJemaat', 'Daftar jemaat', 'Klik ikon pensil untuk mengganti nama. Jemaat yang masih punya data tidak bisa dihapus.'],
    ],
    'pengguna' => [
        ['[onclick="tambahPengguna()"]', 'Tambah pengguna', 'Buat akun, pilih role, lalu tetapkan periode atau jemaatnya.'],
        $cari('#searchPengguna', 'nama atau email'),
        ['#tablePengguna', 'Daftar pengguna', 'Ubah atau hapus akun dari sini.'],
    ],
    'audit_log' => [
        $cari('#searchAudit', 'nama pengguna atau data'),
        ['#filterAksi', 'Saring aksi', 'Tampilkan aktivitas tertentu saja: dibuat, diubah, dihapus, atau login.'],
        ['#daftarAudit', 'Catatan aktivitas', 'Siapa melakukan apa dan kapan, lengkap dengan nilai lama dan baru.'],
    ],
    'panduan' => [
        ['#pilihTopik', 'Pilih topik', 'Baca panduan lengkap untuk tiap fitur.'],
    ],
];
