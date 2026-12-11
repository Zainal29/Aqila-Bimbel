<?php

namespace App\Actions\Dispatch;

use App\Enums\DispatchStatus;
use App\Enums\PendaftaranStatus;
use App\Models\Jadwal;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AcceptOrderAction
{
    public function execute(int $jadwalId, int $mentorId): Jadwal
    {
        return DB::transaction(function () use ($jadwalId, $mentorId): Jadwal {
            /** @var Jadwal $jadwal */
            $jadwal = Jadwal::with('siswas.pendaftaran')
                ->lockForUpdate()
                ->findOrFail($jadwalId);

            if ($jadwal->mentor_id !== $mentorId) {
                throw new RuntimeException('Order ini bukan ditugaskan untuk Anda.');
            }

            if ($jadwal->dispatch_status !== DispatchStatus::MenungguMentor) {
                throw new RuntimeException('Status order sudah berubah dan tidak dapat diterima.');
            }

            if ($jadwal->sla_expired_at && now()->greaterThan($jadwal->sla_expired_at)) {
                throw new RuntimeException('Batas waktu konfirmasi SLA (30 menit) telah habis.');
            }

            $jadwal->update([
                'dispatch_status' => DispatchStatus::Diterima,
                'sla_expired_at' => null,
            ]);

            foreach ($jadwal->siswas as $jadwalSiswa) {
                if ($jadwalSiswa->pendaftaran) {
                    $jadwalSiswa->pendaftaran->update([
                        'selected_mentor_id' => $mentorId,
                        'status' => PendaftaranStatus::Aktif,
                    ]);
                }
            }

            return $jadwal->fresh();
        });
    }
}
