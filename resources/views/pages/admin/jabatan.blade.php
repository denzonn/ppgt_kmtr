@extends('layouts.app')

@section('title', 'Daftar Jabatan')
@section('page', 'jabatan')
@section('page_title', 'Daftar Jabatan')

@section('content')

    <div class="space-y-5">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <i class="fas fa-award text-lg"></i>
                </span>
                <div>
                    <h2 class="text-xl font-bold text-slate-800">Daftar Jabatan</h2>
                    <p class="text-sm text-slate-500">Periode {{ $periode->nama }}. Dipilih saat menempatkan pengurus ke dalam bidang.</p>
                </div>
            </div>
            <div id="ringkasJabatan" class="flex flex-wrap gap-2 text-xs font-semibold"></div>
        </div>

        <div id="daftarJabatan" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="col-span-full py-12 text-center text-sm text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i>Memuat data jabatan...</div>
        </div>
    </div>

@endsection

@push('addon-script')
    <script>
        const jabatanBaseUrl = @json(route('kepengurusan.jabatan.index', $periode));
        const jabatanDataUrl = @json(route('kepengurusan.jabatan.getData', $periode));
        const csrfJabatan = '{{ csrf_token() }}';

        function escapeJabatan(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
        }

        function urlJabatan(id) {
            return `${jabatanBaseUrl.replace(/\/$/, '')}/${encodeURIComponent(id)}`;
        }

        function pesanGagalJabatan(xhr, bawaan) {
            const errors = xhr.responseJSON?.errors;
            Swal.fire('Gagal', errors ? Object.values(errors).flat().join(' ') : (xhr.responseJSON?.message || bawaan), 'error');
        }

        function kartuJabatan(item) {
            const orang = item.pengurus.length;
            const nama = escapeJabatan(item.nama);

            return `
            <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl ${orang ? 'bg-primary text-white' : 'bg-slate-100 text-slate-400'}">
                        <i class="fas fa-award"></i>
                    </span>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold ${orang ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-500'}">
                        ${orang ? orang + ' orang' : 'Kosong'}
                    </span>
                </div>

                <h4 class="mt-4 break-words text-lg font-bold text-slate-800">${nama}</h4>
                <div class="mt-2 flex flex-1 flex-wrap content-start gap-1.5">
                    ${orang ?
                        item.pengurus.map(n => `<span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600">${escapeJabatan(n)}</span>`).join('') :
                        '<p class="text-sm text-slate-500">Belum ada pengurus di jabatan ini.</p>'}
                </div>

                <details class="group mt-4 border-t border-slate-100 pt-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-slate-600 hover:text-primary">
                        <span><i class="fas fa-pen mr-1.5 text-xs"></i>Ubah / hapus</span>
                        <i class="fas fa-chevron-down text-xs transition group-open:rotate-180"></i>
                    </summary>
                    <form class="mt-3 flex gap-2" onsubmit="ubahJabatan(event, ${item.id})">
                        <input name="nama" value="${nama}" required maxlength="255" aria-label="Nama jabatan"
                            class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
                        <button class="rounded-xl bg-primary px-3 text-sm font-semibold text-white transition hover:opacity-90">Simpan</button>
                        <button type="button" onclick="hapusJabatan(${item.id}, ${orang})" title="Hapus"
                            class="flex w-10 items-center justify-center rounded-xl border border-red-100 bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </form>
                </details>
            </article>`;
        }

        const kartuBaru = `
            <form id="formJabatanBaru" onsubmit="tambahJabatan(event)"
                class="flex flex-col rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-5">
                <p class="font-bold text-slate-800"><i class="fas fa-circle-plus mr-1.5 text-primary"></i>Jabatan baru</p>
                <p class="mt-1 text-xs text-slate-500">Contoh: Ketua Bidang, Anggota Bidang, Koordinator.</p>
                <input id="jabatanBaruNama" name="nama" required maxlength="255" placeholder="Nama jabatan"
                    class="mt-4 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:border-primary focus:ring-primary">
                <button class="mt-3 rounded-xl bg-primary py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:opacity-60">Tambah</button>
            </form>`;

        function loadJabatan() {
            $.get(jabatanDataUrl).done(function(res) {
                const kosong = res.total - res.terisi;

                $('#ringkasJabatan').html(`
                    <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-slate-600">${res.total} jabatan</span>
                    <span class="rounded-full bg-primary/10 px-3 py-1.5 text-primary">${res.terisi} terisi</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-500">${kosong} kosong</span>`);

                $('#daftarJabatan').html(res.data.map(kartuJabatan).join('') + kartuBaru);
            }).fail(function() {
                $('#daftarJabatan').html('<div class="col-span-full py-10 text-center text-sm text-red-600">Gagal memuat data jabatan.</div>');
            });
        }

        function kirimJabatan(url, method, nama, tombol) {
            tombol.prop('disabled', true);

            return $.ajax({
                url: url,
                type: 'POST',
                data: { _token: csrfJabatan, _method: method, nama: nama }
            }).done(function(res) {
                loadJabatan();
                Swal.fire({ icon: 'success', title: res.message, toast: true, position: 'top-end', timer: 2000, showConfirmButton: false });
            }).fail(xhr => pesanGagalJabatan(xhr, 'Jabatan gagal disimpan.'))
              .always(() => tombol.prop('disabled', false));
        }

        function tambahJabatan(e) {
            e.preventDefault();
            kirimJabatan(jabatanBaseUrl, 'POST', $('#jabatanBaruNama').val(), $(e.target).find('button'));
        }

        function ubahJabatan(e, id) {
            e.preventDefault();
            kirimJabatan(urlJabatan(id), 'PUT', $(e.target).find('[name=nama]').val(), $(e.target).find('button'));
        }

        function hapusJabatan(id, orang) {
            if (orang) {
                Swal.fire('Tidak bisa dihapus', 'Jabatan ini masih dipakai pengurus. Pindahkan pengurusnya dulu.', 'info');
                return;
            }

            Swal.fire({
                title: 'Hapus Jabatan?',
                text: 'Jabatan ini akan dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: urlJabatan(id),
                    type: 'POST',
                    data: { _token: csrfJabatan, _method: 'DELETE' }
                }).done(function(res) {
                    loadJabatan();
                    Swal.fire('Berhasil', res.message, 'success');
                }).fail(xhr => pesanGagalJabatan(xhr, 'Jabatan gagal dihapus.'));
            });
        }

        $(document).ready(loadJabatan);
    </script>
@endpush
