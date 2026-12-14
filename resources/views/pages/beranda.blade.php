@extends('layouts.publik')

@section('title', 'PPGT Klasis Makassar Timur')

@section('isi')
    @php
        $angka = [
            ['fa-users', 'bg-blue-500/20 text-blue-300', 'Anggota aktif', number_format($anggotaAktif, 0, ',', '.'), ''],
            ['fa-church', 'bg-amber-400/20 text-amber-300', 'Jemaat', $jemaats->count(), 'jemaat'],
            ['fa-layer-group', 'bg-indigo-400/20 text-indigo-200', 'Bidang pelayanan', $bidangs->count(), ''],
            ['fa-seedling', 'bg-emerald-400/20 text-emerald-300', 'Berdiri sejak', 1962, ''],
        ];
        $misi = [
            ['fa-people-group', 'bg-blue-50 text-blue-600', 'text-blue-600', 'Bersekutu', 'Koinonia', 'Menjalin kebersamaan dalam persekutuan sebagai satu tubuh Kristus.'],
            ['fa-bullhorn', 'bg-orange-50 text-orange-500', 'text-orange-500', 'Bersaksi', 'Marturia', 'Memberitakan kabar baik dan kebaikan Tuhan bagi sesama.'],
            ['fa-hand-holding-heart', 'bg-emerald-50 text-emerald-600', 'text-emerald-600', 'Melayani', 'Diakonia', 'Mewujudkan kasih dan pelayanan nyata kepada sesama.'],
        ];
        $maknaLogo = [
            ['bg-blue-600', 'Lingkaran', 'Lingkaran luar melambangkan persekutuan manusia dengan sesamanya. Lingkaran dalam melambangkan persekutuan manusia dengan Allah.'],
            ['bg-primary', 'Salib', 'Pelayanan PPGT selalu berpusat pada salib Kristus, dengan komitmen pelayan yang siap berkorban, siap menderita, dan siap menjadi hamba yang melayani.'],
            ['bg-red-600', 'Rumah Toraja (Tongkonan)', 'Menunjukkan kelahiran PPGT dari tengah orang Toraja. Bersama salib, rumah ini menembus lingkaran dalam sebagai tanda PPGT yang inklusif dan siap bersesama tanpa memandang latar belakang.'],
            ['bg-emerald-500', 'Daun kelapa muda', 'Kuncup yang siap mekar menandakan pemuda dengan jiwa idealisme yang tinggi. Jumlahnya 12, sebagai simbol 12 murid Tuhan Yesus dan 12 suku Israel.'],
            ['bg-slate-950', 'Alkitab', 'Dasar pelayanan PPGT adalah Alkitab, firman Allah yang hidup. Tulisan 1 Kor. 3:11 di atasnya adalah dasar berdirinya Gereja Toraja.'],
            ['bg-cyan-500', 'Tiga garis', 'Garis bergelombang di kiri dan kanan salib melambangkan Tri Panggilan Gereja: Marturia, Koinonia, dan Diakonia.'],
        ];
        $warnaLogo = [
            ['bg-blue-600', 'Biru', 'Semangat militansi dan ketenangan'],
            ['bg-slate-950', 'Hitam', 'Keagungan dan penaklukan kegelapan'],
            ['bg-emerald-500', 'Hijau muda', 'Pengharapan dan hidup baru'],
            ['bg-amber-400', 'Kuning perak', 'Kematangan, kebijaksanaan, keabadian, dan sukacita'],
            ['border-2 border-blue-300 bg-white', 'Putih', 'Kemurnian pelayanan dan kesucian persekutuan'],
        ];
    @endphp


        <section id="beranda" class="beranda-gelap text-white">
            <div class="wadah-publik">
                <div class="grid items-center gap-12 py-16 lg:grid-cols-12 lg:py-24">
                    <div class="lg:col-span-8">
                        <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold text-blue-50">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                            Pengurus Klasis Makassar Timur{{ $periode ? ' Periode '.$periode->nama : '' }}
                        </p>
                        <h1 class="mt-6 text-4xl font-extrabold leading-[1.12] tracking-tight sm:text-5xl lg:text-[4rem] 2xl:text-[4.75rem]">
                            Bersekutu, bersaksi,<br>
                            <span class="beranda-gradasi">dan melayani.</span>
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">
                            Pemuda Gereja Toraja yang dipanggil untuk menjadi terang ke mana pun pergi dan di mana pun berada.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="#pengurus" class="inline-flex items-center gap-3 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-primary shadow-lg shadow-black/20 transition hover:bg-blue-50">
                                <i class="fa-solid fa-people-group" aria-hidden="true"></i> Lihat pengurus <i class="fa-solid fa-chevron-down text-[10px]" aria-hidden="true"></i>
                            </a>
                            <a href="#tentang" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                                <i class="fa-solid fa-church text-blue-300" aria-hidden="true"></i> Tentang kami
                            </a>
                            <a href="#logo" class="inline-flex items-center gap-2 rounded-xl border border-amber-400/40 bg-amber-400/10 px-5 py-3 text-sm font-semibold text-amber-200 transition hover:bg-amber-400/20">
                                <i class="fa-solid fa-compass text-amber-300" aria-hidden="true"></i> Arti Lambang
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-col items-center lg:col-span-4 lg:items-end">
                        <div class="flex flex-col items-center">
                            <div class="rounded-full bg-white p-4 shadow-[0_0_70px_rgba(147,197,253,.5)]">
                                <div class="rounded-full border-[3px] border-amber-400 p-1.5">
                                    <img src="{{ asset('images/logo.png') }}" alt="Logo PPGT" class="h-52 w-52 rounded-full sm:h-60 sm:w-60 2xl:h-80 2xl:w-80">
                                </div>
                            </div>
                            <p class="-mt-3 inline-flex items-center gap-2 rounded-full border border-white/15 bg-[#0d1f4f] px-4 py-1.5 text-xs font-semibold text-blue-50">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span> 1 Kor. 3:11 · 1962
                            </p>
                        </div>
                    </div>
                </div>

                <dl class="grid grid-cols-2 gap-4 pb-14 lg:grid-cols-4 lg:gap-6 lg:pb-20">
                    @foreach ($angka as [$ikon, $warna, $label, $nilai, $satuan])
                        <div class="flex items-center gap-4 rounded-2xl border border-blue-300/20 bg-[#10245a]/60 p-4 lg:p-5">
                            <span class="{{ $warna }} flex h-12 w-12 flex-none items-center justify-center rounded-xl text-lg" aria-hidden="true">
                                <i class="fa-solid {{ $ikon }}"></i>
                            </span>
                            <div class="min-w-0">
                                <dt class="text-[11px] font-semibold uppercase tracking-wider text-blue-200">{{ $label }}</dt>
                                <dd class="whitespace-nowrap text-2xl font-extrabold lg:text-3xl">
                                    {{ $nilai }}
                                    @if ($satuan)
                                        <span class="text-xs font-medium text-blue-200">{{ $satuan }}</span>
                                    @endif
                                </dd>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        <section id="tentang" class="scroll-mt-20 py-20 lg:py-28">
            <div class="wadah-publik grid gap-12 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <p class="pil-publik"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Tentang kami</p>
                    <h2 class="judul-publik mt-4">Wadah pelayanan dan kaderisasi pemuda Gereja Toraja</h2>
                    <p class="mt-6 leading-8 text-slate-500">
                        PPGT dibentuk pada <strong class="font-semibold text-slate-800">11 Desember 1962</strong> sebagai Organisasi Intra Gerejawi pertama dalam Gereja Toraja. Di Klasis Makassar Timur, PPGT hadir bersama jemaat-jemaat untuk melaksanakan panggilan ini.
                    </p>

                    <figure class="relative mt-8 overflow-hidden rounded-2xl bg-gradient-to-br from-[#0b1f52] to-[#163a8f] p-6 text-white shadow-xl shadow-blue-950/25 sm:p-7">
                        <i class="fa-solid fa-book-open absolute -bottom-4 right-3 text-8xl text-white/10" aria-hidden="true"></i>
                        <p class="relative text-xs font-bold uppercase tracking-wider text-amber-300"><i class="fa-solid fa-bookmark mr-1" aria-hidden="true"></i> Dasar iman pelayanan</p>
                        <blockquote class="beranda-ayat relative mt-4 text-xl italic leading-9">
                            "Karena tidak ada seorang pun yang dapat meletakkan dasar lain dari pada dasar yang telah diletakkan, yaitu Yesus Kristus."
                        </blockquote>
                        <figcaption class="relative mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-white/15 pt-4 text-xs">
                            <span class="font-bold uppercase tracking-wider text-amber-300">1 Korintus 3:11</span>
                            <span class="text-blue-100">Alkitab Terjemahan Baru</span>
                        </figcaption>
                    </figure>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-3xl border border-blue-100/60 bg-gradient-to-br from-blue-50 to-white p-6 sm:p-10">
                        <p class="pil-publik border-transparent bg-white"><i class="fa-solid fa-eye" aria-hidden="true"></i> Visi</p>
                        <p class="mt-5 text-2xl font-semibold leading-snug text-slate-900 sm:text-[1.9rem] sm:leading-[1.35]">
                            Terwujudnya anggota PPGT yang memuliakan Tuhan, memberitakan kebaikan-Nya, menjadi berkat bagi manusia dan dunia.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Misi PPGT: panggilan gereja</h3>
                        <span class="text-xs font-semibold text-blue-600">Tiga Pilar Pelayanan</span>
                    </div>
                    <ul class="mt-4 grid gap-4 sm:grid-cols-3">
                        @foreach ($misi as [$ikon, $tile, $warnaIstilah, $judul, $istilah, $isi])
                            <li class="rounded-2xl border border-slate-200 bg-white p-5">
                                <span class="{{ $tile }} flex h-12 w-12 items-center justify-center rounded-xl" aria-hidden="true"><i class="fa-solid {{ $ikon }}"></i></span>
                                <p class="mt-4 font-semibold text-slate-900">{{ $judul }}</p>
                                <p class="{{ $warnaIstilah }} text-[11px] font-bold uppercase tracking-wider">{{ $istilah }}</p>
                                <p class="mt-3 text-sm leading-6 text-slate-500">{{ $isi }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 flex gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <span class="flex h-11 w-11 flex-none items-center justify-center rounded-xl bg-blue-100 text-blue-600" aria-hidden="true"><i class="fa-solid fa-flag"></i></span>
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-primary">Tujuan</h3>
                            <p class="mt-1 text-sm leading-7 text-slate-600">Mewujudkan warga gereja yang sadar dan bertanggung jawab terhadap tugas dan panggilannya di tengah-tengah gereja, masyarakat, dan alam semesta.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="logo" class="scroll-mt-20 bg-[#f5f7fd] py-20 lg:py-28">
            <div class="wadah-publik">
                <p class="pil-publik"><i class="fa-solid fa-shapes" aria-hidden="true"></i> Makna logo &amp; simbol</p>
                <h2 class="judul-publik mt-4">Identitas yang menuntun pelayanan</h2>
                <p class="mt-3 text-slate-500">Setiap garis, simbol, dan warna dalam lambang PPGT memuat arti panggilan pemuda Gereja Toraja.</p>

                <div class="mt-10 grid items-start gap-8 lg:grid-cols-12">
                    <div class="flex flex-col items-center rounded-3xl border border-slate-200 bg-white p-8 text-center lg:sticky lg:top-28 lg:col-span-4">
                        <div class="rounded-full bg-blue-50 p-6">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo PPGT" loading="lazy" class="h-48 w-48 rounded-full bg-white shadow-lg 2xl:h-64 2xl:w-64">
                        </div>
                        <p class="pil-publik mt-6 normal-case tracking-normal">Lambang Resmi PPGT</p>
                        <p class="mt-2 text-xs text-slate-500">Persekutuan Pemuda Gereja Toraja</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                        @foreach ($maknaLogo as [$titik, $bagian, $arti])
                            <article class="rounded-2xl border border-slate-200 bg-white p-6">
                                <h3 class="flex items-center gap-3 font-semibold text-slate-900">
                                    <span class="{{ $titik }} h-2.5 w-2.5 flex-none rounded-full" aria-hidden="true"></span>{{ $bagian }}
                                </h3>
                                <p class="mt-3 text-sm leading-7 text-slate-500">{{ $arti }}</p>
                            </article>
                        @endforeach
                        <article class="rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50/60 to-white p-6 sm:col-span-2">
                            <h3 class="flex items-center gap-3 font-semibold text-slate-900">
                                <span class="h-2.5 w-2.5 flex-none rounded-full bg-amber-400" aria-hidden="true"></span>Bintang delapan
                            </h3>
                            <p class="mt-3 text-sm leading-7 text-slate-500">PPGT harus menjadi terang ke mana pun pergi dan di mana pun berada.</p>
                        </article>
                    </div>
                </div>

                <div class="mt-10 border-t border-slate-200 pt-8">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Makna warna</h3>
                        <span class="text-xs text-slate-400">5 elemen warna lambang</span>
                    </div>
                    <dl class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach ($warnaLogo as [$kelas, $warna, $arti])
                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <dt class="flex items-center gap-2.5 text-sm font-semibold text-slate-900">
                                    <span class="{{ $kelas }} h-3 w-3 flex-none rounded-full" aria-hidden="true"></span>{{ $warna }}
                                </dt>
                                <dd class="mt-2 text-xs leading-5 text-slate-500">{{ $arti }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>

        @php
            $ikonBidang = fn ($nama) => match (true) {
                str_contains($nama, 'Umum') => 'fa-building-columns',
                str_contains($nama, 'Spiritual') => 'fa-book-open',
                str_contains($nama, 'Kaderisasi') => 'fa-people-group',
                str_contains($nama, 'SDM') => 'fa-arrow-trend-up',
                str_contains($nama, 'Sosial') => 'fa-hand-holding-heart',
                default => 'fa-layer-group',
            };
            $rapiNama = fn ($p) => \Illuminate\Support\Str::title(mb_strtolower($p->nama ?? '-'));
            $inisial = fn ($nama) => collect(explode(' ', $nama))->filter()->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->join('');
            $utama = $bidangs->first();
            $lainnya = $bidangs->slice(1);
            $totalPengurus = $bidangs->sum(fn ($b) => $b->pengurus->count());
        @endphp

        <section id="pengurus" class="scroll-mt-20 bg-[#F6F8FB] py-20 lg:py-24">
            <div class="wadah-publik space-y-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="space-y-2.5">
                        <p class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-blue-50 px-3.5 py-1 text-xs font-semibold uppercase tracking-wide text-blue-700">
                            <i class="fa-solid fa-people-group text-[13px]" aria-hidden="true"></i>
                            Kepengurusan{{ $periode ? ' periode '.$periode->nama : '' }}
                        </p>
                        <h2 class="text-3xl font-extrabold tracking-tight text-[#0D213F] sm:text-4xl">Pengurus PPGT KMTr</h2>
                    </div>

                    <div class="flex flex-col items-start gap-2 md:items-end">
                        <p class="max-w-md text-sm leading-relaxed text-slate-600 md:text-right">{{ $totalPengurus }} pengurus yang melayani di {{ $bidangs->count() }} bidang pelayanan PPGT Klasis Makassar Timur.</p>
                        <p class="inline-flex items-center gap-3 rounded-xl border border-slate-200/80 bg-white px-3.5 py-1.5 text-xs font-semibold tabular-nums text-[#0D213F] shadow-sm">
                            <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-blue-600"></span>{{ $bidangs->count() }} Bidang Pelayanan</span>
                            <span class="text-slate-300">•</span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500"></span>{{ $totalPengurus }} Pengurus Aktif</span>
                        </p>
                    </div>
                </div>

                @if ($utama)
                    <article class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-[#08162B] via-[#0D213F] to-[#132B52] p-5 text-white shadow-lg sm:p-6">
                        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full border border-white/[0.06]" aria-hidden="true"></div>

                        <div class="relative grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-stretch">
                            <div class="relative min-h-[240px] overflow-hidden rounded-xl border border-white/10 bg-[#08162B] lg:col-span-5">
                                @if ($utama->foto)
                                    <img src="{{ $utama->foto }}" alt="Foto bersama {{ $utama->nama }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                                @else
                                    <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-white/30">
                                        <i class="fa-solid fa-people-group text-5xl" aria-hidden="true"></i>
                                        <span class="text-xs">Foto bersama belum tersedia</span>
                                    </div>
                                @endif
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#08162B]/90 via-[#08162B]/40 to-transparent" aria-hidden="true"></div>
                                <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#08162B]/80 px-3 py-1 text-[11px] font-semibold">
                                    <i class="fa-solid fa-camera text-[11px] text-amber-300" aria-hidden="true"></i> Foto {{ $utama->nama }}
                                </span>
                            </div>

                            <div class="flex flex-col justify-between gap-5 py-1 lg:col-span-7">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-3.5">
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-amber-300">
                                            <i class="fa-solid {{ $ikonBidang($utama->nama) }} text-lg" aria-hidden="true"></i>
                                        </span>
                                        <div>
                                            <p class="flex items-center gap-2">
                                                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Bidang 01</span>
                                                <span class="text-white/30">•</span>
                                                <span class="text-[11px] font-medium text-slate-300">Pengurus Harian</span>
                                            </p>
                                            <h3 class="text-xl font-bold tracking-tight sm:text-2xl">{{ $utama->nama }}</h3>
                                        </div>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold tabular-nums">
                                        <i class="fa-solid fa-user-group text-[11px] text-amber-300" aria-hidden="true"></i> {{ $utama->pengurus->count() }} Orang
                                    </span>
                                </div>

                                <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    @forelse ($utama->pengurus as $p)
                                        @php
                                            $nama = $rapiNama($p);
                                            $ketua = $loop->first;
                                            $wakil = str_starts_with($p->jabatan->nama, 'Wakil');
                                        @endphp
                                        <li class="{{ $ketua ? 'border-amber-400/35 bg-white/[0.08] hover:bg-white/[0.12]' : 'border-white/10 bg-white/[0.06] hover:bg-white/[0.10]' }} flex items-center justify-between gap-3 rounded-xl border px-4 py-3.5 transition-colors">
                                            <span class="flex min-w-0 items-center gap-3">
                                                @if ($p->foto)
                                                    <img src="{{ $p->foto }}" alt="{{ $nama }}" loading="lazy" class="h-10 w-10 shrink-0 rounded-full object-cover">
                                                @else
                                                    <span class="{{ $ketua ? 'bg-amber-400 font-extrabold text-[#08162B]' : 'bg-white/15 font-bold text-white' }} flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs tracking-wide">{{ $inisial($nama) }}</span>
                                                @endif
                                                <span class="text-[14.5px] font-semibold leading-snug">{{ $nama }}</span>
                                            </span>
                                            <span class="{{ $ketua ? 'border-amber-400/30 bg-amber-400/15 text-amber-300' : ($wakil ? 'border-white/15 bg-white/10 text-slate-200' : 'border-sky-400/25 bg-sky-400/15 text-sky-200') }} inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold">{{ $p->jabatan->nama }}</span>
                                        </li>
                                    @empty
                                        <li class="text-sm text-slate-300">Pengurus belum dicantumkan</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </article>
                @else
                    <p class="text-slate-500">Belum ada data kepengurusan.</p>
                @endif

                <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
                    @foreach ($lainnya as $bidang)
                        @php
                            $ketua = $bidang->pengurus->first();
                            $anggota = $bidang->pengurus->slice(1)->values();
                        @endphp
                        <article class="flex h-full flex-col justify-between gap-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                            <div class="space-y-4">
                                <div class="relative h-48 w-full overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100">
                                    @if ($bidang->foto)
                                        <img src="{{ $bidang->foto }}" alt="Foto bersama {{ $bidang->nama }}" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full flex-col items-center justify-center gap-2 text-slate-400">
                                            <i class="fa-solid fa-people-group text-4xl" aria-hidden="true"></i>
                                            <span class="text-xs">Foto bersama belum tersedia</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-700">
                                            <i class="fa-solid {{ $ikonBidang($bidang->nama) }}" aria-hidden="true"></i>
                                        </span>
                                        <div>
                                            <span class="block text-[11px] font-bold uppercase tracking-wider text-blue-700">Bidang {{ str_pad($loop->iteration + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <h3 class="text-lg font-bold leading-snug text-[#0D213F]">{{ $bidang->nama }}</h3>
                                        </div>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold tabular-nums text-slate-700">{{ $bidang->pengurus->count() }} Orang</span>
                                </div>
                            </div>

                            <div class="space-y-3">
                                @if ($ketua)
                                    @php $nama = $rapiNama($ketua); @endphp
                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50/75 px-3.5 py-2.5">
                                        <span class="flex min-w-0 items-center gap-3">
                                            @if ($ketua->foto)
                                                <img src="{{ $ketua->foto }}" alt="{{ $nama }}" loading="lazy" class="h-9 w-9 shrink-0 rounded-full object-cover">
                                            @else
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0D213F] text-xs font-bold text-white">{{ $inisial($nama) }}</span>
                                            @endif
                                            <span class="text-sm font-semibold leading-snug text-[#0D213F]">{{ $nama }}</span>
                                        </span>
                                        <span class="inline-flex shrink-0 items-center rounded-full border border-blue-200 bg-white px-2.5 py-0.5 text-[11px] font-semibold text-blue-700">{{ $ketua->jabatan->nama }}</span>
                                    </div>
                                @else
                                    <p class="text-sm text-slate-400">Pengurus belum dicantumkan</p>
                                @endif

                                @if ($anggota->isNotEmpty())
                                    <ul class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                        @foreach ($anggota as $p)
                                            @php $nama = $rapiNama($p); @endphp
                                            <li class="{{ $loop->last && $anggota->count() % 2 ? 'sm:col-span-2' : '' }} flex items-center gap-2.5 rounded-xl border border-slate-200/60 bg-slate-50/90 px-3 py-2.5">
                                                @if ($p->foto)
                                                    <img src="{{ $p->foto }}" alt="{{ $nama }}" loading="lazy" class="h-8 w-8 shrink-0 rounded-full object-cover">
                                                @else
                                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-[11px] font-bold text-[#132B52]">{{ $inisial($nama) }}</span>
                                                @endif
                                                <span class="min-w-0">
                                                    <span class="block text-[13.5px] font-medium leading-snug text-slate-800">{{ $nama }}</span>
                                                    <span class="block text-[11px] text-slate-500">{{ $p->jabatan->nama }}</span>
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="keanggotaan" class="scroll-mt-20 py-20 lg:py-24">
            <div class="wadah-publik grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <p class="pil-publik"><i class="fa-solid fa-user-group" aria-hidden="true"></i> Keanggotaan</p>
                    <h2 class="judul-publik mt-4">Siapa anggota PPGT?</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-500">Keanggotaan PPGT terbuka bagi segenap pemuda Gereja Toraja yang ingin bertumbuh dan berkarya dalam persekutuan Kristus.</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:col-span-8">
                    <article class="rounded-3xl border border-blue-200 bg-gradient-to-br from-white to-blue-50 p-6 sm:p-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-700 text-white" aria-hidden="true"><i class="fa-solid fa-user-check"></i></span>
                        <h3 class="mt-5 text-[11px] font-bold uppercase tracking-wider text-blue-700">Anggota Biasa</h3>
                        <p class="mt-1 text-3xl font-bold text-slate-900">15–35 tahun</p>
                        <p class="mt-3 text-sm leading-7 text-slate-500">Semua anggota Gereja Toraja dalam rentang umur ini otomatis menjadi Anggota Biasa PPGT.</p>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500 text-white" aria-hidden="true"><i class="fa-solid fa-handshake-angle"></i></span>
                        <h3 class="mt-5 text-[11px] font-bold uppercase tracking-wider text-orange-600">Anggota Luar Biasa</h3>
                        <p class="mt-1 text-3xl font-bold text-slate-900">Setia dan loyal</p>
                        <p class="mt-3 text-sm leading-7 text-slate-500">Anggota Gereja Toraja di luar rentang umur tersebut yang setia dan loyal kepada PPGT, serta pemuda lainnya yang bersedia menerima AD/ART PPGT.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="jemaat" class="beranda-gelap scroll-mt-20 py-16 text-white lg:py-20">
            <div class="wadah-publik">
                <div class="flex flex-wrap items-start justify-between gap-6">
                    <div class="max-w-xl">
                        <p class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-amber-300"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Struktur wilayah</p>
                        <h2 class="mt-4 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">{{ $jemaats->count() }} jemaat, satu persekutuan</h2>
                        <p class="mt-3 text-sm leading-7 text-blue-100">Klasis Makassar Timur menaungi {{ $jemaats->count() }} persekutuan jemaat yang bergandengan tangan dalam satu komitmen iman.</p>
                    </div>
                    <p class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-medium text-blue-50">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span> Satu koordinasi Klasis Makassar Timur
                    </p>
                </div>

                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($jemaats as $nama)
                        <li class="flex items-center gap-4 rounded-2xl border border-blue-300/20 bg-[#10245a]/60 p-5">
                            <span class="flex h-12 w-12 flex-none items-center justify-center rounded-xl bg-amber-400/15 text-amber-300" aria-hidden="true"><i class="fa-solid fa-church"></i></span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-blue-200">Jemaat {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                                <p class="font-bold">{{ $nama }}</p>
                                <p class="mt-0.5 text-xs text-blue-200"><i class="fa-solid fa-location-dot mr-1" aria-hidden="true"></i>Klasis Makassar Timur</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-blue-100">Belum ada data jemaat.</li>
                    @endforelse
                </ul>
            </div>
        </section>

        @if ($artikels->isNotEmpty())
            <section id="artikel" class="scroll-mt-20 bg-[#f5f7fd] py-20 lg:py-24">
                <div class="wadah-publik">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="pil-publik"><i class="fa-regular fa-newspaper" aria-hidden="true"></i> Artikel</p>
                            <h2 class="judul-publik mt-4">Artikel terbaru</h2>
                            <p class="mt-3 text-sm text-slate-500">Tulisan dari jemaat-jemaat di Klasis Makassar Timur.</p>
                        </div>
                        <a href="{{ route('artikel.daftar') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-primary transition hover:border-primary">
                            Lihat semua artikel <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($artikels as $artikel)
                            @include('includes.publik.artikel-kartu')
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section id="layanan" class="scroll-mt-20 py-20 lg:py-24">
            <div class="wadah-publik">
                <p class="pil-publik"><i class="fa-solid fa-grip" aria-hidden="true"></i> Layanan</p>
                <h2 class="judul-publik mt-4">Yang bisa Anda akses</h2>
                <p class="mt-3 text-sm text-slate-500">Pusat fasilitas dan berkas administrasi organisasi PPGT Klasis Makassar Timur untuk jemaat dan pengurus.</p>

                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    @foreach ([
                        [route('peminjaman'), 'fa-box-open', 'bg-blue-700', 'Peminjaman inventaris', 'Online', 'bg-emerald-50 text-emerald-700', 'Ajukan peminjaman barang inventaris PPGT KMTr.'],
                        [route('linktree'), 'fa-folder-open', 'bg-amber-500', 'Tautan & dokumen', 'Arsip', 'bg-blue-50 text-primary', 'Buka juknis, peraturan, logo, dan tautan penting lainnya.'],
                    ] as [$tujuan, $ikon, $tile, $judul, $label, $warnaLabel, $isi])
                        <a href="{{ $tujuan }}" class="group flex items-center gap-5 rounded-3xl border border-slate-200 bg-slate-50 p-6 transition hover:border-primary sm:p-8">
                            <span class="{{ $tile }} flex h-14 w-14 flex-none items-center justify-center rounded-2xl text-xl text-white" aria-hidden="true">
                                <i class="fa-solid {{ $ikon }}"></i>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2 text-lg font-semibold text-slate-900">
                                    {{ $judul }}
                                    <span class="{{ $warnaLabel }} rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase">{{ $label }}</span>
                                </span>
                                <span class="mt-1 block text-sm leading-6 text-slate-500">{{ $isi }}</span>
                            </span>
                            <span class="flex h-10 w-10 flex-none items-center justify-center rounded-full border border-slate-200 bg-white text-xs text-slate-400 transition group-hover:bg-primary group-hover:text-white" aria-hidden="true">
                                <i class="fa-solid fa-chevron-right"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

@endsection
