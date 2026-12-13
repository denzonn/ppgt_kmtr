<?php

namespace App\Support;

use App\Models\Periode;
use App\Models\User;
use App\Notifications\Pemberitahuan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

/**
 * Pengiriman notifikasi dan penentuan penerimanya. Pelaku aksi tidak ikut menerima notifikasinya sendiri.
 */
class Notifikasi
{
    public static function kirim(iterable $penerima, string $judul, string $pesan, ?string $url = null, string $ikon = 'fa-bell'): void
    {
        $penerima = collect($penerima)->reject(fn (User $u) => $u->id === auth()->id())->unique('id');

        if ($penerima->isNotEmpty()) {
            Notification::send($penerima, new Pemberitahuan($judul, $pesan, $url, $ikon));
        }
    }

    public static function admin(): Collection
    {
        return User::whereHas('role', fn ($q) => $q->where('is_admin', true))->get();
    }

    /** Akun pengurus suatu periode yang bisa membuka menu tertentu dan masih boleh mengubah data. */
    public static function pengurusPeriode(?Periode $periode, string $menu): Collection
    {
        if (! $periode) {
            return collect();
        }

        return User::with('role')->where('periode_id', $periode->id)->get()
            ->filter(fn (User $u) => ! $u->isAdmin() && $u->bisaMenu($menu, abaikanKunci: true) && $u->bolehKelolaLayanan())
            ->values();
    }

    /** Akun yang bisa menyetujui artikel: admin dan pengurus periode berjalan dengan menu persetujuan artikel. */
    public static function pemeriksaArtikel(): Collection
    {
        return User::with(['role', 'periode'])->get()->filter(fn (User $u) => $u->bisaMenu('persetujuan_artikel', abaikanKunci: true))->values();
    }

    /** Akun pengurus jemaat yang bisa membuka menu tertentu. */
    public static function akunJemaat(int $jemaatId, string $menu): Collection
    {
        return User::with('role')->where('jemaat_id', $jemaatId)->get()->filter(fn (User $u) => $u->bisaMenu($menu, abaikanKunci: true))->values();
    }
}
