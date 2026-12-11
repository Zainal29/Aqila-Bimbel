<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->json('keahlian_materi');
            $table->json('jenjang_ajar');
            $table->json('mode_layanan');
            $table->string('dokumen_cv_path');
            $table->string('dokumen_ijazah_path');
            $table->string('verification_status', 20)->default('pending');
            $table->unsignedTinyInteger('revision_count')->default(0);
            $table->text('catatan_revisi')->nullable();
            $table->boolean('is_online')->default(false);
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->unsignedInteger('rating_count')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['verification_status', 'is_online']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentors');
    }
};
