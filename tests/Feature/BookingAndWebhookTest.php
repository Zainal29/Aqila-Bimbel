<?php

use App\Actions\Booking\LockSlotAndCreateInvoiceAction;
use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SlotLockStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\LokasiMentor;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\SlotLock;
use App\Models\User;
use App\Models\WebhookLog;
use App\Services\GeoMatchingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    foreach (UserRole::cases() as $role) {
        Role::firstOrCreate([
            'name' => $role->value,
            'guard_name' => 'web',
        ]);
    }

    config([
        'services.xendit.secret_key' => 'xnd_test_secret',
        'services.xendit.callback_token' => 'xnd_callback_secret_token',
        'services.xendit.base_url' => 'https://api.xendit.co',
    ]);
});

function createActiveMentor(array $overrides = [], array $lokasiOverrides = []): Mentor
{
    $user = User::factory()->create([
        'role' => UserRole::Mentor,
        'account_status' => 'active',
    ]);
    $user->assignRole(UserRole::Mentor->value);

    $mentor = Mentor::create(array_merge([
        'user_id' => $user->id,
        'keahlian_materi' => ['Matematika', 'IPA'],
        'jenjang_ajar' => ['SD', 'SMP'],
        'mode_layanan' => ['HomeVisit', 'Online'],
        'dokumen_cv_path' => 'mentors/test/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/test/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 4.90,
        'rating_count' => 12,
        'verified_at' => now(),
    ], $overrides));

    LokasiMentor::create(array_merge([
        'mentor_id' => $mentor->id,
        'alamat_lengkap' => 'Tembalang, Semarang',
        'latitude' => -7.05180000,
        'longitude' => 110.43910000,
        'radius_km' => 10,
    ], $lokasiOverrides));

    return $mentor->load(['user', 'lokasi']);
}

test('geo matching filters by bounding box, haversine radius, and calculates transport fee', function () {
    // Near mentor (~2.4 km from student)
    $nearMentor = createActiveMentor([], [
        'latitude' => -7.05180000,
        'longitude' => 110.43910000,
        'radius_km' => 10,
    ]);

    // Far mentor (~25 km away, outside 5 km radius)
    createActiveMentor([], [
        'latitude' => -7.25000000,
        'longitude' => 110.43910000,
        'radius_km' => 5,
    ]);

    // Offline mentor
    createActiveMentor(['is_online' => false], [
        'latitude' => -7.05200000,
        'longitude' => 110.43950000,
        'radius_km' => 10,
    ]);

    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD Matematika 8x',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 8,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 800000,
        'tarif_transport_per_km' => 5000,
        'is_active' => true,
    ]);

    $service = app(GeoMatchingService::class);
    $matches = $service->findMatchingMentors(
        -7.06720000,
        110.41500000,
        'Matematika',
        'SD',
        ModeLayanan::HomeVisit,
    );

    expect($matches)->toHaveCount(1)
        ->and($matches->first()['mentor']->id)->toBe($nearMentor->id)
        ->and($matches->first()['distance_km'])->toBeGreaterThan(2.0)
        ->and($matches->first()['distance_km'])->toBeLessThan(4.0);

    $fee = $service->calculateTransportFee($matches->first()['distance_km'], $paket);
    expect($fee['per_session'])->toBe(round($matches->first()['distance_km'] * 5000, 2))
        ->and($fee['total'])->toBe(round($fee['per_session'] * 8, 2));
});

