<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_mentors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->string('kode_payout', 40)->unique();
            $table->decimal('total_honor', 12, 2);
            $table->decimal('total_transport', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2);
            $table->string('bukti_transfer_path')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['mentor_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_mentors');
    }
};
