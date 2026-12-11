<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('siswa')->after('password')->index();
            $table->string('no_wa', 25)->nullable()->after('role');
            $table->string('account_status', 20)->default('active')->after('no_wa')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['account_status']);
            $table->dropColumn(['role', 'no_wa', 'account_status']);
        });
    }
};
