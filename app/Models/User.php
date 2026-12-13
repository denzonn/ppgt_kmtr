<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'foto',
        'password',
        'password_view',
        'role_id',
        'periode_id',
        'jemaat_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'password_view',
        'remember_token',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class);
    }

    public function isAdmin(): bool
    {
        return (bool) $this->role?->is_admin;
    }

    /** $abaikanKunci: anggap langkah awal kepengurusan sudah lengkap (untuk menampilkan menu bergembok). */
    public function bisaMenu(string $menu, bool $abaikanKunci = false): bool
    {
        if (isset(Role::MENU_JEMAAT[$menu]) && ! $this->jemaat_id) {
            return false;
        }

        // Persetujuan artikel hanya untuk pengurus periode yang sedang berjalan.
        if ($menu === 'persetujuan_artikel' && ! $this->isAdmin() && ! $this->periode?->isBerjalan()) {
            return false;
        }

        if ($this->isAdmin()) {
            return true;
        }

        // Pengurus periode selalu punya dashboard: langkah awal atau ringkasan periodenya.
        if ($menu === 'dashboard' && $this->periode_id) {
            return true;
        }

        // Selama bidang, jabatan, dan pengurus belum terisi berurutan, hanya langkah yang sudah dicapai yang terbuka.
        if (! $abaikanKunci && $langkah = $this->langkahAwal()) {
            return in_array($menu, array_slice(self::LANGKAH_AWAL, 0, array_search($langkah, self::LANGKAH_AWAL) + 1), true);
        }

        // Menu layanan mengikuti periode pengurus, jadi tanpa periode tidak bisa dibuka.
        if (in_array($menu, Role::MENU_LAYANAN, true) && ! $this->periode_id) {
            return false;
        }

        return in_array($menu, $this->role?->menus ?? [], true);
    }

    const PESAN_HANYA_LIHAT = 'Data ini hanya bisa dilihat.';

    /** Urutan isian wajib pengurus periode sebelum fitur lain bisa dibuka. */
    const LANGKAH_AWAL = ['bidang', 'jabatan', 'pengurus'];

    /** Langkah awal yang belum diisi periode ini, atau null bila sudah lengkap / tidak berlaku. Disimpan per request karena sidebar memanggilnya berkali-kali. */
    public function langkahAwal(): ?string
    {
        $simpan = request()->attributes;
        $kunci = "langkah_awal.{$this->id}";

        if ($simpan->has($kunci)) {
            return $simpan->get($kunci);
        }

        $langkah = null;

        if (! $this->isAdmin() && $this->periode_id) {
            $model = ['bidang' => Bidang::class, 'jabatan' => Jabatan::class, 'pengurus' => Pengurus::class];

            foreach (self::LANGKAH_AWAL as $menu) {
                // Role yang tidak bisa mengisi langkah ini tidak ikut dikunci.
                if (! in_array($menu, $this->role?->menus ?? [], true)) {
                    break;
                }

                if (! $model[$menu]::where('periode_id', $this->periode_id)->exists()) {
                    $langkah = $menu;
                    break;
                }
            }
        }

        $simpan->set($kunci, $langkah);

        return $langkah;
    }

    /** Menu yang sebenarnya boleh dibuka tetapi masih terkunci menunggu langkah awal. */
    public function menuTerkunci(string $menu): bool
    {
        return $this->langkahAwal() !== null && $this->bisaMenu($menu, true) && ! $this->bisaMenu($menu);
    }

    /** Role kepengurusan (Pengurus Klasis) hanya membaca data anggota; yang mengubah admin dan akun jemaat. */
    public function bolehUbahAnggota(): bool
    {
        return $this->isAdmin() || $this->jemaat_id || ! $this->butuhPeriode();
    }

    /** Absen dan QR Code milik satu periode; admin dan periode yang sudah serah terima hanya melihat. */
    public function bolehKelolaLayanan(): bool
    {
        return ! $this->isAdmin() && $this->periode && ! $this->periode->sudahSerahTerima();
    }

    /** Linktree dipakai bersama semua periode, jadi hanya pengurus periode berjalan yang mengubahnya. */
    public function bolehKelolaLinktree(): bool
    {
        return ! $this->isAdmin() && (bool) $this->periode?->isBerjalan();
    }

    public function butuhPeriode(): bool
    {
        return ! $this->isAdmin() && (bool) $this->role?->butuhPeriode();
    }

    public function homeUrl(): string
    {
        if ($this->isAdmin() || $this->periode_id) {
            return route('dashboard');
        }

        $rute = [
            'dashboard' => 'dashboard',
            'inventaris' => 'inventaris.index',
            'peminjaman' => 'peminjaman-admin',
            'data_anggota' => 'data_anggota.index',
            'generator_qr' => 'generate_qr.index',
            'absen' => 'absen.index',
            'linktree' => 'linktree.index',
            'jemaat_kelompok' => 'jemaat.kelompok.index',
            'jemaat_bidang' => 'jemaat.bidang.index',
            'jemaat_pengurus' => 'jemaat.pengurus.index',
            'artikel' => 'jemaat.artikel.index',
            'jemaat_pemilihan' => 'jemaat.pemilihan.index',
            'persetujuan_artikel' => 'persetujuan_artikel.index',
            'tim_tanggap' => 'tim_tanggap.index',
        ];
        foreach ($rute as $menu => $nama) {
            if ($this->bisaMenu($menu)) {
                return route($nama);
            }
        }

        return route('akses.kosong');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
