<?php

declare(strict_types=1);

use App\Actions\Admin\ConfirmManualPaymentAndScheduleAction;
use App\Enums\DispatchStatus;
use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Livewire\Admin\DashboardPage as AdminDashboardPage;
use App\Livewire\Public\DaftarPembayaranPage;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\LokasiMentor;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    foreach (UserRole::cases() as $role) {
        Role::firstOrCreate([
            'name' => $role->value,
            'guard_name' => 'web',
        ]);
    }
});

function createHybridTestFixtures(): array
{
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'name' => 'Admin Aqila',
    ]);
    $admin->assignRole(UserRole::Admin->value);

    $mentorUser = User::factory()->create([
        'role' => UserRole::Mentor,
        'name' => 'Kak Dimas',
    ]);
    $mentorUser->assignRole(UserRole::Mentor->value);

    $mentor = Mentor::create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Matematika', 'IPA'],
        'jenjang_ajar' => ['SD', 'SMP'],
        'mode_layanan' => ['HomeVisit', 'Online'],
        'dokumen_cv_path' => 'mentors/dimas/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/dimas/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 4.95,
        'rating_count' => 12,
    ]);

    LokasiMentor::create([
        'mentor_id' => $mentor->id,
        'alamat_lengkap' => 'Jl. Pandanaran No. 10, Semarang',
        'latitude' => -6.99320000,
        'longitude' => 110.42030000,
        'radius_km' => 10.00,
    ]);

    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD 8 Pertemuan',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 8,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 600000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
    ]);

    return [$admin, $mentor, $paket];
}

it('completes simplified parent registration, manual admin payment confirmation, and initial schedule assignment', function (): void {
    Http::fake([
        'challenges.cloudflare.com/*' => Http::response(['success' => true], 200),
    ]);

    [$admin, $mentor, $paket] = createHybridTestFixtures();

    // 1. Orang tua mendaftar paket & lokasi saja (metode bayar manual, tanpa pilih jadwal/mentor)
    Livewire::test(DaftarPembayaranPage::class)
        ->set('paket_belajar_id', $paket->id)
        ->set('materi_dipilih', 'Matematika')
        ->set('nama_siswa', 'Rafi Pratama')
        ->set('nama_ortu', 'Ibu Sari')
        ->set('no_wa_ortu', '081234567890')
        ->set('email_ortu', 'ibusari@example.com')
        ->set('alamat_siswa', 'Jl. Pemuda No. 10, Semarang')
        ->set('latitude', '-6.99000000')
        ->set('longitude', '110.42200000')
        ->set('payment_mode', 'manual')
        ->set('turnstile_token', 'test-token')
        ->call('submit')
        ->assertHasNoErrors();

    $pendaftaran = Pendaftaran::query()->where('email_ortu', 'ibusari@example.com')->firstOrFail();
    expect($pendaftaran->status)->toBe(PendaftaranStatus::MenungguBayar);
    expect($pendaftaran->siswa_user_id)->toBeNull();

    $pembayaran = Pembayaran::query()->where('pendaftaran_id', $pendaftaran->id)->firstOrFail();
    expect($pembayaran->status)->toBe(PembayaranStatus::Pending);
    expect($pembayaran->payment_method)->toBe('MANUAL_TRANSFER');

    // 2. Admin konfirmasi pembayaran manual -> status lunas_menunggu_mentor & akun siswa otomatis aktif
    Livewire::actingAs($admin)
        ->test(AdminDashboardPage::class)
        ->call('confirmManualPayment', $pendaftaran->id)
        ->assertHasNoErrors();

    $pendaftaran->refresh();
    $pembayaran->refresh();

    expect($pendaftaran->status)->toBe(PendaftaranStatus::LunasMenungguMentor);
    expect($pendaftaran->siswa_user_id)->not->toBeNull();
    expect($pembayaran->status)->toBe(PembayaranStatus::Paid);
    expect($pembayaran->payment_method)->toBe('MANUAL_ADMIN');

    $studentUser = User::query()->findOrFail($pendaftaran->siswa_user_id);
    expect($studentUser->hasRole(UserRole::Siswa->value))->toBeTrue();

    // 3. Admin menetapkan mentor & jadwal sesi pertama -> pendaftaran aktif & jadwal terbuat
    $firstSessionAt = now()->addDays(2)->setTime(15, 0)->format('Y-m-d\TH:i');

    Livewire::actingAs($admin)
        ->test(AdminDashboardPage::class)
        ->set("initialMentorIds.{$pendaftaran->id}", $mentor->id)
        ->set("initialScheduleTimes.{$pendaftaran->id}", $firstSessionAt)
        ->call('assignFirstSchedule', $pendaftaran->id)
        ->assertHasNoErrors();

    $pendaftaran->refresh();
    expect($pendaftaran->status)->toBe(PendaftaranStatus::Aktif);
    expect($pendaftaran->selected_mentor_id)->toBe($mentor->id);

    $jadwalSiswa = JadwalSiswa::query()->where('pendaftaran_id', $pendaftaran->id)->firstOrFail();
    $jadwal = Jadwal::query()->findOrFail($jadwalSiswa->jadwal_id);

    expect($jadwal->mentor_id)->toBe($mentor->id);
    expect($jadwal->dispatch_status)->toBe(DispatchStatus::Diterima);
    expect($jadwal->session_status)->toBe(SessionStatus::Scheduled);
});

