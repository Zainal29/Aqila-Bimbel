<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Enums\ModeLayanan;
use App\Models\PaketBelajar;
use App\Services\GeoMatchingService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Live GPS & Simulasi Ongkos — Bimbel Aqila Semarang')]
class LiveGpsPage extends Component
{
    public string $selectedZone = 'tembalang';

    public string $latitude = '-7.05180000';

    public string $longitude = '110.43910000';

    public string $materi = 'Matematika';

    public string $jenjang = 'SD';

    public int $paketId = 0;

    /** @var array<int, array{id: int, nama: string, jarak_km: float, rating: string, radius_km: int, ongkos_per_sesi: float, ongkos_total: float}> */
    public array $matchedMentors = [];

    public float $estimatedDistanceKm = 3.2;

    public float $estimatedFeePerSession = 16000.0;

    public float $estimatedTotalTransport = 128000.0;

    public function mount(GeoMatchingService $geoMatchingService): void
    {
        $firstPaket = PaketBelajar::query()
            ->where('is_active', true)
            ->where('mode_layanan', ModeLayanan::HomeVisit)
            ->first();

        if ($firstPaket !== null) {
            $this->paketId = $firstPaket->id;
        }

        $this->simulate($geoMatchingService);
    }

    public function selectZone(string $zone, GeoMatchingService $geoMatchingService): void
    {
        $zones = $this->zones();
        if (! isset($zones[$zone])) {
            return;
        }

        $this->selectedZone = $zone;
        $this->latitude = $zones[$zone]['lat'];
        $this->longitude = $zones[$zone]['lng'];

        $this->simulate($geoMatchingService);
        $this->dispatch('live-gps-pin-moved', lat: (float) $this->latitude, lng: (float) $this->longitude);
    }

    public function setCustomLocation(float $lat, float $lng, GeoMatchingService $geoMatchingService): void
    {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            return;
        }

        $this->selectedZone = 'custom';
        $this->latitude = number_format($lat, 8, '.', '');
        $this->longitude = number_format($lng, 8, '.', '');

        $this->simulate($geoMatchingService);
    }

    public function simulate(GeoMatchingService $geoMatchingService): void
    {
        $paket = $this->paketId > 0
            ? PaketBelajar::query()->find($this->paketId)
            : PaketBelajar::query()->where('is_active', true)->where('mode_layanan', ModeLayanan::HomeVisit)->first();

        $matches = $geoMatchingService->findMatchingMentors(
            (float) $this->latitude,
            (float) $this->longitude,
            $this->materi,
            $this->jenjang,
            ModeLayanan::HomeVisit,
        );

        $this->matchedMentors = $matches->map(function (array $item) use ($geoMatchingService, $paket): array {
            $mentor = $item['mentor'];
            $distance = $item['distance_km'];
            $fee = $paket !== null
                ? $geoMatchingService->calculateTransportFee($distance, $paket)
                : ['per_session' => round($distance * 5000, 2), 'total' => round($distance * 5000 * 8, 2)];

            return [
                'id' => $mentor->id,
                'nama' => $mentor->user->name ?? 'Mentor Aqila',
                'jarak_km' => $distance,
                'rating' => (string) $mentor->rating_avg,
                'radius_km' => (int) ($mentor->lokasi->radius_km ?? 10),
                'ongkos_per_sesi' => $fee['per_session'],
                'ongkos_total' => $fee['total'],
            ];
        })->all();

        if ($this->matchedMentors !== []) {
            $nearest = $this->matchedMentors[0];
            $this->estimatedDistanceKm = $nearest['jarak_km'];
            $this->estimatedFeePerSession = $nearest['ongkos_per_sesi'];
            $this->estimatedTotalTransport = $nearest['ongkos_total'];
        } else {
            $zones = $this->zones();
            $fallbackKm = $zones[$this->selectedZone]['sample_km'] ?? 3.2;
            $rate = $paket !== null ? (float) $paket->tarif_transport_per_km : 5000.0;
            $sessions = $paket !== null ? $paket->jumlah_pertemuan : 8;

            $this->estimatedDistanceKm = $fallbackKm;
            $this->estimatedFeePerSession = round($fallbackKm * $rate, 2);
            $this->estimatedTotalTransport = round($this->estimatedFeePerSession * $sessions, 2);
        }
    }

    /**
     * @return array<string, array{label: string, lat: string, lng: string, sample_km: float}>
     */
    public function zones(): array
    {
        return [
            'tembalang' => ['label' => 'Tembalang & Undip', 'lat' => '-7.05180000', 'lng' => '110.43910000', 'sample_km' => 2.4],
            'banyumanik' => ['label' => 'Banyumanik & Srondol', 'lat' => '-7.06720000', 'lng' => '110.41500000', 'sample_km' => 3.8],
            'semarang_tengah' => ['label' => 'Simpang Lima & Tengah', 'lat' => '-6.99040000', 'lng' => '110.42290000', 'sample_km' => 4.5],
            'pedurungan' => ['label' => 'Pedurungan & Tlogosari', 'lat' => '-6.99650000', 'lng' => '110.46480000', 'sample_km' => 5.1],
        ];
    }

    public function render(): View
    {
        return view('livewire.public.live-gps-page', [
            'zones' => $this->zones(),
            'pakets' => PaketBelajar::query()->where('is_active', true)->get(),
        ]);
    }
}
