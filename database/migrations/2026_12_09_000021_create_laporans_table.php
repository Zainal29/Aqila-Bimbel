<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->cascadeOnDelete();
            $table->foreignId('siswa_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('periode', 50);
            $table->decimal('rata_rata_nilai', 5, 2)->default(0.00);
            $table->unsignedInteger('total_hadir')->default(0);
            $table->text('catatan_akhir')->nullable();
            $table->string('file_pdf_path')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['siswa_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
