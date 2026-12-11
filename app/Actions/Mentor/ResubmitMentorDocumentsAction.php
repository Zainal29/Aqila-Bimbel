<?php

namespace App\Actions\Mentor;

use App\Enums\VerificationStatus;
use App\Models\Mentor;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResubmitMentorDocumentsAction
{
    /**
     * Re-upload mentor CV and/or Ijazah during revision without resetting revision_count.
     */
    public function execute(Mentor $mentor, ?UploadedFile $cvFile = null, ?UploadedFile $ijazahFile = null): Mentor
    {
        if ($cvFile === null && $ijazahFile === null) {
            throw new DomainException('Minimal satu dokumen (CV atau Ijazah) harus diunggah.');
        }

        return DB::transaction(function () use ($mentor, $cvFile, $ijazahFile): Mentor {
            $lockedMentor = Mentor::query()
                ->whereKey($mentor->id)
                ->lockForUpdate()
                ->firstOrFail();

            $maxRevisions = (int) config('bimbel.mentor_max_revisions', 3);

            if ($lockedMentor->verification_status !== VerificationStatus::Revision || $lockedMentor->revision_count >= $maxRevisions) {
                throw new DomainException('Mentor tidak berada dalam status revisi yang dapat diunggah ulang.');
            }

            $disk = (string) config('bimbel.private_disk', 'private');
            $directory = "mentors/{$lockedMentor->id}";
            $updates = [
                'verification_status' => VerificationStatus::Pending,
            ];

            if ($cvFile !== null) {
                if ($lockedMentor->dokumen_cv_path !== '' && Storage::disk($disk)->exists($lockedMentor->dokumen_cv_path)) {
                    Storage::disk($disk)->delete($lockedMentor->dokumen_cv_path);
                }
                $cvPath = $cvFile->store($directory, $disk);
                $updates['dokumen_cv_path'] = is_string($cvPath) ? $cvPath : $lockedMentor->dokumen_cv_path;
            }

            if ($ijazahFile !== null) {
                if ($lockedMentor->dokumen_ijazah_path !== '' && Storage::disk($disk)->exists($lockedMentor->dokumen_ijazah_path)) {
                    Storage::disk($disk)->delete($lockedMentor->dokumen_ijazah_path);
                }
                $ijazahPath = $ijazahFile->store($directory, $disk);
                $updates['dokumen_ijazah_path'] = is_string($ijazahPath) ? $ijazahPath : $lockedMentor->dokumen_ijazah_path;
            }

            $lockedMentor->update($updates);

            return $lockedMentor->refresh();
        });
    }
}
