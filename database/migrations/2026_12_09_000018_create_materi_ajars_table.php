<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_ajars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->foreignId('paket_belajar_id')->nullable()->constrained('paket_belajars')->nullOnDelete();
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwals')->nullOnDelete();
            $table->string('judul');
            $table->string('jenjang', 10);
            $table->string('mapel', 100);
            $table->string('file_path');
            $table->string('visibility', 20)->default('session_only');
            $table->timestamps();

            $table->index(['visibility', 'jenjang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_ajars');
    }
};
