<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    use MilikPeriode;

    protected $table = 'absen';

    protected $fillable = ['nama', 'token', 'jabatan', 'periode_id'];

    protected $casts = ['jabatan' => 'array'];

    public function peserta()
    {
        return $this->hasMany(AbsenPeserta::class);
    }
}