it('prevents admin from assigning an initial schedule that conflicts with existing mentor schedule', function (): void {
    [$admin, $mentor, $paket] = createHybridTestFixtures();

    $conflictStart = CarbonImmutable::now()->addDays(3)->setTime(16, 0);

    Jadwal::create([
        'mentor_id' => $mentor->id,
        'materi' => 'IPA',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => $conflictStart,
        'waktu_selesai' => $conflictStart->addMinutes(90),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Scheduled,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'AQL-CONFLICT1',
        'paket_belajar_id' => $paket->id,
        'nama_siswa' => 'Alya',
        'nama_ortu' => 'Pak Budi',
        'no_wa_ortu' => '081299998888',
        'email_ortu' => 'pakbudi@example.com',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Jl. Pandanaran, Semarang',
        'latitude' => -6.99200000,
        'longitude' => 110.42100000,
        'estimasi_jarak_km' => 1.0,
        'biaya_kelas' => 600000,
        'biaya_transport' => 2500,
        'total_tagihan' => 602500,
        'sisa_kuota_pertemuan' => 8,
        'status' => PendaftaranStatus::LunasMenungguMentor,
    ]);

    $action = app(ConfirmManualPaymentAndScheduleAction::class);

    expect(fn () => $action->assignMentorAndSchedule($pendaftaran, $mentor, $conflictStart, $admin))
        ->toThrow(DomainException::class, 'bentrok jadwal');
});

it('forbids non-admin users from confirming manual payments or assigning schedules', function (): void {
    [$admin, $mentor, $paket] = createHybridTestFixtures();

    $nonAdmin = User::factory()->create(['role' => UserRole::Siswa]);
    $nonAdmin->assignRole(UserRole::Siswa->value);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'AQL-RBAC001',
        'paket_belajar_id' => $paket->id,
        'nama_siswa' => 'Bima',
        'nama_ortu' => 'Ibu Rina',
        'no_wa_ortu' => '081277776666',
        'email_ortu' => 'iburina@example.com',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Semarang',
        'latitude' => -6.99320000,
        'longitude' => 110.42030000,
        'estimasi_jarak_km' => 0,
        'biaya_kelas' => 600000,
        'biaya_transport' => 0,
        'total_tagihan' => 600000,
        'sisa_kuota_pertemuan' => 8,
        'status' => PendaftaranStatus::MenungguBayar,
    ]);

    $action = app(ConfirmManualPaymentAndScheduleAction::class);

    expect(fn () => $action->confirmPayment($pendaftaran, $nonAdmin))
        ->toThrow(AuthorizationException::class);
});
