<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pendaftaran', 40)->unique();
            $table->foreignId('siswa_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('paket_belajar_id')->constrained('paket_belajars')->restrictOnDelete();
            $table->foreignId('selected_mentor_id')->nullable()->constrained('mentors')->nullOnDelete();
            $table->string('nama_siswa');
            $table->string('nama_ortu');
            $table->string('no_wa_ortu', 25);
            $table->string('email_ortu');
            $table->string('materi_dipilih');
            $table->text('alamat_siswa')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('estimasi_jarak_km', 6, 2)->default(0.00);
            $table->decimal('biaya_kelas', 12, 2);
            $table->decimal('biaya_transport', 12, 2)->default(0.00);
            $table->decimal('total_tagihan', 12, 2);
            $table->unsignedInteger('sisa_kuota_pertemuan')->default(0);
            $table->string('status', 30)->default('menunggu_bayar');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['siswa_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
