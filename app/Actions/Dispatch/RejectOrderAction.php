<?php

namespace App\Actions\Dispatch;

use App\Enums\DispatchStatus;
use App\Models\Jadwal;
use Illuminate\Support\Facades\DB;

class RejectOrderAction
{
    public function __construct(
        private readonly AutoDispatchMentorAction $autoDispatchAction
    ) {}

    public function execute(int $jadwalId, ?int $mentorId = null): ?Jadwal
    {
        $needsRedispatch = DB::transaction(function () use ($jadwalId, $mentorId): bool {
            /** @var Jadwal|null $jadwal */
            $jadwal = Jadwal::lockForUpdate()->find($jadwalId);

            if (! $jadwal || $jadwal->dispatch_status !== DispatchStatus::MenungguMentor) {
                return false;
            }

            $targetMentorId = $mentorId ?? $jadwal->mentor_id;

            if ($mentorId !== null && $jadwal->mentor_id !== $mentorId) {
                return false;
            }

            /** @var array<int, int> $rejected */
            $rejected = $jadwal->rejected_mentor_ids ?? [];

            if ($targetMentorId && ! in_array($targetMentorId, $rejected, true)) {
                $rejected[] = $targetMentorId;
            }

            $jadwal->update([
                'mentor_id' => null,
                'rejected_mentor_ids' => $rejected,
                'sla_expired_at' => null,
            ]);

            return true;
        });

        if ($needsRedispatch) {
            return $this->autoDispatchAction->execute($jadwalId);
        }

        return Jadwal::find($jadwalId);
    }
}
