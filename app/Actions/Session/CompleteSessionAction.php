<?php

namespace App\Actions\Session;

use App\Enums\EscrowStatus;
use App\Enums\SessionStatus;
use App\Enums\StatusHadir;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\PayoutItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CompleteSessionAction
{
    /**
     * @param  array<int, array{siswa_user_id: int, status_hadir: StatusHadir}>  $attendances
     */
    public function execute(
        int $jadwalId,
        int $mentorId,
        array $attendances,
        string $catatanMateri,
        ?UploadedFile $fotoDokumentasi = null
    ): Jadwal {
        return DB::transaction(function () use ($jadwalId, $mentorId, $attendances, $catatanMateri, $fotoDokumentasi): Jadwal {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::with('siswas.pendaftaran.paketBelajar')
                ->lockForUpdate()
                ->findOrFail($jadwalId);

            if ($jadwal->mentor_id !== $mentorId) {
                throw new RuntimeException('Anda tidak berhak menyelesaikan jadwal ini.');
            }

            if ($jadwal->session_status === SessionStatus::Selesai) {
                throw new RuntimeException('Sesi ini sudah diselesaikan sebelumnya.');
            }

            $fotoPath = $fotoDokumentasi?->store("sesi/{$jadwal->id}", 'private');

            foreach ($attendances as $row) {
                Absensi::updateOrCreate(
                    [
                        'jadwal_id' => $jadwal->id,
                        'siswa_user_id' => $row['siswa_user_id'],
                    ],
                    [
                        'status_hadir' => $row['status_hadir'],
                        'catatan_materi' => $catatanMateri,
                        'foto_dokumentasi_path' => $fotoPath,
                    ]
                );
            }

            $escrowHours = (int) config('bimbel.escrow_settlement_hours', 24);
            $now = now();
            $disputeDeadline = $now->copy()->addHours($escrowHours);

            $jadwal->update([
                'session_status' => SessionStatus::Selesai,
                'completed_at' => $now,
                'dispute_deadline' => $disputeDeadline,
            ]);

            $totalHonor = 0.0;
            $totalTransport = 0.0;

            foreach ($jadwal->siswas as $jadwalSiswa) {
                $pendaftaran = $jadwalSiswa->pendaftaran;
                if ($pendaftaran) {
                    if ($pendaftaran->sisa_kuota_pertemuan > 0) {
                        $pendaftaran->decrement('sisa_kuota_pertemuan');
                    }
                    $jumlahPertemuan = max(1, (int) $pendaftaran->paketBelajar->jumlah_pertemuan);
                    $totalHonor += ((float) $pendaftaran->biaya_kelas / $jumlahPertemuan);
                    $totalTransport += (float) $jadwalSiswa->porsi_biaya_transport;
                }
            }

            PayoutItem::firstOrCreate(
                ['jadwal_id' => $jadwal->id],
                [
                    'mentor_id' => $mentorId,
                    'nominal_honor' => round($totalHonor, 2),
                    'nominal_transport' => round($totalTransport, 2),
                    'escrow_status' => EscrowStatus::PendingSettlement,
                    'settle_after' => $disputeDeadline,
                ]
            );

            return $jadwal->fresh();
        });
    }
}
