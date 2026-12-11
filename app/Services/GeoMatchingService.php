<?php

namespace App\Services;

use App\Enums\ModeLayanan;
use App\Enums\VerificationStatus;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class GeoMatchingService
{
    private const EARTH_RADIUS_KM = 6371.0;

    /**
     * Calculate Haversine distance in kilometers between two coordinates.
     */
    public function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLng / 2) ** 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round(self::EARTH_RADIUS_KM * $c, 2);
    }

    /**
     * Compute a lat/lng bounding box for fast SQL pre-filtering.
     *
     * @return array{min_lat: float, max_lat: float, min_lng: float, max_lng: float}
     */
    public function boundingBox(float $lat, float $lng, float $radiusKm): array
    {
        $latDelta = rad2deg($radiusKm / self::EARTH_RADIUS_KM);
        $cosLat = max(abs(cos(deg2rad($lat))), 0.0001);
        $lngDelta = rad2deg($radiusKm / (self::EARTH_RADIUS_KM * $cosLat));

        return [
            'min_lat' => $lat - $latDelta,
            'max_lat' => $lat + $latDelta,
            'min_lng' => $lng - $lngDelta,
            'max_lng' => $lng + $lngDelta,
        ];
    }

    /**
     * Find active, online mentors matching criteria within their service radius.
     *
     * @return Collection<int, array{mentor: Mentor, distance_km: float}>
     */
    public function findMatchingMentors(
        float $studentLat,
        float $studentLng,
        string $materi,
        string $jenjang,
        ModeLayanan|string $modeLayanan,
        float $maxSearchRadiusKm = 50.0,
    ): Collection {
        $modeValue = $modeLayanan instanceof ModeLayanan ? $modeLayanan->value : $modeLayanan;
        $box = $this->boundingBox($studentLat, $studentLng, $maxSearchRadiusKm);

        $mentors = Mentor::query()
            ->with(['user:id,name,no_wa', 'lokasi'])
            ->where('verification_status', VerificationStatus::Active)
            ->where('is_online', true)
            ->whereJsonContains('keahlian_materi', $materi)
            ->whereJsonContains('jenjang_ajar', $jenjang)
            ->whereJsonContains('mode_layanan', $modeValue)
            ->whereHas('lokasi', function (Builder $query) use ($box): void {
                $query->whereBetween('latitude', [$box['min_lat'], $box['max_lat']])
                    ->whereBetween('longitude', [$box['min_lng'], $box['max_lng']]);
            })
            ->get();

        return $mentors
            ->map(function (Mentor $mentor) use ($studentLat, $studentLng): ?array {
                $lokasi = $mentor->lokasi;
                if ($lokasi === null) {
                    return null;
                }

                $distanceKm = $this->haversineDistanceKm(
                    $studentLat,
                    $studentLng,
                    (float) $lokasi->latitude,
                    (float) $lokasi->longitude,
                );

                if ($distanceKm > (float) $lokasi->radius_km) {
                    return null;
                }

                return [
                    'mentor' => $mentor,
                    'distance_km' => $distanceKm,
                ];
            })
            ->filter()
            ->sortBy([
                ['distance_km', 'asc'],
                fn (array $a, array $b): int => (float) $b['mentor']->rating_avg <=> (float) $a['mentor']->rating_avg,
            ])
            ->values();
    }

    /**
     * Calculate transport fee per session and total for a packet.
     *
     * @return array{per_session: float, total: float}
     */
    public function calculateTransportFee(float $distanceKm, PaketBelajar $paket): array
    {
        if ($paket->mode_layanan !== ModeLayanan::HomeVisit) {
            return [
                'per_session' => 0.0,
                'total' => 0.0,
            ];
        }

        $perSession = round($distanceKm * (float) $paket->tarif_transport_per_km, 2);
        $total = round($perSession * $paket->jumlah_pertemuan, 2);

        return [
            'per_session' => $perSession,
            'total' => $total,
        ];
    }

    /**
     * Menghitung jarak Haversine dalam satuan meter antara dua koordinat GPS.
     */
    public function calculateDistanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusMeters = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusMeters * $c;
    }

    /**
     * Mencari kandidat mentor aktif & online terdekat (Bounding Box + Haversine)
     * untuk kebutuhan Auto-Dispatch SLA.
     *
     * @param  array<int, int>  $excludedMentorIds
     * @return Collection<int, Mentor>
     */
    public function findEligibleMentors(
        float $studentLat,
        float $studentLng,
        string $materi,
        string $jenjang,
        string $modeLayanan,
        array $excludedMentorIds = []
    ): Collection {
        $mentors = Mentor::query()
            ->with('lokasi')
            ->where('verification_status', VerificationStatus::Active)
            ->where('is_online', true)
            ->when(
                $excludedMentorIds !== [],
                fn ($q) => $q->whereNotIn('id', $excludedMentorIds)
            )
            ->whereHas('lokasi')
            ->get();

        return $mentors
            ->filter(function (Mentor $mentor) use ($studentLat, $studentLng, $materi, $jenjang, $modeLayanan): bool {
                $skills = $mentor->keahlian_materi ?? [];
                $jenjangs = $mentor->jenjang_ajar ?? [];
                $modes = $mentor->mode_layanan ?? [];

                if (! in_array($materi, $skills, true)
                    || ! in_array($jenjang, $jenjangs, true)
                    || ! in_array($modeLayanan, $modes, true)) {
                    return false;
                }

                $lokasi = $mentor->lokasi;
                if (! $lokasi) {
                    return false;
                }

                $distanceKm = $this->calculateDistanceMeters(
                    $studentLat,
                    $studentLng,
                    (float) $lokasi->latitude,
                    (float) $lokasi->longitude
                ) / 1000.0;

                return $distanceKm <= (float) $lokasi->radius_km;
            })
            ->sortBy(function (Mentor $mentor) use ($studentLat, $studentLng): float {
                $lokasi = $mentor->lokasi;

                return $this->calculateDistanceMeters(
                    $studentLat,
                    $studentLng,
                    (float) $lokasi->latitude,
                    (float) $lokasi->longitude
                );
            })
            ->values();
    }
}
