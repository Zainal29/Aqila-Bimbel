<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SessionOperationsService
{
    public function __construct(
        private readonly HaversineMatcherService $matcher
    ) {}

    /**
     * Mentor merespons order masuk sebelum SLA 30 menit habis.
     *
     * @return array<string, mixed>
     */
    public function respondToDispatch(int $jadwalId, int $mentorId, bool $accept): array
    {
        return DB::transaction(function () use ($jadwalId, $mentorId, $accept) {
            $jadwal = DB::table('jadwals')->where('id', $jadwalId)->lockForUpdate()->first();
            if (! $jadwal || (int) $jadwal->mentor_id !== $mentorId) {
                throw new RuntimeException('Jadwal tidak valid atau bukan milik mentor ini.');
            }

            if ($jadwal->dispatch_status !== 'menunggu_mentor') {
                throw new RuntimeException('Status order sudah berubah: '.$jadwal->dispatch_status);
            }

            if ($accept) {
                if ($jadwal->sla_expired_at && now()->greaterThan(Carbon::parse($jadwal->sla_expired_at))) {
                    throw new RuntimeException('Batas waktu SLA 30 menit telah habis.');
                }

                DB::table('jadwals')->where('id', $jadwalId)->update([
                    'dispatch_status' => 'diterima',
                    'sla_expired_at' => null,
                    'updated_at' => now(),
                ]);

                DB::table('pendaftarans')
                    ->whereIn('id', DB::table('jadwal_siswas')->where('jadwal_id', $jadwalId)->pluck('pendaftaran_id'))
                    ->update(['status' => 'berjalan', 'updated_at' => now()]);

                return ['status' => 'diterima', 'jadwal_id' => $jadwalId];
            }

            // Tolak / SLA timeout -> cascade ke mentor terdekat berikutnya
            $rejected = json_decode($jadwal->rejected_mentor_ids ?? '[]', true);
            $rejected[] = $mentorId;
            $rejected = array_values(array_unique($rejected));

            $pendaftaran = DB::table('pendaftarans')
                ->join('jadwal_siswas', 'jadwal_siswas.pendaftaran_id', '=', 'pendaftarans.id')
                ->join('paket_belajars', 'paket_belajars.id', '=', 'pendaftarans.paket_belajar_id')
                ->where('jadwal_siswas.jadwal_id', $jadwalId)
                ->select('pendaftarans.*', 'paket_belajars.jenjang', 'paket_belajars.tarif_transport_per_km')
                ->first();

            $nextMentorId = null;
            if ($pendaftaran) {
                $candidates = $this->matcher->findNearestMentors(
                    $pendaftaran->jenjang,
                    $jadwal->materi,
                    $jadwal->mode_layanan,
                    $pendaftaran->latitude ? (float) $pendaftaran->latitude : null,
                    $pendaftaran->longitude ? (float) $pendaftaran->longitude : null,
                    (float) $pendaftaran->tarif_transport_per_km,
                    $rejected
                );
                $nextMentorId = $candidates->first()->mentor_id ?? null;
            }

            DB::table('jadwals')->where('id', $jadwalId)->update([
                'mentor_id' => $nextMentorId,
                'rejected_mentor_ids' => json_encode($rejected),
                'dispatch_status' => $nextMentorId ? 'menunggu_mentor' : 'eskalasi_admin',
                'sla_expired_at' => $nextMentorId ? now()->addMinutes(30) : null,
                'updated_at' => now(),
            ]);

            return [
                'status' => $nextMentorId ? 'reassigned' : 'eskalasi_admin',
                'next_mentor_id' => $nextMentorId,
            ];
        });
    }

    /**
     * Progres Sesi Mentor: berangkat -> tiba (<200m atau fallback foto) -> selesai (Escrow 24 jam).
     *
     * @return array<string, mixed>
     */
    public function recordSessionMilestone(
        int $jadwalId,
        int $mentorId,
        string $milestone,
        float $lat,
        float $lng,
        ?string $fallbackPhotoPath = null,
        ?string $catatanMateri = null,
        ?string $fotoDokumentasiPath = null
    ): array {
        return DB::transaction(function () use ($jadwalId, $mentorId, $milestone, $lat, $lng, $fallbackPhotoPath, $catatanMateri, $fotoDokumentasiPath) {
            $jadwal = DB::table('jadwals')->where('id', $jadwalId)->lockForUpdate()->first();
            if (! $jadwal || (int) $jadwal->mentor_id !== $mentorId) {
                throw new RuntimeException('Akses jadwal ditolak.');
            }

            $peserta = DB::table('jadwal_siswas')
                ->join('pendaftarans', 'pendaftarans.id', '=', 'jadwal_siswas.pendaftaran_id')
                ->join('paket_belajars', 'paket_belajars.id', '=', 'pendaftarans.paket_belajar_id')
                ->where('jadwal_siswas.jadwal_id', $jadwalId)
                ->select(
                    'jadwal_siswas.*',
                    'pendaftarans.latitude as target_lat',
                    'pendaftarans.longitude as target_lng',
                    'pendaftarans.sisa_kuota_pertemuan',
                    'paket_belajars.harga_paket',
                    'paket_belajars.jumlah_pertemuan'
                )
                ->first();

            $distanceMeters = 0.0;
            $geofenceValid = true;
            $isFlagged = false;

            if ($jadwal->mode_layanan === 'HomeVisit' && $peserta && $peserta->target_lat && $peserta->target_lng) {
                $distanceKm = $this->matcher->calculateDistanceKm(
                    $lat,
                    $lng,
                    (float) $peserta->target_lat,
                    (float) $peserta->target_lng
                );
                $distanceMeters = round($distanceKm * 1000, 2);
                $geofenceValid = $distanceMeters <= 200.0;

                if ($milestone === 'tiba' && ! $geofenceValid) {
                    if (! $fallbackPhotoPath) {
                        throw new RuntimeException("Jarak GPS {$distanceMeters}m di luar radius 200m. Unggah foto di lokasi sebagai bukti check-in.");
                    }
                    $isFlagged = true; // Masuk antrean Flagged GPS Admin
                }
            }

            DB::table('tracking_sesis')->insert([
                'jadwal_id' => $jadwalId,
                'milestone' => $milestone,
                'mentor_lat' => $lat,
                'mentor_lng' => $lng,
                'distance_to_target_m' => $distanceMeters,
                'geofence_valid' => $geofenceValid,
                'fallback_photo_path' => $fallbackPhotoPath,
                'is_flagged' => $isFlagged,
                'recorded_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($milestone === 'selesai') {
                $completedAt = now();
                DB::table('jadwals')->where('id', $jadwalId)->update([
                    'session_status' => 'selesai',
                    'completed_at' => $completedAt,
                    'dispute_deadline' => $completedAt->copy()->addHours(24),
                    'updated_at' => $completedAt,
                ]);

                if ($peserta) {
                    // Catat absensi & potong 1 kuota pertemuan
                    DB::table('absensis')->updateOrInsert(
                        ['jadwal_id' => $jadwalId, 'siswa_user_id' => $peserta->siswa_user_id],
                        [
                            'status_hadir' => 'hadir',
                            'catatan_materi' => $catatanMateri,
                            'foto_dokumentasi_path' => $fotoDokumentasiPath,
                            'created_at' => $completedAt,
                            'updated_at' => $completedAt,
                        ]
                    );

                    DB::table('pendaftarans')
                        ->where('id', $peserta->pendaftaran_id)
                        ->where('sisa_kuota_pertemuan', '>', 0)
                        ->decrement('sisa_kuota_pertemuan');

                    // Kreditkan honor + transport ke Escrow tertahan 24 jam (payout_items)
                    $honorPerSesi = $peserta->jumlah_pertemuan > 0
                        ? round(((float) $peserta->harga_paket * 0.75) / $peserta->jumlah_pertemuan, 2)
                        : 0.00;

                    DB::table('payout_items')->updateOrInsert(
                        ['jadwal_id' => $jadwalId],
                        [
                            'mentor_id' => $mentorId,
                            'nominal_honor' => $honorPerSesi,
                            'nominal_transport' => $peserta->porsi_biaya_transport,
                            'escrow_status' => 'pending_settlement',
                            'settle_after' => $completedAt->copy()->addHours(24),
                            'created_at' => $completedAt,
                            'updated_at' => $completedAt,
                        ]
                    );
                }
            } else {
                DB::table('jadwals')->where('id', $jadwalId)->update([
                    'session_status' => $milestone,
                    'updated_at' => now(),
                ]);
            }

            return [
                'milestone' => $milestone,
                'distance_meters' => $distanceMeters,
                'geofence_valid' => $geofenceValid,
                'is_flagged_admin' => $isFlagged,
            ];
        });
    }

    /**
     * Pengajuan Reschedule / Alih Mode Cuaca oleh Siswa dengan aturan penguncian 'berangkat' & H-6 jam.
     *
     * @return array<string, mixed>
     */
    public function requestStudentScheduleChange(
        int $jadwalId,
        int $studentUserId,
        string $requestType,
        ?Carbon $waktuBaru,
        string $alasan
    ): array {
        $jadwal = DB::table('jadwals')->where('id', $jadwalId)->first();
        if (! $jadwal) {
            throw new RuntimeException('Jadwal tidak ditemukan.');
        }

        // Aturan 1: Terkunci jika mentor sudah klik 'berangkat'
        if (in_array($jadwal->session_status, ['berangkat', 'tiba', 'berlangsung', 'selesai'], true)) {
            throw new RuntimeException('Pembatalan atau reschedule terkunci karena mentor sudah dalam perjalanan / sesi berjalan.');
        }

        $hoursUntilStart = now()->diffInHours(Carbon::parse($jadwal->waktu_mulai), false);
        $isLateUnder6Hours = $hoursUntilStart < 6;

        $logId = DB::table('reschedule_logs')->insertGetId([
            'jadwal_id' => $jadwalId,
            'request_type' => $requestType, // reschedule | weather_online
            'requested_by_user_id' => $studentUserId,
            'waktu_lama' => $jadwal->waktu_mulai,
            'waktu_baru' => $waktuBaru ?? $jadwal->waktu_mulai,
            'alasan' => $alasan,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'reschedule_log_id' => $logId,
            'is_under_6_hours' => $isLateUnder6Hours,
            'warning' => $isLateUnder6Hours && $requestType === 'reschedule'
                ? 'Pengajuan kurang dari H-6 jam berisiko menghanguskan 1 kuota kecuali alasan darurat disetujui Admin.'
                : 'Pengajuan dikirim untuk persetujuan.',
        ];
    }
}