test('slot locking enforces H-12h lead time, prevents double booking, and falls back to waiting_list', function () {
    Http::fake([
        'api.xendit.co/v2/invoices' => Http::response([
            'id' => 'inv_xendit_001',
            'external_id' => 'AQL-TEST-001',
            'invoice_url' => 'https://checkout.xendit.co/web/inv_xendit_001',
        ], 200),
    ]);

    $mentor = createActiveMentor();
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD IPA 4x',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 450000,
        'tarif_transport_per_km' => 4000,
        'is_active' => true,
    ]);

    $action = app(LockSlotAndCreateInvoiceAction::class);

    // Lead time < H-12 hours must fail
    expect(fn () => $action->execute($paket, [
        'nama_siswa' => 'Budi',
        'nama_ortu' => 'Ibu Budi',
        'no_wa_ortu' => '081234567890',
        'email_ortu' => 'budi@example.com',
        'materi_dipilih' => 'IPA',
        'alamat_siswa' => 'Tembalang',
        'latitude' => '-7.05200000',
        'longitude' => '110.43920000',
        'waktu_mulai' => now()->addHours(4)->toDateTimeString(),
    ]))->toThrow(DomainException::class);

    $slotTime = now()->addHours(24)->startOfHour();

    // Booking 1: locks slot for 60 minutes & creates Xendit invoice
    $first = $action->execute($paket, [
        'nama_siswa' => 'Naufal',
        'nama_ortu' => 'Ibu Ratna',
        'no_wa_ortu' => '081234567891',
        'email_ortu' => 'ratna@example.com',
        'materi_dipilih' => 'IPA',
        'alamat_siswa' => 'Tembalang',
        'latitude' => '-7.05200000',
        'longitude' => '110.43920000',
        'waktu_mulai' => $slotTime->toDateTimeString(),
    ]);

    expect($first['waiting_list'])->toBeFalse()
        ->and($first['pendaftaran']->status)->toBe(PendaftaranStatus::MenungguBayar)
        ->and($first['pendaftaran']->selected_mentor_id)->toBe($mentor->id)
        ->and($first['slot_lock']?->lock_status)->toBe(SlotLockStatus::SoftLocked)
        ->and($first['pembayaran']?->xendit_invoice_id)->toBe('inv_xendit_001');

    // Booking 2 at overlapping time: only mentor is locked -> waiting_list fallback
    $second = $action->execute($paket, [
        'nama_siswa' => 'Salsa',
        'nama_ortu' => 'Ibu Sari',
        'no_wa_ortu' => '081234567892',
        'email_ortu' => 'sari@example.com',
        'materi_dipilih' => 'IPA',
        'alamat_siswa' => 'Tembalang',
        'latitude' => '-7.05200000',
        'longitude' => '110.43920000',
        'waktu_mulai' => $slotTime->addMinutes(30)->toDateTimeString(),
    ]);

    expect($second['waiting_list'])->toBeTrue()
        ->and($second['pendaftaran']->status)->toBe(PendaftaranStatus::WaitingList)
        ->and($second['pendaftaran']->siswa_user_id)->toBeNull()
        ->and($second['slot_lock'])->toBeNull()
        ->and($second['pembayaran'])->toBeNull();
});

test('xendit webhook verifies token, provisions student idempotently on PAID, and releases lock on EXPIRED', function () {
    Http::fake([
        'api.xendit.co/v2/invoices' => Http::sequence()
            ->push(['id' => 'inv_paid_001', 'external_id' => 'EXT-PAID-1', 'invoice_url' => 'https://xendit.co/1'], 200)
            ->push(['id' => 'inv_exp_002', 'external_id' => 'EXT-EXP-2', 'invoice_url' => 'https://xendit.co/2'], 200),
    ]);

    createActiveMentor();
    $mentor2 = createActiveMentor([], ['latitude' => -7.05250000, 'longitude' => 110.43950000]);

    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD Matematika',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 8,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 750000,
        'tarif_transport_per_km' => 5000,
        'is_active' => true,
    ]);

    $action = app(LockSlotAndCreateInvoiceAction::class);

    $bookingPaid = $action->execute($paket, [
        'nama_siswa' => 'Aldi',
        'nama_ortu' => 'Bapak Hendra',
        'no_wa_ortu' => '081299990001',
        'email_ortu' => 'hendra@example.com',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Tembalang',
        'latitude' => '-7.05200000',
        'longitude' => '110.43920000',
        'waktu_mulai' => now()->addHours(24)->toDateTimeString(),
    ]);

    // Unauthorized token must be rejected before processing
    $this->postJson('/api/webhooks/xendit', [
        'id' => 'inv_paid_001',
        'status' => 'PAID',
    ], ['x-callback-token' => 'wrong-token'])->assertUnauthorized();

    // Valid PAID webhook
    $this->postJson('/api/webhooks/xendit', [
        'id' => 'inv_paid_001',
        'status' => 'PAID',
        'payment_method' => 'VIRTUAL_ACCOUNT',
        'payment_channel' => 'BCA',
    ], ['x-callback-token' => 'xnd_callback_secret_token'])
        ->assertOk()
        ->assertJson(['status' => 'processed']);

    $pendaftaran = $bookingPaid['pendaftaran']->fresh();
    expect($pendaftaran->status)->toBe(PendaftaranStatus::LunasMenungguMentor)
        ->and($pendaftaran->siswa_user_id)->not->toBeNull()
        ->and($pendaftaran->slotLock->lock_status)->toBe(SlotLockStatus::Permanent)
        ->and(Jadwal::count())->toBe(1)
        ->and(JadwalSiswa::count())->toBe(1);

    // Duplicate PAID webhook must be idempotent
    $this->postJson('/api/webhooks/xendit', [
        'id' => 'inv_paid_001',
        'status' => 'PAID',
    ], ['x-callback-token' => 'xnd_callback_secret_token'])
        ->assertOk()
        ->assertJson(['status' => 'already_processed']);

    expect(Jadwal::count())->toBe(1)
        ->and(JadwalSiswa::count())->toBe(1)
        ->and(WebhookLog::where('event_id', 'inv_paid_001:PAID')->count())->toBe(1);

    // Second booking for EXPIRED webhook test
    $bookingExpired = $action->execute($paket, [
        'nama_siswa' => 'Dina',
        'nama_ortu' => 'Ibu Dina',
        'no_wa_ortu' => '081299990002',
        'email_ortu' => 'dina@example.com',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Tembalang',
        'latitude' => '-7.05250000',
        'longitude' => '110.43950000',
        'waktu_mulai' => now()->addHours(30)->toDateTimeString(),
        'selected_mentor_id' => $mentor2->id,
    ]);

    $this->postJson('/api/webhooks/xendit', [
        'id' => 'inv_exp_002',
        'status' => 'EXPIRED',
    ], ['x-callback-token' => 'xnd_callback_secret_token'])
        ->assertOk()
        ->assertJson(['status' => 'processed']);

    expect($bookingExpired['pendaftaran']->fresh()->status)->toBe(PendaftaranStatus::BatalExpired)
        ->and($bookingExpired['slot_lock']->fresh()->lock_status)->toBe(SlotLockStatus::Released)
        ->and($bookingExpired['pembayaran']->fresh()->status)->toBe(PembayaranStatus::Expired);
});

