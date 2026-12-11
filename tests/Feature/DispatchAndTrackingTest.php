<?php

use App\Actions\Dispatch\AutoDispatchMentorAction;
use App\Actions\Dispatch\RejectOrderAction;
use App\Actions\Session\CancelSessionAction;
use App\Actions\Session\StartLiveTrackingAction;
use App\Actions\Session\UpdateMentorLocationAction;
use App\Actions\Session\ValidateGeofenceAction;
use App\Enums\DispatchStatus;
use App\Enums\EscrowStatus;
use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PendaftaranStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Events\MentorLocationUpdated;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\LokasiMentor;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Redis;

uses(RefreshDatabase::class);

function createMentorWithLocation(string $email, float $lat, float $lng): Mentor
{
    $user = User::factory()->create([
        'email' => $email,
        'role' => UserRole::Mentor,
    ]);

    $mentor = Mentor::create([
        'user_id' => $user->id,
        'keahlian_materi' => ['Matematika'],
        'jenjang_ajar' => ['SD'],
        'mode_layanan' => ['HomeVisit'],
        'dokumen_cv_path' => 'mentors/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 4.90,
        'rating_count' => 10,
    ]);

    LokasiMentor::create([
        'mentor_id' => $mentor->id,
        'alamat_lengkap' => 'Semarang',
        'latitude' => $lat,
        'longitude' => $lng,
        'radius_km' => 15,
    ]);

    return $mentor;
}

test('auto-dispatch falls back across 3 candidates and escalates to admin when exhausted', function (): void {
    $m1 = createMentorWithLocation('m1@aqila.test', -6.9932, 110.4203);
    $m2 = createMentorWithLocation('m2@aqila.test', -6.9940, 110.4210);
    $m3 = createMentorWithLocation('m3@aqila.test', -6.9950, 110.4220);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'REG-001',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paket->id,
        'nama_siswa' => 'Budi',
        'nama_ortu' => 'Ibu Budi',
        'no_wa_ortu' => '08123456789',
        'email_ortu' => 'ortu@aqila.test',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Jl. Pandanaran',
        'latitude' => -6.9930,
        'longitude' => 110.4200,
        'estimasi_jarak_km' => 1.0,
        'biaya_kelas' => 400000,
        'biaya_transport' => 10000,
        'total_tagihan' => 410000,
        'sisa_kuota_pertemuan' => 4,
        'status' => PendaftaranStatus::LunasMenungguMentor,
    ]);

    $jadwal = Jadwal::create([
        'materi' => 'Matematika',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->addDay(),
        'waktu_selesai' => now()->addDay()->addMinutes(90),
        'rejected_mentor_ids' => [],
        'dispatch_status' => DispatchStatus::MenungguMentor,
        'session_status' => SessionStatus::Scheduled,
    ]);

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 2500,
        'status_peserta' => 'aktif',
    ]);

    $dispatch = app(AutoDispatchMentorAction::class);
    $reject = app(RejectOrderAction::class);

    // Kandidat #1
    $jadwal = $dispatch->execute($jadwal->id);
    expect($jadwal->mentor_id)->toBe($m1->id);

    // Kandidat #1 tolak -> lanjut #2
    $jadwal = $reject->execute($jadwal->id, $m1->id);
    expect($jadwal->mentor_id)->toBe($m2->id);

    // Kandidat #2 timeout SLA -> lanjut #3
    $jadwal->update(['sla_expired_at' => now()->subMinute()]);
    $this->artisan('bimbel:sweep-expired-sla')->assertSuccessful();
    $jadwal->refresh();
    expect($jadwal->mentor_id)->toBe($m3->id);

    // Kandidat #3 tolak -> eskalasi_admin
    $jadwal = $reject->execute($jadwal->id, $m3->id);
    expect($jadwal->dispatch_status)->toBe(DispatchStatus::EskalasiAdmin)
        ->and($pendaftaran->fresh()->status)->toBe(PendaftaranStatus::EskalasiAdmin);
});

