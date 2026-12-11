<?php

use App\Actions\Reschedule\RequestRescheduleAction;
use App\Actions\Reschedule\ReviewRescheduleAction;
use App\Enums\DispatchStatus;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\RescheduleStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedJadwalForReschedule(int $hoursFromNow = 24): array
{
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $mentorUser = User::factory()->create(['role' => UserRole::Mentor]);
    $siswaUser = User::factory()->create(['role' => UserRole::Siswa]);

    $mentor = Mentor::query()->create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Matematika'],
        'jenjang_ajar' => ['SD'],
        'mode_layanan' => ['HomeVisit'],
        'dokumen_cv_path' => 'private/cv.pdf',
        'dokumen_ijazah_path' => 'private/ijazah.pdf',
        'verification_status' => 'active',
        'is_online' => true,
    ]);

    $paket = PaketBelajar::query()->create([
        'nama_paket' => 'Privat SD',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => 'SD',
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::query()->create([
        'kode_pendaftaran' => 'AQL-RES-001',
        'siswa_user_id' => $siswaUser->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Budi',
        'nama_ortu' => 'Pak Budi',
        'no_wa_ortu' => '08123456789',
        'email_ortu' => 'ortu@example.com',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Semarang',
        'latitude' => -6.9932,
        'longitude' => 110.4203,
        'estimasi_jarak_km' => 2.5,
        'biaya_kelas' => 400000,
        'biaya_transport' => 25000,
        'total_tagihan' => 425000,
        'sisa_kuota_pertemuan' => 4,
        'status' => 'aktif',
    ]);

    $start = now()->addHours($hoursFromNow)->startOfHour();
    $jadwal = Jadwal::query()->create([
        'mentor_id' => $mentor->id,
        'materi' => 'Matematika',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => $start,
        'waktu_selesai' => $start->copy()->addMinutes(90),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Scheduled,
    ]);

    JadwalSiswa::query()->create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswaUser->id,
        'porsi_biaya_transport' => 6250,
        'status_peserta' => 'terdaftar',
    ]);

    return compact('admin', 'mentorUser', 'siswaUser', 'mentor', 'jadwal');
}

it('allows student to request reschedule >= H-6h and admin to approve it', function (): void {
    $data = seedJadwalForReschedule(24);
    $requestAction = app(RequestRescheduleAction::class);
    $reviewAction = app(ReviewRescheduleAction::class);

    $newStart = now()->addDays(2)->setHour(10)->startOfHour();
    $newEnd = $newStart->copy()->addMinutes(90);

    $log = $requestAction->execute(
        $data['jadwal'],
        $data['siswaUser'],
        $newStart,
        $newEnd,
        'Anak ada agenda pemeriksaan dokter.',
    );

    expect($log->status)->toBe(RescheduleStatus::Pending)
        ->and($data['jadwal']->fresh()->session_status)->toBe(SessionStatus::ReschedulePending);

    $reviewed = $reviewAction->execute($log, $data['admin'], true);

    expect($reviewed->status)->toBe(RescheduleStatus::Approved)
        ->and($reviewed->reviewed_by_admin_id)->toBe($data['admin']->id)
        ->and($data['jadwal']->fresh()->session_status)->toBe(SessionStatus::Scheduled)
        ->and($data['jadwal']->fresh()->waktu_mulai->equalTo($newStart))->toBeTrue();
});

it('rejects reschedule request when session starts in less than 6 hours', function (): void {
    $data = seedJadwalForReschedule(4);
    $requestAction = app(RequestRescheduleAction::class);

    $newStart = now()->addDays(1)->setHour(14)->setMinute(0)->setSecond(0);

    expect(fn () => $requestAction->execute(
        $data['jadwal'],
        $data['siswaUser'],
        $newStart,
        $newStart->copy()->addMinutes(90),
        'Terlambat mengajukan.',
    ))->toThrow(DomainException::class);
});

it('restores scheduled status with original time when admin rejects reschedule', function (): void {
    $data = seedJadwalForReschedule(24);
    $originalStart = $data['jadwal']->waktu_mulai->copy();

    $requestAction = app(RequestRescheduleAction::class);
    $reviewAction = app(ReviewRescheduleAction::class);

    $newStart = now()->addDays(3)->setHour(15)->setMinute(0)->setSecond(0);
    $log = $requestAction->execute(
        $data['jadwal'],
        $data['mentorUser'],
        $newStart,
        $newStart->copy()->addMinutes(90),
        'Mentor bentrok jadwal kampus.',
    );

    $reviewed = $reviewAction->execute($log, $data['admin'], false);

    expect($reviewed->status)->toBe(RescheduleStatus::Rejected)
        ->and($data['jadwal']->fresh()->session_status)->toBe(SessionStatus::Scheduled)
        ->and($data['jadwal']->fresh()->waktu_mulai->equalTo($originalStart))->toBeTrue();
});
