@extends('layouts.app')

@section('title', 'Inventaris')
@section('page', 'inventaris')
@section('page_title', 'Inventaris')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Data Inventaris</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Periode {{ $periode->nama }}. Barang otomatis lanjut ke periode berikutnya beserta riwayatnya.
                </p>
            </div>

            @unless ($hanyaLihat)
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btnTambahInventaris"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90">
                    <i class="fas fa-plus"></i>
                    Tambah Inventaris
                </button>
            </div>
            @endunless
        </div>

        @if ($hanyaLihat)
            <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                <i class="fas fa-lock mt-0.5 text-slate-400"></i>
                <p>Periode ini sudah serah terima ke periode berikutnya. Data inventaris hanya bisa dilihat.</p>
            </div>
        @endif

        {{-- Statistik --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Inventaris</p>
                        <h3 id="totalInventaris" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-boxes-stacked text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Jenis aset terdaftar</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Nilai Perolehan</p>
                        <h3 id="totalNilai" class="mt-2 text-2xl font-bold text-slate-800">Rp 0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fas fa-wallet text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Akumulasi harga perolehan</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Barang Baik</p>
                        <h3 id="totalBaik" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fas fa-circle-check text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Kondisi siap digunakan</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Rusak & Hilang</p>
                        <h3 id="totalRusak" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <i class="fas fa-triangle-exclamation text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Perlu perbaikan atau pemulihan</p>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
        {{-- Laporan periode --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">Laporan Periode {{ $periode->nama }}</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Yang terjadi pada inventaris selama kepengurusan periode ini.</p>
                </div>
                <button type="button" id="btnRiwayatPeriode"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-primary/30 hover:bg-primary/5 hover:text-primary">
                    <i class="fas fa-clock-rotate-left text-xs"></i>
                    Lihat Riwayat
                </button>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500"><i class="fas fa-plus mr-1"></i> Barang ditambah</p>
                    <p id="laporanDitambah" class="mt-1 text-xl font-bold text-slate-800">0</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500"><i class="fas fa-trash mr-1"></i> Barang dihapus</p>
                    <p id="laporanDihapus" class="mt-1 text-xl font-bold text-slate-800">0</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500"><i class="fas fa-right-left mr-1"></i> Perubahan kondisi (unit)</p>
                    <div id="laporanPerubahan" class="mt-2 flex flex-wrap gap-1.5">
                        <span class="text-xs text-slate-400">Belum ada</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Panel Data --}}
        <div id="panelData" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Tab daftar: barang rusak dan hilang dipisah --}}
            <div id="tabStatus" class="flex gap-1 overflow-x-auto border-b border-slate-100 px-3 sm:px-5">
                @foreach (['baik' => ['baik', 'Baik', 'fa-circle-check'], 'rusak' => ['rusak', 'Rusak', 'fa-circle-xmark'], 'hilang' => ['hilang', 'Hilang', 'fa-box-open'], 'dihapus' => ['dihapus', 'Dihapus', 'fa-trash']] as $nilai => [$kunci, $label, $ikon])
                    <button type="button" data-status="{{ $nilai }}"
                        class="tabStatus -mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 border-transparent px-3 py-3.5 text-sm font-semibold text-slate-500 transition hover:text-slate-700">
                        <i class="fas {{ $ikon }} text-xs"></i>
                        {{ $label }}
                        <span data-hitung="{{ $kunci }}" class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] text-slate-500">0</span>
                    </button>
                @endforeach
            </div>

            {{-- Toolbar --}}
            <div class="border-b border-slate-100 bg-white p-5">
                <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <i class="fas fa-box-archive"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Daftar Inventaris</h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Data inventaris yang telah terdaftar.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:flex xl:items-center">
                        <div class="relative sm:col-span-2 xl:col-span-1">
                            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
                            <input type="text" id="search" placeholder="Cari kode, nama, atau jenis..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10 xl:w-72">
                        </div>

                        <select id="filterJenis"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-600 outline-none transition focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10">
                            <option value="">Semua Jenis</option>
                            <option value="PAK">PAK - Kesekretariatan</option>
                            <option value="PDP">PDP - Dapur Perkakas</option>
                            <option value="PPL">PPL - Penunjang Lainnya</option>
                        </select>

                        <input type="hidden" id="filterStatus" value="baik">

                        <button type="button" id="btnReset"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-primary/30 hover:bg-primary/5 hover:text-primary">
                            <i class="fas fa-rotate-left text-xs"></i>
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tabel Desktop --}}
            <div id="tableContainer" class="hidden w-full min-w-0 max-w-full md:block">
                <div class="table-scrollbar w-full min-w-0 max-w-full overflow-x-auto overscroll-x-contain">
                    <table class="w-full min-w-[960px] border-collapse text-left">

                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th
                                    class="w-20 px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Foto</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Kode Inventaris</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Informasi Inventaris</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Kondisi</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Harga & Perolehan</th>
                                <th id="kolomAksi"
                                    class="w-28 px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="tableData" class="divide-y divide-slate-100">
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center text-sm text-slate-400">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Memuat data inventaris...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination Desktop --}}
            <div id="pagination" class="hidden border-t border-slate-100 bg-white px-5 py-4 md:block"></div>
        </div>

        {{-- Card Mobile --}}
        <div id="mobileContainer" class="min-w-0 space-y-4 md:hidden"></div>

        {{-- Pagination Mobile --}}
        <div id="paginationMobile" class="md:hidden"></div>

        {{-- Data Kosong --}}
        <div id="emptyState" class="hidden w-full min-w-0">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col items-center px-4 py-14 text-center md:py-20">
                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-slate-100">
                        <i class="fa-solid fa-box-open text-3xl text-slate-400"></i>
                    </div>

                    <h3 class="mt-6 text-lg font-bold text-slate-700 md:text-2xl">
                        Belum Ada Inventaris
                    </h3>

                    <p class="mt-2 max-w-md text-sm text-slate-500">
                        Data inventaris masih kosong. Silakan tambahkan inventaris pertama untuk mulai
                        mengelola aset organisasi.
                    </p>

                    @unless ($hanyaLihat)
                    <button type="button" id="btnTambahInventarisKosong"
                        class="mt-8 inline-flex items-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Inventaris
                    </button>
                    @endunless
                </div>
            </div>
        </div>

    </div>

    @include('modals.inventaris')

    {{-- Riwayat --}}
    <div id="modalRiwayat"
        class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">
        <div
            class="modal-content mx-auto my-6 w-full max-w-2xl scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                <div class="min-w-0">
                    <h2 id="riwayatJudul" class="break-words text-lg font-bold text-slate-800">Riwayat</h2>
                    <p id="riwayatSub" class="mt-0.5 text-sm text-slate-500"></p>
                </div>
                <button type="button" onclick="closeModal('modalRiwayat')"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="riwayatIsi" class="max-h-[70vh] space-y-3 overflow-y-auto p-6"></div>
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
        // Fungsi halaman dibuat lokal agar tidak tertimpa helper global dari app.js
        // (formatRupiah, renderPagination, formatTanggal).
        $(document).ready(function() {
            const inventarisUrl = @json(route('kepengurusan.inventaris.index', $periode));
            const inventarisStoreUrl = @json(route('kepengurusan.inventaris.store', $periode));
            const inventarisDataUrl = @json(route('kepengurusan.inventaris.getData', $periode));
            const riwayatUrl = @json(route('kepengurusan.inventaris.riwayat', $periode));
            const lihatRiwayat = @json(auth()->user()->isAdmin());
            const hanyaLihat = @json($hanyaLihat);
            const csrfToken = @json(csrf_token());
            const noImageUrl = @json(asset('images/no-image.svg'));

            const jenisInventaris = {
                PAK: 'Perlengkapan Administrasi Kesekretariatan',
                PDP: 'Perlengkapan Dapur Perkakas',
                PPL: 'Perlengkapan Penunjang Lainnya'
            };

            const jenisStyle = {
                PAK: {
                    badge: 'bg-blue-50 text-blue-700 ring-blue-100',
                    icon: 'fa-folder-open'
                },
                PDP: {
                    badge: 'bg-amber-50 text-amber-700 ring-amber-100',
                    icon: 'fa-utensils'
                },
                PPL: {
                    badge: 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                    icon: 'fa-boxes-stacked'
                }
            };

            const kondisiStyle = {
                'Baik': {
                    badge: 'bg-emerald-50 text-emerald-700',
                    icon: 'fa-solid fa-circle-check'
                },
                'Kurang Baik': {
                    badge: 'bg-amber-50 text-amber-700',
                    icon: 'fa-solid fa-circle-exclamation'
                },
                'Rusak': {
                    badge: 'bg-red-50 text-red-700',
                    icon: 'fa-solid fa-circle-xmark'
                },
                'Hilang': {
                    badge: 'bg-slate-100 text-slate-600',
                    icon: 'fa-solid fa-box-open'
                }
            };

            let page = 1;
            let searchTimer = null;
            let requestInventaris = null;

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            // ==========================================
            // FORMAT DATA
            // ==========================================

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function(char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    } [char];
                });
            }

            function formatTanggal(tanggal) {
                if (!tanggal) return '-';

                const parts = String(tanggal).substring(0, 10).split('-');

                if (parts.length !== 3) return tanggal;

                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            // Harga disimpan sebagai angka polos, konversi aman untuk data lama.
            function formatRupiah(angka) {
                const nilai = Number(String(angka ?? '0').replace(/[^\d-]/g, '')) || 0;

                return nilai.toLocaleString('id-ID');
            }

            function fotoUrl(foto) {
                return foto || noImageUrl;
            }

            function renderJenis(jenis) {
                const kode = String(jenis || '').toUpperCase();
                const nama = jenisInventaris[kode] || jenis || '-';
                const style = jenisStyle[kode] || {
                    badge: 'bg-slate-50 text-slate-600 ring-slate-200',
                    icon: 'fa-box'
                };

                return `
                    <div class="mt-2 flex min-w-0 flex-wrap items-center gap-2">
                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg px-2.5 py-1 text-[11px] font-bold ring-1 ring-inset ${style.badge}">
                            <i class="fas ${style.icon} text-[9px]"></i>
                            ${escapeHtml(kode || '-')}
                        </span>
                        <span class="min-w-0 whitespace-normal break-words text-xs leading-5 text-slate-500">
                            ${escapeHtml(nama)}
                        </span>
                    </div>
                `;
            }

            function renderKondisi(kondisi) {
                if (!kondisi || kondisi.length === 0) {
                    return '<span class="text-xs text-slate-400">-</span>';
                }

                const chips = kondisi.map(function(item) {
                    const style = kondisiStyle[item.kondisi] || {
                        badge: 'bg-slate-100 text-slate-600',
                        icon: 'fa-solid fa-circle'
                    };

                    const jumlah = Number(item.jumlah || 0);

                    if (jumlah <= 0) return '';

                    return `
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ${style.badge}">
                            <i class="${style.icon} text-[9px]"></i>
                            ${escapeHtml(item.kondisi)} ${jumlah}
                        </span>
                    `;
                }).join('');

                return chips || '<span class="text-xs text-slate-400">-</span>';
            }

            function petaKondisi(item) {
                return Object.fromEntries((item.kondisi || []).map(k => [k.kondisi, Number(k.jumlah || 0)]));
            }

            // Barang yang semua unitnya sudah rusak/hilang tidak bisa diedit lagi.
            function bisaDiedit(item) {
                const peta = petaKondisi(item);
                return !['rusak', 'hilang'].includes(String($('#filterStatus').val())) && (!(item.kondisi || []).length || (peta['Baik'] || 0) + (peta['Kurang Baik'] || 0) > 0);
            }

            // Kondisi per tab: di tab Rusak/Hilang angka utamanya kondisi itu, ditambah info unit lain dari barang yang sama.
            function renderKondisiTab(item) {
                const tab = String($('#filterStatus').val());
                const peta = petaKondisi(item);
                const teks = (k) => `${peta[k]} ${k.toLowerCase()}`;
                const info = (isi) => `<p class="mt-1.5 w-full text-xs text-slate-500"><i class="fas fa-circle-info mr-1 text-slate-400"></i>${isi}</p>`;

                if (tab === 'rusak' || tab === 'hilang') {
                    const utama = tab === 'rusak' ? 'Rusak' : 'Hilang';
                    const lain = ['Baik', 'Kurang Baik', 'Rusak', 'Hilang'].filter(k => k !== utama && peta[k] > 0).map(teks);

                    return renderKondisi([{ kondisi: utama, jumlah: peta[utama] }]) +
                        (lain.length ? info(`Dari barang yang sama: ${lain.join(', ')}.`) : info(`Semua unit barang ini ${utama.toLowerCase()}.`));
                }

                const masalah = ['Rusak', 'Hilang'].filter(k => peta[k] > 0).map(teks);
                const tampil = tab === 'baik' ? (item.kondisi || []).filter(k => ['Baik', 'Kurang Baik'].includes(k.kondisi)) : item.kondisi;

                return renderKondisi(tampil) +
                    (masalah.length && !item.deleted_at ? info(`${masalah.join(' dan ')} dari barang ini, lihat di tab ${['Rusak', 'Hilang'].filter(k => peta[k] > 0).join('/')}.`) : '');
            }

            // ==========================================
            // LOAD DATA
            // ==========================================

            loadData();

            $('#search').on('input', function() {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function() {
                    loadData(1);
                }, 400);
            });

            $('#filterJenis, #filterStatus').on('change', function() {
                loadData(1);
            });

            $('.tabStatus').on('click', function() {
                $('#filterStatus').val($(this).data('status')).trigger('change');
            });

            function tabTerkunci() {
                return ['rusak', 'hilang'].includes(String($('#filterStatus').val()));
            }

            function aturTabStatus() {
                const aktif = String($('#filterStatus').val());
                $('#kolomAksi').toggleClass('hidden', tabTerkunci());

                $('.tabStatus').each(function() {
                    const pilih = String($(this).data('status')) === aktif;

                    $(this).toggleClass('border-primary text-primary', pilih).toggleClass('border-transparent text-slate-500', !pilih);
                    $(this).find('[data-hitung]').toggleClass('bg-primary text-white', pilih).toggleClass('bg-slate-100 text-slate-500', !pilih);
                });
            }

            $('#btnReset').on('click', function() {
                $('#search').val('');
                $('#filterJenis').val('');
                $('#filterStatus').val('baik');

                loadData(1);
            });

            $(document).on('click', '#pagination button[data-page], #paginationMobile button[data-page]', function() {
                loadData(Number($(this).data('page')));
            });

            $(document).on('click', '[data-reload]', function() {
                loadData(page);
            });

            function loadData(currentPage = 1) {
                page = currentPage;
                aturTabStatus();

                if (requestInventaris) {
                    requestInventaris.abort();
                }

                const adaFilter = Boolean($('#search').val().trim() || $('#filterJenis').val() || $('#filterStatus').val() !== 'baik');

                $('#emptyState').addClass('hidden');
                $('#panelData').removeClass('hidden');

                $('#tableData').html(`
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-sm text-slate-400">
                            <i class="fas fa-spinner fa-spin mr-2"></i>
                            Memuat data inventaris...
                        </td>
                    </tr>
                `);

                $('#mobileContainer').html(`
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                        <i class="fas fa-spinner fa-spin text-2xl text-primary"></i>
                        <p class="mt-3 text-sm text-slate-500">Memuat data...</p>
                    </div>
                `);

                $('#pagination, #paginationMobile').empty();

                requestInventaris = $.ajax({
                    url: inventarisDataUrl,
                    method: 'GET',
                    data: {
                        page: page,
                        search: $('#search').val(),
                        jenis: $('#filterJenis').val(),
                        status: $('#filterStatus').val()
                    },

                    success: function(res) {
                        renderStats(res.stats);
                        renderLaporan(res.laporan);

                        if (res.total === 0 && !adaFilter) {
                            $('#panelData').addClass('hidden');
                            $('#emptyState').removeClass('hidden');
                            return;
                        }

                        $('#emptyState').addClass('hidden');
                        $('#panelData').removeClass('hidden');

                        let desktopHtml = '';
                        let mobileHtml = '';

                        if (!res.data || res.data.length === 0) {
                            desktopHtml = `
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                                <i class="fas fa-magnifying-glass text-2xl"></i>
                                            </div>
                                            <p class="mt-4 font-semibold text-slate-700">Data tidak ditemukan</p>
                                            <p class="mt-1 text-sm text-slate-400">Coba gunakan kata kunci atau filter lainnya.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;

                            mobileHtml = `
                                <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <i class="fas fa-magnifying-glass text-2xl"></i>
                                    </div>
                                    <p class="mt-4 font-semibold text-slate-700">Data tidak ditemukan</p>
                                    <p class="mt-1 text-sm text-slate-400">Coba gunakan kata kunci atau filter lainnya.</p>
                                </div>
                            `;
                        } else {
                            $.each(res.data, function(i, item) {
                                const nama = escapeHtml(item.nama);
                                const kode = escapeHtml(item.kode_inventaris);
                                const jenis = renderJenis(item.jenis);
                                const kondisi = (item.deleted_at ? '<span class="inline-flex items-center gap-1.5 rounded-full bg-slate-800 px-2.5 py-1 text-[11px] font-semibold text-white"><i class="fas fa-trash text-[9px]"></i> Dihapus</span>' : '') + renderKondisiTab(item) +
                                    (item.keterangan_terakhir ? `<p class="mt-1.5 w-full text-xs italic text-slate-500"><i class="fas fa-comment-dots mr-1 not-italic text-slate-400"></i>${escapeHtml(item.keterangan_terakhir)}</p>` : '');
                                const aksi = tombolAksi(item);
                                const harga = formatRupiah(item.harga);
                                const tanggal = escapeHtml(formatTanggal(item.tanggal_perolehan));
                                const gambar = escapeHtml(fotoUrl(item.foto));
                                const id = Number(item.id);

                                // Desktop
                                desktopHtml += `
                                    <tr class="group transition duration-150 hover:bg-primary/[0.035]">
                                        <td class="px-5 py-4">
                                            <img src="${gambar}"
                                                alt="${nama}"
                                                onerror="this.onerror=null;this.src='${noImageUrl}'"
                                                class="h-12 w-12 rounded-xl border border-slate-200 object-cover transition group-hover:scale-105">
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex items-center rounded-lg bg-primary/5 px-3 py-1.5 text-xs font-bold tracking-wide text-primary">
                                                ${kode}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="min-w-0 max-w-[320px]">
                                                <p class="break-words font-semibold leading-5 text-slate-800">
                                                    ${nama}
                                                </p>
                                                ${jenis}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex max-w-[220px] flex-wrap gap-1.5">
                                                ${kondisi}
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="flex flex-col gap-1">
                                                <span class="font-semibold text-slate-800">
                                                    Rp ${harga}
                                                </span>
                                                <span class="flex items-center gap-1.5 text-xs text-slate-500">
                                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                                    ${tanggal}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 ${tabTerkunci() ? 'hidden' : ''}">
                                            <div class="flex items-center justify-center gap-2">
                                                ${aksi}
                                            </div>
                                        </td>
                                    </tr>
                                `;

                                // Mobile
                                mobileHtml += `
                                    <div class="w-full min-w-0 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                        <div class="flex items-start gap-3">
                                            <img src="${gambar}"
                                                alt="${nama}"
                                                onerror="this.onerror=null;this.src='${noImageUrl}'"
                                                class="h-20 w-20 shrink-0 rounded-xl border border-slate-200 object-cover">

                                            <div class="min-w-0 flex-1">
                                                <h3 class="break-words font-semibold leading-5 text-slate-800">
                                                    ${nama}
                                                </h3>

                                                <span class="mt-1.5 inline-flex items-center rounded-lg bg-primary/5 px-2.5 py-1 text-[11px] font-bold tracking-wide text-primary">
                                                    ${kode}
                                                </span>

                                                <div class="mt-2">
                                                    ${jenis}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            ${kondisi}
                                        </div>

                                        <div class="mt-3 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                            <div>
                                                <p class="text-sm font-bold text-primary">
                                                    Rp ${harga}
                                                </p>
                                                <p class="mt-0.5 flex items-center gap-1.5 text-xs text-slate-500">
                                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                                    ${tanggal}
                                                </p>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                ${aksi}
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        $('#tableData').html(desktopHtml);
                        $('#mobileContainer').html(mobileHtml);

                        renderPagination(res);
                    },

                    error: function(xhr, status) {
                        if (status === 'abort') return;

                        $('#tableData').html(`
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-exclamation-circle text-3xl text-red-400"></i>
                                        <p class="mt-3 font-semibold text-slate-700">Gagal memuat data inventaris.</p>
                                        <button type="button" data-reload
                                            class="mt-3 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                            Coba lagi
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `);

                        $('#mobileContainer').html(`
                            <div class="rounded-2xl border border-red-100 bg-white p-8 text-center shadow-sm">
                                <i class="fas fa-exclamation-circle text-3xl text-red-400"></i>
                                <p class="mt-3 font-semibold text-slate-700">Gagal memuat data.</p>
                                <button type="button" data-reload
                                    class="mt-4 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                    Coba lagi
                                </button>
                            </div>
                        `);
                    },

                    complete: function(xhr, status) {
                        if (requestInventaris && status !== 'abort') {
                            requestInventaris = null;
                        }
                    }
                });
            }

            // ==========================================
            // STATISTIK
            // ==========================================

            function renderStats(stats) {
                if (!stats) return;

                $('#totalInventaris').text(formatRupiah(stats.total_inventaris));
                Object.entries(stats.tab || {}).forEach(([kunci, n]) => $(`[data-hitung="${kunci}"]`).text(formatRupiah(n)));
                $('#totalNilai').text('Rp ' + formatRupiah(stats.total_nilai));
                $('#totalBaik').text(formatRupiah(stats.kondisi?.Baik || 0));
                $('#totalRusak').text(
                    formatRupiah((stats.kondisi?.Rusak || 0) + (stats.kondisi?.Hilang || 0))
                );
            }

            // ==========================================
            // PAGINATION
            // ==========================================

            function renderPagination(res) {
                const totalData = Number(res.total || 0);
                const dari = totalData > 0 ? Number(res.from || 0) : 0;
                const sampai = totalData > 0 ? Number(res.to || 0) : 0;

                const infoHtml = `
                    <p class="text-sm text-slate-500">
                        Menampilkan
                        <span class="font-semibold text-slate-700">${dari}-${sampai}</span>
                        dari
                        <span class="font-semibold text-slate-700">${formatRupiah(totalData)}</span>
                        data
                    </p>
                `;

                if (!res.last_page || res.last_page <= 1) {
                    $('#pagination').html(`
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            ${infoHtml}
                        </div>
                    `);
                    $('#paginationMobile').html(`
                        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                            ${infoHtml}
                        </div>
                    `);
                    return;
                }

                const total = Number(res.last_page);
                const current = Number(res.current_page);
                let pages = [];

                if (total <= 7) {
                    for (let i = 1; i <= total; i++) {
                        pages.push(i);
                    }
                } else {
                    pages.push(1);
                    if (current > 3) pages.push('...');

                    for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
                        pages.push(i);
                    }

                    if (current < total - 2) pages.push('...');
                    pages.push(total);
                }

                let html = '<div class="flex flex-wrap items-center justify-between gap-3">';
                html += infoHtml;
                html += '<div class="flex flex-wrap items-center justify-end gap-1.5">';

                html += `
                    <button type="button"
                        data-page="${current - 1}" ${current <= 1 ? 'disabled' : ''}
                        aria-label="Halaman sebelumnya"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border text-sm transition
                        ${current <= 1
                            ? 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400'
                            : 'border-slate-200 bg-white text-slate-500 hover:border-primary hover:text-primary'}">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                `;

                pages.forEach(function(item) {
                    if (item === '...') {
                        html += '<span class="px-1 text-xs text-slate-400">...</span>';
                        return;
                    }

                    html += `
                        <button type="button"
                            ${item === current ? 'aria-current="page"' : ''}
                            data-page="${item}"
                            class="flex h-9 min-w-9 items-center justify-center rounded-xl px-3 text-sm font-semibold transition
                            ${item === current
                                ? 'bg-primary text-white shadow-sm shadow-primary/20'
                                : 'border border-slate-200 bg-white text-slate-600 hover:border-primary hover:text-primary'}">
                            ${item}
                        </button>
                    `;
                });

                html += `
                    <button type="button"
                        data-page="${current + 1}" ${current >= total ? 'disabled' : ''}
                        aria-label="Halaman berikutnya"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border text-sm transition
                        ${current >= total
                            ? 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400'
                            : 'border-slate-200 bg-white text-slate-500 hover:border-primary hover:text-primary'}">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                `;

                html += '</div></div>';

                $('#pagination').html(html);
                $('#paginationMobile').html(
                    `<div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">${html}</div>`
                );
            }

            // ==========================================
            // FORM INVENTARIS
            // ==========================================

            // Jumlah kondisi saat form dibuka; rusak dan hilang tidak boleh turun di bawah angka ini.
            let kondisiAwal = {};

            function kondisiLainBerubah() {
                return [['#kondisiKurangBaik', 'Kurang Baik'], ['#kondisiRusak', 'Rusak'], ['#kondisiHilang', 'Hilang']]
                    .some(([el, k]) => (Number($(el).val()) || 0) !== (kondisiAwal[k] || 0));
            }

            // Baik = total dikurangi Kurang Baik, Rusak, dan Hilang. Mengembalikan false bila kondisi lain melebihi total.
            function hitungBaik() {
                const total = Number($('#jumlahTotal').val()) || 0;
                const lain = ['#kondisiKurangBaik', '#kondisiRusak', '#kondisiHilang']
                    .reduce((n, el) => n + (Number($(el).val()) || 0), 0);
                const baik = total - lain;

                $('#kondisiBaik').val(total || lain ? Math.max(baik, 0) : '');
                $('#pesanKondisi').toggleClass('hidden', baik >= 0);

                const wajib = kondisiLainBerubah();
                $('#keterangan').prop('required', wajib);
                $('#tandaKeterangan').text(wajib ? '(wajib)' : '(opsional)').toggleClass('text-red-600', wajib).toggleClass('text-slate-400', !wajib);

                // Tombol kurang mati di batas minimum (rusak/hilang yang sudah tercatat), tombol tambah mati kalau Baik sudah habis.
                $('[data-langkah="-1"]').each(function() {
                    const input = $($(this).data('target'));
                    $(this).prop('disabled', (Number(input.val()) || 0) <= (Number(input.attr('min')) || 0));
                });
                $('[data-langkah="1"]').prop('disabled', baik <= 0);

                return baik >= 0;
            }

            $('#jumlahTotal').on('input', hitungBaik);

            $('[data-langkah]').on('click', function() {
                const input = $($(this).data('target'));
                input.val(Math.max(Number(input.attr('min')) || 0, (Number(input.val()) || 0) + Number($(this).data('langkah'))));
                hitungBaik();
            });

            // Foto wajib: barang baru harus unggah, barang lama boleh memakai foto yang sudah ada.
            let fotoAda = false;

            function resetFormInventaris() {
                const form = $('#formInventaris');

                form[0].reset();
                form.removeData('id');
                kondisiAwal = {};
                fotoAda = false;
                $('#kondisiRusak, #kondisiHilang').attr('min', 0).closest('[data-baris]').find('[data-kunci]').addClass('hidden');
                hitungBaik();

                $('#methodInventaris').val('POST');
                $('#modalTitle').text('Tambah Inventaris');
                $('#btnSimpanInventaris').html('<i class="fas fa-floppy-disk mr-2"></i> Simpan');

                $('#previewFoto').attr('src', noImageUrl).addClass('hidden');
                $('#placeholderFoto').removeClass('hidden');
            }

            $('#btnTambahInventaris, #btnTambahInventarisKosong').on('click', function() {
                resetFormInventaris();
                showModal('modalInventaris');
            });

            // Ambil data inventaris dan tampilkan pada modal yang sama untuk proses edit.
            $(document).on('click', '.btnEdit', function() {
                const button = $(this);
                const id = button.data('id');

                button.prop('disabled', true);

                $.ajax({
                    url: inventarisUrl + '/' + encodeURIComponent(id),
                    type: 'GET',
                    dataType: 'json',

                    success: function(res) {
                        resetFormInventaris();

                        $('#formInventaris').data('id', id);
                        $('#methodInventaris').val('PUT');
                        $('#modalTitle').text('Edit Inventaris');
                        $('#btnSimpanInventaris').html('<i class="fas fa-floppy-disk mr-2"></i> Simpan Perubahan');

                        $('#jenis').val(res.jenis);
                        $('#nama').val(res.nama);
                        $('#harga').val(formatRupiah(res.harga));
                        $('#tanggal_perolehan').val(
                            String(res.tanggal_perolehan || '').substring(0, 10)
                        );

                        fotoAda = Boolean(res.foto);

                        if (res.foto) {
                            $('#previewFoto').attr('src', fotoUrl(res.foto)).removeClass('hidden');
                            $('#placeholderFoto').addClass('hidden');
                        }

                        (res.kondisi || []).forEach(function(item) {
                            $(`#formInventaris [name="kondisi[${item.kondisi}]"]`).val(item.jumlah);
                        });
                        $('#jumlahTotal').val((res.kondisi || []).reduce((n, item) => n + Number(item.jumlah), 0) || '');
                        (res.kondisi || []).forEach(item => kondisiAwal[item.kondisi] = Number(item.jumlah));

                        // Rusak dan hilang yang sudah tercatat dikunci: tidak bisa dikurangi atau ditutup.
                        [['#kondisiRusak', 'Rusak'], ['#kondisiHilang', 'Hilang']].forEach(function([el, k]) {
                            const awal = kondisiAwal[k] || 0;
                            if (!awal) return;

                            $(el).attr('min', awal).closest('[data-baris]').find('[data-kunci]').removeClass('hidden')
                                .html(`<i class="fas fa-lock mr-1"></i>Sudah tercatat ${awal}, tidak bisa dikurangi.`);
                        });
                        hitungBaik();

                        showModal('modalInventaris');
                    },

                    error: function(xhr) {
                        swalError(xhr.responseJSON?.message || 'Data inventaris gagal dimuat.');
                    },

                    complete: function() {
                        button.prop('disabled', false);
                    }
                });
            });

            // Foto bersifat opsional, file hanya diperiksa jika dipilih.
            $('#foto').on('change', function() {
                const file = this.files[0];

                if (!file) return;

                if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif'].includes(file.type)) {
                    $(this).val('');
                    swalError('Format foto tidak didukung.');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    $(this).val('');
                    swalError('Ukuran foto maksimal 2 MB.');
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    $('#previewFoto').attr('src', e.target.result).removeClass('hidden');
                    $('#placeholderFoto').addClass('hidden');
                };

                reader.readAsDataURL(file);
            });

            $('#harga').on('input', function() {
                const value = $(this).val().replace(/\D/g, '');

                $(this).val(value ? formatRupiah(value) : '');
            });

            $('#formInventaris').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const button = $('#btnSimpanInventaris');
                const originalButton = button.html();
                const id = form.data('id');
                const isEdit = Boolean(id);

                // Laravel menerima PUT melalui method spoofing.
                $('#methodInventaris').val(isEdit ? 'PUT' : 'POST');

                if (!fotoAda && !$('#foto')[0].files.length) {
                    swalError('Foto inventaris wajib diunggah.');
                    return;
                }

                if (!hitungBaik()) {
                    swalError('Jumlah Kurang Baik, Rusak, dan Hilang tidak boleh melebihi jumlah total.');
                    return;
                }

                if (kondisiLainBerubah() && !$('#keterangan').val().trim()) {
                    swalError('Keterangan wajib diisi kalau ada barang kurang baik, rusak, atau hilang.');
                    return;
                }

                const formData = new FormData(this);

                formData.set('harga', $('#harga').val().replace(/\D/g, ''));

                // Kondisi yang tidak diisi dikirim sebagai 0.
                form.find('[name^="kondisi["]').each(function() {
                    formData.set(this.name, this.value || 0);
                });

                button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...');

                $.ajax({
                    url: isEdit ? inventarisUrl + '/' + encodeURIComponent(id) : inventarisStoreUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',

                    success: function(res) {
                        if (!res.status) {
                            swalError(res.message || 'Inventaris gagal disimpan.');
                            return;
                        }

                        closeModal('modalInventaris');
                        loadData(1);
                        swalSuccess(res.message);
                    },

                    error: function(xhr) {
                        // swalError menampilkan teks biasa, jadi pesan tidak perlu di-escape.
                        const errors = xhr.responseJSON?.errors;

                        swalError(
                            errors ?
                            Object.values(errors).flat().join(' ') :
                            xhr.responseJSON?.message || 'Inventaris gagal disimpan.'
                        );
                    },

                    complete: function() {
                        button.prop('disabled', false).html(originalButton);
                    }
                });
            });

            // ==========================================
            // HAPUS INVENTARIS
            // ==========================================

            $(document).on('click', '.btnHapus', function() {
                const id = $(this).data('id');

                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Inventaris?',
                    text: 'Barang ditandai terhapus, riwayatnya tetap tersimpan. Tulis alasannya.',
                    input: 'text',
                    inputPlaceholder: 'Contoh: rusak total dan sudah dibuang',
                    inputValidator: (value) => value.trim() ? undefined : 'Alasan penghapusan wajib diisi.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-2xl'
                    }
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: inventarisUrl + '/' + id,
                        method: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: csrfToken,
                            keterangan: result.value
                        },

                        success: function(res) {
                            loadData(1);
                            swalSuccess(res.message || 'Inventaris berhasil dihapus.');
                        },

                        error: function(xhr) {
                            swalError(xhr.responseJSON?.message || 'Inventaris gagal dihapus.');
                        }
                    });
                });
            });

            // ==========================================
            // LAPORAN & RIWAYAT
            // ==========================================

            function tombolAksi(item) {
                // Unit rusak dan hilang hanya bisa dilihat, jadi kolom aksinya tidak ditampilkan.
                if (tabTerkunci()) return '';
                const id = Number(item.id);
                const html = !lihatRiwayat ? '' : `
                    <button type="button" data-id="${id}" data-nama="${escapeHtml(item.nama)}" title="Riwayat Inventaris"
                        class="btnRiwayat flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-primary hover:text-primary">
                        <i class="fas fa-clock-rotate-left text-xs"></i>
                    </button>
                `;

                if (hanyaLihat || item.deleted_at) return html;


                const edit = bisaDiedit(item) ? `
                    <button type="button" data-id="${id}" title="Edit Inventaris"
                        class="btnEdit flex h-9 w-9 items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600 transition hover:border-amber-200 hover:bg-amber-500 hover:text-white">
                        <i class="fas fa-pen text-xs"></i>
                    </button>` : `<span title="Semua unit sudah rusak atau hilang, hanya bisa dilihat" class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-400"><i class="fas fa-lock text-xs"></i></span>`;

                return html + edit + `
                    <button type="button" data-id="${id}" title="Hapus Inventaris"
                        class="btnHapus flex h-9 w-9 items-center justify-center rounded-xl border border-red-100 bg-red-50 text-red-600 transition hover:border-red-200 hover:bg-red-600 hover:text-white">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                `;
            }

            function renderLaporan(laporan) {
                if (!laporan) return;

                $('#laporanDitambah').text(formatRupiah(laporan.ditambah));
                $('#laporanDihapus').text(formatRupiah(laporan.dihapus));

                const chips = Object.entries(laporan.perubahan || {}).map(function([kondisi, jumlah]) {
                    const style = kondisiStyle[kondisi] || { badge: 'bg-slate-100 text-slate-600' };

                    return `<span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold ${style.badge}">
                        ${escapeHtml(kondisi)} ${jumlah > 0 ? '+' : ''}${jumlah}
                    </span>`;
                }).join('');

                $('#laporanPerubahan').html(chips || '<span class="text-xs text-slate-400">Belum ada</span>');
            }

            const labelKolomInventaris = { nama: 'Nama', jenis: 'Jenis', harga: 'Harga', tanggal_perolehan: 'Tanggal perolehan', kode_inventaris: 'Kode', foto: 'Foto' };

            function teksKondisi(peta) {
                const isi = Object.entries(peta || {});

                return isi.length ? isi.map(([k, v]) => `${k} ${v}`).join(', ') : 'kosong';
            }

            const labelAksi = {
                ditambah: { teks: 'Ditambah', ikon: 'fa-plus' },
                diubah: { teks: 'Kondisi diubah', ikon: 'fa-pen' },
                dihapus: { teks: 'Dihapus', ikon: 'fa-trash' }
            };

            function bukaRiwayat(params, judul, sub, kosong) {
                $('#riwayatJudul').text(judul);
                $('#riwayatSub').text(sub);
                $('#riwayatIsi').html('<p class="py-10 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i> Memuat riwayat...</p>');
                showModal('modalRiwayat');

                $.getJSON(riwayatUrl, params).done(function(rows) {
                    if (!rows.length) {
                        $('#riwayatIsi').html(`<p class="py-10 text-center text-sm text-slate-400">${escapeHtml(kosong)}</p>`);
                        return;
                    }

                    $('#riwayatIsi').html(rows.map(function(r) {
                        const aksi = labelAksi[r.aksi] || { teks: r.aksi, ikon: 'fa-circle' };
                        const detail = {
                            ditambah: 'Kondisi awal: ' + teksKondisi(r.kondisi_sesudah),
                            diubah: JSON.stringify(r.kondisi_sebelum) === JSON.stringify(r.kondisi_sesudah) ? '' : 'Kondisi: ' + teksKondisi(r.kondisi_sebelum) + ' → ' + teksKondisi(r.kondisi_sesudah),
                            dihapus: 'Kondisi terakhir: ' + teksKondisi(r.kondisi_sebelum)
                        } [r.aksi] || '';

                        return `
                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex min-w-0 items-center gap-2 text-sm font-semibold text-slate-800">
                                        <i class="fas ${aksi.ikon} text-xs text-primary"></i>
                                        <span class="break-words">${escapeHtml(aksi.teks)}${params.inventaris ? '' : ': ' + escapeHtml(r.nama) + ' (' + escapeHtml(r.kode) + ')'}</span>
                                    </span>
                                    <span class="text-xs text-slate-400">${escapeHtml(r.tanggal)}</span>
                                </div>
                                ${detail ? `<p class="mt-2 text-sm text-slate-600">${escapeHtml(detail)}</p>` : ''}
                                ${Object.entries(r.perubahan || {}).map(([kolom, v]) => `<p class="mt-1 break-words text-sm text-slate-600">${escapeHtml(labelKolomInventaris[kolom] || kolom)}: ${kolom === 'foto' ? 'foto diganti' : kolom === 'harga' ? 'Rp ' + formatRupiah(v.lama) + ' → Rp ' + formatRupiah(v.baru) : escapeHtml(v.lama ?? '-') + ' → ' + escapeHtml(v.baru ?? '-')}</p>`).join('')}
                                ${r.keterangan ? `<p class="mt-1 break-words text-sm italic text-slate-500">"${escapeHtml(r.keterangan)}"</p>` : ''}
                                <p class="mt-2 text-xs text-slate-400">Periode ${escapeHtml(r.periode)} · ${escapeHtml(r.user || 'Pengguna terhapus')}</p>
                            </div>
                        `;
                    }).join(''));
                }).fail(function() {
                    $('#riwayatIsi').html('<p class="py-10 text-center text-sm text-red-500">Riwayat gagal dimuat.</p>');
                });
            }

            $(document).on('click', '.btnRiwayat', function() {
                bukaRiwayat(
                    { inventaris: $(this).data('id') },
                    'Riwayat ' + $(this).data('nama'),
                    'Semua periode',
                    'Belum ada riwayat. Barang ini dicatat sebelum fitur riwayat ada.'
                );
            });

            $('#btnRiwayatPeriode').on('click', function() {
                bukaRiwayat(
                    {},
                    @json('Riwayat Periode ' . $periode->nama),
                    'Semua perubahan inventaris selama periode ini',
                    'Belum ada perubahan inventaris pada periode ini.'
                );
            });
        });
    </script>
@endpush
