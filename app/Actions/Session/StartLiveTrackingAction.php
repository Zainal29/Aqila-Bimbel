<?php

namespace App\Actions\Session;

use App\Enums\ModeLayanan;
use App\Enums\SessionStatus;
use App\Enums\TrackingMilestone;
use App\Models\Jadwal;
use App\Models\TrackingSesi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use RuntimeException;

class StartLiveTrackingAction
{
    public function execute(int $jadwalId, int $mentorId, float $lat, float $lng): Jadwal
    {
        return DB::transaction(function () use ($jadwalId, $mentorId, $lat, $lng): Jadwal {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::lockForUpdate()->findOrFail($jadwalId);

            if ($jadwal->mentor_id !== $mentorId) {
                throw new RuntimeException('Anda tidak memiliki akses ke jadwal ini.');
            }

            if ($jadwal->mode_layanan !== ModeLayanan::HomeVisit) {
                throw new RuntimeException('Live tracking GPS hanya berlaku untuk layanan HomeVisit.');
            }

            $jadwal->update([
                'session_status' => SessionStatus::Berangkat,
            ]);

            TrackingSesi::create([
                'jadwal_id' => $jadwal->id,
                'milestone' => TrackingMilestone::Berangkat,
                'mentor_lat' => $lat,
                'mentor_lng' => $lng,
                'distance_to_target_m' => 0.00,
                'geofence_valid' => false,
                'recorded_at' => now(),
            ]);

            $ttlSeconds = (int) config('bimbel.gps_redis_ttl_minutes', 60) * 60;
            Redis::setex(
                "geo:session:{$jadwal->id}",
                $ttlSeconds,
                json_encode(['lat' => $lat, 'lng' => $lng, 'updated_at' => now()->toIso8601String()], JSON_THROW_ON_ERROR)
            );

            return $jadwal->fresh();
        });
    }
}
