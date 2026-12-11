<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_sesis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->string('milestone', 30);
            $table->decimal('mentor_lat', 10, 8);
            $table->decimal('mentor_lng', 11, 8);
            $table->decimal('distance_to_target_m', 8, 2)->default(0.00);
            $table->boolean('geofence_valid')->default(false);
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['jadwal_id', 'milestone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_sesis');
    }
};
