<?php

namespace App\Actions\Session;

use App\Enums\SessionStatus;
use App\Events\MentorLocationUpdated;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Redis;
use RuntimeException;

class UpdateMentorLocationAction
{
    public function execute(int $jadwalId, int $mentorId, float $lat, float $lng): void
    {
        $jadwal = Jadwal::findOrFail($jadwalId);

        if ($jadwal->mentor_id !== $mentorId) {
            throw new RuntimeException('Akses ditolak.');
        }

        if ($jadwal->session_status !== SessionStatus::Berangkat) {
            throw new RuntimeException('Live tracking hanya aktif saat mentor berstatus berangkat.');
        }

        $timestamp = now()->toIso8601String();
        $ttlSeconds = (int) config('bimbel.gps_redis_ttl_minutes', 60) * 60;

        Redis::setex(
            "geo:session:{$jadwal->id}",
            $ttlSeconds,
            json_encode(['lat' => $lat, 'lng' => $lng, 'updated_at' => $timestamp], JSON_THROW_ON_ERROR)
        );

        broadcast(new MentorLocationUpdated($jadwal->id, $lat, $lng, $timestamp));
    }
}
