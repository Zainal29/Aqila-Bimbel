<?php

namespace App\Actions\Dispatch;

use App\Enums\DispatchStatus;
use App\Enums\PendaftaranStatus;
use App\Models\Jadwal;
use App\Models\Pendaftaran;
use App\Services\GeoMatchingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutoDispatchMentorAction
{
    public function __construct(
        private readonly GeoMatchingService $geoMatchingService
    ) {}

    /**
     * Dispatch jadwal ke kandidat mentor berikutnya (max 3 kandidat),
     * atau eskalasi ke admin jika kandidat habis.
     */
    public function execute(int $jadwalId): ?Jadwal
    {
        return DB::transaction(function () use ($jadwalId): ?Jadwal {
            /** @var Jadwal|null $jadwal */
            $jadwal = Jadwal::with('siswas.pendaftaran')
                ->lockForUpdate()
                ->find($jadwalId);

            if (! $jadwal || $jadwal->dispatch_status === DispatchStatus::Diterima) {
                return $jadwal;
            }

            /** @var Pendaftaran|null $pendaftaran */
            $pendaftaran = $jadwal->siswas->first()?->pendaftaran;

            if (! $pendaftaran) {
                return $jadwal;
            }

            /** @var array<int, int> $rejectedIds */
            $rejectedIds = $jadwal->rejected_mentor_ids ?? [];
            $maxCandidates = (int) config('bimbel.max_auto_dispatch_candidates', 3);

            // Jika sudah ditolak/timeout oleh >= 3 kandidat -> Eskalasi Admin
            if (count($rejectedIds) >= $maxCandidates) {
                return $this->escalateToAdmin($jadwal, $pendaftaran);
            }

            // Cari kandidat mentor aktif terdekat yang belum menolak
            $candidates = $this->geoMatchingService->findEligibleMentors(
                studentLat: (float) $pendaftaran->latitude,
                studentLng: (float) $pendaftaran->longitude,
                materi: $jadwal->materi,
                jenjang: $pendaftaran->paketBelajar->jenjang->value,
                modeLayanan: $jadwal->mode_layanan->value,
                excludedMentorIds: $rejectedIds
            );

            $nextMentor = $candidates->first();

            if (! $nextMentor) {
                return $this->escalateToAdmin($jadwal, $pendaftaran);
            }

            $slaMinutes = (int) config('bimbel.mentor_sla_minutes', 30);

            $jadwal->update([
                'mentor_id' => $nextMentor->id,
                'dispatch_status' => DispatchStatus::MenungguMentor,
                'sla_expired_at' => now()->addMinutes($slaMinutes),
            ]);

            Log::info('Auto-dispatched jadwal to mentor candidate', [
                'jadwal_id' => $jadwal->id,
                'mentor_id' => $nextMentor->id,
                'attempt' => count($rejectedIds) + 1,
            ]);

            return $jadwal->fresh();
        });
    }

    private function escalateToAdmin(Jadwal $jadwal, Pendaftaran $pendaftaran): Jadwal
    {
        $jadwal->update([
            'mentor_id' => null,
            'dispatch_status' => DispatchStatus::EskalasiAdmin,
            'sla_expired_at' => null,
        ]);

        $pendaftaran->update([
            'status' => PendaftaranStatus::EskalasiAdmin,
        ]);

        Log::warning('Jadwal escalated to Admin after dispatch exhaustion', [
            'jadwal_id' => $jadwal->id,
            'pendaftaran_id' => $pendaftaran->id,
        ]);

        return $jadwal->fresh();
    }
}
