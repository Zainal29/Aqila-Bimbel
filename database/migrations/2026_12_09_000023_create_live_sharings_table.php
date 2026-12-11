<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_sharings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('jenjang', 10)->nullable();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->string('link_zoom')->nullable();
            $table->unsignedInteger('kuota_maksimal')->default(100);
            $table->string('status', 20)->default('upcoming');
            $table->timestamps();

            $table->index(['status', 'waktu_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_sharings');
    }
};
