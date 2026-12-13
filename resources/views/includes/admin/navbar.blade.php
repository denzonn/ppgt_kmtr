<header class="sticky top-0 z-30 bg-white border-b border-slate-200">

    <div class="h-16 sm:h-20 flex items-center justify-between px-4 sm:px-6 lg:px-8">

        {{-- Left --}}
        <div class="flex items-center gap-2 sm:gap-4">

            {{-- Mobile --}}
            <button id="btnOpenSidebar"
                class="lg:hidden flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 rounded-xl border border-slate-200 hover:bg-slate-100 transition">

                <i class="fa-solid fa-bars"></i>

            </button>

        </div>

        {{-- Right --}}
        <div class="flex items-center gap-2 sm:gap-4">

            {{-- Search --}}
            <div class="hidden md:flex relative">

                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                </i>

                <input type="text" placeholder="Cari..."
                    class="w-72 pl-11 pr-4 h-11 rounded-xl
                    border border-slate-200
                    bg-slate-50
                    focus:border-primary
                    focus:ring-2
                    focus:ring-primary/20
                    outline-none">

            </div>

            {{-- Notifikasi --}}
            @php $belumDibaca = auth()->user()->unreadNotifications()->count(); @endphp
            <div class="relative" id="panelNotifikasi">
                <button type="button" id="tombolNotifikasi" aria-label="Notifikasi" aria-expanded="false"
                    class="relative flex h-10 w-10 items-center justify-center rounded-xl transition hover:bg-slate-100 sm:h-11 sm:w-11">
                    <i class="fa-regular fa-bell"></i>
                    <span id="jumlahNotifikasi"
                        class="{{ $belumDibaca ? '' : 'hidden' }} absolute right-1 top-1 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-none text-white">{{ $belumDibaca > 99 ? '99+' : $belumDibaca }}</span>
                </button>

                <div id="daftarNotifikasiBox"
                    class="absolute right-0 top-full z-50 mt-2 hidden w-[22rem] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                        <p class="font-bold text-slate-800">Notifikasi</p>
                        <button type="button" id="bacaSemuaNotifikasi" class="text-xs font-semibold text-primary hover:underline">Tandai semua dibaca</button>
                    </div>
                    <ul id="daftarNotifikasi" class="max-h-[60vh] divide-y divide-slate-100 overflow-y-auto">
                        <li class="px-4 py-8 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat...</li>
                    </ul>
                </div>
            </div>

            @push('addon-script')
                <script>
                    (function() {
                        const urlData = @json(route('notifikasi.index'));
                        const urlBuka = @json(url('notifikasi'));
                        const urlBacaSemua = @json(route('notifikasi.bacaSemua'));
                        const aman = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c]));

                        function aturJumlah(n) {
                            $('#jumlahNotifikasi').text(n > 99 ? '99+' : n).toggleClass('hidden', !n);
                        }

                        function muat() {
                            $.getJSON(urlData).done(function(res) {
                                aturJumlah(res.belum_dibaca);
                                $('#daftarNotifikasi').html(res.data.length ? res.data.map(n => `
                                    <li>
                                        <a href="${urlBuka}/${encodeURIComponent(n.id)}" class="flex gap-3 px-4 py-3 transition hover:bg-slate-50 ${n.dibaca ? '' : 'bg-primary/[0.04]'}">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ${n.dibaca ? 'bg-slate-100 text-slate-400' : 'bg-primary/10 text-primary'}">
                                                <i class="fas ${aman(n.ikon)} text-sm"></i>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="flex items-start justify-between gap-2">
                                                    <span class="text-sm ${n.dibaca ? 'font-medium text-slate-600' : 'font-bold text-slate-800'}">${aman(n.judul)}</span>
                                                    ${n.dibaca ? '' : '<span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-primary"></span>'}
                                                </span>
                                                <span class="mt-0.5 block text-xs leading-5 text-slate-500">${aman(n.pesan)}</span>
                                                <span class="mt-1 block text-[11px] text-slate-400">${aman(n.waktu)}</span>
                                            </span>
                                        </a>
                                    </li>`).join('') : '<li class="px-4 py-10 text-center text-sm text-slate-400"><i class="fa-regular fa-bell-slash mb-2 block text-2xl"></i>Belum ada notifikasi.</li>');
                            });
                        }

                        $('#tombolNotifikasi').on('click', function(e) {
                            e.stopPropagation();
                            const buka = $('#daftarNotifikasiBox').toggleClass('hidden').is(':visible');
                            $(this).attr('aria-expanded', buka);
                            if (buka) muat();
                        });

                        $(document).on('click', function(e) {
                            if (!$(e.target).closest('#panelNotifikasi').length) $('#daftarNotifikasiBox').addClass('hidden');
                        });

                        $('#bacaSemuaNotifikasi').on('click', function() {
                            $.post(urlBacaSemua, { _token: @json(csrf_token()) }).done(muat);
                        });

                        // Jumlah belum dibaca diperbarui tiap menit.
                        setInterval(() => $.getJSON(urlData).done(res => aturJumlah(res.belum_dibaca)), 60000);
                    })();
                </script>
            @endpush

            {{-- User --}}
            <div class="relative group">

                <button
                    class="flex items-center gap-2 sm:gap-3 rounded-xl px-2.5 sm:px-3 py-1.5 sm:py-2 hover:bg-slate-50 transition">

                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full overflow-hidden bg-slate-200 flex-shrink-0">

                        @if (auth()->user()->foto)
                            <img src="{{ auth()->user()->foto }}" alt=""
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">

                                <i class="fa-regular fa-user text-slate-500"></i>

                            </div>
                        @endif

                    </div>

                    <div class="hidden lg:block text-left max-w-[180px]">

                        <div class="text-sm font-semibold truncate">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="text-xs text-slate-500 truncate">
                            {{ auth()->user()->role?->nama }}
                        </div>

                    </div>

                    <i class="hidden lg:block fa-solid fa-chevron-down text-xs text-slate-400"></i>

                </button>

                {{-- Dropdown --}}
                <div
                    class="absolute right-0 mt-3 w-64 max-w-[calc(100vw-2rem)] bg-white border border-slate-200 rounded-2xl shadow-lg
                    opacity-0 invisible translate-y-2 text-xs md:text-base
                    group-hover:opacity-100 group-hover:visible group-hover:translate-y-0
                    transition-all duration-200">

                    <div class="p-4 border-b border-slate-100">

                        <div class="font-semibold">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="text-sm text-slate-500 mt-1">
                            {{ auth()->user()->email }}
                        </div>

                    </div>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50">

                        <i class="fa-regular fa-user"></i>

                        Profil Saya

                    </a>

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button class="flex items-center gap-3 w-full px-4 py-3 text-red-600 hover:bg-red-50">

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</header>
