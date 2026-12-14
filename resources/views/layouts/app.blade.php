<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    @stack('prepend-style')
    @include('includes.style')
    @stack('addon-style')

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-slate-100 text-slate-800 font-poppins" data-page="@yield('page')"
    data-toast-success="{{ session('toast_success') }}" data-toast-error="{{ session('error') }}">

    <div class="flex min-h-screen">

        @include('includes.sidebar')

        <div class="min-w-0 flex-1 lg:ml-72">

            {{-- Navbar --}}
            @include('includes.admin.navbar')

            {{-- Content --}}
            <main class="p-6 lg:p-8" style="padding-bottom:88px">

                @if (($langkahAwal = auth()->user()->langkahAwal()) && trim($__env->yieldContent('page')) !== 'dashboard')
                    @php $posisiAwal = array_search($langkahAwal, \App\Models\User::LANGKAH_AWAL); @endphp
                    <div class="mb-6 rounded-2xl border border-primary/10 bg-primary/5 p-5">
                        <p class="font-bold text-slate-800">Lengkapi data kepengurusan terlebih dahulu</p>
                        <p class="mt-1 text-sm text-slate-500">Isi berurutan. Fitur lain terbuka setelah ketiganya terisi.</p>
                        <ol class="mt-4 flex flex-wrap gap-2 text-sm">
                            @foreach (\App\Models\User::LANGKAH_AWAL as $i => $menu)
                                <li class="inline-flex items-center gap-2 rounded-xl border px-3 py-2 {{ $i < $posisiAwal ? 'border-slate-200 bg-white text-slate-500' : ($i === $posisiAwal ? 'border-primary bg-white font-semibold text-primary' : 'border-slate-200 text-slate-400') }}">
                                    <i class="fas {{ $i < $posisiAwal ? 'fa-circle-check' : ($i === $posisiAwal ? 'fa-circle-dot' : 'fa-lock') }}"></i>
                                    {{ $i + 1 }}. {{ \App\Models\Role::MENU_KEPENGURUSAN[$menu] }}
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

    @php
        $halamanTur = trim($__env->yieldContent('page'));
        $langkahTur = [...config("tur.{$halamanTur}", [['main h2', 'Halaman ini', 'Judul dan keterangan halaman menjelaskan fungsi halaman ini.']]),
            ['#tombolPanduan', 'Buka panduan lagi', 'Klik tombol ini kapan saja untuk mengulang panduan halaman ini.']];
    @endphp
    @include('includes.tur', ['kunci' => $halamanTur ?: 'umum', 'langkah' => $langkahTur])

    @include('includes.script')
    <script>
        App.submitLoading();
    </script>
    @stack('addon-script')

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        document.getElementById('btnOpenSidebar')?.addEventListener('click', () => {

            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');

        });

        document.getElementById('btnCloseSidebar')?.addEventListener('click', () => {

            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');

        });

        overlay?.addEventListener('click', () => {

            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');

        });
    </script>

</body>

</html>
