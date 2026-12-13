<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengurusMutasi extends Model
{
    protected $table = 'pengurus_mutasi';

    protected $fillable = ['periode_id', 'pengurus_id', 'jenis', 'nama', 'nama_pengganti', 'posisi_lama', 'posisi_baru', 'tanggal', 'alasan', 'user_id'];

    protected $casts = ['tanggal' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
