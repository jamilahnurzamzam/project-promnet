<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanBimbingan extends Model
{
    protected $fillable = [
        'booking_bimbingan_id',
        'pembimbing_id',
        'mahasiswa_id',
        'tanggal_bimbingan',
        'materi_bimbingan',
        'catatan_dosen',
        'hasil_bimbingan',
        'tanggal_target_revisi',
    ];

    protected $casts = [
        'tanggal_bimbingan' => 'date',
        'tanggal_target_revisi' => 'date',
    ];

    public function bookingBimbingan(): BelongsTo
    {
        return $this->belongsTo(BookingBimbingan::class);
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Pembimbing::class);
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
