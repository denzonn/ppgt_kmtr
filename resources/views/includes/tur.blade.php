{{--
    Coachmark tur halaman, dipasang sekali di layouts.app. Langkah per halaman ada di config/tur.php.
    Tampil otomatis di kunjungan pertama, setelah itu lewat tombol Panduan di kanan bawah. Langkah yang elemennya tidak terlihat dilewati.
    Gaya ditulis inline supaya tidak bergantung pada build CSS.
--}}
<button type="button" id="tombolPanduan" onclick="TurHalaman.mulai()" aria-label="Buka panduan halaman ini"
    style="position:fixed;right:20px;bottom:20px;z-index:900;display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:9999px;background:#1E3A8A;color:#fff;font-size:14px;font-weight:600;box-shadow:0 10px 25px rgba(30,58,138,.35)">
    <i class="fas fa-circle-question"></i>
    Panduan
</button>

@push('addon-script')
    <script>
        window.TurHalaman = (function() {
            const kunci = 'tur:' + @json($kunci);
            const semuaLangkah = @json($langkah);
            const warna = '#1E3A8A'; // primary di tailwind.config.js
            let langkah = [], indeks = 0, sorot = null, kotak = null;

            function terlihat(el) {
                if (!el || el.offsetParent === null) return false;
                const r = el.getBoundingClientRect();
                return r.width > 0 && r.right > 0 && r.left < document.documentElement.clientWidth;
            }

            function buat() {
                // Bayangan besar di sekeliling sorotan menggelapkan bagian lain halaman.
                sorot = document.createElement('div');
                sorot.style.cssText = 'position:absolute;z-index:1100;border-radius:14px;box-shadow:0 0 0 4px #fff,0 0 0 9999px rgba(15,23,42,.55);transition:all .25s;pointer-events:none';

                kotak = document.createElement('div');
                kotak.setAttribute('role', 'dialog');
                kotak.setAttribute('aria-live', 'polite');
                kotak.style.cssText = 'position:absolute;z-index:1101;width:320px;max-width:calc(100vw - 24px);background:#fff;border-radius:16px;padding:18px;box-shadow:0 20px 40px rgba(15,23,42,.25);font-size:14px;color:#334155;transition:top .25s,left .25s';
                kotak.innerHTML = `
                    <h3 data-judul style="font-weight:700;font-size:16px;color:#1e293b;margin:0 0 6px"></h3>
                    <p data-isi style="line-height:1.55;margin:0"></p>
                    <p data-langkah style="text-align:right;font-size:11px;color:#94a3b8;margin:10px 0 14px"></p>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                        <button type="button" data-lewati style="font-weight:600;color:#64748b;padding:8px 4px">Lewati tur</button>
                        <div style="display:flex;gap:8px">
                            <button type="button" data-kembali style="font-weight:600;color:#475569;border:1px solid #cbd5e1;border-radius:10px;padding:8px 14px">Kembali</button>
                            <button type="button" data-lanjut style="font-weight:600;color:#fff;background:${warna};border-radius:10px;padding:8px 16px">Lanjut</button>
                        </div>
                    </div>`;
                kotak.querySelector('[data-lewati]').onclick = selesai;
                kotak.querySelector('[data-kembali]').onclick = () => tampil(indeks - 1);
                kotak.querySelector('[data-lanjut]').onclick = () => indeks < langkah.length - 1 ? tampil(indeks + 1) : selesai();
                document.body.append(sorot, kotak);
                document.addEventListener('keydown', tombol);
                window.addEventListener('resize', posisikan);
            }

            function tombol(e) {
                if (e.key === 'Escape') selesai();
            }

            function posisikan() {
                const el = document.querySelector(langkah[indeks][0]);
                if (!el) return;

                const r = el.getBoundingClientRect(), sx = window.scrollX, sy = window.scrollY, jarak = 8;
                Object.assign(sorot.style, {
                    top: r.top + sy - jarak + 'px', left: r.left + sx - jarak + 'px',
                    width: r.width + jarak * 2 + 'px', height: r.height + jarak * 2 + 'px'
                });

                // Kotak diletakkan di bawah target; kalau tidak muat, di atasnya.
                const lebar = kotak.offsetWidth, tinggi = kotak.offsetHeight;
                const bawah = r.bottom + jarak + 12 + tinggi <= window.innerHeight || r.top < tinggi + 24;
                const top = bawah ? r.bottom + sy + jarak + 12 : r.top + sy - jarak - 12 - tinggi;
                const left = Math.min(Math.max(12, r.left + sx + r.width / 2 - lebar / 2), sx + document.documentElement.clientWidth - lebar - 12);
                Object.assign(kotak.style, { top: top + 'px', left: left + 'px' });
            }

            function tampil(i) {
                indeks = i;
                const [selector, judul, isi] = langkah[i];
                kotak.querySelector('[data-judul]').textContent = judul;
                kotak.querySelector('[data-isi]').textContent = isi;
                kotak.querySelector('[data-langkah]').textContent = `Langkah ${i + 1} dari ${langkah.length}`;
                kotak.querySelector('[data-kembali]').style.display = i === 0 ? 'none' : '';
                kotak.querySelector('[data-lanjut]').textContent = i === langkah.length - 1 ? 'Selesai' : 'Lanjut';

                document.querySelector(selector).scrollIntoView({ block: 'center', behavior: 'smooth' });
                setTimeout(posisikan, 300);
                posisikan();
                kotak.querySelector('[data-lanjut]').focus({ preventScroll: true });
            }

            function selesai() {
                localStorage.setItem(kunci, '1');
                sorot?.remove();
                kotak?.remove();
                sorot = kotak = null;
                document.removeEventListener('keydown', tombol);
                window.removeEventListener('resize', posisikan);
            }

            function mulai() {
                if (kotak) return;
                langkah = semuaLangkah.filter(([selector]) => terlihat(document.querySelector(selector)));
                if (!langkah.length) return;
                buat();
                tampil(0);
            }

            // Tunggu isi halaman yang dimuat lewat AJAX sebelum tur pertama.
            if (!localStorage.getItem(kunci)) window.addEventListener('load', () => setTimeout(mulai, 600));

            return { mulai };
        })();
    </script>
@endpush
