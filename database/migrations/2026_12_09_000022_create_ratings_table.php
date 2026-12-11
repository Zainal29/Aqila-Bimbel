<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->foreignId('siswa_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('bintang');
            $table->text('ulasan')->nullable();
            $table->timestamps();

            $table->unique(['jadwal_id', 'siswa_user_id']);
            $table->index(['mentor_id', 'bintang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
