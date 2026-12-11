<?php

namespace App\Actions\Lms;

use App\Enums\SessionStatus;
use App\Models\Jadwal;
use App\Models\Mentor;
use App\Models\Rating;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubmitRatingAction
{
    public function execute(
        int $jadwalId,
        int $siswaUserId,
        int $bintang,
        ?string $komentar = null,
        bool $isPublic = true
    ): Rating {
        if ($bintang < 1 || $bintang > 5) {
            throw new RuntimeException('Penilaian bintang harus berada di antara 1 sampai 5.');
        }

        return DB::transaction(function () use ($jadwalId, $siswaUserId, $bintang, $komentar, $isPublic): Rating {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::with('siswas')
                ->lockForUpdate()
                ->findOrFail($jadwalId);

            if ($jadwal->session_status !== SessionStatus::Selesai) {
                throw new RuntimeException('Rating hanya dapat diberikan untuk sesi yang telah selesai.');
            }

            if (! $jadwal->siswas->contains('siswa_user_id', $siswaUserId)) {
                throw new RuntimeException('Anda bukan peserta terdaftar pada sesi ini.');
            }

            if (! $jadwal->mentor_id) {
                throw new RuntimeException('Mentor pada jadwal ini tidak ditemukan.');
            }

            $alreadyRated = Rating::where('jadwal_id', $jadwal->id)
                ->where('siswa_user_id', $siswaUserId)
                ->exists();

            if ($alreadyRated) {
                throw new RuntimeException('Anda sudah memberikan rating untuk sesi ini.');
            }

            $rating = Rating::create([
                'jadwal_id' => $jadwal->id,
                'mentor_id' => $jadwal->mentor_id,
                'siswa_user_id' => $siswaUserId,
                'bintang' => $bintang,
                'komentar' => $komentar,
                'is_public' => $isPublic,
            ]);

            /** @var Mentor $mentor */
            $mentor = Mentor::lockForUpdate()->findOrFail($jadwal->mentor_id);
            $newCount = $mentor->rating_count + 1;
            $newAvg = (((float) $mentor->rating_avg * $mentor->rating_count) + $bintang) / $newCount;

            $mentor->update([
                'rating_count' => $newCount,
                'rating_avg' => round($newAvg, 2),
            ]);

            return $rating;
        });
    }
}
