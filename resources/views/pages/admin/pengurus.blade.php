@extends('layouts.app')

@section('title', 'Pengurus')
@section('page', 'pengurus')
@section('page_title', 'Pengurus')

@section('content')

    <div class="space-y-5">

        @php
            $totalTerisi = $bidangs->sum('pengurus_count');
            $totalKuota = $bidangs->sum('jumlah_anggota');
        @endphp

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Pengurus</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Periode {{ $periode->nama }}, {{ $totalTerisi }}{{ $totalKuota ? ' dari ' . $totalKuota : '' }} orang sudah terisi.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" id="btnRiwayatPengurus" onclick="bukaRiwayatPengurus()" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    <i class="fas fa-clock-rotate-left"></i> Riwayat Reshuffle &amp; PAW
                </button>
                <button type="button" onclick="tambahPengurus()" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90">
                    <i class="fas fa-plus"></i> Tambah Pengurus
                </button>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
                    <input type="text" id="searchPengurus" placeholder="Cari nama anggota..."
                        class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10">
                </div>
                <select id="filterBidangPengurus" class="rounded-xl border border-slate-200 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-600 outline-none transition focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10 sm:w-80">
                    <option value="">Semua Bidang</option>
                    @foreach ($bidangs as $b)
                        <option value="{{ $b->id }}">{{ $b->nama }}</option>
                    @endforeach
                </select>
        </div>

        <div id="daftarPengurus" class="space-y-5">
            <div class="py-12 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat data pengurus...</div>
        </div>

        <div id="paginationPengurus" class="flex flex-wrap justify-end gap-2 empty:hidden"></div>
    </div>

{{-- Modal Tambah/Edit --}}
    <div id="modalPengurus"
        class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">

        <div class="modal-content mx-auto my-6 w-full max-w-lg scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">

            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-user-tie text-lg"></i>
                    </div>
                    <h3 id="modalPengurusTitle" class="text-lg font-bold text-slate-800">Tambah Pengurus</h3>
                </div>

                <button type="button" onclick="tutupModalPengurus()"
                    class="flex h-9 w-9 items-center justify-center rounded-lg
                text-slate-500 transition hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="formPengurus" class="space-y-5 p-6">
                <input type="hidden" id="pengurus_id">

                <input type="hidden" id="pengurus_anggota_id">

                <div>
                    <label for="pengurus_cari" class="mb-2 block text-sm font-semibold text-slate-700">Anggota</label>
                    <input type="text" id="pengurus_cari" autocomplete="off" placeholder="Cari nama atau no. anggota..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3
                    text-sm focus:border-primary focus:ring-primary">
                    <p id="pengurus_terpilih" class="mt-2 text-sm font-semibold text-primary"></p>
                    <ul id="pengurus_hasil" class="mt-2 hidden max-h-48 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200 text-sm"></ul>
                </div>

                <div>
                    <label for="pengurus_bidang" class="mb-2 block text-sm font-semibold text-slate-700">Bidang</label>
                    <select id="pengurus_bidang" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3
                    text-sm focus:border-primary focus:ring-primary">
                        <option value="">Pilih bidang</option>
                        @foreach ($bidangs as $b)
                            <option value="{{ $b->id }}">{{ $b->nama }} ({{ $b->pengurus_count }}{{ $b->jumlah_anggota ? ' dari ' . $b->jumlah_anggota : '' }} orang)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="pengurus_jabatan" class="mb-2 block text-sm font-semibold text-slate-700">Jabatan</label>
                    <select id="pengurus_jabatan" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3
                    text-sm focus:border-primary focus:ring-primary">
                        <option value="">Pilih jabatan</option>
                        @foreach ($jabatans as $j)
                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                        @endforeach
                    </select>
                    @if ($jabatans->isEmpty())
                        <p class="mt-2 text-xs text-slate-500">Belum ada jabatan. Tambahkan dulu di menu Jabatan.</p>
                    @endif
                </div>

                <div>
                    <label for="pengurus_foto" class="mb-2 block text-sm font-semibold text-slate-700">
                        Foto <span class="text-xs text-slate-400">(opsional)</span>
                    </label>
                    <div class="flex items-center gap-4">
                        <img id="pengurus_preview" alt="Preview foto pengurus" class="hidden h-16 w-16 shrink-0 rounded-full object-cover">
                        <span id="pengurus_preview_kosong" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <i class="fa-solid fa-user text-xl"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <input type="file" id="pengurus_foto" accept="image/jpeg,image/png,image/jpg,image/gif" class="block w-full text-sm text-slate-600">
                            <p class="mt-1 text-xs text-slate-500">JPG, PNG, GIF. Maksimal 2 MB.</p>
                            <button type="button" id="btnHapusFotoPengurus" class="mt-1 hidden text-xs font-semibold text-red-600">Hapus foto</button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" onclick="tutupModalPengurus()"
                        class="rounded-xl border border-slate-300 px-5 py-3
                    text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>

                    <button type="submit" id="btnSimpanPengurus"
                        class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold
                    text-white transition hover:bg-primary_hover disabled:opacity-60">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

