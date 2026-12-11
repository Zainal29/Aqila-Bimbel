<?php

declare(strict_types=1);

namespace App\Actions\Booking;

use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SessionStatus;
use App\Enums\SlotLockStatus;
use App\Enums\VerificationStatus;
use App\Models\Jadwal;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\SlotLock;
use App\Services\GeoMatchingService;
use App\Services\XenditService;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LockSlotAndCreateInvoiceAction
{
    public function __construct(
        private readonly GeoMatchingService $geoMatchingService,
        private readonly XenditService $xenditService,
    ) {}

    /**
     * @param  array{
     *     nama_siswa: string,
     *     nama_ortu: string,
     *     no_wa_ortu: string,
     *     email_ortu: string,
     *     materi_dipilih: string,
     *     alamat_siswa?: string|null,
     *     latitude: float|string,
     *     longitude: float|string,
     *     waktu_mulai?: string|\DateTimeInterface|null,
     *     selected_mentor_id?: int|null,
     *     payment_mode?: string
     * }  $data
     * @return array{
     *     pendaftaran: Pendaftaran,
     *     pembayaran: Pembayaran|null,
     *     slot_lock: SlotLock|null,
     *     waiting_list: bool,
     *     is_manual_payment: bool
     * }
     */
    public function execute(PaketBelajar $paket, array $data): array
    {
        $hasSchedule = ! empty($data['waktu_mulai']);
        $waktuMulai = $hasSchedule ? CarbonImmutable::parse($data['waktu_mulai']) : null;
        $leadTimeHours = (int) config('bimbel.booking_lead_time_hours', 12);

        if ($waktuMulai !== null && $waktuMulai->lt(now()->addHours($leadTimeHours))) {
            throw new DomainException("Sesi pertama minimal dijadwalkan {$leadTimeHours} jam dari sekarang.");
        }

        $waktuSelesai = $waktuMulai?->addMinutes(90);
        $studentLat = (float) $data['latitude'];
        $studentLng = (float) $data['longitude'];
        $paymentMode = ($data['payment_mode'] ?? 'xendit') === 'manual' ? 'manual' : 'xendit';

        return DB::transaction(function () use (
            $paket, $data,
            $hasSchedule, $waktuMulai,
            $waktuSelesai, $studentLat,
            $studentLng, $paymentMode,
        ): array {
            $kodePendaftaran = 'AQL-'.strtoupper(Str::random(8));
            $biayaKelas = (float) $paket->harga_paket;

            // Alur Simpel Baru: Ortu hanya pilih paket & lokasi (jadwal ditentukan Admin/Mentor pasca-bayar)
            if (! $hasSchedule) {
                $nearest = $this->geoMatchingService->findMatchingMentors($studentLat,
                    $studentLng, $data['materi_dipilih'],
                    $paket->jenjang->value, $paket->mode_layanan,
                )->first();

                $distanceKm = $nearest !== null ? (float) $nearest['distance_km'] : 0.0;
                $transport = $nearest !== null
                    ? $this->geoMatchingService->calculateTransportFee($distanceKm, $paket)
                    : ['total' => 0.0];

                $biayaTransport = (float) $transport['total'];
                $totalTagihan = $biayaKelas + $biayaTransport;

                $pendaftaran = Pendaftaran::create([
                    'kode_pendaftaran' => $kodePendaftaran,
                    'siswa_user_id' => null,
                    'paket_belajar_id' => $paket->id,
                    'selected_mentor_id' => $nearest !== null ? $nearest['mentor']->id : null,
                    'nama_siswa' => $data['nama_siswa'],
                    'nama_ortu' => $data['nama_ortu'],
                    'no_wa_ortu' => $data['no_wa_ortu'],
                    'email_ortu' => $data['email_ortu'],
                    'materi_dipilih' => $data['materi_dipilih'],
                    'alamat_siswa' => $data['alamat_siswa'] ?? null,
                    'latitude' => $studentLat,
                    'longitude' => $studentLng,
                    'estimasi_jarak_km' => $distanceKm,
                    'biaya_kelas' => $biayaKelas,
                    'biaya_transport' => $biayaTransport,
                    'total_tagihan' => $totalTagihan,
                    'sisa_kuota_pertemuan' => $paket->jumlah_pertemuan,
                    'status' => PendaftaranStatus::MenungguBayar,
                ]);

                $lockMinutes = (int) config('bimbel.slot_lock_minutes', 60);
                $expiresAt = now()->addMinutes($lockMinutes);

                $pembayaran = $paymentMode === 'manual'
                    ? $this->issueManualPayment($pendaftaran)
                    : $this->issueXenditInvoice($pendaftaran, $paket, $lockMinutes, $expiresAt);

                return [
                    'pendaftaran' => $pendaftaran,
                    'pembayaran' => $pembayaran,
                    'slot_lock' => null,
                    'waiting_list' => false,
                    'is_manual_payment' => $paymentMode === 'manual',
                ];
            }

            // Alur Terjadwal (Kompatibel dengan booking langsung & test suite)
            $matched = $this->findAvailableMentor(
                $paket, $data['materi_dipilih'],
                $studentLat, $studentLng,
                $waktuMulai, $waktuSelesai,
                isset($data['selected_mentor_id']) ? (int) $data['selected_mentor_id'] : null,
            );

            if ($matched === null) {
                $pendaftaran = Pendaftaran::create([
                    'kode_pendaftaran' => $kodePendaftaran,
                    'siswa_user_id' => null,
                    'paket_belajar_id' => $paket->id,
                    'selected_mentor_id' => null,
                    'nama_siswa' => $data['nama_siswa'],
                    'nama_ortu' => $data['nama_ortu'],
                    'no_wa_ortu' => $data['no_wa_ortu'],
                    'email_ortu' => $data['email_ortu'],
                    'materi_dipilih' => $data['materi_dipilih'],
                    'alamat_siswa' => $data['alamat_siswa'] ?? null,
                    'latitude' => $studentLat,
                    'longitude' => $studentLng,
                    'estimasi_jarak_km' => 0,
                    'biaya_kelas' => $biayaKelas,
                    'biaya_transport' => 0,
                    'total_tagihan' => $biayaKelas,
                    'sisa_kuota_pertemuan' => $paket->jumlah_pertemuan,
                    'status' => PendaftaranStatus::WaitingList,
                ]);

                return [
                    'pendaftaran' => $pendaftaran,
                    'pembayaran' => null,
                    'slot_lock' => null,
                    'waiting_list' => true,
                    'is_manual_payment' => $paymentMode === 'manual',
                ];
            }

            /** @var Mentor $mentor */
            $mentor = $matched['mentor'];
            $distanceKm = $matched['distance_km'];
            $transport = $this->geoMatchingService->calculateTransportFee($distanceKm, $paket);

            $biayaTransport = $transport['total'];
            $totalTagihan = $biayaKelas + $biayaTransport;

            $pendaftaran = Pendaftaran::create([
                'kode_pendaftaran' => $kodePendaftaran,
                'siswa_user_id' => null,
                'paket_belajar_id' => $paket->id,
                'selected_mentor_id' => $mentor->id,
                'nama_siswa' => $data['nama_siswa'],
                'nama_ortu' => $data['nama_ortu'],
                'no_wa_ortu' => $data['no_wa_ortu'],
                'email_ortu' => $data['email_ortu'],
                'materi_dipilih' => $data['materi_dipilih'],
                'alamat_siswa' => $data['alamat_siswa'] ?? null,
                'latitude' => $studentLat,
                'longitude' => $studentLng,
                'estimasi_jarak_km' => $distanceKm,
                'biaya_kelas' => $biayaKelas,
                'biaya_transport' => $biayaTransport,
                'total_tagihan' => $totalTagihan,
                'sisa_kuota_pertemuan' => $paket->jumlah_pertemuan,
                'status' => PendaftaranStatus::MenungguBayar,
            ]);

            $lockMinutes = (int) config('bimbel.slot_lock_minutes', 60);
            $expiresAt = now()->addMinutes($lockMinutes);

            $slotLock = SlotLock::create([
                'pendaftaran_id' => $pendaftaran->id,
                'mentor_id' => $mentor->id,
                'waktu_mulai' => $waktuMulai,
                'waktu_selesai' => $waktuSelesai,
                'lock_status' => SlotLockStatus::SoftLocked,
                'expires_at' => $expiresAt,
            ]);

            $pembayaran = $paymentMode === 'manual'
                ? $this->issueManualPayment($pendaftaran)
                : $this->issueXenditInvoice($pendaftaran, $paket, $lockMinutes, $expiresAt);

            return [
                'pendaftaran' => $pendaftaran,
                'pembayaran' => $pembayaran,
                'slot_lock' => $slotLock,
                'waiting_list' => false,
                'is_manual_payment' => $paymentMode === 'manual',
            ];
        });
    }

    public function recreateInvoice(Pendaftaran $pendaftaran, string $ipAddress): Pembayaran
    {
        $maxAttempts = (int) config('bimbel.invoice_recreation_max_per_hour', 3);
        $rateKey = "recreate-invoice:{$pendaftaran->id}:{$ipAddress}";

        if (RateLimiter::tooManyAttempts($rateKey, $maxAttempts)) {
            throw new DomainException('Batas pembuatan ulang invoice tercapai (maksimal 3 kali per jam).');
        }

        RateLimiter::hit($rateKey, 3600);

        return DB::transaction(function () use ($pendaftaran): Pembayaran {
            $lockedPendaftaran = Pendaftaran::query()
                ->with(['paketBelajar', 'slotLock'])
                ->whereKey($pendaftaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pendingPembayaran = Pembayaran::query()
                ->where('pendaftaran_id', $lockedPendaftaran->id)
                ->where('status', PembayaranStatus::Pending)
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if ($pendingPembayaran !== null) {
                if (! str_starts_with($pendingPembayaran->xendit_invoice_id, 'MANUAL-')) {
                    $this->xenditService->expireInvoice($pendingPembayaran->xendit_invoice_id);
                }

                $pendingPembayaran->update([
                    'status' => PembayaranStatus::Expired,
                    'expired_at' => now(),
                ]);
            }

            $lockMinutes = (int) config('bimbel.slot_lock_minutes', 60);
            $expiresAt = now()->addMinutes($lockMinutes);

            if ($lockedPendaftaran->slotLock !== null) {
                $lockedPendaftaran->slotLock->update([
                    'lock_status' => SlotLockStatus::SoftLocked,
                    'expires_at' => $expiresAt,
                ]);
            }

            $lockedPendaftaran->update([
                'status' => PendaftaranStatus::MenungguBayar,
            ]);

            return $this->issueXenditInvoice(
                $lockedPendaftaran, $lockedPendaftaran->paketBelajar,
                $lockMinutes, $expiresAt,
            );
        });
    }

    /**
     * @return array{mentor: Mentor, distance_km: float}|null
     */
    private function findAvailableMentor(
        PaketBelajar $paket,
        string $materi,
        float $studentLat,
        float $studentLng,
        CarbonImmutable $waktuMulai,
        CarbonImmutable $waktuSelesai,
        ?int $selectedMentorId,
    ): ?array {
        if ($selectedMentorId !== null) {
            $mentor = Mentor::query()
                ->with('lokasi')
                ->whereKey($selectedMentorId)
                ->lockForUpdate()
                ->first();

            if (
                $mentor === null
                || $mentor->verification_status !== VerificationStatus::Active
                || ! $mentor->is_online
                || $mentor->lokasi === null
            ) {
                return null;
            }

            if ($this->hasSlotOrJadwalConflict($mentor->id, $waktuMulai, $waktuSelesai)) {
                return null;
            }

            $distanceKm = $this->geoMatchingService->haversineDistanceKm(
                $studentLat,
                $studentLng,
                (float) $mentor->lokasi->latitude,
                (float) $mentor->lokasi->longitude,
            );

            if ($distanceKm > (float) $mentor->lokasi->radius_km) {
                return null;
            }

            return [
                'mentor' => $mentor,
                'distance_km' => $distanceKm,
            ];
        }

        $candidates = $this->geoMatchingService->findMatchingMentors($studentLat,
            $studentLng, $materi,
            $paket->jenjang->value, $paket->mode_layanan,
        );

        foreach ($candidates as $candidate) {
            $lockedMentor = Mentor::query()
                ->with('lokasi')
                ->whereKey($candidate['mentor']->id)
                ->lockForUpdate()
                ->first();

            if ($lockedMentor === null || ! $lockedMentor->is_online) {
                continue;
            }

            if (! $this->hasSlotOrJadwalConflict($lockedMentor->id, $waktuMulai, $waktuSelesai)) {
                return [
                    'mentor' => $lockedMentor,
                    'distance_km' => $candidate['distance_km'],
                ];
            }
        }

        return null;
    }

    private function hasSlotOrJadwalConflict(int $mentorId, CarbonImmutable $waktuMulai, CarbonImmutable $waktuSelesai): bool
    {
        $slotConflict = SlotLock::query()
            ->where('mentor_id', $mentorId)
            ->where(function ($query): void {
                $query->where('lock_status', SlotLockStatus::Permanent)
                    ->orWhere(function ($sub): void {
                        $sub->where('lock_status', SlotLockStatus::SoftLocked)
                            ->where('expires_at', '>', now());
                    });
            })
            ->where('waktu_mulai', '<', $waktuSelesai)
            ->where('waktu_selesai', '>', $waktuMulai)
            ->lockForUpdate()
            ->exists();

        if ($slotConflict) {
            return true;
        }

        return Jadwal::query()
            ->where('mentor_id', $mentorId)
            ->whereNotIn('session_status', [
                SessionStatus::Selesai->value,
                SessionStatus::BatalMentor->value,
                SessionStatus::BatalSiswa->value,
            ])
            ->where('waktu_mulai', '<', $waktuSelesai)
            ->where('waktu_selesai', '>', $waktuMulai)
            ->lockForUpdate()
            ->exists();
    }

    private function issueManualPayment(Pendaftaran $pendaftaran): Pembayaran
    {
        $externalId = $pendaftaran->kode_pendaftaran.'-MAN';

        return Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'xendit_invoice_id' => 'MANUAL-'.$externalId,
            'external_id' => $externalId,
            'invoice_url' => '',
            'payment_method' => 'MANUAL_TRANSFER',
            'payment_channel' => 'ADMIN_CONFIRMATION',
            'amount' => $pendaftaran->total_tagihan,
            'status' => PembayaranStatus::Pending,
            'expired_at' => now()->addHours(24),
        ]);
    }

    private function issueXenditInvoice(
        Pendaftaran $pendaftaran,
        PaketBelajar $paket,
        int $lockMinutes,
        \DateTimeInterface $expiresAt,
    ): Pembayaran {
        $externalId = $pendaftaran->kode_pendaftaran.'-'.Str::upper(Str::random(4));

        $invoice = $this->xenditService->createInvoice([
            'external_id' => $externalId,
            'amount' => (int) round((float) $pendaftaran->total_tagihan),
            'payer_email' => $pendaftaran->email_ortu,
            'description' => "Pembayaran {$paket->nama_paket} ({$pendaftaran->kode_pendaftaran})",
            'invoice_duration' => $lockMinutes * 60,
            'customer' => [
                'given_names' => $pendaftaran->nama_ortu,
                'email' => $pendaftaran->email_ortu,
                'mobile_number' => $pendaftaran->no_wa_ortu,
            ],
        ]);

        return Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'xendit_invoice_id' => (string) ($invoice['id'] ?? $externalId),
            'external_id' => (string) ($invoice['external_id'] ?? $externalId),
            'invoice_url' => (string) ($invoice['invoice_url'] ?? ''),
            'amount' => $pendaftaran->total_tagihan,
            'status' => PembayaranStatus::Pending,
            'expired_at' => $expiresAt,
        ]);
    }
}
