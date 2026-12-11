<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalBimbingan extends Model
{
    protected $fillable = [
        'pembimbing_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'kuota',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Pembimbing::class);
    }

    public function bookings(): HasMany
    {
    return $this->hasMany(BookingBimbingan::class);
    }
}
