<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 50);
            $table->string('event_id')->unique();
            $table->string('event_type', 100);
            $table->json('payload');
            $table->string('process_status', 30)->default('received');
            $table->timestamp('received_at');
            $table->timestamps();

            $table->index(['provider', 'process_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};
