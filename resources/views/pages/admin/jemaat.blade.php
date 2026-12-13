@extends('layouts.app')

@section('title', 'Master Jemaat')
@section('page', 'master_jemaat')
@section('page_title', 'Master Jemaat')

@section('content')

    <div class="space-y-5">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Master Jemaat</h2>
                <p class="text-sm text-slate-500">Jemaat di Klasis. Hanya admin yang bisa menambah, mengubah, dan menghapus.</p>
            </div>
            <form id="formJemaatBaru" onsubmit="tambahJemaat(event)" class="flex w-full gap-2 lg:w-[26rem]">
                <input id="jemaatBaruNama" name="nama" required maxlength="255" placeholder="Nama jemaat baru"
                    class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:border-primary focus:ring-primary">
                <button class="shrink-0 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition hover:opacity-90 disabled:opacity-60">
                    <i class="fas fa-plus mr-1"></i>Tambah
                </button>
            </form>
        </div>

        <div id="ringkasJemaat" class="grid grid-cols-3 divide-x divide-slate-100 rounded-2xl border border-slate-200 bg-white shadow-sm"></div>

        <div class="relative sm:w-80">
            <i class="fas fa-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input id="searchJemaat" type="search" placeholder="Cari nama jemaat..."
                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm focus:border-primary focus:ring-primary">
        </div>

        <div id="daftarJemaat" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
            <p class="col-span-full py-12 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat data jemaat...</p>
        </div>
    </div>

@endsection

