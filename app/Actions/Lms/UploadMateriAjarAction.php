<?php

declare(strict_types=1);

namespace App\Actions\Lms;

use App\Enums\MateriVisibility;
use App\Models\Jadwal;
use App\Models\MateriAjar;
use App\Models\Mentor;
use BackedEnum;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;

class UploadMateriAjarAction
{
    /**
     * Upload dan simpan metadata MATERI_AJAR oleh Mentor (Flowchart C19).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function execute(
        Mentor $mentor,
        string $judul,
        string $jenjang,
        string $mapel,
        UploadedFile|string $file,
        MateriVisibility $visibility = MateriVisibility::SessionOnly,
        ?Jadwal $jadwal = null,
        ?int $paketBelajarId = null,
    ): MateriAjar {
        $this->ensureActiveMentor($mentor);

        $trimmedJudul = trim($judul);
        if ($trimmedJudul === '') {
            throw new DomainException('Judul materi wajib diisi.');
        }

        if ($jadwal !== null && $jadwal->mentor_id !== $mentor->id) {
            throw new AuthorizationException('Anda tidak berhak mengunggah materi pada jadwal mentor lain.');
        }

        if ($visibility === MateriVisibility::SessionOnly && $jadwal === null) {
            throw new DomainException('Materi dengan visibilitas session_only wajib ditautkan ke jadwal sesi.');
        }

        if ($file instanceof UploadedFile) {
            $disk = $visibility === MateriVisibility::Public
                ? 'public'
                : (string) config('bimbel.private_disk', 'private');
            $storedPath = $file->store('materi-ajar', $disk);
        } else {
            $storedPath = trim($file);
            if ($storedPath === '') {
                throw new DomainException('File materi wajib dilampirkan.');
            }
        }

        return MateriAjar::query()->create([
            'mentor_id' => $mentor->id,
            'paket_belajar_id' => $paketBelajarId,
            'jadwal_id' => $jadwal?->id,
            'judul' => $trimmedJudul,
            'jenjang' => trim($jenjang),
            'mapel' => trim($mapel),
            'file_path' => $storedPath,
            'visibility' => $visibility,
        ]);
    }

    private function ensureActiveMentor(Mentor $mentor): void
    {
        $status = $mentor->verification_status instanceof BackedEnum
            ? $mentor->verification_status->value
            : (string) $mentor->verification_status;

        if ($status !== 'active') {
            throw new AuthorizationException('Hanya mentor terverifikasi (active) yang dapat mengelola materi.');
        }
    }
}