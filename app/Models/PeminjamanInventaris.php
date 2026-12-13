<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanInventaris extends Model
{
    use MilikPeriode;

    protected $table = 'peminjaman_inventaris';

    /** Status yang masih menahan stok barang. */
    const STATUS_MEMAKAI_STOK = ['menunggu', 'dipinjam'];

    protected $fillable = [
        'foto_pengambilan',
        'nama_peminjam',
        'asal_peminjam',
        'foto_pengembalian',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'status',
        'alasan_tolak',
        'divalidasi_oleh',
        'divalidasi_pada',
        'periode_id',
    ];

    protected $casts = [
        'tanggal_peminjaman'   => 'datetime',
        'tanggal_pengembalian' => 'datetime',
        'divalidasi_pada'      => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(PeminjamanDetail::class, 'id_peminjaman');
    }

    public function getTotalBarangAttribute()
    {
        return $this->details->sum('jumlah');
    }
}
