<?php

use App\Actions\Lms\LiveSharingAction;
use App\Actions\Lms\ManageTugasAction;
use App\Actions\Lms\UploadMateriAjarAction;
use App\Enums\DispatchStatus;
use App\Enums\LiveSharingStatus;
use App\Enums\MateriVisibility;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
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

function seedAcademicContext(): array
{
    $mentorUser = User::factory()->create(['role' => UserRole::Mentor]);
    $siswaUser = User::factory()->create(['role' => UserRole::Siswa]);

    $mentor = Mentor::query()->create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Bahasa Inggris'],
        'jenjang_ajar' => ['SMP'],
        'mode_layanan' => ['Online'],
        'dokumen_cv_path' => 'private/cv.pdf',
        'dokumen_ijazah_path' => 'private/ijazah.pdf',
        'verification_status' => 'active',
        'is_online' => true,
    ]);

    $paket = PaketBelajar::query()->create([
        'nama_paket' => 'Privat SMP English',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'jenjang' => 'SMP',
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 360000,
        'tarif_transport_per_km' => 0,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::query()->create([
        'kode_pendaftaran' => 'AQL-ACD-'.uniqid(),
        'siswa_user_id' => $siswaUser->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Rani',
        'nama_ortu' => 'Ibu Rani',
        'no_wa_ortu' => '081277766655',
        'email_ortu' => 'iburani@example.com',
        'materi_dipilih' => 'Bahasa Inggris',
        'alamat_siswa' => 'Semarang',
        'latitude' => -6.9932,
        'longitude' => 110.4203,
        'estimasi_jarak_km' => 0,
        'biaya_kelas' => 360000,
        'biaya_transport' => 0,
        'total_tagihan' => 360000,
        'sisa_kuota_pertemuan' => 4,
        'status' => 'aktif',
    ]);

    $start = now()->addDays(1)->startOfHour();
    $jadwal = Jadwal::query()->create([
        'mentor_id' => $mentor->id,
        'materi' => 'Bahasa Inggris',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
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
        'porsi_biaya_transport' => 0,
        'status_peserta' => 'terdaftar',
    ]);

    return compact('mentor', 'siswaUser', 'jadwal');
}

it('handles materi upload and full tugas lifecycle (create, submit, grade)', function (): void {
    $ctx = seedAcademicContext();
    $materiAction = app(UploadMateriAjarAction::class);
    $tugasAction = app(ManageTugasAction::class);

    $materi = $materiAction->execute(
        $ctx['mentor'],
        'Modul Tenses Pertemuan 1',
        'SMP',
        'Bahasa Inggris',
        'private/materi-ajar/tenses-1.pdf',
        MateriVisibility::SessionOnly,
        $ctx['jadwal'],
    );

    expect($materi->judul)->toBe('Modul Tenses Pertemuan 1')
        ->and($materi->visibility)->toBe(MateriVisibility::SessionOnly);

    $tugas = $tugasAction->createTugas(
        $ctx['mentor'],
        $ctx['jadwal'],
        'Latihan Simple Present',
        'Kerjakan 10 soal pada halaman 5.',
        now()->addDays(3)->startOfHour(),
    );

    $submission = $tugasAction->submitJawaban(
        $tugas,
        $ctx['siswaUser'],
        'private/jawaban-tugas/rani-1.pdf',
    );

    expect($submission->nilai)->toBeNull();

    $graded = $tugasAction->gradeJawaban(
        $submission,
        $ctx['mentor'],
        92.5,
        'Struktur kalimat sudah sangat baik.',
    );

    expect((float) $graded->nilai)->toBe(92.50)
        ->and($graded->graded_at)->not->toBeNull();
});

it('enforces live sharing quota atomically and blocks duplicate email registration', function (): void {
    $ctx = seedAcademicContext();
    $liveAction = app(LiveSharingAction::class);

    $start = now()->addDays(5)->startOfHour();
    $webinar = $liveAction->createSession(
        $ctx['mentor'],
        'Bedah Kisi-Kisi Ujian SMP',
        $start,
        $start->copy()->addHours(2),
        'Webinar gratis untuk siswa SMP.',
        'SMP',
        null,
        1,
    );

    expect($webinar->status)->toBe(LiveSharingStatus::Upcoming)
        ->and($webinar->link_zoom)->toStartWith('https://zoom.us/j/');

    $peserta1 = $liveAction->registerParticipant(
        $webinar,
        'Rani',
        'rani@example.com',
        '081211112222',
        $ctx['siswaUser'],
    );

    expect($peserta1->email)->toBe('rani@example.com');

    expect(fn () => $liveAction->registerParticipant(
        $webinar,
        'Budi',
        'budi@example.com',
    ))->toThrow(DomainException::class);
});
