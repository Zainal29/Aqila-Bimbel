<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

test('all public stitch routes render successfully', function () {
    $this->get('/')->assertOk();
    $this->get('/program')->assertOk();
    $this->get('/katalog')->assertOk();
    $this->get('/live-gps')->assertOk();
    $this->get('/alur-sistem')->assertOk();
    $this->get('/konsultasi')->assertOk();
    $this->get('/login')->assertOk();
});

test('auth portal redirects each role to its stitch portal', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $admin->assignRole(UserRole::Admin->value);

    $mentor = User::factory()->create(['role' => UserRole::Mentor]);
    $mentor->assignRole(UserRole::Mentor->value);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $siswa->assignRole(UserRole::Siswa->value);

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect('/staf/admin');
    $this->post('/logout');

    $this->post('/login', ['email' => $mentor->email, 'password' => 'password'])
        ->assertRedirect('/staf/mentor');
    $this->post('/logout');

    $this->post('/login', ['email' => $siswa->email, 'password' => 'password'])
        ->assertRedirect('/app');
});

test('student portal handles reschedule h-6, weather mode, and 24h escrow dispute', function () {
    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $siswa->assignRole(UserRole::Siswa->value);

    $mentorUser = User::factory()->create(['role' => UserRole::Mentor]);
    $mentorUser->assignRole(UserRole::Mentor->value);

    $mentorId = DB::table('mentors')->insertGetId([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => json_encode(['Matematika']),
        'jenjang_ajar' => json_encode(['SD']),
        'mode_layanan' => json_encode(['HomeVisit']),
        'dokumen_cv_path' => 'mentors/1/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/1/ijazah.pdf',
        'verification_status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $paketId = DB::table('paket_belajars')->insertGetId([
        'nama_paket' => 'SD Paham Konsep',
        'metode_belajar' => 'Privat',
        'mode_layanan' => 'HomeVisit',
        'jenjang' => 'SD',
        'jumlah_pertemuan' => 8,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 600000,
        'tarif_transport_per_km' => 2500,
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $pendaftaranId = DB::table('pendaftarans')->insertGetId([
        'kode_pendaftaran' => 'AQL-TEST-001',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paketId,
        'nama_siswa' => 'Rafi',
        'nama_ortu' => 'Ibu Ratna',
        'no_wa_ortu' => '081234567890',
        'email_ortu' => $siswa->email,
        'materi_dipilih' => 'Matematika',
        'biaya_kelas' => 600000,
        'biaya_transport' => 0,
        'total_tagihan' => 600000,
        'sisa_kuota_pertemuan' => 8,
        'status' => 'aktif',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $jadwalId = DB::table('jadwals')->insertGetId([
        'mentor_id' => $mentorId,
        'materi' => 'Matematika',
        'metode_belajar' => 'Privat',
        'mode_layanan' => 'HomeVisit',
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->addHours(12),
        'waktu_selesai' => now()->addHours(13),
        'dispatch_status' => 'diterima',
        'session_status' => 'scheduled',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('jadwal_siswas')->insert([
        'jadwal_id' => $jadwalId,
        'pendaftaran_id' => $pendaftaranId,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 10000,
        'status_peserta' => 'terdaftar',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($siswa)->get('/app')->assertOk();

    // Reschedule H-6
    $this->actingAs($siswa)->postJson("/app/jadwal/{$jadwalId}/schedule-change", [
        'request_type' => 'weather_online',
        'alasan' => 'Hujan deras di Pedurungan',
    ])->assertOk();

    expect(DB::table('reschedule_logs')->where('jadwal_id', $jadwalId)->count())->toBe(1);

    // Sesi selesai -> komplain escrow < 24h
    DB::table('jadwals')->where('id', $jadwalId)->update([
        'session_status' => 'selesai',
        'completed_at' => now(),
        'dispute_deadline' => now()->addHours(24),
    ]);

    DB::table('payout_items')->insert([
        'jadwal_id' => $jadwalId,
        'mentor_id' => $mentorId,
        'nominal_honor' => 50000,
        'nominal_transport' => 10000,
        'escrow_status' => 'pending_settlement',
        'settle_after' => now()->addHours(24),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($siswa)->postJson("/app/jadwal/{$jadwalId}/dispute", [
        'alasan_komplain' => 'Durasi belajar kurang dari 60 menit.',
    ])->assertCreated();

    expect(DB::table('session_disputes')->where('jadwal_id', $jadwalId)->value('status'))->toBe('open')
        ->and(DB::table('payout_items')->where('jadwal_id', $jadwalId)->value('escrow_status'))->toBe('disputed');
});
