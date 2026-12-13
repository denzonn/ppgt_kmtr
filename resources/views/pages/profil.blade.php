@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page', 'profil')
@section('page_title', 'Profil Saya')

@php
    $kelasInput = 'w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:ring-primary';
    $kelasLabel = 'mb-2 block text-sm font-semibold text-slate-700';
@endphp

@section('content')
    <div class="grid gap-6 lg:grid-cols-[20rem_1fr]">

        {{-- Kartu identitas --}}
        <aside class="h-fit overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="h-24 bg-gradient-to-br from-primary to-primary/70"></div>
            <div class="-mt-14 px-6 pb-6 text-center">
                <div class="mx-auto h-28 w-28 overflow-hidden rounded-full border-4 border-white bg-slate-100 shadow">
                    <img id="pratinjauFoto" src="{{ $user->foto }}" alt="" class="{{ $user->foto ? '' : 'hidden' }} h-full w-full object-cover">
                    <div id="fotoKosong" class="{{ $user->foto ? 'hidden' : 'flex' }} h-full w-full items-center justify-center">
                        <i class="fa-solid fa-user text-4xl text-slate-300"></i>
                    </div>
                </div>
                <h2 class="mt-3 break-words text-lg font-bold text-slate-800">{{ $user->name }}</h2>
                <p class="break-all text-sm text-slate-500">{{ $user->email }}</p>

                <dl class="mt-5 divide-y divide-slate-100 rounded-xl border border-slate-100 text-left text-sm">
                    <div class="flex justify-between gap-3 px-4 py-2.5">
                        <dt class="text-slate-500">Peran</dt>
                        <dd class="text-right font-semibold text-slate-700">{{ $user->role?->nama ?? '-' }}</dd>
                    </div>
                    @if ($user->periode)
                        <div class="flex justify-between gap-3 px-4 py-2.5">
                            <dt class="text-slate-500">Periode</dt>
                            <dd class="text-right font-semibold text-slate-700">{{ $user->periode->nama }}</dd>
                        </div>
                    @endif
                    @if ($user->jemaat)
                        <div class="flex justify-between gap-3 px-4 py-2.5">
                            <dt class="text-slate-500">Jemaat</dt>
                            <dd class="text-right font-semibold text-slate-700">{{ $user->jemaat->nama }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-3 px-4 py-2.5">
                        <dt class="text-slate-500">Bergabung</dt>
                        <dd class="text-right font-semibold text-slate-700">{{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </aside>

        <div class="space-y-6">

            {{-- Data akun --}}
            <form id="formProfil" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                @csrf
                @method('PUT')
                <input type="hidden" name="hapus_foto" id="hapusFoto" value="0">

                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="font-bold text-slate-800">Data Akun</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Nama, email untuk login, dan foto profil.</p>
                </div>

                <div class="space-y-5 p-6">
                    <div>
                        <span class="{{ $kelasLabel }}">Foto Profil</span>
                        <div class="flex flex-wrap items-center gap-2">
                            <label for="inputFoto"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                <i class="fas fa-camera"></i> Pilih Foto
                            </label>
                            <input type="file" id="inputFoto" name="foto" accept="image/*" class="hidden">
                            <button type="button" id="btnHapusFoto"
                                class="{{ $user->foto ? '' : 'hidden' }} rounded-xl px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                Hapus foto
                            </button>
                            <span id="namaFoto" class="text-xs text-slate-400">JPG atau PNG, maksimal 2 MB.</span>
                        </div>
                        @error('foto') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="{{ $kelasLabel }}">Nama</label>
                            <input type="text" id="name" name="name" required maxlength="255" value="{{ old('name', $user->name) }}" class="{{ $kelasInput }}">
                            @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="{{ $kelasLabel }}">Email</label>
                            <input type="email" id="email" name="email" required maxlength="255" value="{{ old('email', $user->email) }}" class="{{ $kelasInput }}">
                            @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <p class="text-xs text-slate-400"><i class="fas fa-circle-info mr-1"></i>Kalau email diganti, login berikutnya memakai email yang baru.</p>
                </div>

                <div class="flex justify-end border-t border-slate-100 px-6 py-4">
                    <button class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90">Simpan Profil</button>
                </div>
            </form>

            {{-- Password --}}
            <form id="formPassword" method="POST" action="{{ route('password.update') }}" class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                @csrf
                @method('PUT')

                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="font-bold text-slate-800">Ganti Password</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Masukkan password lama, lalu password baru dua kali.</p>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-3">
                    @foreach (['current_password' => 'Password Lama', 'password' => 'Password Baru', 'password_confirmation' => 'Ulangi Password Baru'] as $nama => $label)
                        <div>
                            <label for="{{ $nama }}" class="{{ $kelasLabel }}">{{ $label }}</label>
                            <div class="relative">
                                <input type="password" id="{{ $nama }}" name="{{ $nama }}" required autocomplete="{{ $nama === 'current_password' ? 'current-password' : 'new-password' }}"
                                    class="{{ $kelasInput }} pr-11">
                                <button type="button" data-lihat="{{ $nama }}" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-slate-400 hover:text-slate-600">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            @error($nama, 'updatePassword') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end border-t border-slate-100 px-6 py-4">
                    <button class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:opacity-90">Ganti Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
        function tampilkanFoto(src) {
            $('#pratinjauFoto').attr('src', src || '').toggleClass('hidden', !src);
            $('#fotoKosong').toggleClass('hidden', !!src).toggleClass('flex', !src);
            $('#btnHapusFoto').toggleClass('hidden', !src);
        }

        $('#inputFoto').on('change', function() {
            const file = this.files[0];
            if (!file) return;

            $('#hapusFoto').val('0');
            $('#namaFoto').text(file.name);
            tampilkanFoto(URL.createObjectURL(file));
        });

        $('#btnHapusFoto').on('click', function() {
            $('#inputFoto').val('');
            $('#hapusFoto').val('1');
            $('#namaFoto').text('Foto dihapus setelah klik Simpan Profil.');
            tampilkanFoto(null);
        });

        $('[data-lihat]').on('click', function() {
            const input = $('#' + this.dataset.lihat);
            const lihat = input.attr('type') === 'password';

            input.attr('type', lihat ? 'text' : 'password');
            $(this).find('i').toggleClass('fa-eye', !lihat).toggleClass('fa-eye-slash', lihat);
        });
    </script>
@endpush
