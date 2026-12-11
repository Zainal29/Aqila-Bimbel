<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->cascadeOnDelete();
            $table->foreignId('siswa_user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('porsi_biaya_transport', 12, 2)->default(0.00);
            $table->string('status_peserta', 30)->default('terdaftar');
            $table->timestamps();

            $table->unique(['jadwal_id', 'siswa_user_id']);
            $table->index(['siswa_user_id', 'status_peserta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_siswas');
    }
};
