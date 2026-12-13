<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    /** Jabatan cukup nama (Ketua, Sekretaris, ...); bidangnya ditentukan per pengurus. */
    protected $fillable = ['periode_id', 'nama'];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function pengurus()
    {
        return $this->hasMany(Pengurus::class);
    }
}
