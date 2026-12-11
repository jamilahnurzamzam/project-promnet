<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembimbings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->foreignId('dosen_id')
                ->constrained('dosens')
                ->restrictOnDelete();

            $table->foreignId('pengajuan_judul_id')
                ->nullable()
                ->constrained('pengajuan_juduls')
                ->nullOnDelete();

            $table->enum('jenis_pembimbing', [
                'pembimbing_1',
                'pembimbing_2'
            ]);

            $table->date('tanggal_penugasan');
            $table->string('nomor_sk')->nullable();

            $table->enum('status', [
                'aktif',
                'selesai',
                'dibatalkan'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembimbings');
    }
};
