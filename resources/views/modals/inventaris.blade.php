<div id="modalInventaris"
    class="modal-overlay fixed inset-0 z-[1000] hidden overflow-y-auto bg-slate-950/50 p-4 opacity-0 transition-opacity duration-300">

    <div
        class="modal-content mx-auto my-6 w-full max-w-3xl scale-95 -translate-y-6 rounded-2xl bg-white shadow-2xl transition-all duration-300">

        <form id="formInventaris">
            @csrf

            <input type="hidden" name="_method" id="methodInventaris" value="POST">

            {{-- Header --}}
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="fas fa-box text-lg"></i>
                    </div>
                    <div>
                        <h2 id="modalTitle" class="text-lg font-bold text-slate-800">Tambah Inventaris</h2>
                        <p class="mt-0.5 text-sm text-slate-500">
                            Lengkapi informasi inventaris di bawah ini.
                        </p>
                    </div>
                </div>

                <button type="button" onclick="closeModal('modalInventaris')"
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="space-y-6 p-6">

                {{-- Informasi barang: foto di kiri, isian di kanan --}}
                <div class="grid gap-5 md:grid-cols-[10rem_1fr]">
                    <div>
                        <p class="mb-1.5 text-sm font-semibold text-slate-700">Foto <span class="text-red-500">*</span></p>
                        <label for="foto"
                            class="group relative flex aspect-square w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 transition hover:border-primary hover:bg-primary/5 sm:w-40">
                            <img id="previewFoto" src="{{ asset('images/no-image.svg') }}" alt="Preview foto inventaris"
                                class="hidden h-full w-full object-cover">
                            <div id="placeholderFoto" class="px-3 text-center">
                                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-white text-slate-400 shadow-sm transition group-hover:text-primary">
                                    <i class="fa-solid fa-camera text-lg"></i>
                                </span>
                                <p class="mt-2 text-xs text-slate-500">Klik untuk memilih foto</p>
                            </div>
                        </label>
                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/jpg,image/gif" capture="environment" class="hidden">
                        <p class="mt-1.5 text-[11px] text-slate-400">JPG, PNG, GIF. Maks. 2 MB.</p>
                    </div>

                    <div class="grid content-start gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="jenis" class="mb-1.5 block text-sm font-semibold text-slate-700">Jenis <span class="text-red-500">*</span></label>
                            <select id="jenis" name="jenis" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10">
                                <option value="">Pilih jenis inventaris</option>
                                <option value="PAK">PAK - Perlengkapan Administrasi Kesekretariatan</option>
                                <option value="PDP">PDP - Perlengkapan Dapur Perkakas</option>
                                <option value="PPL">PPL - Perlengkapan Penunjang Lainnya</option>
                            </select>
                            <p class="mt-1.5 text-[11px] text-slate-400">Kode inventaris dibuat otomatis dari jenis.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="nama" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama <span class="text-red-500">*</span></label>
                            <input type="text" id="nama" name="nama" required maxlength="255" placeholder="Contoh: Kain Serbet"
                                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10">
                        </div>

                        <div>
                            <label for="harga" class="mb-1.5 block text-sm font-semibold text-slate-700">Harga <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-400">Rp</span>
                                <input type="text" id="harga" name="harga" required inputmode="numeric" autocomplete="off" placeholder="50.000"
                                    class="w-full rounded-xl border border-slate-200 py-2.5 pl-11 pr-4 text-sm outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10">
                            </div>
                        </div>

                        <div>
                            <label for="tanggal_perolehan" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Perolehan <span class="text-red-500">*</span></label>
                            <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10">
                        </div>
                    </div>
                </div>

                {{-- Jumlah dan kondisi, bentuknya sama dengan isian di atas --}}
                <div class="border-t border-slate-100 pt-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="jumlahTotal" class="mb-1.5 block text-sm font-semibold text-slate-700">Jumlah Total <span class="text-red-500">*</span></label>
                            <input type="number" id="jumlahTotal" placeholder="Contoh: 10" min="1" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10">
                        </div>
                        <div>
                            <label for="kondisiBaik" class="mb-1.5 block text-sm font-semibold text-slate-700">Baik <span class="font-normal text-slate-400">(otomatis)</span></label>
                            <input type="number" id="kondisiBaik" name="kondisi[Baik]" readonly tabindex="-1" placeholder="0"
                                class="w-full cursor-default rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 outline-none">
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        @foreach ([['kondisiKurangBaik', 'Kurang Baik'], ['kondisiRusak', 'Rusak'], ['kondisiHilang', 'Hilang']] as [$idKondisi, $labelKondisi])
                            <div data-baris>
                                <label for="{{ $idKondisi }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $labelKondisi }}</label>
                                <div class="flex items-center rounded-xl border border-slate-200">
                                    <button type="button" data-langkah="-1" data-target="#{{ $idKondisi }}" aria-label="Kurangi {{ $labelKondisi }}"
                                        class="flex h-10 w-11 shrink-0 items-center justify-center rounded-l-xl text-slate-500 transition hover:bg-slate-100 hover:text-primary disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent">
                                        <i class="fas fa-minus text-xs"></i>
                                    </button>
                                    <input type="number" id="{{ $idKondisi }}" name="kondisi[{{ $labelKondisi }}]" value="0" min="0" readonly tabindex="-1"
                                        class="min-w-0 flex-1 border-0 bg-transparent p-0 text-center text-sm font-semibold text-slate-800 [appearance:textfield] focus:ring-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                    <button type="button" data-langkah="1" data-target="#{{ $idKondisi }}" aria-label="Tambah {{ $labelKondisi }}"
                                        class="flex h-10 w-11 shrink-0 items-center justify-center rounded-r-xl text-slate-500 transition hover:bg-slate-100 hover:text-primary disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>
                                <p data-kunci class="mt-1.5 hidden text-[11px] text-slate-500"></p>
                            </div>
                        @endforeach
                    </div>

                    <p id="pesanKondisi" class="mt-2 hidden text-xs font-semibold text-red-600"><i class="fas fa-triangle-exclamation mr-1"></i>Kurang baik, rusak, dan hilang melebihi jumlah total.</p>
                    <p class="mt-2 text-[11px] text-slate-400">Semua dihitung baik dulu. Kurang baik, rusak, dan hilang diatur dengan tombol − / +, jumlah baik menyesuaikan.</p>
                </div>

                {{-- Keterangan masuk ke riwayat barang --}}
                <div>
                    <label for="keterangan" class="mb-1.5 block text-sm font-semibold text-slate-700">
                        Keterangan <span id="tandaKeterangan" class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <input type="text" id="keterangan" name="keterangan" maxlength="255" placeholder="Contoh: 2 kursi patah waktu retreat"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10">
                    <p class="mt-1.5 text-[11px] text-slate-400">Wajib kalau ada yang kurang baik, rusak, atau hilang. Tampil di daftar barang.</p>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-white px-6 py-4">

                <button type="button" onclick="closeModal('modalInventaris')"
                    class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit" id="btnSimpanInventaris"
                    class="inline-flex items-center rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60">
                    <i class="fas fa-floppy-disk mr-2"></i>
                    Simpan
                </button>

            </div>
        </form>
    </div>
</div>
