<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanJudul extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'judul',
        'latar_belakang',
        'rumusan_masalah',
        'bidang_penelitian',
        'status',
        'catatan_admin',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
