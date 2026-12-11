<?php

namespace App\Actions\Dispute;

use App\Enums\DisputeStatus;
use App\Enums\EscrowStatus;
use App\Enums\SessionStatus;
use App\Models\Jadwal;
use App\Models\PayoutItem;
use App\Models\SessionDispute;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RaiseDisputeAction
{
    public function execute(
        int $jadwalId,
        int $siswaUserId,
        string $alasanKomplain,
        ?UploadedFile $buktiKomplain = null
    ): SessionDispute {
        return DB::transaction(function () use ($jadwalId, $siswaUserId, $alasanKomplain, $buktiKomplain): SessionDispute {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::with('siswas')
                ->lockForUpdate()
                ->findOrFail($jadwalId);

            if (! $jadwal->siswas->contains('siswa_user_id', $siswaUserId)) {
                throw new RuntimeException('Anda bukan peserta pada jadwal ini.');
            }

            if ($jadwal->session_status !== SessionStatus::Selesai) {
                throw new RuntimeException('Komplain hanya dapat diajukan setelah sesi berstatus selesai.');
            }

            if ($jadwal->dispute_deadline && now()->greaterThan($jadwal->dispute_deadline)) {
                throw new RuntimeException('Batas waktu pengajuan komplain (24 jam) telah berakhir.');
            }

            $buktiPath = $buktiKomplain?->store("disputes/{$jadwal->id}", 'private');

            $dispute = SessionDispute::create([
                'jadwal_id' => $jadwal->id,
                'raised_by_user_id' => $siswaUserId,
                'alasan_komplain' => $alasanKomplain,
                'bukti_komplain_path' => $buktiPath,
                'status' => DisputeStatus::Open,
            ]);

            PayoutItem::where('jadwal_id', $jadwal->id)
                ->lockForUpdate()
                ->update([
                    'escrow_status' => EscrowStatus::Disputed,
                ]);

            return $dispute;
        });
    }
}
