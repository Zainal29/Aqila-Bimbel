<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_sharing_pesertas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('live_sharing_id')->constrained('live_sharings')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_peserta');
            $table->string('email');
            $table->string('no_wa', 25)->nullable();
            $table->timestamp('registered_at');
            $table->timestamps();

            $table->unique(['live_sharing_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_sharing_pesertas');
    }
};
