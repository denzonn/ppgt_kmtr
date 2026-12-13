<?php

namespace App\Models;

/** Untuk data layanan yang dimiliki satu periode kepengurusan (absen, QR Code). */
trait MilikPeriode
{
    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    /** Admin melihat semua periode dan bisa menyaringnya, pengurus hanya periodenya sendiri. */
    public function scopeTerlihatOleh($query, User $user, $periodeId = null)
    {
        return $user->isAdmin()
            ? $query->when($periodeId, fn ($q) => $q->where('periode_id', $periodeId))
            : $query->where('periode_id', $user->periode_id ?? 0);
    }

    /** Data periode lain dianggap tidak ada; data yang hanya boleh dilihat ditolak saat diubah. */
    public function pastikanBoleh(User $user, bool $ubah = false): void
    {
        abort_unless($user->isAdmin() || ($user->periode_id && (int) $this->periode_id === (int) $user->periode_id), 404);
        abort_if($ubah && ! $user->bolehKelolaLayanan(), 403, User::PESAN_HANYA_LIHAT);
    }
}
