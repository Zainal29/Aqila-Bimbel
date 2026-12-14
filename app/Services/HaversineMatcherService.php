<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HaversineMatcherService
{
    /**
     * @param  array<int, int>  $excludedMentorIds
     * @return Collection<int, \stdClass>
     */
    public function findNearestMentors(
        string $jenjang,
        string $materi,
        string $modeLayanan,
        ?float $studentLat,
        ?float $studentLng,
        float $tarifTransportPerKm = 2500.0,
        array $excludedMentorIds = []
    ): Collection {
        $query = DB::table('mentors')
            ->join('users', 'users.id', '=', 'mentors.user_id')
            ->join('lokasi_mentors', 'lokasi_mentors.mentor_id', '=', 'mentors.id')
            ->where('users.account_status', 'active')
            ->where('mentors.verification_status', 'active')
            ->where('mentors.is_online', true)
            ->whereJsonContains('mentors.jenjang_ajar', $jenjang)
            ->whereJsonContains('mentors.mode_layanan', $modeLayanan)
            ->select([
                'mentors.id as mentor_id',
                'users.id as user_id',
                'users.name',
                'mentors.keahlian_materi',
                'mentors.jenjang_ajar',
                'mentors.rating_avg',
                'mentors.rating_count',
                'lokasi_mentors.latitude',
                'lokasi_mentors.longitude',
                'lokasi_mentors.radius_km',
            ]);

        if (! empty($excludedMentorIds)) {
            $query->whereNotIn('mentors.id', $excludedMentorIds);
        }

        return $query->get()
            ->filter(function ($mentor) use ($materi) {
                $keahlian = json_decode($mentor->keahlian_materi, true) ?? [];

                return in_array($materi, $keahlian, true);
            })
            ->map(function ($mentor) use ($modeLayanan, $studentLat, $studentLng, $tarifTransportPerKm) {
                if ($modeLayanan === 'Online' || $studentLat === null || $studentLng === null) {
                    $mentor->distance_km = 0.0;
                    $mentor->transport_fee = 0;
                    $mentor->within_radius = true;

                    return $mentor;
                }

                $distanceKm = $this->calculateDistanceKm(
                    (float) $mentor->latitude,
                    (float) $mentor->longitude,
                    $studentLat,
                    $studentLng
                );

                $mentor->distance_km = round($distanceKm, 2);
                $mentor->within_radius = $distanceKm <= (float) $mentor->radius_km;
                $rawTransport = $mentor->distance_km * $tarifTransportPerKm;
                $mentor->transport_fee = (int) (ceil($rawTransport / 500) * 500);

                return $mentor;
            })
            ->filter(fn ($mentor) => $mentor->within_radius)
            ->sortBy([
                ['distance_km', 'asc'],
                ['rating_avg', 'desc'],
            ])
            ->values();
    }

    public function calculateDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }
}
