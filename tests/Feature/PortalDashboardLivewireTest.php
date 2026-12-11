<?php

declare(strict_types=1);

use App\Enums\DispatchStatus;
use App\Enums\DisputeStatus;
use App\Enums\EscrowStatus;
use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PendaftaranStatus;
use App\Enums\RescheduleStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Livewire\Admin\DashboardPage as AdminDashboardPage;
use App\Livewire\Mentor\DashboardPage as MentorDashboardPage;
use App\Livewire\Siswa\DashboardPage as SiswaDashboardPage;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\LokasiMentor;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\PayoutItem;
use App\Models\Pendaftaran;
use App\Models\RescheduleLog;
use App\Models\SessionDispute;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    foreach (UserRole::cases() as $role) {
        Role::firstOrCreate([
            'name' => $role->value,
            'guard_name' => 'web',
        ]);
    }
});

function seedDashboardScenario(): array
{
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $admin->assignRole(UserRole::Admin->value);

    $mentorUser = User::factory()->create(['role' => UserRole::Mentor, 'name' => 'Kak Nabila']);
    $mentorUser->assignRole(UserRole::Mentor->value);

    $mentor = Mentor::create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Matematika', 'IPA'],
        'jenjang_ajar' => ['SD', 'SMP'],
        'mode_layanan' => ['HomeVisit', 'Online'],
        'dokumen_cv_path' => 'mentors/1/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/1/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 5.00,
        'rating_count' => 1,
    ]);

    LokasiMentor::create([
        'mentor_id' => $mentor->id,
        'alamat_lengkap' => 'Tembalang, Semarang',
        'latitude' => -7.05200000,
        'longitude' => 110.43900000,
        'radius_km' => 10,
    ]);

    $siswaUser = User::factory()->create(['role' => UserRole::Siswa, 'name' => 'Naufal']);
    $siswaUser->assignRole(UserRole::Siswa->value);

    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SMP Tembalang',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SMP,
        'jumlah_pertemuan' => 8,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 800000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'AQL-DEMO-001',
        'siswa_user_id' => $siswaUser->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Naufal',
        'nama_ortu' => 'Ibu Ratna',
        'no_wa_ortu' => '6281325002201',
        'email_ortu' => $siswaUser->email,
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Jl. Banjarsari, Tembalang',
        'latitude' => -7.05100000,
        'longitude' => 110.43850000,
        'estimasi_jarak_km' => 1.2,
        'biaya_kelas' => 800000,
        'biaya_transport' => 24000,
        'total_tagihan' => 824000,
        'sisa_kuota_pertemuan' => 8,
        'status' => PendaftaranStatus::Aktif,
    ]);

    $start = now()->addDays(2)->setHour(16)->startOfHour();
    $jadwal = Jadwal::create([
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

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswaUser->id,
        'porsi_biaya_transport' => 3000,
    ]);

    return compact('admin', 'mentorUser', 'mentor', 'siswaUser', 'paket', 'pendaftaran', 'jadwal');
}

test('mentor dashboard handles online toggle, materi upload, tugas creation, and session completion', function () {
    Storage::fake('private');
    $ctx = seedDashboardScenario();
    $jadwal = $ctx['jadwal'];

    Livewire::actingAs($ctx['mentorUser'])
        ->test(MentorDashboardPage::class)
        ->call('toggleOnline')
        ->assertSet('errorMessage', null)
        ->set("materiTitles.{$jadwal->id}", 'Modul Aljabar Linear')
        ->set("materiFiles.{$jadwal->id}", UploadedFile::fake()->create('aljabar.pdf', 120, 'application/pdf'))
        ->call('uploadMateri', $jadwal->id)
        ->assertSet('errorMessage', null)
        ->set("tugasTitles.{$jadwal->id}", 'Latihan Soal Persamaan')
        ->set("tugasInstructions.{$jadwal->id}", 'Kerjakan nomor 1 sampai 5')
        ->call('createTugas', $jadwal->id)
        ->assertSet('errorMessage', null)
        ->set("sessionNotes.{$jadwal->id}", 'Membahas sistem persamaan linear dua variabel')
        ->call('completeSession', $jadwal->id)
        ->assertSet('errorMessage', null);

    expect($ctx['mentor']->fresh()->is_online)->toBeFalse()
        ->and($jadwal->fresh()->session_status)->toBe(SessionStatus::Selesai)
        ->and($ctx['pendaftaran']->fresh()->sisa_kuota_pertemuan)->toBe(7)
        ->and(Tugas::where('jadwal_id', $jadwal->id)->exists())->toBeTrue()
        ->and(PayoutItem::where('jadwal_id', $jadwal->id)->first()?->escrow_status)->toBe(EscrowStatus::PendingSettlement);
});