@push('addon-script')
    <script>
        const jemaatBaseUrl = @json(route('master_jemaat.index'));
        const jemaatDataUrl = @json(route('master_jemaat.getData'));
        const csrfJemaat = '{{ csrf_token() }}';
        let semuaJemaat = [];

        function escapeJemaat(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
        }

        function urlJemaat(id) {
            return `${jemaatBaseUrl.replace(/\/$/, '')}/${encodeURIComponent(id)}`;
        }

        function kartuJemaat(item, totalAnggota) {
            const nama = escapeJemaat(item.nama);
            const dipakai = item.anggota_count + item.users_count;
            const persen = totalAnggota ? Math.round(item.anggota_count / totalAnggota * 100) : 0;
            const inisial = item.nama.replace(/[^\p{L}\s]/gu, '').trim().split(/\s+/).slice(0, 2).map(k => k[0]).join('').toUpperCase();

            return `
            <article class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-primary/40 hover:shadow-md">
                <div data-tampil class="flex flex-1 flex-col">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary text-sm font-bold text-white">${escapeJemaat(inisial)}</span>
                        <div class="flex gap-0.5 transition sm:opacity-0 sm:group-hover:opacity-100">
                            <button type="button" onclick="bukaUbahJemaat(this, true)" title="Ubah nama"
                                class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-primary/10 hover:text-primary"><i class="fas fa-pen text-xs"></i></button>
                            <button type="button" onclick="hapusJemaat(${item.id}, ${dipakai})" title="Hapus"
                                class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                    </div>
                    <h3 class="mt-4 flex-1 break-words text-base font-bold leading-snug text-slate-800">${nama}</h3>
                    <div class="mt-4 flex items-end justify-between gap-3">
                        <div>
                            <p class="text-2xl font-bold leading-none text-slate-800">${item.anggota_count.toLocaleString('id-ID')}</p>
                            <p class="mt-1 text-xs text-slate-500">anggota</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600"><i class="fas fa-user-gear mr-1 text-slate-400"></i>${item.users_count} akun</span>
                    </div>
                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-primary" style="width: ${persen}%"></div></div>
                    <p class="mt-1.5 text-[11px] text-slate-400">${persen}% dari seluruh anggota</p>
                </div>
                <form class="hidden flex-col gap-2" data-ubah onsubmit="ubahJemaat(event, ${item.id})">
                    <label class="text-xs font-semibold text-slate-500">Ubah nama jemaat</label>
                    <input name="nama" value="${nama}" required maxlength="255"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                    <div class="flex gap-2">
                        <button class="flex-1 rounded-xl bg-primary py-2 text-sm font-semibold text-white hover:opacity-90">Simpan</button>
                        <button type="button" onclick="bukaUbahJemaat(this, false)" class="flex-1 rounded-xl border border-slate-200 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</button>
                    </div>
                </form>
            </article>`;
        }

        function tampilJemaat() {
            const kata = $('#searchJemaat').val().trim().toLowerCase();
            const hasil = semuaJemaat.filter(j => j.nama.toLowerCase().includes(kata));
            const jumlah = (kunci) => semuaJemaat.reduce((n, j) => n + j[kunci], 0);
            const totalAnggota = jumlah('anggota_count');

            $('#ringkasJemaat').html([['fa-church', semuaJemaat.length, 'Jemaat'], ['fa-users', totalAnggota, 'Anggota'], ['fa-user-gear', jumlah('users_count'), 'Akun jemaat']]
                .map(([ikon, n, label]) => `
                    <div class="flex items-center gap-3 px-4 py-4 sm:px-6">
                        <span class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary sm:flex"><i class="fas ${ikon}"></i></span>
                        <div><p class="text-xl font-bold leading-none text-slate-800">${n.toLocaleString('id-ID')}</p><p class="mt-1 text-xs text-slate-500">${label}</p></div>
                    </div>`).join(''));

            $('#daftarJemaat').html(hasil.length ?
                hasil.map(j => kartuJemaat(j, totalAnggota)).join('') :
                `<p class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 py-12 text-center text-sm text-slate-400">${kata ? 'Jemaat tidak ditemukan.' : 'Belum ada jemaat. Tambahkan dari form di atas.'}</p>`);
        }

        function loadJemaat() {
            $.get(jemaatDataUrl).done(function(res) {
                semuaJemaat = res;
                tampilJemaat();
            }).fail(function() {
                $('#daftarJemaat').html('<li class="py-10 text-center text-sm text-red-600">Gagal memuat data jemaat.</li>');
            });
        }

        function bukaUbahJemaat(tombol, buka) {
            const baris = $(tombol).closest('.group');
            baris.find('[data-tampil]').toggleClass('hidden', buka);
            baris.find('[data-ubah]').toggleClass('hidden', !buka).toggleClass('flex', buka);
            if (buka) baris.find('[name=nama]').trigger('focus');
        }

        function pesanGagalJemaat(xhr, bawaan) {
            const errors = xhr.responseJSON?.errors;
            Swal.fire('Gagal', errors ? Object.values(errors).flat().join(' ') : (xhr.responseJSON?.message || bawaan), 'error');
        }

        function kirimJemaat(url, method, nama, tombol) {
            tombol.prop('disabled', true);

            return $.ajax({
                url: url,
                type: 'POST',
                data: { _token: csrfJemaat, _method: method, nama: nama }
            }).done(function(res) {
                loadJemaat();
                Swal.fire({ icon: 'success', title: res.message, toast: true, position: 'top-end', timer: 2000, showConfirmButton: false });
            }).fail(xhr => pesanGagalJemaat(xhr, 'Jemaat gagal disimpan.'))
              .always(() => tombol.prop('disabled', false));
        }

        function tambahJemaat(e) {
            e.preventDefault();
            kirimJemaat(jemaatBaseUrl, 'POST', $('#jemaatBaruNama').val(), $(e.target).find('button'))
                .done(() => $('#jemaatBaruNama').val(''));
        }

        function ubahJemaat(e, id) {
            e.preventDefault();
            kirimJemaat(urlJemaat(id), 'PUT', $(e.target).find('[name=nama]').val(), $(e.target).find('button'));
        }

        function hapusJemaat(id, dipakai) {
            if (dipakai) {
                Swal.fire('Tidak bisa dihapus', 'Jemaat ini masih punya anggota atau akun.', 'info');
                return;
            }

            Swal.fire({
                title: 'Hapus Jemaat?',
                text: 'Jemaat ini akan dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: urlJemaat(id),
                    type: 'POST',
                    data: { _token: csrfJemaat, _method: 'DELETE' }
                }).done(function(res) {
                    loadJemaat();
                    Swal.fire('Berhasil', res.message, 'success');
                }).fail(xhr => pesanGagalJemaat(xhr, 'Jemaat gagal dihapus.'));
            });
        }

        $(document).ready(function() {
            loadJemaat();
            $('#searchJemaat').on('input', tampilJemaat);
        });
    </script>
@endpush
