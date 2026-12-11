<?php

use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('tracking.jadwal.{jadwalId}', function (User $user, int $jadwalId): bool {
    $jadwal = Jadwal::with('siswas:id,jadwal_id,siswa_user_id')->find($jadwalId);

    if (! $jadwal || $jadwal->session_status !== SessionStatus::Berangkat) {
        return false;
    }

    return $user->role === UserRole::Admin
        || $jadwal->siswas->contains('siswa_user_id', $user->id);
});
