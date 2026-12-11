<?php

namespace App\Actions\Mentor;

use App\Enums\VerificationStatus;
use App\Models\Mentor;
use DomainException;
use Illuminate\Support\Facades\DB;

class ReviewMentorAction
{
    /**
     * Review a pending mentor application: approve, request revision (max 3x), or reject.
     */
    public function execute(Mentor $mentor, VerificationStatus $decision, ?string $catatanRevisi = null): Mentor
    {
        return DB::transaction(function () use ($mentor, $decision, $catatanRevisi): Mentor {
            $lockedMentor = Mentor::query()
                ->whereKey($mentor->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedMentor->verification_status !== VerificationStatus::Pending) {
                throw new DomainException('Hanya mentor dengan status pending yang dapat direview.');
            }

            if ($decision === VerificationStatus::Active) {
                $lockedMentor->update([
                    'verification_status' => VerificationStatus::Active,
                    'verified_at' => now(),
                    'catatan_revisi' => null,
                ]);

                return $lockedMentor->refresh();
            }

            if ($decision === VerificationStatus::Revision) {
                $maxRevisions = (int) config('bimbel.mentor_max_revisions', 3);
                $newRevisionCount = $lockedMentor->revision_count + 1;
                $nextStatus = $newRevisionCount >= $maxRevisions
                    ? VerificationStatus::Rejected
                    : VerificationStatus::Revision;

                $lockedMentor->update([
                    'revision_count' => $newRevisionCount,
                    'verification_status' => $nextStatus,
                    'catatan_revisi' => $catatanRevisi,
                ]);

                return $lockedMentor->refresh();
            }

            if ($decision === VerificationStatus::Rejected) {
                $lockedMentor->update([
                    'verification_status' => VerificationStatus::Rejected,
                    'catatan_revisi' => $catatanRevisi,
                ]);

                return $lockedMentor->refresh();
            }

            throw new DomainException('Keputusan verifikasi tidak valid.');
        });
    }
}
