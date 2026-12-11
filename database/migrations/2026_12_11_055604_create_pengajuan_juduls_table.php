<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_juduls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->string('judul');
            $table->text('latar_belakang')->nullable();
            $table->text('rumusan_masalah')->nullable();
            $table->string('bidang_penelitian')->nullable();

            $table->enum('status', [
                'menunggu',
                'diterima',
                'ditolak',
                'revisi'
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_juduls');
    }
};