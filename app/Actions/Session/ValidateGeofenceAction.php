<?php

namespace App\Actions\Session;

use App\Enums\SessionStatus;
use App\Enums\TrackingMilestone;
use App\Models\Jadwal;
use App\Models\TrackingSesi;
use App\Services\GeoMatchingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use RuntimeException;

class ValidateGeofenceAction
{
    public function __construct(
        private readonly GeoMatchingService $geoMatchingService
    ) {}

    public function execute(int $jadwalId, int $mentorId, float $mentorLat, float $mentorLng): Jadwal
    {
        return DB::transaction(function () use ($jadwalId, $mentorId, $mentorLat, $mentorLng): Jadwal {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::with('siswas.pendaftaran')
                ->lockForUpdate()
                ->findOrFail($jadwalId);

            if ($jadwal->mentor_id !== $mentorId) {
                throw new RuntimeException('Anda tidak memiliki akses ke jadwal ini.');
            }

            $pendaftaran = $jadwal->siswas->first()?->pendaftaran;

            if (! $pendaftaran) {
                throw new RuntimeException('Data lokasi siswa tidak ditemukan.');
            }

            $distanceMeters = $this->geoMatchingService->calculateDistanceMeters(
                lat1: $mentorLat,
                lng1: $mentorLng,
                lat2: (float) $pendaftaran->latitude,
                lng2: (float) $pendaftaran->longitude
            );

            $maxRadiusMeters = (float) config('bimbel.geofence_radius_meters', 200);

            if ($distanceMeters > $maxRadiusMeters) {
                throw new RuntimeException(
                    sprintf('Jarak Anda (%.0f m) masih di luar radius geofence %d meter dari lokasi siswa.', $distanceMeters, (int) $maxRadiusMeters)
                );
            }

            $jadwal->update([
                'session_status' => SessionStatus::Tiba,
            ]);

            TrackingSesi::create([
                'jadwal_id' => $jadwal->id,
                'milestone' => TrackingMilestone::Tiba,
                'mentor_lat' => $mentorLat,
                'mentor_lng' => $mentorLng,
                'distance_to_target_m' => round($distanceMeters, 2),
                'geofence_valid' => true,
                'recorded_at' => now(),
            ]);

            // Hapus koordinat ephemeral dari Redis segera setelah tiba
            Redis::del("geo:session:{$jadwal->id}");

            return $jadwal->fresh();
        });
    }
}
