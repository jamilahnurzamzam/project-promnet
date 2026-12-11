<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_bimbingans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_bimbingan_id')
                ->nullable()
                ->constrained('booking_bimbingans')
                ->nullOnDelete();

            $table->foreignId('pembimbing_id')
                ->constrained('pembimbings')
                ->restrictOnDelete();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->date('tanggal_bimbingan');

            $table->text('materi_bimbingan');
            $table->text('catatan_dosen')->nullable();

            $table->enum('hasil_bimbingan', [
                'lanjut',
                'revisi',
                'selesai'
            ])->default('lanjut');

            $table->date('tanggal_target_revisi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_bimbingans');
    }
};
