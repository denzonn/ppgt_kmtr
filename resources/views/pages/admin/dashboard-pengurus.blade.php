@extends('layouts.app')

@section('title', 'Dashboard')
@section('page', 'dashboard')
@section('page_title', 'Dashboard')

@php
    $user = auth()->user();
    $langkahInfo = [
        'bidang' => ['fa-sitemap', 'Buat bidang-bidang kepengurusan periode ini beserta jumlah anggotanya.'],
        'jabatan' => ['fa-id-badge', 'Buat daftar nama jabatan seperti Ketua, Sekretaris, atau Anggota.'],
        'pengurus' => ['fa-user-tie', 'Pilih anggota lalu tetapkan bidang dan jabatannya.'],
    ];
    $posisi = $langkah ? array_search($langkah, \App\Models\User::LANGKAH_AWAL) : count(\App\Models\User::LANGKAH_AWAL);
@endphp

@section('content')
    <div class="space-y-6">

        {{-- Sambutan, gaya sama dengan dashboard admin --}}
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-blue-700 to-blue-600 p-6 text-white shadow-xl md:p-8">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 sm:h-56 sm:w-56"></div>
            <div class="absolute bottom-0 right-24 hidden h-24 w-24 rounded-full bg-white/10 sm:block"></div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold backdrop-blur">
                        <i class="fas fa-people-group"></i> Pengurus Klasis · Periode {{ $periode->nama }}
                    </span>
                    <h2 class="mt-4 text-2xl font-bold leading-tight sm:text-3xl">Shalom, {{ $user->name }}</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-white/80">
                        @if ($langkah)
                            Lengkapi tiga langkah di bawah secara berurutan. Program Kerja, Absen, Linktree, dan fitur lain terbuka setelah ketiganya terisi.
                        @else
                            Data kepengurusan sudah lengkap. Berikut ringkasan pelayanan tahun {{ $tahun }}.
                        @endif
                    </p>
                </div>

                @if ($langkah)
                    <div class="shrink-0 rounded-2xl bg-white/10 px-5 py-4 backdrop-blur lg:w-56">
                        <p class="text-xs text-white/70">Langkah awal</p>
                        <p class="mt-1 text-3xl font-bold">{{ $posisi }}<span class="text-lg text-white/60"> / 3</span></p>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/20">
                            <div class="h-full rounded-full bg-white" style="width: {{ $posisi / 3 * 100 }}%"></div>
                        </div>
                    </div>
                @else
                    <div class="hidden shrink-0 text-right lg:block">
                        <p class="text-white/70">{{ now()->translatedFormat('l') }}</p>
                        <p class="text-2xl font-bold">{{ now()->translatedFormat('d F Y') }}</p>
                    </div>
                @endif
            </div>
        </section>

        @if ($langkah)
            {{-- Langkah awal --}}
            <ol id="langkahAwal" class="grid gap-4 md:grid-cols-3">
                @foreach (\App\Models\User::LANGKAH_AWAL as $i => $menu)
                    @php
                        $selesai = $i < $posisi;
                        $sekarang = $i === $posisi;
                    @endphp
                    <li class="relative flex flex-col rounded-[24px] bg-white p-6 shadow-sm ring-1 {{ $sekarang ? 'ring-2 ring-primary' : 'ring-slate-200' }} {{ $i > $posisi ? 'opacity-60' : '' }}">
                        <span class="absolute right-5 top-4 text-5xl font-black {{ $sekarang ? 'text-primary/15' : 'text-slate-100' }}">0{{ $i + 1 }}</span>

                        <span class="relative flex h-14 w-14 items-center justify-center rounded-2xl {{ $selesai || $sekarang ? 'bg-primary text-white' : 'bg-slate-100 text-slate-400' }}">
                            <i class="fa-solid {{ $selesai ? 'fa-check' : $langkahInfo[$menu][0] }} text-xl"></i>
                        </span>

                        <h3 class="relative mt-5 text-lg font-bold text-slate-800">{{ \App\Models\Role::MENU_KEPENGURUSAN[$menu] }}</h3>
                        <p class="mt-1 flex-1 text-sm leading-6 text-slate-500">{{ $langkahInfo[$menu][1] }}</p>

                        <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                            <span class="text-sm text-slate-500"><b class="text-slate-800">{{ $jumlah[$menu] }}</b> data</span>
                            @if ($sekarang)
                                <a href="{{ route("kepengurusan.{$menu}.index", $periode) }}"
                                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:opacity-90">
                                    Isi sekarang <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            @elseif ($selesai)
                                <a href="{{ route("kepengurusan.{$menu}.index", $periode) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
                                    <i class="fas fa-circle-check"></i> Selesai
                                </a>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-400"><i class="fas fa-lock text-xs"></i> Terkunci</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @else
            {{-- Ringkasan periode --}}
            @php
                $kartu = [
                    ['Pengurus', $ringkasan['pengurus'], "{$ringkasan['bidang']} bidang · {$ringkasan['jabatan']} jabatan", 'fa-user-tie', 'pengurus'],
                    ['Program Kerja', $ringkasan['program_kerja'], "tahun {$tahun}", 'fa-clipboard-list', 'program_kerja'],
                    ['Kegiatan', $ringkasan['kegiatan'], "direncanakan tahun {$tahun}", 'fa-calendar-check', 'program_kerja'],
                    ['Anggaran', 'Rp ' . number_format($ringkasan['anggaran'], 0, ',', '.'), "total kegiatan {$tahun}", 'fa-wallet', 'program_kerja'],
                ];
            @endphp
            <div id="ringkasanPeriode" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($kartu as [$label, $nilai, $keterangan, $ikon, $menu])
                    <a href="{{ route("kepengurusan.{$menu}.index", $periode) }}"
                        class="group rounded-[24px] bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-xl md:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm text-slate-500">{{ $label }}</p>
                                <p class="mt-3 break-words text-3xl font-black text-slate-800 {{ is_string($nilai) ? 'xl:text-2xl' : 'md:text-4xl' }}">{{ $nilai }}</p>
                                <p class="mt-2 text-sm text-primary">{{ $keterangan }}</p>
                            </div>
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary transition group-hover:bg-primary group-hover:text-white">
                                <i class="fa-solid {{ $ikon }} text-lg"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <section id="agendaPeriode" class="rounded-[24px] bg-white p-5 shadow-sm ring-1 ring-slate-200 md:p-6 lg:col-span-2">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Agenda 3 bulan ke depan</h3>
                            <p class="text-xs text-slate-500">Kegiatan program kerja yang dijadwalkan.</p>
                        </div>
                        <a href="{{ route('kepengurusan.program_kerja.index', $periode) }}" class="shrink-0 text-xs font-semibold text-primary hover:underline">Program kerja <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>

                    <div class="mt-5 space-y-5">
                        @foreach ($agenda as $i => $bulan)
                            @php [$namaBulan, $tahunBulan] = explode(' ', $bulan['bulan']); @endphp
                            <div class="flex gap-4">
                                <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-2xl py-3 {{ $i === 0 ? 'bg-primary text-white' : 'bg-slate-100 text-slate-600' }}">
                                    <span class="text-sm font-bold">{{ \Illuminate\Support\Str::substr($namaBulan, 0, 3) }}</span>
                                    <span class="text-[11px] opacity-70">{{ $tahunBulan }}</span>
                                </div>
                                <div class="min-w-0 flex-1 space-y-2">
                                    @forelse ($bulan['kegiatan'] as $kegiatan)
                                        <div class="rounded-xl border border-slate-200 px-4 py-2.5">
                                            <p class="text-sm font-semibold text-slate-700">{{ $kegiatan->nama }}</p>
                                            <p class="text-xs text-slate-500">{{ $kegiatan->programKerja->bidang->nama }} · {{ $kegiatan->programKerja->nama }}</p>
                                        </div>
                                    @empty
                                        <div class="flex h-full min-h-[3.5rem] items-center rounded-xl border border-dashed border-slate-200 px-4 text-sm text-slate-400">
                                            Belum ada kegiatan di {{ $namaBulan }}.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section id="layananPeriode" class="h-fit rounded-[24px] bg-white p-5 shadow-sm ring-1 ring-slate-200 md:p-6">
                    <h3 class="text-lg font-bold text-slate-800">Layanan periode ini</h3>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        @foreach ([
                            ['pendampingan', 'Pendampingan', $ringkasan['pendampingan'], 'kegiatan', 'fa-handshake-angle', fn () => route('kepengurusan.pendampingan.index', $periode)],
                            ['absen', 'Absen', $ringkasan['absen'], 'absen', 'fa-clipboard-check', fn () => route('absen.index')],
                            ['generator_qr', 'QR Code', $ringkasan['qr'], 'QR', 'fa-qrcode', fn () => route('generate_qr.index')],
                            ['linktree', 'Linktree', null, 'kelola link', 'fa-link', fn () => route('linktree.index')],
                        ] as [$menu, $label, $nilai, $satuan, $ikon, $url])
                            @if ($user->bisaMenu($menu))
                                <a href="{{ $url() }}" class="group flex flex-col rounded-2xl bg-slate-50 p-4 transition hover:bg-primary hover:text-white">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-primary shadow-sm">
                                        <i class="fa-solid {{ $ikon }}"></i>
                                    </span>
                                    <span class="mt-3 text-sm font-bold text-slate-800 group-hover:text-white">{{ $label }}</span>
                                    <span class="text-xs text-slate-500 group-hover:text-white/80">{{ $nilai !== null ? "{$nilai} {$satuan}" : $satuan }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </section>
            </div>
        @endif
    </div>
@endsection
