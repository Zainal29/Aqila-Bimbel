<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_belajars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->string('metode_belajar', 20);
            $table->string('mode_layanan', 20);
            $table->string('jenjang', 10);
            $table->unsignedInteger('jumlah_pertemuan');
            $table->unsignedInteger('kapasitas_maksimal')->default(1);
            $table->decimal('harga_paket', 12, 2);
            $table->decimal('tarif_transport_per_km', 10, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'jenjang', 'metode_belajar', 'mode_layanan'], 'paket_belajars_filter_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_belajars');
    }
};
