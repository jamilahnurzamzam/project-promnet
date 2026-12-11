<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembimbing extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'pengajuan_judul_id',
        'jenis_pembimbing',
        'tanggal_penugasan',
        'nomor_sk',
        'status',
    ];

    protected $casts = [
        'tanggal_penugasan' => 'date',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    public function pengajuanJudul(): BelongsTo
    {
        return $this->belongsTo(PengajuanJudul::class);
    }

    public function jadwalBimbingans(): HasMany
    {
    return $this->hasMany(JadwalBimbingan::class);
    }

    public function catatanBimbingans(): HasMany
    {
    return $this->hasMany(CatatanBimbingan::class);
    }
}