test('siswa dashboard handles tugas submission, session rating, and 24h escrow dispute', function () {
    Storage::fake('private');
    $ctx = seedDashboardScenario();
    $jadwal = $ctx['jadwal'];

    $jadwal->update([
        'session_status' => SessionStatus::Selesai,
        'completed_at' => now(),
        'dispute_deadline' => now()->addHours(24),
    ]);

    PayoutItem::create([
        'jadwal_id' => $jadwal->id,
        'mentor_id' => $ctx['mentor']->id,
        'nominal_honor' => 100000,
        'nominal_transport' => 3000,
        'escrow_status' => EscrowStatus::PendingSettlement,
        'settle_after' => now()->addHours(24),
    ]);

    $tugas = Tugas::create([
        'jadwal_id' => $jadwal->id,
        'mentor_id' => $ctx['mentor']->id,
        'judul' => 'Latihan Harian',
        'instruksi' => 'Kumpulkan dalam format PDF',
        'deadline' => now()->addDays(2),
    ]);

    Livewire::actingAs($ctx['siswaUser'])
        ->test(SiswaDashboardPage::class)
        ->set("tugasFiles.{$tugas->id}", UploadedFile::fake()->create('jawaban.pdf', 100, 'application/pdf'))
        ->call('submitTugas', $tugas->id)
        ->assertSet('errorMessage', null)
        ->set("ratingStars.{$jadwal->id}", 4)
        ->set("ratingComments.{$jadwal->id}", 'Penjelasan mudah dipahami')
        ->call('submitRating', $jadwal->id)
        ->assertSet('errorMessage', null)
        ->set("disputeReasons.{$jadwal->id}", 'Durasi belajar kurang 20 menit dari jadwal')
        ->call('raiseDispute', $jadwal->id)
        ->assertSet('errorMessage', null);

    expect((float) $ctx['mentor']->fresh()->rating_avg)->toBe(4.50)
        ->and(SessionDispute::where('jadwal_id', $jadwal->id)->first()?->status)->toBe(DisputeStatus::Open)
        ->and(PayoutItem::where('jadwal_id', $jadwal->id)->first()?->escrow_status)->toBe(EscrowStatus::Disputed);
});

test('admin dashboard mediates frozen escrow disputes and manually reassigns escalated schedules', function () {
    $ctx = seedDashboardScenario();
    $jadwal = $ctx['jadwal'];

    $jadwal->update([
        'mentor_id' => null,
        'dispatch_status' => DispatchStatus::EskalasiAdmin,
    ]);

    PayoutItem::create([
        'jadwal_id' => $jadwal->id,
        'mentor_id' => $ctx['mentor']->id,
        'nominal_honor' => 100000,
        'nominal_transport' => 3000,
        'escrow_status' => EscrowStatus::Disputed,
        'settle_after' => now()->addHours(24),
    ]);

    $dispute = SessionDispute::create([
        'jadwal_id' => $jadwal->id,
        'raised_by_user_id' => $ctx['siswaUser']->id,
        'alasan_komplain' => 'Mentor terlambat hadir',
        'status' => DisputeStatus::Open,
    ]);

    Livewire::actingAs($ctx['admin'])
        ->test(AdminDashboardPage::class)
        ->set("reassignMentorIds.{$jadwal->id}", $ctx['mentor']->id)
        ->call('manualReassign', $jadwal->id)
        ->assertSet('errorMessage', null)
        ->set("mediationNotes.{$dispute->id}", 'Bukti hadir tervalidasi, honor dicairkan')
        ->call('resolveDispute', $dispute->id, 'mentor')
        ->assertSet('errorMessage', null);

    expect($jadwal->fresh()->mentor_id)->toBe($ctx['mentor']->id)
        ->and($jadwal->fresh()->dispatch_status)->toBe(DispatchStatus::MenungguMentor)
        ->and($dispute->fresh()->status)->toBe(DisputeStatus::ResolvedMentorWin)
        ->and(PayoutItem::where('jadwal_id', $jadwal->id)->first()?->escrow_status)->toBe(EscrowStatus::ReadyForPayout);
});

test('siswa requests reschedule and admin approves it via dashboard livewire components', function () {
    $ctx = seedDashboardScenario();
    $jadwal = $ctx['jadwal'];
    $newStart = $jadwal->waktu_mulai->copy()->addDay();

    Livewire::actingAs($ctx['siswaUser'])
        ->test(SiswaDashboardPage::class)
        ->set("rescheduleTimes.{$jadwal->id}", $newStart->format('Y-m-d\TH:i'))
        ->set("rescheduleReasons.{$jadwal->id}", 'Ada kegiatan ujian praktik di sekolah')
        ->call('requestReschedule', $jadwal->id)
        ->assertSet('errorMessage', null);

    $log = RescheduleLog::where('jadwal_id', $jadwal->id)->firstOrFail();
    expect($log->status)->toBe(RescheduleStatus::Pending);

    Livewire::actingAs($ctx['admin'])
        ->test(AdminDashboardPage::class)
        ->call('reviewReschedule', $log->id, true)
        ->assertSet('errorMessage', null);

    expect($log->fresh()->status)->toBe(RescheduleStatus::Approved)
        ->and($jadwal->fresh()->session_status)->toBe(SessionStatus::Scheduled)
        ->and($jadwal->fresh()->waktu_mulai->equalTo($newStart))->toBeTrue();
});
