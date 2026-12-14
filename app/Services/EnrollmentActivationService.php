<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class EnrollmentActivationService
{
    public function __construct(
        private readonly HaversineMatcherService $matcher
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function activatePaidEnrollment(
        int $pendaftaranId,
        int $pembayaranId,
        Carbon $firstSessionStart
    ): array {
        return DB::transaction(function () use ($pendaftaranId, $pembayaranId, $firstSessionStart) {
            $pendaftaran = DB::table('pendaftarans')
                ->where('id', $pendaftaranId)
                ->lockForUpdate()
                ->first();

            if (! $pendaftaran) {
                throw new RuntimeException('Data pendaftaran tidak ditemukan.');
            }

            if (in_array($pendaftaran->status, ['lunas_mencari_mentor', 'berjalan', 'selesai'], true)) {
                return [
                    'already_processed' => true,
                    'kode_pendaftaran' => $pendaftaran->kode_pendaftaran,
                ];
            }

            $paket = DB::table('paket_belajars')->where('id', $pendaftaran->paket_belajar_id)->first();

            // 1. Update status pembayaran menjadi PAID
            DB::table('pembayarans')
                ->where('id', $pembayaranId)
                ->update([
                    'status' => 'PAID',
                    'paid_at' => now(),
                    'updated_at' => now(),
                ]);

            // 2. Buat atau ambil akun User Siswa/Ortu (/app)
            $plainPassword = Str::upper(Str::random(4)).random_int(1000, 9999);
            $siswaUserId = $pendaftaran->siswa_user_id;

            if (! $siswaUserId) {
                $existingUser = DB::table('users')
                    ->where('email', $pendaftaran->email_ortu)
                    ->first();

                if ($existingUser) {
                    $siswaUserId = $existingUser->id;
                    $plainPassword = null;
                } else {
                    $siswaUserId = DB::table('users')->insertGetId([
                        'name' => $pendaftaran->nama_siswa.' ('.$pendaftaran->nama_ortu.')',
                        'email' => $pendaftaran->email_ortu,
                        'password' => Hash::make($plainPassword),
                        'role' => 'siswa',
                        'no_wa' => $pendaftaran->no_wa_ortu,
                        'account_status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $siswaRoleId = DB::table('roles')->where('name', 'siswa')->value('id');
                    if ($siswaRoleId) {
                        DB::table('model_has_roles')->updateOrInsert([
                            'role_id' => $siswaRoleId,
                            'model_type' => 'App\\Models\\User',
                            'model_id' => $siswaUserId,
                        ]);
                    }
                }
            }

            // 3. Tentukan kandidat Mentor #1 (mentors.id)
            $targetMentorId = $pendaftaran->selected_mentor_id;
            if (! $targetMentorId && $paket) {
                $nearest = $this->matcher->findNearestMentors(
                    $paket->jenjang,
                    $pendaftaran->materi_dipilih,
                    $paket->mode_layanan,
                    $pendaftaran->latitude ? (float) $pendaftaran->latitude : null,
                    $pendaftaran->longitude ? (float) $pendaftaran->longitude : null,
                    (float) $paket->tarif_transport_per_km
                );
                $targetMentorId = $nearest->first()->mentor_id ?? null;
            }

            // 4. Kunci slot permanen jika ada di slot_locks
            DB::table('slot_locks')
                ->where('pendaftaran_id', $pendaftaran->id)
                ->update([
                    'lock_status' => 'confirmed',
                    'updated_at' => now(),
                ]);

            // 5. Update Pendaftaran
            DB::table('pendaftarans')
                ->where('id', $pendaftaran->id)
                ->update([
                    'siswa_user_id' => $siswaUserId,
                    'status' => 'lunas_mencari_mentor',
                    'updated_at' => now(),
                ]);

            // 6. Generate Jadwal Pertemuan Ke-1 (SLA 30 Menit) & Jadwal Siswa
            $dispatchStatus = $targetMentorId ? 'menunggu_mentor' : 'eskalasi_admin';
            $jadwalId = DB::table('jadwals')->insertGetId([
                'mentor_id' => $targetMentorId,
                'materi' => $pendaftaran->materi_dipilih,
                'metode_belajar' => $paket->metode_belajar ?? 'Privat',
                'mode_layanan' => $paket->mode_layanan ?? 'HomeVisit',
                'kuota_maksimal' => $paket->kapasitas_maksimal ?? 1,
                'kuota_terisi' => 1,
                'waktu_mulai' => $firstSessionStart,
                'waktu_selesai' => $firstSessionStart->copy()->addMinutes(90),
                'rejected_mentor_ids' => json_encode([]),
                'dispatch_status' => $dispatchStatus,
                'session_status' => 'scheduled',
                'sla_expired_at' => $targetMentorId ? now()->addMinutes(30) : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $porsiTransport = ($paket && $paket->jumlah_pertemuan > 0)
                ? round((float) $pendaftaran->biaya_transport / $paket->jumlah_pertemuan, 2)
                : 0.00;

            DB::table('jadwal_siswas')->insert([
                'jadwal_id' => $jadwalId,
                'pendaftaran_id' => $pendaftaran->id,
                'siswa_user_id' => $siswaUserId,
                'porsi_biaya_transport' => $porsiTransport,
                'status_peserta' => 'terdaftar',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'already_processed' => false,
                'kode_pendaftaran' => $pendaftaran->kode_pendaftaran,
                'siswa_email' => $pendaftaran->email_ortu,
                'plain_password' => $plainPassword,
                'jadwal_id' => $jadwalId,
                'dispatch_status' => $dispatchStatus,
                'assigned_mentor' => $targetMentorId,
            ];
        });
    }
}
