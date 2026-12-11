<?php

declare(strict_types=1);

namespace App\Actions\Reschedule;

use App\Enums\RescheduleStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Models\Jadwal;
use App\Models\RescheduleLog;
use App\Models\User;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class ReviewRescheduleAction
{
    public function __construct(
        private readonly RequestRescheduleAction $requestRescheduleAction,
    ) {}

    /**
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function execute(
        RescheduleLog $rescheduleLog,
        User $admin,
        bool $approve,
    ): RescheduleLog {
        $isAdmin = $admin->hasRole(UserRole::Admin->value) || $admin->role === UserRole::Admin;

        if (! $isAdmin) {
            throw new AuthorizationException('Hanya Admin operasional yang dapat memproses pengajuan reschedule.');
        }

        return DB::transaction(function () use ($rescheduleLog, $admin, $approve): RescheduleLog {
            /** @var RescheduleLog $lockedLog */
            $lockedLog = RescheduleLog::query()
                ->whereKey($rescheduleLog->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLog->status !== RescheduleStatus::Pending) {
                throw new DomainException('Pengajuan reschedule ini sudah diproses sebelumnya.');
            }

            /** @var Jadwal $lockedJadwal */
            $lockedJadwal = Jadwal::query()
                ->whereKey($lockedLog->jadwal_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $approve) {
                $lockedLog->update([
                    'status' => RescheduleStatus::Rejected,
                    'reviewed_by_admin_id' => $admin->id,
                ]);

                if ($lockedJadwal->session_status === SessionStatus::ReschedulePending) {
                    $lockedJadwal->update([
                        'session_status' => SessionStatus::Scheduled,
                    ]);
                }

                return $lockedLog->fresh();
            }

            $durationInMinutes = max(30, (int) $lockedJadwal->waktu_mulai->diffInMinutes($lockedJadwal->waktu_selesai));
            $newStart = $lockedLog->waktu_baru->copy();
            $newEnd = $newStart->copy()->addMinutes($durationInMinutes);

            if ($this->requestRescheduleAction->hasMentorScheduleConflict(
                $lockedJadwal->mentor_id,
                $lockedJadwal->id,
                $newStart,
                $newEnd,
            )) {
                throw new DomainException('Gagal menyetujui: slot waktu baru sekarang bentrok dengan jadwal atau lock lain.');
            }

            $lockedJadwal->update([
                'waktu_mulai' => $newStart,
                'waktu_selesai' => $newEnd,
                'session_status' => SessionStatus::Scheduled,
            ]);

            $lockedLog->update([
                'status' => RescheduleStatus::Approved,
                'reviewed_by_admin_id' => $admin->id,
            ]);

            return $lockedLog->fresh();
        });
    }
}