test('sweep expired locks command releases expired soft locks and public pages render', function () {
    $paket = PaketBelajar::create([
        'nama_paket' => 'Reguler SMP IPA',
        'metode_belajar' => MetodeBelajar::Reguler,
        'mode_layanan' => ModeLayanan::Online,
        'jenjang' => Jenjang::SMP,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 5,
        'harga_paket' => 300000,
        'tarif_transport_per_km' => 0,
        'is_active' => true,
    ]);

    $mentor = createActiveMentor();

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'AQL-SWEEP1',
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Raka',
        'nama_ortu' => 'Ibu Raka',
        'no_wa_ortu' => '081200001111',
        'email_ortu' => 'raka@example.com',
        'materi_dipilih' => 'IPA',
        'biaya_kelas' => 300000,
        'biaya_transport' => 0,
        'total_tagihan' => 300000,
        'sisa_kuota_pertemuan' => 4,
        'status' => PendaftaranStatus::MenungguBayar,
    ]);

    $lock = SlotLock::create([
        'pendaftaran_id' => $pendaftaran->id,
        'mentor_id' => $mentor->id,
        'waktu_mulai' => now()->addHours(24),
        'waktu_selesai' => now()->addHours(25)->addMinutes(30),
        'lock_status' => SlotLockStatus::SoftLocked,
        'expires_at' => now()->subMinutes(5),
    ]);

    $pembayaran = Pembayaran::create([
        'pendaftaran_id' => $pendaftaran->id,
        'xendit_invoice_id' => 'inv_sweep_1',
        'external_id' => 'AQL-SWEEP1',
        'invoice_url' => 'https://xendit.co/sweep',
        'amount' => 300000,
        'status' => PembayaranStatus::Pending,
        'expired_at' => now()->subMinutes(5),
    ]);

    $this->artisan('bimbel:sweep-expired-locks')->assertSuccessful();

    expect($lock->fresh()->lock_status)->toBe(SlotLockStatus::Released)
        ->and($pendaftaran->fresh()->status)->toBe(PendaftaranStatus::BatalExpired)
        ->and($pembayaran->fresh()->status)->toBe(PembayaranStatus::Expired);

    $this->get(route('home'))->assertOk();
    $this->get(route('program'))->assertOk();
    $this->get(route('live-gps'))->assertOk();
    $this->get(route('testimoni'))->assertRedirect('/#testimoni');
    $this->get(route('daftar'))->assertOk();
});
