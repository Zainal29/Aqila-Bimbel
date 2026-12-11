<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->nullable()->constrained('mentors')->nullOnDelete();
            $table->string('materi');
            $table->string('metode_belajar', 20);
            $table->string('mode_layanan', 20);
            $table->unsignedInteger('kuota_maksimal')->default(1);
            $table->unsignedInteger('kuota_terisi')->default(0);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->string('link_zoom')->nullable();
            $table->json('rejected_mentor_ids')->nullable();
            $table->string('dispatch_status', 30)->default('menunggu_mentor');
            $table->string('session_status', 30)->default('scheduled');
            $table->dateTime('sla_expired_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->dateTime('dispute_deadline')->nullable();
            $table->timestamps();

            $table->index(['dispatch_status', 'sla_expired_at']);
            $table->index(['session_status', 'dispute_deadline']);
            $table->index(['mentor_id', 'waktu_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
