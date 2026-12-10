<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('program_studi_id')
                ->constrained('program_studis')
                ->restrictOnDelete();

            $table->string('nim', 20)->unique();
            $table->year('angkatan');
            $table->string('no_telepon', 20)->nullable();
            $table->enum('status', ['aktif', 'cuti', 'lulus', 'nonaktif'])
                ->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
