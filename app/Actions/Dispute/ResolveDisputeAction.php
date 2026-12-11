<?php

namespace App\Actions\Dispute;

use App\Enums\DisputeStatus;
use App\Enums\EscrowStatus;
use App\Models\PayoutItem;
use App\Models\SessionDispute;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ResolveDisputeAction
{
    public function execute(
        int $disputeId,
        int $adminUserId,
        DisputeStatus $decision,
        string $catatanMediasi
    ): SessionDispute {
        if (! in_array($decision, [DisputeStatus::ResolvedMentorWin, DisputeStatus::ResolvedStudentWin], true)) {
            throw new RuntimeException('Keputusan mediasi tidak valid.');
        }

        return DB::transaction(function () use ($disputeId, $adminUserId, $decision, $catatanMediasi): SessionDispute {
            /** @var SessionDispute $dispute */
            $dispute = SessionDispute::with('jadwal.siswas.pendaftaran')
                ->lockForUpdate()
                ->findOrFail($disputeId);
            if (in_array($dispute->status, [DisputeStatus::ResolvedMentorWin, DisputeStatus::ResolvedStudentWin], true)) {
                throw new RuntimeException('Dispute ini sudah diselesaikan sebelumnya.');
            }

            $dispute->update([
                'status' => $decision,
                'resolved_by_admin_id' => $adminUserId,
                'catatan_mediasi' => $catatanMediasi,
                'resolved_at' => now(),
            ]);

            $payoutItem = PayoutItem::where('jadwal_id', $dispute->jadwal_id)
                ->lockForUpdate()
                ->first();

            if ($decision === DisputeStatus::ResolvedMentorWin) {
                $payoutItem?->update([
                    'escrow_status' => EscrowStatus::ReadyForPayout,
                ]);
            } else {
                $payoutItem?->update([
                    'escrow_status' => EscrowStatus::CancelledDispute,
                ]);

                // Kembalikan +1 kuota pengganti kepada siswa
                foreach ($dispute->jadwal->siswas as $jadwalSiswa) {
                    $jadwalSiswa->pendaftaran?->increment('sisa_kuota_pertemuan');
                }
            }

            return $dispute->fresh();
        });
    }
}
