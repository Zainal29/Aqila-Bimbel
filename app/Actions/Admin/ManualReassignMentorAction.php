<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Actions\Reschedule\RequestRescheduleAction;
use App\Enums\DispatchStatus;
use App\Enums\ModeLayanan;
use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Models\Jadwal;
use App\Models\Mentor;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use BackedEnum;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ManualReassignMentorAction
{
    public function __construct(
        private readonly RequestRescheduleAction $scheduleConflictChecker,
    ) {}

    /**
     * Manual/semi-auto matching ulang oleh Admin dari antrean eskalasi_admin atau waiting_list (Flowchart B4-B6, B11-B12).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function execute(
        Jadwal $jadwal,
        Mentor $mentorPengganti,
        User $admin,
        ?CarbonInterface $waktuMulaiBaru = null,
        ?CarbonInterface $waktuSelesaiBaru = null,
        ?string $linkZoom = null,
    ): Jadwal {
        $isAdmin = $admin->hasRole(UserRole::Admin->value) || $admin->role === UserRole::Admin;
        if (! $isAdmin) {
            throw new AuthorizationException('Hanya Admin operasional yang dapat melakukan manual re-assign mentor.');
        }

        $verificationStatus = $mentorPengganti->verification_status instanceof BackedEnum
            ? $mentorPengganti->verification_status->value
            : (string) $mentorPengganti->verification_status;

        if ($verificationStatus !== 'active') {
            throw new DomainException('Mentor pengganti belum berstatus active.');
        }

        return DB::transaction(function () use (
            $jadwal,
            $mentorPengganti,
            $admin,
            $waktuMulaiBaru,
            $waktuSelesaiBaru,
            $linkZoom
        ): Jadwal {
            /** @var Jadwal $lockedJadwal */
            $lockedJadwal = Jadwal::query()
                ->with('jadwalSiswas.pendaftaran')
                ->whereKey($jadwal->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedJadwal->session_status, [
                SessionStatus::Selesai,
                SessionStatus::BatalMentor,
                SessionStatus::BatalSiswa,
            ], true)) {
                throw new DomainException('Jadwal yang sudah selesai atau dibatalkan tidak dapat di-reassign.');
            }

            $targetStart = $waktuMulaiBaru?->copy() ?? $lockedJadwal->waktu_mulai->copy();
            $targetEnd = $waktuSelesaiBaru?->copy() ?? $lockedJadwal->waktu_selesai->copy();

            if ($targetEnd->lte($targetStart)) {
                throw new DomainException('Waktu selesai harus lebih akhir dari waktu mulai.');
            }

            if ($this->scheduleConflictChecker->hasMentorScheduleConflict(
                $mentorPengganti->id,
                $lockedJadwal->id,
                $targetStart,
                $targetEnd,
            )) {
                throw new DomainException('Mentor pengganti memiliki bentrok jadwal atau soft-lock pada jam tersebut.');
            }

            $resolvedZoomLink = $lockedJadwal->link_zoom;
            if ($lockedJadwal->mode_layanan === ModeLayanan::Online) {
                $resolvedZoomLink = ($linkZoom !== null && trim($linkZoom) !== '')
                    ? trim($linkZoom)
                    : ($resolvedZoomLink ?: 'https://zoom.us/j/'.random_int(10000000000, 99999999999).'?pwd='.Str::random(12));
            }

            $slaMinutes = (int) config('bimbel.mentor_sla_minutes', 30);

            $lockedJadwal->update([
                'mentor_id' => $mentorPengganti->id,
                'waktu_mulai' => $targetStart,
                'waktu_selesai' => $targetEnd,
                'link_zoom' => $resolvedZoomLink,
                'dispatch_status' => DispatchStatus::MenungguMentor,
                'session_status' => SessionStatus::Scheduled,
                'sla_expired_at' => now()->addMinutes($slaMinutes),
            ]);

            foreach ($lockedJadwal->jadwalSiswas as $jadwalSiswa) {
                /** @var Pendaftaran|null $pendaftaran */
                $pendaftaran = $jadwalSiswa->pendaftaran;
                if (! $pendaftaran) {
                    continue;
                }

                $hasPaid = Pembayaran::query()
                    ->where('pendaftaran_id', $pendaftaran->id)
                    ->where('status', PembayaranStatus::Paid)
                    ->exists();

                $nextStatus = match ($pendaftaran->status) {
                    PendaftaranStatus::EskalasiAdmin => PendaftaranStatus::LunasMenungguMentor,
                    PendaftaranStatus::WaitingList => $hasPaid
                        ? PendaftaranStatus::LunasMenungguMentor
                        : PendaftaranStatus::MenungguBayar,
                    default => $pendaftaran->status,
                };

                $pendaftaran->update([
                    'selected_mentor_id' => $mentorPengganti->id,
                    'status' => $nextStatus,
                ]);
            }

            Log::info('Admin manually reassigned mentor for jadwal', [
                'jadwal_id' => $lockedJadwal->id,
                'new_mentor_id' => $mentorPengganti->id,
                'admin_id' => $admin->id,
            ]);

            return $lockedJadwal->fresh();
        });
    }
}