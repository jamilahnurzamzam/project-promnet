<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_bimbingans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_bimbingan_id')
                ->constrained('jadwal_bimbingans')
                ->cascadeOnDelete();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
                'dibatalkan',
                'selesai'
            ])->default('menunggu');

            $table->text('catatan_mahasiswa')->nullable();
            $table->text('catatan_dosen')->nullable();

            $table->timestamps();

            $table->unique(
                ['jadwal_bimbingan_id', 'mahasiswa_id'],
                'booking_jadwal_mahasiswa_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_bimbingans');
    }
};
