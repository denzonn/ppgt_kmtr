@extends('layouts.app')

@section('title', 'Peminjaman Barang')
@section('page', 'peminjaman')
@section('page_title', 'Peminjaman Barang')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Riwayat Peminjaman</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $bolehKelola ? 'Kelola peminjaman barang dan pengembalian inventaris periode Anda.' : 'Peminjaman di halaman ini hanya bisa dilihat.' }}
                </p>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Peminjaman</p>
                        <h3 id="totalPeminjaman" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-right-left text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Seluruh riwayat peminjaman</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Sedang Dipinjam</p>
                        <h3 id="totalDipinjam" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Belum dikembalikan</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Sudah Dikembalikan</p>
                        <h3 id="totalDikembalikan" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fas fa-circle-check text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Selesai dipinjam</p>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Menunggu Validasi</p>
                        <h3 id="totalMenunggu" class="mt-2 text-2xl font-bold text-slate-800">0</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-hourglass-half text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Pengajuan dari form publik</p>
            </div>
        </div>

        {{-- Panel Data --}}
        <div id="panelData" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Toolbar --}}
            <div class="border-b border-slate-100 bg-white p-5">
                <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <i class="fas fa-right-left"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">Daftar Peminjaman</h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Data peminjaman barang yang telah tercatat.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:flex xl:items-center">
                        <div class="relative sm:col-span-2 xl:col-span-1">
                            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
                            <input type="text" id="search" placeholder="Cari peminjam atau barang..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10 xl:w-72">
                        </div>

                        <select id="filterStatus"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-3.5 pr-9 text-sm text-slate-600 outline-none transition focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10">
                            <option value="">Semua Status</option>
                            <option value="menunggu">Menunggu Validasi</option>
                            <option value="dipinjam">Dipinjam</option>
                            <option value="dikembalikan">Dikembalikan</option>
                            <option value="ditolak">Ditolak</option>
                        </select>

                        @include('includes.filter-periode', ['id' => 'periodePeminjaman'])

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
                    <table class="w-full min-w-[900px] border-collapse text-left">

                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Barang Dipinjam</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Peminjam</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Tanggal Pinjam</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Tanggal Kembali</th>
                                <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Status</th>
                                <th
                                    class="w-28 px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="tableData" class="divide-y divide-slate-100">
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center text-sm text-slate-400">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Memuat data peminjaman...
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
                        Belum Ada Data Peminjaman
                    </h3>

                    <p class="mt-2 max-w-md text-sm text-slate-500">
                        Data peminjaman akan muncul di sini ketika ada barang yang dipinjam.
                    </p>
                </div>
            </div>
        </div>

    </div>

    @include('modals.peminjaman')
@endsection

