<?php

declare(strict_types=1);

namespace App\Actions\Lms;

use App\Enums\LiveSharingStatus;
use App\Models\LiveSharing;
use App\Models\LiveSharingPeserta;
use App\Models\Mentor;
use App\Models\User;
use BackedEnum;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LiveSharingAction
{
    /**
     * Mentor membuat sesi webinar LIVE_SHARING terisolasi dari nilai kelas (Flowchart C20).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function createSession(
        Mentor $mentor,
        string $judul,
        CarbonInterface $waktuMulai,
        CarbonInterface $waktuSelesai,
        ?string $deskripsi = null,
        ?string $jenjang = null,
        ?string $linkZoom = null,
        int $kuotaMaksimal = 100,
    ): LiveSharing {
        $status = $mentor->verification_status instanceof BackedEnum
            ? $mentor->verification_status->value
            : (string) $mentor->verification_status;

        if ($status !== 'active') {
            throw new AuthorizationException('Hanya mentor terverifikasi (active) yang dapat membuat Live Sharing.');
        }

        if (trim($judul) === '') {
            throw new DomainException('Judul webinar Live Sharing wajib diisi.');
        }

        if ($waktuSelesai->lte($waktuMulai)) {
            throw new DomainException('Waktu selesai harus lebih akhir dari waktu mulai.');
        }

        if ($kuotaMaksimal < 1) {
            throw new DomainException('Kuota maksimal peserta minimal 1 orang.');
        }

        $resolvedZoom = ($linkZoom !== null && trim($linkZoom) !== '')
            ? trim($linkZoom)
            : 'https://zoom.us/j/'.random_int(10000000000, 99999999999).'?pwd='.Str::random(12);

        return LiveSharing::query()->create([
            'mentor_id' => $mentor->id,
            'judul' => trim($judul),
            'deskripsi' => $deskripsi !== null ? trim($deskripsi) : null,
            'jenjang' => $jenjang !== null ? trim($jenjang) : null,
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'link_zoom' => $resolvedZoom,
            'kuota_maksimal' => $kuotaMaksimal,
            'status' => LiveSharingStatus::Upcoming,
        ]);
    }

    /**
     * Pendaftaran peserta webinar LIVE_SHARING dengan atomic quota lock (Flowchart D14).
     *
     * @throws DomainException
     */
    public function registerParticipant(
        LiveSharing $liveSharing,
        string $namaPeserta,
        string $email,
        ?string $noWa = null,
        ?User $user = null,
    ): LiveSharingPeserta {
        $normalizedEmail = strtolower(trim($email));
        $trimmedName = trim($namaPeserta);

        if ($trimmedName === '' || $normalizedEmail === '') {
            throw new DomainException('Nama peserta dan email wajib diisi.');
        }

        return DB::transaction(function () use ($liveSharing, $trimmedName, $normalizedEmail, $noWa, $user): LiveSharingPeserta {
            /** @var LiveSharing $lockedSession */
            $lockedSession = LiveSharing::query()
                ->whereKey($liveSharing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedSession->status, [LiveSharingStatus::Upcoming, LiveSharingStatus::Live], true)) {
                throw new DomainException('Pendaftaran untuk sesi Live Sharing ini sudah ditutup.');
            }

            $alreadyRegistered = LiveSharingPeserta::query()
                ->where('live_sharing_id', $lockedSession->id)
                ->where('email', $normalizedEmail)
                ->exists();

            if ($alreadyRegistered) {
                throw new DomainException('Email ini sudah terdaftar pada sesi Live Sharing tersebut.');
            }

            $currentCount = LiveSharingPeserta::query()
                ->where('live_sharing_id', $lockedSession->id)
                ->count();

            if ($currentCount >= $lockedSession->kuota_maksimal) {
                throw new DomainException('Kuota peserta Live Sharing sudah penuh.');
            }

            return LiveSharingPeserta::query()->create([
                'live_sharing_id' => $lockedSession->id,
                'user_id' => $user?->id,
                'nama_peserta' => $trimmedName,
                'email' => $normalizedEmail,
                'no_wa' => $noWa !== null ? trim($noWa) : null,
                'registered_at' => now(),
            ]);
        });
    }
}