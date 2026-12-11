<?php

declare(strict_types=1);

namespace App\Actions\Reschedule;

use App\Enums\RescheduleStatus;
use App\Enums\SessionStatus;
use App\Enums\SlotLockStatus;
use App\Models\Jadwal;
use App\Models\RescheduleLog;
use App\Models\SlotLock;
use App\Models\User;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class RequestRescheduleAction
{
    /**
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function execute(
        Jadwal $jadwal,
        User $requestedBy,
        CarbonInterface $waktuBaruMulai,
        CarbonInterface $waktuBaruSelesai,
        string $alasan,
    ): RescheduleLog {
        $trimmedReason = trim($alasan);
        if ($trimmedReason === '') {
            throw new DomainException('Alasan reschedule wajib diisi.');
        }

        if ($waktuBaruSelesai->lte($waktuBaruMulai)) {
            throw new DomainException('Waktu selesai baru harus lebih akhir dari waktu mulai baru.');
        }

        $minLeadTime = now()->addHours(6);

        if ($waktuBaruMulai->lt($minLeadTime)) {
            throw new DomainException('Jadwal pengganti minimal harus H-6 jam dari waktu saat ini.');
        }

        return DB::transaction(function () use ($jadwal, $requestedBy, $waktuBaruMulai, $waktuBaruSelesai, $trimmedReason, $minLeadTime): RescheduleLog {
            /** @var Jadwal $lockedJadwal */
            $lockedJadwal = Jadwal::query()
                ->with('mentor')
                ->whereKey($jadwal->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isMentor = $lockedJadwal->mentor?->user_id === $requestedBy->id;
            $isEnrolledSiswa = $lockedJadwal->jadwalSiswas()
                ->where('siswa_user_id', $requestedBy->id)
                ->exists();

            if (! $isMentor && ! $isEnrolledSiswa) {
                throw new AuthorizationException('Anda tidak memiliki akses untuk mengajukan reschedule pada jadwal ini.');
            }

            if ($lockedJadwal->session_status !== SessionStatus::Scheduled) {
                throw new DomainException('Hanya sesi berstatus scheduled yang dapat diajukan reschedule.');
            }

            if ($lockedJadwal->waktu_mulai->lt($minLeadTime)) {
                throw new DomainException('Pengajuan reschedule ditolak karena sesi dimulai kurang dari 6 jam lagi.');
            }

            $hasPendingLog = RescheduleLog::query()
                ->where('jadwal_id', $lockedJadwal->id)
                ->where('status', RescheduleStatus::Pending)
                ->exists();

            if ($hasPendingLog) {
                throw new DomainException('Masih ada pengajuan reschedule yang menunggu persetujuan Admin.');
            }

            if ($this->hasMentorScheduleConflict($lockedJadwal->mentor_id, $lockedJadwal->id, $waktuBaruMulai, $waktuBaruSelesai)) {
                throw new DomainException('Slot waktu pengganti bentrok dengan jadwal aktif atau soft-lock mentor.');
            }

            $waktuLama = $lockedJadwal->waktu_mulai->copy();

            $lockedJadwal->update([
                'session_status' => SessionStatus::ReschedulePending,
            ]);

            return RescheduleLog::query()->create([
                'jadwal_id' => $lockedJadwal->id,
                'requested_by_user_id' => $requestedBy->id,
                'waktu_lama' => $waktuLama,
                'waktu_baru' => $waktuBaruMulai,
                'alasan' => $trimmedReason,
                'status' => RescheduleStatus::Pending,
            ]);
        });
    }

    public function hasMentorScheduleConflict(
        int $mentorId,
        int $excludeJadwalId,
        CarbonInterface $start,
        CarbonInterface $end,
    ): bool {
        $jadwalConflict = Jadwal::query()
            ->where('mentor_id', $mentorId)
            ->whereKeyNot($excludeJadwalId)
            ->whereNotIn('session_status', [
                SessionStatus::Selesai->value,
                SessionStatus::BatalMentor->value,
                SessionStatus::BatalSiswa->value,
            ])
            ->where('waktu_mulai', '<', $end)
            ->where('waktu_selesai', '>', $start)
            ->exists();

        if ($jadwalConflict) {
            return true;
        }

        return SlotLock::query()
            ->where('mentor_id', $mentorId)
            ->where(function ($query): void {
                $query->where('lock_status', SlotLockStatus::Permanent->value)
                    ->orWhere(function ($subQuery): void {
                        $subQuery->where('lock_status', SlotLockStatus::SoftLocked->value)
                            ->where('expires_at', '>', now());
                    });
            })
            ->where('waktu_mulai', '<', $end)
            ->where('waktu_selesai', '>', $start)
            ->exists();
    }
}
