@extends('layouts.app')

@section('title', 'Master Bidang')
@section('page', 'bidang')
@section('page_title', 'Master Bidang')

@section('content')

    <div class="space-y-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Master Bidang</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola bidang dan jumlah orang pada periode {{ $periode->nama }}.</p>
            </div>
            <button type="button" onclick="tambahBidang()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90">
                <i class="fas fa-plus"></i>
                Tambah Bidang
            </button>
        </div>

        <div class="relative sm:w-96">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
            <input type="text" id="searchBidang" placeholder="Cari nama bidang..." class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10">
        </div>

        <div id="gridBidang" class="grid gap-6 md:grid-cols-2">
            <div class="col-span-full py-12 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat data bidang...</div>
        </div>

        <div id="paginationBidang" class="flex flex-wrap justify-end gap-2 empty:hidden"></div>
    </div>

    {{-- Modal Tambah/Edit --}}
    <div id="modalBidang"
        class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">

        <div class="modal-content mx-auto my-6 w-full max-w-lg scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">

            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-sitemap text-lg"></i>
                    </div>
                    <h3 id="modalBidangTitle" class="text-lg font-bold text-slate-800">Tambah Bidang</h3>
                </div>

                <button type="button" onclick="tutupModalBidang()"
                    class="flex h-9 w-9 items-center justify-center rounded-lg
                text-slate-500 transition hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="formBidang" class="space-y-5 p-6">
                <input type="hidden" id="bidang_id">

                <div>
                    <label for="bidang_nama" class="mb-2 block text-sm font-semibold text-slate-700">Nama Bidang</label>
                    <input type="text" id="bidang_nama" placeholder="Contoh: Spiritualitas" required maxlength="100"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3
                    text-sm focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label for="bidang_jumlah" class="mb-2 block text-sm font-semibold text-slate-700">Jumlah Orang dalam Bidang</label>
                    <input type="number" id="bidang_jumlah" placeholder="Contoh: 4" required min="1" max="999"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3
                    text-sm focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label for="bidang_foto" class="mb-2 block text-sm font-semibold text-slate-700">
                        Foto Bidang <span class="text-xs font-normal text-slate-400">(opsional)</span>
                    </label>
                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <img id="bidang_preview" alt="Preview foto bidang" class="hidden h-36 w-full object-cover">
                        <div id="bidang_preview_kosong" class="flex h-36 items-center justify-center bg-primary text-white/80">
                            <i class="fas fa-image text-3xl"></i>
                        </div>
                    </div>
                    <input type="file" id="bidang_foto" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="mt-3 block w-full text-sm text-slate-600">
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG, GIF, WEBP. Maksimal 2 MB. Tanpa foto, kartu memakai gambar bawaan.</p>
                    <button type="button" id="btnHapusFotoBidang" class="mt-1 hidden text-xs font-semibold text-red-600">Hapus foto</button>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" onclick="tutupModalBidang()"
                        class="rounded-xl border border-slate-300 px-5 py-3
                    text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>

                    <button type="submit" id="btnSimpanBidang"
                        class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold
                    text-white transition hover:bg-primary_hover disabled:opacity-60">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('addon-script')
    <script>
        const bidangBaseUrl = @json(route('kepengurusan.bidang.index', $periode));
        const bidangDataUrl = @json(route('kepengurusan.bidang.getData', $periode));
        
        let bidangPage = 1;
        let bidangTimer = null;

        function escapeBidang(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
        }

        // Sampul bawaan: warna primary dengan lingkaran hiasan dan inisial bidang.
        function sampulBidang(item) {
            if (item.foto) {
                return `<img src="${escapeBidang(item.foto)}" alt="Foto ${escapeBidang(item.nama)}" loading="lazy" class="h-full w-full object-cover">`;
            }

            const inisial = String(item.nama).replace(/^bidang\s+/i, '').trim().split(/\s+/).filter(k => /\w/.test(k)).slice(0, 2).map(k => k[0]).join('').toUpperCase();

            return `
                <div class="relative flex h-full w-full items-center justify-center overflow-hidden bg-primary">
                    <span class="absolute -right-6 -top-8 h-28 w-28 rounded-full bg-white/10"></span>
                    <span class="absolute -bottom-10 left-6 h-24 w-24 rounded-full bg-white/10"></span>
                    <span class="relative text-4xl font-black tracking-wider text-white/90">${escapeBidang(inisial) || '<i class="fas fa-sitemap"></i>'}</span>
                </div>`;
        }

        function urlBidang(id) {
            return `${bidangBaseUrl.replace(/\/$/, '')}/${encodeURIComponent(id)}`;
        }

        function bukaModalBidang() {
            showModal('modalBidang');
        }

        function tutupModalBidang() {
            closeModal('modalBidang');
        }

        let hapusFotoBidang = false;

        function tampilkanFotoBidang(url) {
            $('#bidang_preview').attr('src', url || '').toggleClass('hidden', !url);
            $('#bidang_preview_kosong').toggleClass('hidden', Boolean(url)).toggleClass('flex', !url);
            $('#btnHapusFotoBidang').toggleClass('hidden', !url);
        }

        $('#bidang_foto').on('change', function() {
            const file = this.files[0];
            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
                $(this).val('');
                Swal.fire('Gagal', 'Foto harus berformat JPG, PNG, GIF, atau WEBP dan maksimal 2 MB.', 'error');
                return;
            }

            hapusFotoBidang = false;
            tampilkanFotoBidang(URL.createObjectURL(file));
        });

        $('#btnHapusFotoBidang').on('click', function() {
            $('#bidang_foto').val('');
            hapusFotoBidang = true;
            tampilkanFotoBidang(null);
        });

        function tambahBidang() {
            $('#formBidang')[0].reset();
            hapusFotoBidang = false;
            tampilkanFotoBidang(null);
            $('#bidang_id').val('');
            $('#modalBidangTitle').text('Tambah Bidang');
            bukaModalBidang();
        }

        function editBidang(id) {
            $.get(urlBidang(id)).done(function(item) {
                $('#formBidang')[0].reset();
                $('#bidang_id').val(item.id);
                $('#bidang_nama').val(item.nama);
                $('#bidang_jumlah').val(item.jumlah_anggota);
                hapusFotoBidang = false;
                tampilkanFotoBidang(item.foto);
                $('#modalBidangTitle').text('Edit Bidang');
                bukaModalBidang();
            }).fail(function() {
                Swal.fire('Gagal', 'Bidang tidak ditemukan.', 'error');
            });
        }

        $('#formBidang').on('submit', function(e) {
            e.preventDefault();

            const id = $('#bidang_id').val();
            const btn = $('#btnSimpanBidang');

            const isian = new FormData();
            const foto = $('#bidang_foto')[0].files[0];

            isian.append('_token', '{{ csrf_token() }}');
            isian.append('_method', id ? 'PUT' : 'POST');
            isian.append('nama', $('#bidang_nama').val());
            isian.append('jumlah_anggota', $('#bidang_jumlah').val());
            if (foto) isian.append('foto', foto);
            if (hapusFotoBidang) isian.append('hapus_foto', '1');

            $.ajax({
                url: id ? urlBidang(id) : bidangBaseUrl,
                type: 'POST',
                data: isian,
                processData: false,
                contentType: false,
                beforeSend: () => btn.prop('disabled', true),
                success: function(res) {
                    tutupModalBidang();
                    loadBidang(bidangPage);
                    Swal.fire('Berhasil', res.message, 'success');
                },
                error: function(xhr) {
                    let message = xhr.responseJSON?.message || 'Bidang gagal disimpan.';

                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        message = Object.values(xhr.responseJSON.errors).flat().map(escapeBidang).join('<br>');
                    } else {
                        message = escapeBidang(message);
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

        function loadBidang(page = 1) {
            bidangPage = page;

            $.get(bidangDataUrl, {
                page: page,
                search: $('#searchBidang').val()
            }).done(function(res) {
                const data = res.data || [];

                if (data.length === 0) {
                    $('#gridBidang').html(`
                        <div class="col-span-full py-12 text-center">
                            <p class="text-sm text-slate-500">${$('#searchBidang').val().trim() ? 'Bidang tidak ditemukan.' : 'Belum ada bidang. Klik Tambah Bidang untuk mulai.'}</p>
                        </div>`);
                    $('#paginationBidang').html('');
                    return;
                }


                $('#gridBidang').html(data.map(function(item, i) {
                    const terisi = Number(item.pengurus_count);
                    const kuota = item.jumlah_anggota === null ? null : Number(item.jumlah_anggota);
                    const persen = kuota ? Math.min(100, Math.round(terisi / kuota * 100)) : 0;
                    const nomor = String(Number(res.from || 1) + i).padStart(2, '0');
                    const isi = kuota === null ?
                        `<button onclick="editBidang(${item.id})" class="w-full rounded-xl border border-dashed border-slate-300 py-2 text-xs font-semibold text-slate-500 transition hover:border-primary hover:text-primary">Tentukan jumlah orang</button>` :
                        `<div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Pengurus terisi</span>
                            <span class="font-semibold text-slate-700">${terisi} / ${kuota} orang</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-primary" style="width: ${persen}%"></div></div>`;

                    return `
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="relative h-48 shrink-0 md:h-56">
                            ${sampulBidang(item)}
                            <span class="absolute left-3 top-3 rounded-lg bg-white/90 px-2.5 py-1 text-xs font-bold text-primary shadow-sm">${nomor}</span>
                        </div>
                        <div class="flex flex-1 flex-col p-5 pt-4">
                        <h4 class="break-words font-bold leading-snug text-slate-800">${escapeBidang(item.nama)}</h4>
                        <p class="mt-0.5 text-xs text-slate-500">${Number(item.program_kerjas_count)} program kerja</p>
                        <div class="mt-4 flex-1">${isi}</div>
                        <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                            <button onclick="editBidang(${item.id})" class="inline-flex h-9 flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 transition hover:border-primary hover:text-primary"><i class="fas fa-pen text-xs"></i> Ubah</button>
                            <button onclick="hapusBidang(${item.id})" title="Hapus" class="flex h-9 w-9 items-center justify-center rounded-xl border border-red-100 bg-red-50 text-red-600 transition hover:border-red-200 hover:bg-red-600 hover:text-white"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                        </div>
                    </article>`;
                }).join(''));

                renderPaginationBidang(res);
            }).fail(function() {
                $('#gridBidang').html('<div class="col-span-full py-10 text-center text-sm text-red-600">Gagal memuat data bidang.</div>');
            });
        }

        function renderPaginationBidang(res) {
            if (res.last_page <= 1) {
                $('#paginationBidang').html('');
                return;
            }

            let html = '';
            for (let i = 1; i <= res.last_page; i++) {
                html += `<button onclick="loadBidang(${i})"
                    class="rounded-lg border px-3 py-2 text-sm transition ${i === res.current_page ? 'border-primary bg-primary text-white' : 'hover:bg-slate-50'}">${i}</button>`;
            }
            $('#paginationBidang').html(html);
        }

        function hapusBidang(id) {
            Swal.fire({
                title: 'Hapus Bidang?',
                text: 'Bidang ini akan dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: urlBidang(id),
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(res) {
                        Swal.fire('Berhasil', res.message, 'success');
                        loadBidang(bidangPage);
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Bidang gagal dihapus.', 'error');
                    }
                });
            });
        }

        $('#searchBidang').on('input', function() {
            clearTimeout(bidangTimer);
            bidangTimer = setTimeout(() => loadBidang(1), 400);
        });

        $(document).ready(() => loadBidang());
    </script>
@endpush
