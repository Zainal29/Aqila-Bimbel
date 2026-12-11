<?php

namespace App\Actions\Lms;

use App\Enums\LaporanStatus;
use App\Models\Laporan;
use App\Models\Pendaftaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GenerateRaporPdfAction
{
    public function execute(
        int $pendaftaranId,
        string $periode,
        float $rataRataNilai,
        int $totalHadir,
        string $catatanAkhir,
        bool $publishToStudent = true
    ): Laporan {
        return DB::transaction(function () use (
            $pendaftaranId,
            $periode,
            $rataRataNilai,
            $totalHadir,
            $catatanAkhir,
            $publishToStudent
        ): Laporan {
            /** @var Pendaftaran $pendaftaran */
            $pendaftaran = Pendaftaran::with(['paketBelajar', 'selectedMentor.user'])
                ->findOrFail($pendaftaranId);

            $laporan = Laporan::updateOrCreate(
                [
                    'pendaftaran_id' => $pendaftaran->id,
                    'periode' => $periode,
                ],
                [
                    'siswa_user_id' => $pendaftaran->siswa_user_id,
                    'rata_rata_nilai' => round($rataRataNilai, 2),
                    'total_hadir' => $totalHadir,
                    'catatan_akhir' => $catatanAkhir,
                    'status' => $publishToStudent ? LaporanStatus::Published : LaporanStatus::Draft,
                    'published_at' => $publishToStudent ? now() : null,
                ]
            );

            $pdf = Pdf::loadView('pdf.rapor-siswa', [
                'laporan' => $laporan,
                'pendaftaran' => $pendaftaran,
                'generatedAt' => now(),
            ]);

            $filePath = "rapor/{$pendaftaran->id}/rapor-{$periode}.pdf";
            Storage::disk('private')->put($filePath, $pdf->output());

            $laporan->update(['file_pdf_path' => $filePath]);

            return $laporan->fresh();
        });
    }
}
