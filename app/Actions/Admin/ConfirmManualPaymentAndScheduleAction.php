<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Actions\Reschedule\RequestRescheduleAction;
use App\Enums\DispatchStatus;
use App\Enums\ModeLayanan;
use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SessionStatus;
use App\Enums\SlotLockStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Jobs\ProvisionStudentLmsJob;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\Mentor;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\SlotLock;
use App\Models\User;
use App\Services\GeoMatchingService;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ConfirmManualPaymentAndScheduleAction
{
    public function __construct(
        private readonly RequestRescheduleAction $conflictChecker,
        private readonly GeoMatchingService $geoMatchingService,
    ) {}

    /**
     * Konfirmasi pembayaran manual (tunai / transfer bank) oleh Admin dan aktifkan akun LMS siswa.
     */
    public function confirmPayment(Pendaftaran $pendaftaran, User $admin, string $channel = 'TUNAI_TRANSFER_ADMIN'): Pendaftaran
    {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($pendaftaran, $admin, $channel): Pendaftaran {
            $locked = Pendaftaran::query()
                ->whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked->status, [PendaftaranStatus::MenungguBayar, PendaftaranStatus::WaitingList], true)) {
                throw new DomainException('Pendaftaran ini sudah berstatus lunas atau dibatalkan.');
            }

            $pembayaran = Pembayaran::query()
                ->where('pendaftaran_id', $locked->id)
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if ($pembayaran !== null) {
                $pembayaran->update([
                    'status' => PembayaranStatus::Paid,
                    'payment_method' => 'MANUAL_ADMIN',
                    'payment_channel' => $channel,
                    'paid_at' => now(),
                ]);
            } else {
                Pembayaran::create([
                    'pendaftaran_id' => $locked->id,
                    'xendit_invoice_id' => 'MANUAL-'.$locked->kode_pendaftaran,
                    'external_id' => $locked->kode_pendaftaran.'-MAN',
                    'invoice_url' => '',
                    'payment_method' => 'MANUAL_ADMIN',
                    'payment_channel' => $channel,
                    'amount' => $locked->total_tagihan,
                    'status' => PembayaranStatus::Paid,
                    'paid_at' => now(),
                ]);
            }

            $slotLock = SlotLock::query()
                ->where('pendaftaran_id', $locked->id)
                ->lockForUpdate()
                ->first();

            $slotLock?->update([
                'lock_status' => SlotLockStatus::Permanent,
            ]);

            $locked->update([
                'status' => PendaftaranStatus::LunasMenungguMentor,
            ]);

            ProvisionStudentLmsJob::dispatch($locked->id)->afterCommit();

            Log::info('Admin confirmed manual payment', [
                'pendaftaran_id' => $locked->id,
                'kode_pendaftaran' => $locked->kode_pendaftaran,
                'admin_id' => $admin->id,
            ]);

            return $locked->fresh();
        });
    }

    /**
     * Tetapkan mentor & jadwal sesi pertama untuk pendaftaran lunas yang belum memiliki jadwal.
     */
    public function assignMentorAndSchedule(
        Pendaftaran $pendaftaran,
        Mentor $mentor,
        CarbonInterface $waktuMulai,
        User $admin,
        bool $directActive = true,
    ): Jadwal {
        $this->ensureAdmin($admin);

        if ($mentor->verification_status !== VerificationStatus::Active) {
            throw new DomainException('Mentor yang dipilih belum berstatus aktif.');
        }

        $waktuSelesai = $waktuMulai->copy()->addMinutes(90);

        if ($this->conflictChecker->hasMentorScheduleConflict($mentor->id, 0, $waktuMulai, $waktuSelesai)) {
            throw new DomainException('Mentor memiliki bentrok jadwal pada waktu tersebut.');
        }

        return DB::transaction(function () use ($pendaftaran, $mentor, $waktuMulai, $waktuSelesai, $admin, $directActive): Jadwal {
            $locked = Pendaftaran::query()
                ->with(['paketBelajar', 'siswa'])
                ->whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->siswa_user_id === null) {
                ProvisionStudentLmsJob::dispatchSync($locked->id);
                $locked->refresh();
            }

            $mentorWithLocation = Mentor::query()->with('lokasi')->findOrFail($mentor->id);
            $distanceKm = 0.0;
            $transportTotal = 0.0;

            if ($mentorWithLocation->lokasi !== null && $locked->latitude !== null && $locked->longitude !== null) {
                $distanceKm = $this->geoMatchingService->haversineDistanceKm(
                    (float) $locked->latitude,
                    (float) $locked->longitude,
                    (float) $mentorWithLocation->lokasi->latitude,
                    (float) $mentorWithLocation->lokasi->longitude,
                );
                $transport = $this->geoMatchingService->calculateTransportFee($distanceKm, $locked->paketBelajar);
                $transportTotal = (float) $transport['total'];
            }

            $modeLayanan = $locked->paketBelajar->mode_layanan;
            $linkZoom = $modeLayanan === ModeLayanan::Online
                ? 'https://zoom.us/j/'.random_int(10000000000, 99999999999).'?pwd='.Str::random(12)
                : null;

            $slaMinutes = (int) config('bimbel.mentor_sla_minutes', 30);

            $jadwal = Jadwal::create([
                'mentor_id' => $mentor->id,
                'materi' => $locked->materi_dipilih,
                'metode_belajar' => $locked->paketBelajar->metode_belajar,
                'mode_layanan' => $modeLayanan,
                'kuota_maksimal' => $locked->paketBelajar->kapasitas_maksimal,
                'kuota_terisi' => 1,
                'waktu_mulai' => $waktuMulai,
                'waktu_selesai' => $waktuSelesai,
                'link_zoom' => $linkZoom,
                'rejected_mentor_ids' => [],
                'dispatch_status' => $directActive ? DispatchStatus::Diterima : DispatchStatus::MenungguMentor,
                'session_status' => SessionStatus::Scheduled,
                'sla_expired_at' => $directActive ? null : now()->addMinutes($slaMinutes),
            ]);

            JadwalSiswa::create([
                'jadwal_id' => $jadwal->id,
                'pendaftaran_id' => $locked->id,
                'siswa_user_id' => $locked->siswa_user_id,
                'porsi_biaya_transport' => $transportTotal > 0 ? $transportTotal : $locked->biaya_transport,
                'status_peserta' => 'terdaftar',
            ]);

            $locked->update([
                'selected_mentor_id' => $mentor->id,
                'estimasi_jarak_km' => $distanceKm > 0 ? $distanceKm : $locked->estimasi_jarak_km,
                'biaya_transport' => $transportTotal > 0 ? $transportTotal : $locked->biaya_transport,
                'status' => $directActive ? PendaftaranStatus::Aktif : PendaftaranStatus::LunasMenungguMentor,
            ]);

            Log::info('Admin assigned mentor and first schedule for pendaftaran', [
                'pendaftaran_id' => $locked->id,
                'jadwal_id' => $jadwal->id,
                'mentor_id' => $mentor->id,
                'admin_id' => $admin->id,
            ]);

            return $jadwal;
        });
    }

    private function ensureAdmin(User $admin): void
    {
        $isAdmin = $admin->hasRole(UserRole::Admin->value) || $admin->role === UserRole::Admin;
        if (! $isAdmin) {
            throw new AuthorizationException('Hanya Admin yang diizinkan menjalankan aksi ini.');
        }
    }
}