test('live tracking validates geofencing under 200m and deletes ephemeral redis key on arrival', function (): void {
    Event::fake([MentorLocationUpdated::class]);
    Redis::shouldReceive('setex')->twice();
    Redis::shouldReceive('del')->once()->with(Mockery::pattern('/^geo:session:\d+$/'));

    $mentor = createMentorWithLocation('gps@aqila.test', -6.9932, 110.4203);
    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'REG-GPS',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Siti',
        'nama_ortu' => 'Ibu Siti',
        'no_wa_ortu' => '08123456780',
        'email_ortu' => 'siti@aqila.test',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Jl. Pemuda',
        'latitude' => -6.99300000,
        'longitude' => 110.42000000,
        'estimasi_jarak_km' => 1.0,
        'biaya_kelas' => 400000,
        'biaya_transport' => 10000,
        'total_tagihan' => 410000,
        'sisa_kuota_pertemuan' => 4,
        'status' => PendaftaranStatus::Aktif,
    ]);

    $jadwal = Jadwal::create([
        'mentor_id' => $mentor->id,
        'materi' => 'Matematika',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->addHour(),
        'waktu_selesai' => now()->addHours(2),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Scheduled,
    ]);

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 2500,
        'status_peserta' => 'aktif',
    ]);

    app(StartLiveTrackingAction::class)->execute($jadwal->id, $mentor->id, -7.0000, 110.4300);
    app(UpdateMentorLocationAction::class)->execute($jadwal->id, $mentor->id, -6.9960, 110.4250);
    Event::assertDispatched(MentorLocationUpdated::class);

    // Gagal jika masih > 200 meter (~500m)
    expect(fn () => app(ValidateGeofenceAction::class)->execute($jadwal->id, $mentor->id, -6.9975, 110.4200))
        ->toThrow(RuntimeException::class);

    // Sukses jika berada dalam radius < 200 meter (~25m)
    $updated = app(ValidateGeofenceAction::class)->execute($jadwal->id, $mentor->id, -6.9931, 110.4201);
    expect($updated->session_status)->toBe(SessionStatus::Tiba);
});

test('student late cancellation under 6 hours deducts quota and creates pending settlement payout item', function (): void {
    $mentor = createMentorWithLocation('cancel@aqila.test', -6.9932, 110.4203);
    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SD',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::SD,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'REG-CNC',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Andi',
        'nama_ortu' => 'Ibu Andi',
        'no_wa_ortu' => '08123456781',
        'email_ortu' => 'andi@aqila.test',
        'materi_dipilih' => 'Matematika',
        'alamat_siswa' => 'Jl. Gajahmada',
        'latitude' => -6.9930,
        'longitude' => 110.4200,
        'estimasi_jarak_km' => 1.0,
        'biaya_kelas' => 400000,
        'biaya_transport' => 20000,
        'total_tagihan' => 420000,
        'sisa_kuota_pertemuan' => 4,
        'status' => PendaftaranStatus::Aktif,
    ]);

    $jadwal = Jadwal::create([
        'mentor_id' => $mentor->id,
        'materi' => 'Matematika',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->addHours(2), // < H-6 jam
        'waktu_selesai' => now()->addHours(3),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Scheduled,
    ]);

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 5000,
        'status_peserta' => 'aktif',
    ]);

    $jadwal = app(CancelSessionAction::class)->execute($jadwal->id, 'batal_siswa');

    expect($jadwal->session_status)->toBe(SessionStatus::BatalSiswa)
        ->and($pendaftaran->fresh()->sisa_kuota_pertemuan)->toBe(3)
        ->and($jadwal->payoutItem->escrow_status)->toBe(EscrowStatus::PendingSettlement)
        ->and((float) $jadwal->payoutItem->nominal_honor)->toBe(100000.00);
});
