<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\PembayaranStatus;
use App\Models\Pembayaran;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.app')]
#[Title('Rekap Keuangan & Laporan CSV — Admin Bimbel Aqila')]
class LaporanKeuanganPage extends Component
{
    public string $startDate = '';

    public string $endDate = '';

    public string $statusFilter = 'ALL';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->endOfMonth()->format('Y-m-d');
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = $this->baseQuery()->get();
        $filename = 'laporan-keuangan-aqila-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar Excel Windows membaca format karakter & kolom dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Pendaftaran',
                'External ID',
                'Nama Siswa',
                'Nama Orang Tua',
                'Paket Belajar',
                'Metode Pembayaran',
                'Channel',
                'Biaya Kelas (Rp)',
                'Biaya Transport (Rp)',
                'Total Tagihan (Rp)',
                'Status Pembayaran',
                'Waktu Lunas',
            ]);

            foreach ($rows as $row) {
                $pendaftaran = $row->pendaftaran;
                fputcsv($handle, [
                    $this->sanitizeCsvCell((string) ($pendaftaran?->kode_pendaftaran ?? '-')),
                    $this->sanitizeCsvCell((string) ($row->external_id ?? '-')),
                    $this->sanitizeCsvCell((string) ($pendaftaran?->nama_siswa ?? '-')),
                    $this->sanitizeCsvCell((string) ($pendaftaran?->nama_ortu ?? '-')),
                    $this->sanitizeCsvCell((string) ($pendaftaran?->paketBelajar?->nama_paket ?? '-')),
                    $this->sanitizeCsvCell((string) ($row->payment_method ?? '-')),
                    $this->sanitizeCsvCell((string) ($row->payment_channel ?? '-')),
                    (int) round((float) ($pendaftaran?->biaya_kelas ?? 0)),
                    (int) round((float) ($pendaftaran?->biaya_transport ?? 0)),
                    (int) round((float) $row->amount),
                    $row->status->label(),
                    $row->paid_at?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Cegah CSV Formula Injection (=, +, -, @) saat dibuka di Microsoft Excel.
     */
    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }

    /**
     * @return Builder<Pembayaran>
     */
    private function baseQuery(): Builder
    {
        return Pembayaran::query()
            ->with(['pendaftaran.paketBelajar'])
            ->when($this->startDate !== '', fn (Builder $q) => $q->whereDate('created_at', '>=', $this->startDate))
            ->when($this->endDate !== '', fn (Builder $q) => $q->whereDate('created_at', '<=', $this->endDate))
            ->when($this->statusFilter !== 'ALL', fn (Builder $q) => $q->where('status', $this->statusFilter))
            ->latest('id');
    }

    public function render(): View
    {
        $pembayarans = $this->baseQuery()->get();

        $paidItems = $pembayarans->where('status', PembayaranStatus::Paid);
        $pendingItems = $pembayarans->where('status', PembayaranStatus::Pending);

        return view('livewire.admin.laporan-keuangan-page', [
            'pembayarans' => $pembayarans,
            'totalOmzetLunas' => (float) $paidItems->sum('amount'),
            'totalTransaksiLunas' => $paidItems->count(),
            'totalMenungguBayar' => (float) $pendingItems->sum('amount'),
            'totalTransaksiPending' => $pendingItems->count(),
            'statusOptions' => PembayaranStatus::cases(),
        ]);
    }
}