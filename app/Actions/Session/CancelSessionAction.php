<?php

namespace App\Actions\Session;

use App\Enums\EscrowStatus;
use App\Enums\SessionStatus;
use App\Models\Jadwal;
use App\Models\PayoutItem;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CancelSessionAction
{
    public function execute(int $jadwalId, string $reasonType): Jadwal
    {
        return DB::transaction(function () use ($jadwalId, $reasonType): Jadwal {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::with('siswas.pendaftaran')
                ->lockForUpdate()
                ->findOrFail($jadwalId);

            if ($reasonType === 'batal_mentor') {
                $jadwal->update([
                    'session_status' => SessionStatus::BatalMentor,
                ]);

                // Kuota siswa tetap utuh & honor mentor 0
                return $jadwal->fresh();
            }

            if ($reasonType === 'batal_siswa') {
                $minCancelHours = (int) config('bimbel.min_reschedule_lead_hours', 6);

                if (now()->diffInHours($jadwal->waktu_mulai, false) >= $minCancelHours) {
                    throw new RuntimeException("Pembatalan siswa >= H-{$minCancelHours} jam harus melalui fitur Reschedule.");
                }

                $jadwal->update([
                    'session_status' => SessionStatus::BatalSiswa,
                    'completed_at' => now(),
                    'dispute_deadline' => now()->addHours((int) config('bimbel.escrow_settlement_hours', 24)),
                ]);

                $totalHonor = 0.0;
                $totalTransport = 0.0;

                foreach ($jadwal->siswas as $jadwalSiswa) {
                    $pendaftaran = $jadwalSiswa->pendaftaran;
                    if ($pendaftaran) {
                        $pendaftaran->decrement('sisa_kuota_pertemuan');
                        $pertemuan = max(1, (int) $pendaftaran->paketBelajar->jumlah_pertemuan);
                        $totalHonor += ((float) $pendaftaran->biaya_kelas / $pertemuan);
                        $totalTransport += (float) $jadwalSiswa->porsi_biaya_transport;
                    }
                }

                if ($jadwal->mentor_id) {
                    PayoutItem::firstOrCreate(
                        ['jadwal_id' => $jadwal->id],
                        [
                            'mentor_id' => $jadwal->mentor_id,
                            'nominal_honor' => round($totalHonor, 2),
                            'nominal_transport' => round($totalTransport, 2),
                            'escrow_status' => EscrowStatus::PendingSettlement,
                            'settle_after' => now()->addHours((int) config('bimbel.escrow_settlement_hours', 24)),
                        ]
                    );
                }

                return $jadwal->fresh();
            }

            throw new RuntimeException('Tipe pembatalan tidak valid.');
        });
    }
}
