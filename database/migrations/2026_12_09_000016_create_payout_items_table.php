<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->unique()->constrained('jadwals')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->foreignId('payout_mentor_id')->nullable()->constrained('payout_mentors')->nullOnDelete();
            $table->decimal('nominal_honor', 12, 2);
            $table->decimal('nominal_transport', 12, 2)->default(0.00);
            $table->string('escrow_status', 30)->default('pending_settlement');
            $table->dateTime('settle_after')->nullable();
            $table->timestamps();

            $table->index(['escrow_status', 'settle_after']);
            $table->index(['mentor_id', 'escrow_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_items');
    }
};
