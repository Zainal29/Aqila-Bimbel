<?php

declare(strict_types=1);

namespace App\Actions\Finance;

use App\Enums\MetodeBelajar;
use App\Enums\PendaftaranStatus;
use App\Enums\RefundStatus;
use App\Enums\SessionStatus;
use App\Enums\SlotLockStatus;
use App\Enums\UserRole;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\Pendaftaran;
use App\Models\Refund;
use App\Models\SlotLock;
use App\Models\User;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessProrataRefundAction
{
    /**
     * Hitung refund prorata sisa sesi, simpan REFUND, lepas sisa slot JADWAL,
     * dan ubah status PENDAFTARAN = batal_refund (Flowchart B7-B10).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function execute(
        Pendaftaran $pendaftaran,
        User $admin,
        string $alasan,
        UploadedFile|string|null $buktiTransfer = null,
    ): Refund {
        $isAdmin = $admin->hasRole(UserRole::Admin->value) || $admin->role === UserRole::Admin;
        if (! $isAdmin) {
            throw new AuthorizationException('Hanya Admin operasional yang dapat memproses refund.');
        }

        $trimmedReason = trim($alasan);
        if ($trimmedReason === '') {
            throw new DomainException('Alasan refund wajib diisi.');
        }

        $storedProofPath = null;
        if ($buktiTransfer instanceof UploadedFile) {
            $disk = (string) config('bimbel.private_disk', 'private');
            $storedProofPath = $buktiTransfer->store('refunds', $disk);
        } elseif (is_string($buktiTransfer) && trim($buktiTransfer) !== '') {
            $storedProofPath = trim($buktiTransfer);
        }

        return DB::transaction(function () use ($pendaftaran, $admin, $trimmedReason, $storedProofPath): Refund {
            /** @var Pendaftaran $lockedPendaftaran */
            $lockedPendaftaran = Pendaftaran::query()
                ->with('paketBelajar')
                ->whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $eligibleStatuses = [
                PendaftaranStatus::EskalasiAdmin,
                PendaftaranStatus::LunasMenungguMentor,
                PendaftaranStatus::Aktif,
            ];

            if (! in_array($lockedPendaftaran->status, $eligibleStatuses, true)) {
                throw new DomainException('Status pendaftaran saat ini tidak memenuhi syarat untuk diproses refund.');
            }

            if (Refund::query()->where('pendaftaran_id', $lockedPendaftaran->id)->exists()) {
                throw new DomainException('Refund untuk pendaftaran ini sudah pernah dicatat.');
            }

            $totalPertemuan = max(1, (int) ($lockedPendaftaran->paketBelajar->jumlah_pertemuan ?? 1));
            $sisaPertemuan = min($totalPertemuan, max(0, (int) $lockedPendaftaran->sisa_kuota_pertemuan));

            if ($sisaPertemuan === 0) {
                throw new DomainException('Tidak ada sisa kuota pertemuan yang dapat direfund.');
            }

            $nominalRefund = round(((float) $lockedPendaftaran->total_tagihan / $totalPertemuan) * $sisaPertemuan, 2);

            // Lepas seluruh slot jadwal yang belum terlaksana
            $jadwalSiswas = JadwalSiswa::query()
                ->where('pendaftaran_id', $lockedPendaftaran->id)
                ->get();

            foreach ($jadwalSiswas as $jadwalSiswa) {
                /** @var Jadwal|null $lockedJadwal */
                $lockedJadwal = Jadwal::query()
                    ->whereKey($jadwalSiswa->jadwal_id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedJadwal) {
                    continue;
                }

                if (in_array($lockedJadwal->session_status, [
                    SessionStatus::Selesai,
                    SessionStatus::BatalMentor,
                    SessionStatus::BatalSiswa,
                ], true)) {
                    continue;
                }

                $newKuotaTerisi = max(0, $lockedJadwal->kuota_terisi - 1);
                $jadwalUpdates = [
                    'kuota_terisi' => $newKuotaTerisi,
                ];

                if ($lockedJadwal->metode_belajar === MetodeBelajar::Privat || $newKuotaTerisi === 0) {
                    $jadwalUpdates['session_status'] = SessionStatus::BatalSiswa;
                    $jadwalUpdates['sla_expired_at'] = null;
                }

                $lockedJadwal->update($jadwalUpdates);

                $jadwalSiswa->update([
                    'status_peserta' => 'batal_refund',
                ]);
            }

            SlotLock::query()
                ->where('pendaftaran_id', $lockedPendaftaran->id)
                ->where('lock_status', '!=', SlotLockStatus::Released)
                ->update([
                    'lock_status' => SlotLockStatus::Released,
                ]);

            $lockedPendaftaran->update([
                'sisa_kuota_pertemuan' => 0,
                'status' => PendaftaranStatus::BatalRefund,
            ]);

            $refund = Refund::query()->create([
                'pendaftaran_id' => $lockedPendaftaran->id,
                'nominal_refund' => $nominalRefund,
                'alasan' => $trimmedReason,
                'bukti_transfer_path' => $storedProofPath,
                'status' => RefundStatus::Processed,
                'processed_at' => now(),
            ]);

            Log::info('Admin processed prorata refund', [
                'refund_id' => $refund->id,
                'pendaftaran_id' => $lockedPendaftaran->id,
                'nominal_refund' => $nominalRefund,
                'admin_id' => $admin->id,
            ]);

            return $refund;
        });
    }
}
