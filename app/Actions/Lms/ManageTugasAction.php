<?php

declare(strict_types=1);

namespace App\Actions\Lms;

use App\Models\Jadwal;
use App\Models\Mentor;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use App\Models\User;
use BackedEnum;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ManageTugasAction
{
    /**
     * Buat tugas baru pada jadwal kelas oleh Mentor pengampu (Flowchart C19).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function createTugas(
        Mentor $mentor,
        Jadwal $jadwal,
        string $judul,
        string $instruksi,
        ?CarbonInterface $deadline = null,
    ): Tugas {
        $this->ensureActiveMentor($mentor);

        if ($jadwal->mentor_id !== $mentor->id) {
            throw new AuthorizationException('Anda bukan mentor pengampu pada jadwal ini.');
        }

        if (trim($judul) === '' || trim($instruksi) === '') {
            throw new DomainException('Judul dan instruksi tugas wajib diisi.');
        }

        if ($deadline !== null && $deadline->lte(now())) {
            throw new DomainException('Deadline tugas harus berada di masa mendatang.');
        }

        return Tugas::query()->create([
            'mentor_id' => $mentor->id,
            'jadwal_id' => $jadwal->id,
            'judul' => trim($judul),
            'instruksi' => trim($instruksi),
            'deadline' => $deadline,
        ]);
    }

    /**
     * Siswa mengunggah jawaban tugas (Flowchart D12).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function submitJawaban(
        Tugas $tugas,
        User $siswa,
        UploadedFile|string $fileJawaban,
    ): PengumpulanTugas {
        $isEnrolled = $tugas->jadwal()
            ->whereHas('jadwalSiswas', fn ($query) => $query->where('siswa_user_id', $siswa->id))
            ->exists();

        if (! $isEnrolled) {
            throw new AuthorizationException('Anda tidak terdaftar pada sesi kelas untuk tugas ini.');
        }

        if ($tugas->deadline !== null && now()->gt($tugas->deadline)) {
            throw new DomainException('Batas waktu pengumpulan tugas telah berakhir.');
        }

        if ($fileJawaban instanceof UploadedFile) {
            $disk = (string) config('bimbel.private_disk', 'private');
            $storedPath = $fileJawaban->store('jawaban-tugas', $disk);
        } else {
            $storedPath = trim($fileJawaban);
            if ($storedPath === '') {
                throw new DomainException('File jawaban wajib dilampirkan.');
            }
        }

        return DB::transaction(function () use ($tugas, $siswa, $storedPath): PengumpulanTugas {
            $existing = PengumpulanTugas::query()
                ->where('tugas_id', $tugas->id)
                ->where('siswa_user_id', $siswa->id)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                if ($existing->graded_at !== null) {
                    throw new DomainException('Jawaban yang sudah dinilai mentor tidak dapat diubah.');
                }

                $existing->update([
                    'file_jawaban_path' => $storedPath,
                    'submitted_at' => now(),
                ]);

                return $existing->fresh();
            }

            return PengumpulanTugas::query()->create([
                'tugas_id' => $tugas->id,
                'siswa_user_id' => $siswa->id,
                'file_jawaban_path' => $storedPath,
                'submitted_at' => now(),
            ]);
        });
    }

    /**
     * Mentor memberikan nilai (0-100) dan feedback pada jawaban siswa (Flowchart C19).
     *
     * @throws AuthorizationException
     * @throws DomainException
     */
    public function gradeJawaban(
        PengumpulanTugas $pengumpulan,
        Mentor $mentor,
        float $nilai,
        ?string $feedback = null,
    ): PengumpulanTugas {
        $this->ensureActiveMentor($mentor);

        $pengumpulan->loadMissing('tugas');
        if ($pengumpulan->tugas->mentor_id !== $mentor->id) {
            throw new AuthorizationException('Anda tidak berhak menilai tugas dari mentor lain.');
        }

        if ($nilai < 0 || $nilai > 100) {
            throw new DomainException('Nilai tugas harus berada di antara 0 hingga 100.');
        }

        $pengumpulan->update([
            'nilai' => round($nilai, 2),
            'feedback_mentor' => $feedback !== null ? trim($feedback) : null,
            'graded_at' => now(),
        ]);

        return $pengumpulan->fresh();
    }

    private function ensureActiveMentor(Mentor $mentor): void
    {
        $status = $mentor->verification_status instanceof BackedEnum
            ? $mentor->verification_status->value
            : (string) $mentor->verification_status;

        if ($status !== 'active') {
            throw new AuthorizationException('Hanya mentor terverifikasi (active) yang dapat mengelola tugas.');
        }
    }
}