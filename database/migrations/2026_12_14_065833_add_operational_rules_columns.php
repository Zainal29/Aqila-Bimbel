<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftarans', 'expired_at')) {
                $table->date('expired_at')->nullable()->after('sisa_kuota_pertemuan');
            }
        });

        Schema::table('mentors', function (Blueprint $table) {
            if (! Schema::hasColumn('mentors', 'priority_score')) {
                $table->unsignedSmallInteger('priority_score')->default(100)->after('rating_count');
            }
        });

        Schema::table('tracking_sesis', function (Blueprint $table) {
            if (! Schema::hasColumn('tracking_sesis', 'fallback_photo_path')) {
                $table->string('fallback_photo_path')->nullable()->after('geofence_valid');
            }
            if (! Schema::hasColumn('tracking_sesis', 'is_flagged')) {
                $table->boolean('is_flagged')->default(false)->after('fallback_photo_path');
            }
        });

        Schema::table('reschedule_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('reschedule_logs', 'request_type')) {
                $table->string('request_type', 30)->default('reschedule')->after('jadwal_id');
                // reschedule, weather_online, cancel_emergency
            }
        });
    }

    public function down(): void
    {
        Schema::table('reschedule_logs', function (Blueprint $table) {
            if (Schema::hasColumn('reschedule_logs', 'request_type')) {
                $table->dropColumn('request_type');
            }
        });
        Schema::table('tracking_sesis', function (Blueprint $table) {
            $cols = array_filter(['fallback_photo_path', 'is_flagged'], fn ($c) => Schema::hasColumn('tracking_sesis', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
        Schema::table('mentors', function (Blueprint $table) {
            if (Schema::hasColumn('mentors', 'priority_score')) {
                $table->dropColumn('priority_score');
            }
        });
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (Schema::hasColumn('pendaftarans', 'expired_at')) {
                $table->dropColumn('expired_at');
            }
        });
    }
};