{{-- Modal Reshuffle --}}
    <div id="modalReshuffle" class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">
        <div class="modal-content mx-auto my-6 w-full max-w-2xl scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-right-left text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-slate-800">Reshuffle</h3>
                        <p class="text-xs text-slate-500">Bisa beberapa orang sekaligus, misalnya rotasi A ke C, B ke A, C ke B.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('modalReshuffle')" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="formReshuffle" class="space-y-5 p-6">
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-700">Yang pindah</span>
                        <span id="reshuffle_jumlah" class="text-xs text-slate-400"></span>
                    </div>
                    <ol id="reshuffle_baris" class="space-y-3"></ol>
                    <button type="button" id="btnTambahBarisReshuffle"
                        class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-200 py-2.5 text-sm font-semibold text-slate-500 transition hover:border-primary hover:bg-primary/5 hover:text-primary">
                        <i class="fas fa-plus"></i> Tambah orang yang ikut pindah
                    </button>
                </div>

                <div id="reshuffle_ringkas" class="hidden rounded-xl border border-slate-200 px-4 py-3 text-sm"></div>

                <div class="grid gap-4 sm:grid-cols-[11rem_1fr]">
                    <div>
                        <label for="reshuffle_tanggal" class="mb-2 block text-sm font-semibold text-slate-700">Tanggal berlaku</label>
                        <input type="date" id="reshuffle_tanggal" required max="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label for="reshuffle_alasan" class="mb-2 block text-sm font-semibold text-slate-700">Alasan</label>
                        <textarea id="reshuffle_alasan" required maxlength="500" rows="2" placeholder="Contoh: penyegaran struktur hasil rapat pleno" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:ring-primary"></textarea>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" onclick="closeModal('modalReshuffle')" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" id="btnSimpanReshuffle" class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:opacity-60">Simpan Reshuffle</button>
                </div>
            </form>
        </div>
    </div>

{{-- Modal PAW --}}
    <div id="modalPaw" class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">
        <div class="modal-content mx-auto my-6 w-full max-w-lg scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-people-arrows text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-slate-800">Pergantian Antar Waktu (PAW)</h3>
                        <p id="paw_sub" class="truncate text-xs text-slate-500"></p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('modalPaw')" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <form id="formPaw" class="space-y-5 p-6">
                <input type="hidden" id="paw_id">
                <input type="hidden" id="paw_anggota_id">

                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2 text-sm">
                    <div class="rounded-xl bg-slate-50 px-4 py-3">
                        <p class="text-xs text-slate-500">Diganti</p>
                        <p id="paw_lama" class="break-words font-semibold text-slate-800 line-through decoration-slate-400"></p>
                    </div>
                    <i class="fas fa-arrow-right text-slate-400"></i>
                    <div class="rounded-xl border border-dashed border-primary/40 bg-primary/5 px-4 py-3">
                        <p class="text-xs text-slate-500">Pengganti</p>
                        <p id="paw_baru" class="break-words font-semibold text-primary">Belum dipilih</p>
                    </div>
                </div>

                <div>
                    <label for="paw_cari" class="mb-2 block text-sm font-semibold text-slate-700">Cari anggota pengganti</label>
                    <input type="text" id="paw_cari" autocomplete="off" placeholder="Cari nama atau no. anggota..." class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:ring-primary">
                    <ul id="paw_hasil" class="mt-2 hidden max-h-48 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200 text-sm"></ul>
                </div>

                <div>
                    <label for="paw_foto" class="mb-2 block text-sm font-semibold text-slate-700">Foto pengganti <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                    <input type="file" id="paw_foto" accept="image/jpeg,image/png,image/jpg,image/gif" class="block w-full text-sm text-slate-600">
                    <p class="mt-1 text-xs text-slate-500">Foto pengurus lama ikut diganti. JPG, PNG, GIF, maksimal 2 MB.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-[11rem_1fr]">
                    <div>
                        <label for="paw_tanggal" class="mb-2 block text-sm font-semibold text-slate-700">Tanggal berlaku</label>
                        <input type="date" id="paw_tanggal" required max="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label for="paw_alasan" class="mb-2 block text-sm font-semibold text-slate-700">Alasan</label>
                        <textarea id="paw_alasan" required maxlength="500" rows="2" placeholder="Contoh: pindah tugas ke luar kota" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-primary focus:ring-primary"></textarea>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" onclick="closeModal('modalPaw')" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" id="btnSimpanPaw" class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:opacity-60">Simpan PAW</button>
                </div>
            </form>
        </div>
    </div>