@push('addon-script')
    <script>
        const peminjamanDataUrl = @json(route('peminjaman-admin.getData'));
        const bolehKelolaPeminjaman = @json($bolehKelola);

        let page = 1;
        let searchTimer = null;
        let requestPeminjaman = null;
        const peminjamanData = {};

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

        function formatAngka(value) {
            return Number(value || 0).toLocaleString('id-ID');
        }

        function statusPeminjaman(status) {
            return String(status || '').toLowerCase() === 'dipinjam';
        }

        function badgeStatus(status) {
            const gaya = {
                menunggu: ['bg-primary/10 text-primary', 'fa-hourglass-half', 'Menunggu validasi'],
                dipinjam: ['bg-amber-50 text-amber-700', 'fa-clock', 'Dipinjam'],
                dikembalikan: ['bg-emerald-50 text-emerald-700', 'fa-circle-check', 'Dikembalikan'],
                ditolak: ['bg-red-50 text-red-700', 'fa-circle-xmark', 'Ditolak'],
            } [String(status || '').toLowerCase()] || ['bg-slate-100 text-slate-600', 'fa-circle', status];

            return `<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold ${gaya[0]}">
                        <i class="fas ${gaya[1]} text-[10px]"></i> ${escapeHtml(gaya[2])}
                    </span>`;
        }

        function renderBarang(details) {
            if (!details || details.length === 0) {
                return '<span class="text-xs text-slate-400">-</span>';
            }

            return details.map(function(detail) {
                const nama = escapeHtml(detail.inventaris?.nama || '-');
                const kode = escapeHtml(detail.inventaris?.kode_inventaris || '-');

                return `
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-2 last:border-b-0">
                        <div class="min-w-0">
                            <p class="break-words text-sm font-medium text-slate-700">${nama}</p>
                            <p class="mt-0.5 break-all text-[11px] text-slate-500">${kode}</p>
                        </div>

                        <span class="shrink-0 rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            ${formatAngka(detail.jumlah)} Unit
                        </span>
                    </div>
                `;
            }).join('');
        }

        // ==========================================
        // LOAD DATA
        // ==========================================

        $(document).ready(function() {
            const statusAwal = new URLSearchParams(location.search).get('status');
            if (statusAwal) $('#filterStatus').val(statusAwal);

            loadData();

            $('#search').on('input', function() {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function() {
                    loadData(1);
                }, 400);
            });

            $('#filterStatus, #periodePeminjaman').on('change', function() {
                loadData(1);
            });

            $('#btnReset').on('click', function() {
                $('#search').val('');
                $('#filterStatus, #periodePeminjaman').val('');

                loadData(1);
            });
        });

        function loadData(currentPage = 1) {
            page = currentPage;

            if (requestPeminjaman) {
                requestPeminjaman.abort();
            }

            const adaFilter = Boolean($('#search').val().trim() || $('#filterStatus').val());

            $('#emptyState').addClass('hidden');
            $('#panelData').removeClass('hidden');

            $('#tableData').html(`
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-sm text-slate-400">
                        <i class="fas fa-spinner fa-spin mr-2"></i>
                        Memuat data peminjaman...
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

            requestPeminjaman = $.ajax({
                url: peminjamanDataUrl,
                method: 'GET',
                data: {
                    page: page,
                    search: $('#search').val(),
                    status: $('#filterStatus').val(),
                    periode_id: $('#periodePeminjaman').val() || ''
                },

                success: function(res) {
                    renderStats(res.stats);

                    if (res.total === 0 && !adaFilter) {
                        $('#panelData').addClass('hidden');
                        $('#emptyState').removeClass('hidden');
                        return;
                    }

                    $('#emptyState').addClass('hidden');
                    $('#panelData').removeClass('hidden');

                    let html = '';
                    let mobileHtml = '';

                    if (!res.data || res.data.length === 0) {
                        html = `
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
                            peminjamanData[item.id] = item;

                            const peminjam = escapeHtml(item.nama_peminjam);
                            const barang = renderBarang(item.details);
                            const tanggalPinjam = escapeHtml(formatTanggal(item.tanggal_peminjaman));
                            const tanggalKembali = item.tanggal_pengembalian ?
                                escapeHtml(formatTanggal(item.tanggal_pengembalian)) :
                                '<span class="text-slate-400">-</span>';
                            const badge = badgeStatus(item.status);

                            // Desktop
                            html += `
                                <tr class="group transition duration-150 hover:bg-primary/[0.035]">
                                    <td class="px-5 py-4">
                                        <div class="min-w-[220px] max-w-[300px]">
                                            ${barang}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-bold text-primary">
                                                ${escapeHtml(String(item.nama_peminjam || '?')
                                                    .trim()
                                                    .charAt(0)
                                                    .toUpperCase())}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800">${peminjam}</p>
                                                ${item.asal_peminjam ? `<p class="text-xs text-slate-500">${escapeHtml(item.asal_peminjam)}</p>` : ''}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        ${tanggalPinjam}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                        ${tanggalKembali}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        ${badge}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center">
                                            <button type="button"
                                                data-id="${item.id}"
                                                title="Detail Peminjaman"
                                                class="btnDetail flex h-9 w-9 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-600 transition hover:border-blue-200 hover:bg-blue-600 hover:text-white">
                                                <i class="fas fa-eye text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;

                            // Mobile
                            mobileHtml += `
                                <div class="w-full min-w-0 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h3 class="break-words font-semibold text-slate-800">
                                                ${peminjam}
                                            </h3>
                                            <p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                                                <i class="fa-regular fa-calendar text-[10px]"></i>
                                                ${tanggalPinjam}
                                            </p>
                                        </div>

                                        ${badge}
                                    </div>

                                    <div class="mt-3 border-t border-slate-100 pt-2">
                                        ${barang}
                                    </div>

                                    <div class="mt-3 flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                        <div>
                                            <p class="text-xs text-slate-500">Tgl Kembali</p>
                                            <p class="mt-0.5 text-sm font-medium text-slate-700">
                                                ${tanggalKembali}
                                            </p>
                                        </div>

                                        <button type="button"
                                            data-id="${item.id}"
                                            class="btnDetail inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold text-white transition hover:opacity-90">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </button>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    $('#tableData').html(html);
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
                                    <p class="mt-3 font-semibold text-slate-700">Gagal memuat data peminjaman.</p>
                                    <button type="button" onclick="loadData(page)"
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
                            <button type="button" onclick="loadData(page)"
                                class="mt-4 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Coba lagi
                            </button>
                        </div>
                    `);
                },

                complete: function(xhr, status) {
                    if (requestPeminjaman && status !== 'abort') {
                        requestPeminjaman = null;
                    }
                }
            });
        }

        // ==========================================
        // STATISTIK
        // ==========================================

        function renderStats(stats) {
            if (!stats) return;

            $('#totalPeminjaman').text(formatAngka(stats.total_peminjaman));
            $('#totalDipinjam').text(formatAngka(stats.dipinjam));
            $('#totalDikembalikan').text(formatAngka(stats.dikembalikan));
            $('#totalMenunggu').text(formatAngka(stats.menunggu));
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
                    <span class="font-semibold text-slate-700">${formatAngka(totalData)}</span>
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
                    ${current <= 1 ? 'disabled' : `onclick="loadData(${current - 1})"`}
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
                        onclick="loadData(${item})"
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
                    ${current >= total ? 'disabled' : `onclick="loadData(${current + 1})"`}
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
        // DETAIL PEMINJAMAN
        // ==========================================

        $(document).on('click', '.btnDetail', function() {
            const id = $(this).data('id');
            const data = peminjamanData[id];

            if (!data) return;

            const peminjam = escapeHtml(data.nama_peminjam);
            const inisial = escapeHtml(String(data.nama_peminjam || '?').trim().split(/\s+/).slice(0, 2).map(k => k[0]).join('').toUpperCase());
            const totalUnit = (data.details || []).reduce((n, d) => n + Number(d.jumlah || 0), 0);
            const kosong = @json(asset('images/no-image.svg'));

            const ubin = (ikon, label, isi) => `
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400"><i class="fas ${ikon} mr-1"></i>${label}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">${isi}</p>
                </div>`;

            const foto = (url, label, kosongTeks) => `
                <figure>
                    <figcaption class="mb-2 text-sm font-semibold text-slate-700">${label}</figcaption>
                    ${url
                        ? `<a href="${escapeHtml(url)}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl border border-slate-200">
                               <img src="${escapeHtml(url)}" alt="${label}" class="aspect-[4/3] w-full object-cover transition hover:scale-105">
                           </a>`
                        : `<div class="flex aspect-[4/3] flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 text-xs text-slate-400">
                               <i class="fas fa-image text-xl"></i>${kosongTeks}
                           </div>`}
                </figure>`;

            const barang = (data.details || []).map(d => `
                <li class="flex items-center gap-3 py-3">
                    <img src="${escapeHtml(d.inventaris?.foto || kosong)}" alt="" onerror="this.onerror=null;this.src='${kosong}'"
                        class="h-12 w-12 shrink-0 rounded-lg border border-slate-200 object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="break-words text-sm font-semibold text-slate-800">${escapeHtml(d.inventaris?.nama || '-')}</p>
                        <p class="text-xs text-slate-500">${escapeHtml(d.inventaris?.kode_inventaris || '-')}</p>
                    </div>
                    <span class="shrink-0 rounded-lg bg-primary/10 px-2.5 py-1 text-xs font-bold text-primary">${formatAngka(d.jumlah)} unit</span>
                </li>`).join('') || '<li class="py-6 text-center text-sm text-slate-400">Tidak ada barang.</li>';

            $('#modalBody').html(`
                <div class="space-y-6">

                    <div class="flex items-start gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-primary text-lg font-bold text-white">${inisial}</span>
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-lg font-bold text-slate-800">${peminjam}</p>
                            <p class="mt-0.5 text-sm text-slate-500">
                                <i class="fas fa-location-dot mr-1 text-slate-400"></i>${data.asal_peminjam ? escapeHtml(data.asal_peminjam) : '<span class="italic text-slate-400">Asal tidak dicatat</span>'}
                            </p>
                        </div>
                        <div class="shrink-0">${badgeStatus(data.status)}</div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        ${ubin('fa-arrow-right-from-bracket', 'Dipinjam', escapeHtml(formatTanggal(data.tanggal_peminjaman)))}
                        ${ubin('fa-arrow-right-to-bracket', 'Dikembalikan', data.tanggal_pengembalian ? escapeHtml(formatTanggal(data.tanggal_pengembalian)) : '<span class="text-slate-400">Belum</span>')}
                        ${ubin('fa-boxes-stacked', 'Total barang', `${formatAngka(totalUnit)} unit`)}
                    </div>

                    <section>
                        <h4 class="text-sm font-bold text-slate-800">Barang yang dipinjam <span class="font-normal text-slate-400">(${(data.details || []).length} jenis)</span></h4>
                        <ul class="mt-1 divide-y divide-slate-100">${barang}</ul>
                    </section>

                    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        ${foto(data.foto_pengambilan, 'Foto pengambilan', 'Tidak ada foto')}
                        ${foto(data.foto_pengembalian, 'Foto pengembalian', 'Belum dikembalikan')}
                    </section>

                    ${data.status === 'ditolak' ? `
                        <div class="rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                            <p class="font-semibold"><i class="fas fa-circle-xmark mr-1.5"></i>Ditolak</p>
                            <p class="mt-1">${escapeHtml(data.alasan_tolak || '-')}</p>
                        </div>` : ''}

                    ${bolehKelolaPeminjaman && data.status === 'menunggu' ? `
                        <div class="rounded-2xl border border-primary/20 bg-primary/5 p-4">
                            <p class="font-bold text-slate-800"><i class="fas fa-clipboard-check mr-1.5 text-primary"></i>Validasi peminjaman</p>
                            <p class="mt-1 text-sm text-slate-600">Periksa nama, asal, dan barangnya. Setujui kalau barang boleh diambil.</p>
                            <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                                <button type="button" data-id="${data.id}" class="btnSetujuiPeminjaman flex h-11 flex-1 items-center justify-center rounded-xl bg-primary font-semibold text-white transition hover:opacity-90">
                                    <i class="fas fa-check mr-2"></i>Setujui
                                </button>
                                <button type="button" data-id="${data.id}" class="btnTolakPeminjaman flex h-11 flex-1 items-center justify-center rounded-xl border border-red-200 bg-white font-semibold text-red-600 transition hover:bg-red-50">
                                    <i class="fas fa-xmark mr-2"></i>Tolak
                                </button>
                            </div>
                        </div>` : ''}

                    ${bolehKelolaPeminjaman && statusPeminjaman(data.status) ? `
                        <div class="border-t border-slate-100 pt-6 text-xs md:text-sm">
                            <h3 class="mb-4 flex items-center gap-2 text-base font-bold text-slate-800 md:text-lg">
                                <i class="fas fa-rotate-left text-primary"></i>
                                Konfirmasi Pengembalian
                            </h3>

                            <div class="space-y-4">
                                <label for="fotoPengembalian" class="block cursor-pointer">
                                    <div class="flex h-40 items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 transition hover:border-primary hover:bg-primary/5 md:h-56">
                                        <img id="previewPengembalian" class="hidden h-full w-full object-cover">

                                        <div id="placeholderPengembalian" class="text-center">
                                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-white text-slate-400 shadow-sm">
                                                <i class="fa-solid fa-camera text-xl"></i>
                                            </div>
                                            <p class="mt-3 text-slate-500">Tap untuk mengambil foto pengembalian</p>
                                        </div>
                                    </div>
                                </label>

                                <input type="file" id="fotoPengembalian" accept="image/*" capture="environment" class="hidden">

                                <button type="button" data-id="${data.id}"
                                    class="btnKonfirmasiPengembalian flex h-12 w-full items-center justify-center rounded-xl bg-emerald-600 font-semibold text-white transition hover:bg-emerald-700">
                                    <i class="fas fa-check mr-2"></i>
                                    Selesaikan Pengembalian
                                </button>
                            </div>
                        </div>
                    ` : ''}

                </div>
            `);

            showModal('modalPeminjaman');
        });

        // ==========================================
        // VALIDASI PEMINJAMAN
        // ==========================================

        function kirimValidasi(id, aksi, data) {
            $.post(`${@json(url('data-peminjaman'))}/${encodeURIComponent(id)}/${aksi}`, Object.assign({ _token: @json(csrf_token()) }, data))
                .done(function(res) {
                    closeModal('modalPeminjaman');
                    loadData(page);
                    swalSuccess(res.message);
                })
                .fail(xhr => swalError(xhr.responseJSON?.message || 'Validasi gagal.'));
        }

        $(document).on('click', '.btnSetujuiPeminjaman', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: 'Setujui peminjaman?',
                text: 'Barang boleh diambil peminjam.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, setujui',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#1E3A8A',
                reverseButtons: true
            }).then(r => r.isConfirmed && kirimValidasi(id, 'setujui', {}));
        });

        $(document).on('click', '.btnTolakPeminjaman', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: 'Tolak peminjaman?',
                input: 'text',
                inputLabel: 'Alasan penolakan',
                inputPlaceholder: 'Contoh: data peminjam tidak jelas',
                inputValidator: v => !v.trim() && 'Alasan penolakan wajib diisi.',
                showCancelButton: true,
                confirmButtonText: 'Tolak',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626',
                reverseButtons: true
            }).then(r => r.isConfirmed && kirimValidasi(id, 'tolak', { alasan: r.value }));
        });
    </script>
@endpush
