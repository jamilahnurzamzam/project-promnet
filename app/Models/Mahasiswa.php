<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_studi_id',
        'nim',
        'angkatan',
        'no_telepon',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function pengajuanJuduls(): HasMany
    {
    return $this->hasMany(PengajuanJudul::class);
    }

    public function pembimbings(): HasMany
    {
    return $this->hasMany(Pembimbing::class);
    }

    public function progresBimbingans(): HasMany
    {
    return $this->hasMany(ProgresBimbingan::class);
    }

    public function bookingBimbingans(): HasMany
    {
    return $this->hasMany(BookingBimbingan::class);
    }
    
    public function catatanBimbingans(): HasMany
    {
    return $this->hasMany(CatatanBimbingan::class);
    }
}
