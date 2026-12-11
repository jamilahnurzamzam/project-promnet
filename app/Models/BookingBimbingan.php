<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingBimbingan extends Model
{
    protected $fillable = [
        'jadwal_bimbingan_id',
        'mahasiswa_id',
        'status',
        'catatan_mahasiswa',
        'catatan_dosen',
    ];

    public function jadwalBimbingan(): BelongsTo
    {
        return $this->belongsTo(JadwalBimbingan::class);
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