{{-- Modal Riwayat --}}
    <div id="modalRiwayatPengurus" class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">
        <div class="modal-content mx-auto my-6 w-full max-w-2xl scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-clock-rotate-left text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-slate-800">Riwayat Reshuffle &amp; PAW</h3>
                        <p id="riwayat_sub" class="truncate text-xs text-slate-500"></p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('modalRiwayatPengurus')" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <ol id="riwayatPengurus" class="max-h-[65vh] space-y-3 overflow-y-auto p-6"></ol>
        </div>
    </div>

@endsection

@push('addon-script')
    <script>
        const pengurusBaseUrl = @json(route('kepengurusan.pengurus.index', $periode));
        const pengurusAnggotaUrl = @json(route('kepengurusan.pengurus.anggota', $periode));
        const pengurusDataUrl = @json(route('kepengurusan.pengurus.getData', $periode));
        const bidangInfo = @json($bidangInfo);
        
        let pengurusPage = 1;
        let pengurusTimer = null;

        function escapePengurus(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
        }

        function urlPengurus(id) {
            return `${pengurusBaseUrl.replace(/\/$/, '')}/${encodeURIComponent(id)}`;
        }

        function pilihAnggotaPengurus(id, label) {
            $('#pengurus_anggota_id').val(id);
            $('#pengurus_terpilih').text(label);
            $('#pengurus_cari').val('');
            $('#pengurus_hasil').addClass('hidden').empty();
        }

        function pasangCariAnggota(input, hasil, pilih) {
            let timer = null;

            $(input).on('input', function() {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    $.get(pengurusAnggotaUrl, { search: $(input).val() }).done(function(rows) {
                        const ul = $(hasil).empty().removeClass('hidden');
                        if (!rows.length) {
                            ul.append('<li class="px-4 py-3 text-slate-500">Anggota tidak ditemukan.</li>');
                        }
                        rows.forEach(function(r) {
                            const label = `${r.nama} (${r.no_anggota ?? '-'})`;
                            $('<li class="cursor-pointer px-4 py-3 hover:bg-slate-50"></li>')
                                .text(`${label} - ${r.jemaat ?? '-'}`)
                                .on('click', () => pilih(r.id, label))
                                .appendTo(ul);
                        });
                    });
                }, 300);
            }).on('keydown', e => e.key === 'Enter' && e.preventDefault());
        }

        pasangCariAnggota('#pengurus_cari', '#pengurus_hasil', pilihAnggotaPengurus);

        function bukaModalPengurus() {
            showModal('modalPengurus');
        }

        function tutupModalPengurus() {
            closeModal('modalPengurus');
        }

        let hapusFotoPengurus = false;

        function tampilkanFotoPengurus(url) {
            $('#pengurus_preview').attr('src', url || '').toggleClass('hidden', !url);
            $('#pengurus_preview_kosong').toggleClass('hidden', Boolean(url)).toggleClass('flex', !url);
            $('#btnHapusFotoPengurus').toggleClass('hidden', !url);
        }

        $('#pengurus_foto').on('change', function() {
            const file = this.files[0];

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif'].includes(file.type) || file.size > 2 * 1024 * 1024) {
                $(this).val('');
                Swal.fire('Gagal', 'Foto harus berformat JPG, PNG, atau GIF dan maksimal 2 MB.', 'error');
                return;
            }

            hapusFotoPengurus = false;
            tampilkanFotoPengurus(URL.createObjectURL(file));
        });

        $('#btnHapusFotoPengurus').on('click', function() {
            $('#pengurus_foto').val('');
            hapusFotoPengurus = true;
            tampilkanFotoPengurus(null);
        });

        function tambahPengurus(bidangId = '') {
            $('#formPengurus')[0].reset();
            $('#pengurus_id').val('');
            hapusFotoPengurus = false;
            tampilkanFotoPengurus(null);
            $('#pengurus_bidang').val(bidangId);
            pilihAnggotaPengurus('', '');
            $('#modalPengurusTitle').text('Tambah Pengurus');
            bukaModalPengurus();
        }

        function editPengurus(id) {
            $.get(urlPengurus(id)).done(function(item) {
                $('#formPengurus')[0].reset();
                $('#pengurus_id').val(item.id);
                hapusFotoPengurus = false;
                tampilkanFotoPengurus(item.foto);
                pilihAnggotaPengurus(item.data_anggota_id, `${item.nama} (${item.no_anggota ?? '-'})`);
                $('#pengurus_jabatan').val(item.jabatan_id);
                $('#pengurus_bidang').val(item.bidang_id ?? '');
                $('#modalPengurusTitle').text('Edit Pengurus');
                bukaModalPengurus();
            }).fail(function() {
                Swal.fire('Gagal', 'Pengurus tidak ditemukan.', 'error');
            });
        }

        $('#formPengurus').on('submit', function(e) {
            e.preventDefault();

            const id = $('#pengurus_id').val();
            const btn = $('#btnSimpanPengurus');
            const isian = new FormData();
            const foto = $('#pengurus_foto')[0].files[0];

            isian.append('_token', '{{ csrf_token() }}');
            isian.append('_method', id ? 'PUT' : 'POST');
            isian.append('data_anggota_id', $('#pengurus_anggota_id').val());
            isian.append('bidang_id', $('#pengurus_bidang').val());
            isian.append('jabatan_id', $('#pengurus_jabatan').val());

            if (foto) isian.append('foto', foto);
            if (hapusFotoPengurus) isian.append('hapus_foto', '1');

            $.ajax({
                url: id ? urlPengurus(id) : pengurusBaseUrl,
                type: 'POST',
                data: isian,
                processData: false,
                contentType: false,
                beforeSend: () => btn.prop('disabled', true),
                success: function(res) {
                    // Muat ulang supaya hitungan orang per bidang di daftar jabatan ikut berubah.
                    Swal.fire('Berhasil', res.message, 'success').then(() => location.reload());
                },
                error: function(xhr) {
                    let message = xhr.responseJSON?.message || 'Pengurus gagal disimpan.';

                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        message = Object.values(xhr.responseJSON.errors).flat().map(escapePengurus).join('<br>');
                    } else {
                        message = escapePengurus(message);
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: message
                    });
                },
                complete: () => btn.prop('disabled', false)
            });
        });

        function loadPengurus(page = 1) {
            pengurusPage = page;

            $.get(pengurusDataUrl, {
                page: page,
                search: $('#searchPengurus').val(),
                bidang_id: $('#filterBidangPengurus').val()
            }).done(function(res) {
                const data = res.data || [];

                const mencari = $('#searchPengurus').val().trim() !== '';
                const filter = $('#filterBidangPengurus').val();

                const grup = {};
                data.forEach(function(item) {
                    (grup[item.bidang_id] = grup[item.bidang_id] || []).push(item);
                });

                // Bidang yang belum punya pengurus tetap tampil, supaya mudah diisi.
                const semuaTampil = !mencari && res.last_page === 1;
                const bagian = bidangInfo.filter(b => filter ? String(b.id) === filter : (grup[b.id] || semuaTampil));

                if (bagian.length === 0) {
                    $('#daftarPengurus').html('<div class="py-12 text-center text-sm text-slate-500">Pengurus tidak ditemukan.</div>');
                    $('#paginationPengurus').html('');
                    return;
                }

                // Ikon kecil dengan label yang muncul di sebelah kiri saat diarahkan kursor.
                const tombolAksi = (aksi, ikon, judul, keterangan, nama, bahaya = false) => `
                    <button onclick="${aksi}" aria-label="${judul} ${nama}"
                        class="group/aksi relative flex h-7 w-7 items-center justify-center rounded-lg bg-white text-slate-400 ${bahaya ? 'hover:bg-red-50 hover:text-red-600' : 'hover:bg-primary/10 hover:text-primary'}">
                        <i class="fas ${ikon} text-xs"></i>
                        <span class="pointer-events-none absolute right-full top-1/2 z-10 mr-1.5 -translate-y-1/2 whitespace-nowrap rounded-lg bg-slate-800 px-2.5 py-1.5 text-left text-[11px] leading-tight text-white opacity-0 shadow-lg transition group-hover/aksi:opacity-100 group-focus-visible/aksi:opacity-100">
                            <span class="block font-semibold">${judul}</span>${keterangan ? `<span class="block text-slate-300">${keterangan}</span>` : ''}
                        </span>
                    </button>`;

                const kartu = function(item) {
                    const nama = escapePengurus(item.nama);
                    const foto = item.foto ?
                        `<img src="${escapePengurus(item.foto)}" alt="Foto ${nama}" class="h-20 w-20 rounded-full object-cover ring-4 ring-slate-100 sm:h-24 sm:w-24" loading="lazy">` :
                        `<span class="flex h-20 w-20 sm:h-24 sm:w-24 items-end justify-center overflow-hidden rounded-full bg-slate-100 ring-4 ring-slate-50"><i class="fas fa-user -mb-2 text-6xl text-slate-300"></i></span>`;

                    return `
                    <article class="group relative flex flex-col items-center rounded-2xl border border-slate-200 bg-white px-4 py-5 text-center transition hover:border-primary/40 hover:shadow-md">
                        <div class="absolute right-1.5 top-1.5 flex flex-col gap-0.5 transition sm:opacity-0 sm:group-hover:opacity-100 sm:focus-within:opacity-100">
                            ${tombolAksi(`bukaReshuffle(${item.id})`, 'fa-right-left', 'Reshuffle', 'Pindah bidang / jabatan', nama)}
                            ${tombolAksi(`bukaPaw(${item.id})`, 'fa-people-arrows', 'PAW', 'Ganti dengan anggota lain', nama)}
                            ${tombolAksi(`editPengurus(${item.id})`, 'fa-pen', 'Edit', 'Betulkan data', nama)}
                            ${tombolAksi(`hapusPengurus(${item.id})`, 'fa-trash', 'Hapus', '', nama, true)}
                        </div>
                        ${foto}
                        <h4 class="mt-4 break-words text-sm font-bold text-slate-800">${nama}</h4>
                        <span class="mt-2 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs text-slate-600">${escapePengurus(item.jabatan)}</span>
                    </article>`;
                };

                $('#daftarPengurus').html(bagian.map(function(b) {
                    const anggota = grup[b.id] || [];
                    const terisi = Number(b.pengurus_count);
                    const kuota = b.jumlah_anggota === null ? null : Number(b.jumlah_anggota);
                    const sisa = kuota === null ? null : Math.max(0, kuota - terisi);
                    const nomor = String(bidangInfo.indexOf(b) + 1).padStart(2, '0');
                    const bolehTambah = !mencari && sisa !== 0;

                    const sampul = b.foto ?
                        `<img src="${escapePengurus(b.foto)}" alt="" class="h-11 w-11 shrink-0 rounded-xl object-cover">` :
                        `<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary text-sm font-bold text-white">${nomor}</span>`;

                    const tambah = bolehTambah ? `
                        <button onclick="tambahPengurus(${b.id})"
                            class="flex min-h-[10rem] flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-200 text-sm font-medium text-slate-400 transition hover:border-primary hover:bg-primary/5 hover:text-primary">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100"><i class="fas fa-plus"></i></span>
                            ${sisa === null ? 'Tambah pengurus' : `Tambah, sisa ${sisa}`}
                        </button>` : '';

                    const isi = anggota.length || tambah ?
                        `<div class="grid grid-cols-2 gap-4 p-5 sm:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-5">${anggota.map(kartu).join('')}${tambah}</div>` :
                        '<p class="p-5 text-sm text-slate-400">Belum ada pengurus.</p>';

                    return `
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <header class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                            ${sampul}
                            <div class="min-w-0 flex-1">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Bidang ${nomor}</p>
                                <h3 class="truncate font-bold text-slate-800">${escapePengurus(b.nama)}</h3>
                            </div>
                            <span class="whitespace-nowrap rounded-full px-3 py-1 font-mono text-xs ${sisa === 0 ? 'bg-primary/10 text-primary' : 'border border-slate-200 bg-white text-slate-500'}">${terisi}${kuota === null ? '' : ' / ' + kuota} orang</span>
                            ${bolehTambah ? `<button onclick="tambahPengurus(${b.id})" title="Tambah pengurus di bidang ini" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 hover:border-primary hover:text-primary"><i class="fas fa-user-plus text-xs"></i></button>` : ''}
                        </header>
                        ${isi}
                    </section>`;
                }).join(''));

                renderPaginationPengurus(res);
            }).fail(function() {
                $('#daftarPengurus').html('<div class="py-10 text-center text-sm text-red-600">Gagal memuat data pengurus.</div>');
            });
        }

function renderPaginationPengurus(res) {
            if (res.last_page <= 1) {
                $('#paginationPengurus').html('');
                return;
            }

            let html = '';
            for (let i = 1; i <= res.last_page; i++) {
                html += `<button onclick="loadPengurus(${i})"
                    class="rounded-lg border px-3 py-2 text-sm transition ${i === res.current_page ? 'border-primary bg-primary text-white' : 'hover:bg-slate-50'}">${i}</button>`;
            }
            $('#paginationPengurus').html(html);
        }

        function hapusPengurus(id) {
            Swal.fire({
                title: 'Hapus Pengurus?',
                text: 'Pengurus ini akan dihapus dari periode.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: urlPengurus(id),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(res) {
                        Swal.fire('Berhasil', res.message, 'success').then(() => location.reload());
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Pengurus gagal dihapus.', 'error');
                    }
                });
            });
        }

        $('#searchPengurus').on('input', function() {
            clearTimeout(pengurusTimer);
            pengurusTimer = setTimeout(() => loadPengurus(1), 400);
        });

        $('#filterBidangPengurus').on('change', () => loadPengurus(1));

        // ===== Reshuffle, PAW, dan riwayatnya =====
        const semuaPengurus = @json($semuaPengurus);
        const pengurusRiwayatUrl = @json(route('kepengurusan.pengurus.riwayat', $periode));
        const cariPengurus = id => semuaPengurus.find(p => p.id === Number(id));

        function pesanGagalPengurus(xhr, bawaan) {
            const errors = xhr.responseJSON?.errors;
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                html: errors ? Object.values(errors).flat().map(escapePengurus).join('<br>') : escapePengurus(xhr.responseJSON?.message || bawaan)
            });
        }

        function kirimMutasi(url, isian, tombol, modal) {
            isian.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: url,
                type: 'POST',
                data: isian,
                processData: false,
                contentType: false,
                beforeSend: () => tombol.prop('disabled', true),
                success: res => {
                    closeModal(modal);
                    Swal.fire('Berhasil', res.message, 'success').then(() => location.reload());
                },
                error: xhr => pesanGagalPengurus(xhr, 'Data gagal disimpan.'),
                complete: () => tombol.prop('disabled', false)
            });
        }

        const hariIni = () => new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);

        const daftarJabatan = @json($jabatans);
        const kelasPilih = 'w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-primary focus:ring-primary';

        function opsi(daftar, terpilih, label) {
            return daftar.map(x => `<option value="${x.id}" ${Number(terpilih) === Number(x.id) ? 'selected' : ''}>${escapePengurus(label(x))}</option>`).join('');
        }

        // Satu baris = satu orang: siapa, posisi sekarang, dan bidang/jabatan tujuannya.
        function barisReshuffle(id = '') {
            const p = cariPengurus(id);
            const pertama = $('#reshuffle_baris').children().length === 0;
            const pilihanOrang = '<option value="">Pilih pengurus...</option>' + opsi(semuaPengurus, id, x => `${x.nama} (${x.posisi})`);

            const li = $(`
                <li class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                    <div class="flex items-start gap-2">
                        <span class="nomor mt-2 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-[11px] font-bold text-white"></span>
                        <div class="min-w-0 flex-1 space-y-2">
                            <select class="pilih-orang ${kelasPilih} font-semibold" ${pertama ? 'disabled' : ''}>${pilihanOrang}</select>
                            <p class="posisi-lama text-xs text-slate-500"></p>
                            <div class="grid gap-2 sm:grid-cols-2">
                                <select class="pilih-bidang ${kelasPilih}" aria-label="Bidang tujuan">${opsi(bidangInfo, p?.bidang_id, x => x.nama)}</select>
                                <select class="pilih-jabatan ${kelasPilih}" aria-label="Jabatan tujuan">${opsi(daftarJabatan, p?.jabatan_id, x => x.nama)}</select>
                            </div>
                        </div>
                        ${pertama ? '' : '<button type="button" class="hapus-baris mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600" aria-label="Hapus baris"><i class="fas fa-xmark"></i></button>'}
                    </div>
                </li>`);

            $('#reshuffle_baris').append(li);
            aturBarisReshuffle();
        }

        function bacaBarisReshuffle() {
            return $('#reshuffle_baris > li').map(function() {
                return {
                    id: Number($(this).find('.pilih-orang').val()) || null,
                    bidang_id: Number($(this).find('.pilih-bidang').val()),
                    jabatan_id: Number($(this).find('.pilih-jabatan').val())
                };
            }).get();
        }

        // Nomor baris, teks "Sekarang: ...", dan hitungan isi bidang setelah semua pindah.
        function aturBarisReshuffle() {
            const baris = bacaBarisReshuffle();

            $('#reshuffle_baris > li').each(function(i) {
                const p = cariPengurus(baris[i].id);
                $(this).find('.nomor').text(i + 1);
                $(this).find('.posisi-lama').html(p ? `Sekarang: <b>${escapePengurus(p.posisi)}</b>` : 'Pilih pengurus dulu.');
            });

            const pindah = baris.filter(r => {
                const p = cariPengurus(r.id);
                return p && (Number(p.bidang_id) !== r.bidang_id || Number(p.jabatan_id) !== r.jabatan_id);
            });
            $('#reshuffle_jumlah').text(`${pindah.length} orang berubah posisi`);

            const selisih = {};
            pindah.forEach(r => {
                const lama = cariPengurus(r.id).bidang_id;
                selisih[lama] = (selisih[lama] || 0) - 1;
                selisih[r.bidang_id] = (selisih[r.bidang_id] || 0) + 1;
            });

            const terdampak = bidangInfo.filter(b => selisih[b.id] !== undefined);
            $('#reshuffle_ringkas').toggleClass('hidden', terdampak.length === 0).html(`
                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Isi bidang setelah reshuffle</p>
                <ul class="space-y-1">${terdampak.map(b => {
                    const awal = Number(b.pengurus_count);
                    const akhir = awal + selisih[b.id];
                    const kuota = b.jumlah_anggota === null ? null : Number(b.jumlah_anggota);
                    const lewat = kuota !== null && akhir > kuota && akhir > awal;
                    return `<li class="flex items-center justify-between gap-3 ${lewat ? 'font-semibold text-red-600' : 'text-slate-600'}">
                        <span class="min-w-0 truncate">${lewat ? '<i class="fas fa-triangle-exclamation mr-1"></i>' : ''}${escapePengurus(b.nama)}</span>
                        <span class="shrink-0 font-mono text-xs">${awal} → ${akhir}${kuota === null ? '' : ' / ' + kuota}</span>
                    </li>`;
                }).join('')}</ul>
                ${terdampak.some(b => b.jumlah_anggota !== null && Number(b.pengurus_count) + selisih[b.id] > Number(b.jumlah_anggota) && selisih[b.id] > 0)
                    ? '<p class="mt-2 text-xs text-red-600">Bidang yang merah melebihi kuota. Tambahkan orang dari bidang itu yang ikut pindah.</p>' : ''}`);
        }

        function bukaReshuffle(id) {
            if (!cariPengurus(id)) return;

            $('#formReshuffle')[0].reset();
            $('#reshuffle_baris').empty();
            $('#reshuffle_tanggal').val(hariIni());
            barisReshuffle(id);
            showModal('modalReshuffle');
        }

        $('#btnTambahBarisReshuffle').on('click', () => barisReshuffle());

        $('#reshuffle_baris')
            .on('change', '.pilih-orang', function() {
                // Orang baru dipilih: tujuan awalnya = posisinya sekarang, tinggal diubah.
                const p = cariPengurus($(this).val());
                const li = $(this).closest('li');
                if (p) {
                    li.find('.pilih-bidang').val(p.bidang_id);
                    li.find('.pilih-jabatan').val(p.jabatan_id);
                }
                aturBarisReshuffle();
            })
            .on('change', '.pilih-bidang, .pilih-jabatan', aturBarisReshuffle)
            .on('click', '.hapus-baris', function() {
                $(this).closest('li').remove();
                aturBarisReshuffle();
            });

        $('#formReshuffle').on('submit', function(e) {
            e.preventDefault();
            const baris = bacaBarisReshuffle();

            if (baris.some(r => !r.id)) {
                Swal.fire('Belum lengkap', 'Pilih pengurus di setiap baris, atau hapus baris yang kosong.', 'warning');
                return;
            }

            const isian = new FormData();
            baris.forEach((r, i) => {
                isian.append(`perpindahan[${i}][id]`, r.id);
                isian.append(`perpindahan[${i}][bidang_id]`, r.bidang_id);
                isian.append(`perpindahan[${i}][jabatan_id]`, r.jabatan_id);
            });
            isian.append('tanggal', $('#reshuffle_tanggal').val());
            isian.append('alasan', $('#reshuffle_alasan').val());

            kirimMutasi(@json(route('kepengurusan.pengurus.reshuffle', $periode)), isian, $('#btnSimpanReshuffle'), 'modalReshuffle');
        });

        function pilihPengganti(id, label) {
            $('#paw_anggota_id').val(id);
            $('#paw_baru').text(label || 'Belum dipilih');
            $('#paw_cari').val('');
            $('#paw_hasil').addClass('hidden').empty();
        }

        pasangCariAnggota('#paw_cari', '#paw_hasil', pilihPengganti);

        function bukaPaw(id) {
            const saya = cariPengurus(id);
            if (!saya) return;

            $('#formPaw')[0].reset();
            $('#paw_id').val(id);
            $('#paw_sub').text(saya.posisi);
            $('#paw_lama').text(saya.nama);
            $('#paw_tanggal').val(hariIni());
            pilihPengganti('', '');
            showModal('modalPaw');
        }

        $('#formPaw').on('submit', function(e) {
            e.preventDefault();

            if (!$('#paw_anggota_id').val()) {
                Swal.fire('Belum lengkap', 'Pilih anggota pengganti dulu.', 'warning');
                return;
            }

            const isian = new FormData();
            const foto = $('#paw_foto')[0].files[0];

            isian.append('data_anggota_id', $('#paw_anggota_id').val());
            isian.append('tanggal', $('#paw_tanggal').val());
            isian.append('alasan', $('#paw_alasan').val());
            if (foto) isian.append('foto', foto);

            kirimMutasi(`${urlPengurus($('#paw_id').val())}/paw`, isian, $('#btnSimpanPaw'), 'modalPaw');
        });

        function bukaRiwayatPengurus() {
            $('#riwayat_sub').text('Periode {{ $periode->nama }}');
            $('#riwayatPengurus').html('<li class="py-8 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat riwayat...</li>');
            showModal('modalRiwayatPengurus');

            $.get(pengurusRiwayatUrl).done(function(res) {
                $('#riwayatPengurus').html(res.data.length === 0 ?
                    '<li class="py-8 text-center text-sm text-slate-500">Belum ada reshuffle atau PAW di periode ini.</li>' :
                    res.data.map(m => {
                        const paw = m.jenis === 'paw';
                        const tanggal = new Date(m.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { dateStyle: 'medium' });
                        const isi = paw ?
                            `<p class="font-semibold text-slate-800"><span class="text-slate-400 line-through">${escapePengurus(m.nama)}</span> <i class="fas fa-arrow-right mx-1 text-xs text-slate-400"></i> ${escapePengurus(m.nama_pengganti)}</p>
                             <p class="text-xs text-slate-500">${escapePengurus(m.posisi_lama)}</p>` :
                            `<p class="font-semibold text-slate-800">${escapePengurus(m.nama)}</p>
                             <p class="text-xs text-slate-500">${escapePengurus(m.posisi_lama)} <i class="fas fa-arrow-right mx-1 text-[10px]"></i> <span class="font-semibold text-slate-700">${escapePengurus(m.posisi_baru)}</span></p>`;

                        return `
                        <li class="flex gap-3 rounded-xl border border-slate-200 p-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg ${paw ? 'bg-primary text-white' : 'bg-primary/10 text-primary'}">
                                <i class="fas ${paw ? 'fa-people-arrows' : 'fa-right-left'} text-xs"></i>
                            </span>
                            <div class="min-w-0 flex-1 text-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-primary">${paw ? 'PAW' : 'Reshuffle'}</span>
                                    <time class="text-xs text-slate-400">${tanggal}</time>
                                </div>
                                <div class="mt-1">${isi}</div>
                                <p class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-600">${escapePengurus(m.alasan)}</p>
                                ${m.oleh ? `<p class="mt-1.5 text-[11px] text-slate-400">Dicatat oleh ${escapePengurus(m.oleh)}</p>` : ''}
                            </div>
                        </li>`;
                    }).join(''));
            }).fail(function() {
                $('#riwayatPengurus').html('<li class="py-8 text-center text-sm text-red-600">Gagal memuat riwayat.</li>');
            });
        }

        $(document).ready(() => loadPengurus());
    </script>
@endpush
