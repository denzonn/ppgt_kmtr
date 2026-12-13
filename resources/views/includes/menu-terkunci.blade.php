{{-- Menu yang belum bisa dibuka karena langkah awal kepengurusan belum lengkap. --}}
<button type="button" data-menu-terkunci aria-disabled="true"
    title="Isi Bidang, Jabatan, dan Pengurus terlebih dahulu"
    class="flex w-full cursor-not-allowed items-center gap-3 rounded-xl text-left text-slate-400 opacity-60 transition hover:bg-slate-50
    {{ $kecil ? 'px-4 py-2.5 text-sm' : 'px-4 py-3 text-sm md:text-base' }}">
    <i class="fa-solid {{ $menu['ikon'] }} w-5 text-center"></i>
    <span class="flex-1 font-medium">{{ $menu['label'] }}</span>
    <i class="fa-solid fa-lock text-xs"></i>
</button>

@once
    @push('addon-script')
        <script>
            $(document).on('click', '[data-menu-terkunci]', function() {
                Swal.fire({
                    icon: 'info',
                    title: 'Lengkapi data kepengurusan dulu',
                    html: @json('Menu ini terbuka setelah <b>Bidang</b>, <b>Jabatan</b>, dan <b>Pengurus</b> diisi berurutan.<br>Sekarang isi <b>' . \App\Models\Role::MENU_KEPENGURUSAN[auth()->user()->langkahAwal()] . '</b>.'),
                    confirmButtonText: @json('Isi ' . \App\Models\Role::MENU_KEPENGURUSAN[auth()->user()->langkahAwal()]),
                    showCancelButton: true,
                    cancelButtonText: 'Nanti',
                }).then(r => {
                    if (r.isConfirmed) window.location = @json(route('kepengurusan.' . auth()->user()->langkahAwal() . '.index', auth()->user()->periode_id));
                });
            });
        </script>
    @endpush
@endonce
