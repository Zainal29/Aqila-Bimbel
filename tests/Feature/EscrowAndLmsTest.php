<?php

use App\Actions\Dispute\RaiseDisputeAction;
use App\Actions\Dispute\ResolveDisputeAction;
use App\Actions\Finance\ProcessBatchPayrollAction;
use App\Actions\Lms\GenerateRaporPdfAction;
use App\Actions\Lms\SubmitRatingAction;
use App\Actions\Session\CompleteSessionAction;
use App\Enums\BatchPayoutStatus;
use App\Enums\DispatchStatus;
use App\Enums\DisputeStatus;
use App\Enums\EscrowStatus;
use App\Enums\Jenjang;
use App\Enums\LaporanStatus;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PendaftaranStatus;
use App\Enums\SessionStatus;
use App\Enums\StatusHadir;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('escrow settles after 24 hours without dispute and processes batch payroll', function (): void {
    Storage::fake('private');

    $mentorUser = User::factory()->create(['role' => UserRole::Mentor]);
    $mentor = Mentor::create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Fisika'],
        'jenjang_ajar' => ['SMA'],
        'mode_layanan' => ['Online'],
        'dokumen_cv_path' => 'mentors/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 5.00,
        'rating_count' => 0,
    ]);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SMA',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'jenjang' => Jenjang::SMP,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 600000,
        'tarif_transport_per_km' => 0,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'REG-ESC',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Raka',
        'nama_ortu' => 'Pak Raka',
        'no_wa_ortu' => '08129998887',
        'email_ortu' => 'raka@aqila.test',
        'materi_dipilih' => 'Fisika',
        'alamat_siswa' => 'Online',
        'latitude' => -6.9930,
        'longitude' => 110.4200,
        'estimasi_jarak_km' => 0,
        'biaya_kelas' => 600000,
        'biaya_transport' => 0,
        'total_tagihan' => 600000,
        'sisa_kuota_pertemuan' => 4,
        'status' => PendaftaranStatus::Aktif,
    ]);

    $jadwal = Jadwal::create([
        'mentor_id' => $mentor->id,
        'materi' => 'Fisika',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->subHours(26),
        'waktu_selesai' => now()->subHours(25),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Berlangsung,
    ]);

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 0,
        'status_peserta' => 'aktif',
    ]);

    $jadwal = app(CompleteSessionAction::class)->execute(
        $jadwal->id,
        $mentor->id,
        [['siswa_user_id' => $siswa->id, 'status_hadir' => StatusHadir::Hadir]],
        'Membahas Hukum Newton I-III'
    );

    expect($pendaftaran->fresh()->sisa_kuota_pertemuan)->toBe(3)
        ->and($jadwal->payoutItem->escrow_status)->toBe(EscrowStatus::PendingSettlement);

    // Simulasikan 24 jam berlalu
    $jadwal->payoutItem->update(['settle_after' => now()->subMinute()]);
    $this->artisan('bimbel:settle-escrow')->assertSuccessful();

    expect($jadwal->payoutItem->fresh()->escrow_status)->toBe(EscrowStatus::ReadyForPayout);

    // Proses Batch Payroll
    $proof = UploadedFile::fake()->create('transfer.pdf', 100, 'application/pdf');
    $payout = app(ProcessBatchPayrollAction::class)->execute($mentor->id, $proof);

    expect($payout->status)->toBe(BatchPayoutStatus::Paid)
        ->and((float) $payout->grand_total)->toBe(150000.00)
        ->and($jadwal->payoutItem->fresh()->escrow_status)->toBe(EscrowStatus::Paid);
});

test('dispute freezes escrow and student win restores session quota', function (): void {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $mentorUser = User::factory()->create(['role' => UserRole::Mentor]);
    $mentor = Mentor::create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Kimia'],
        'jenjang_ajar' => ['SMA'],
        'mode_layanan' => ['Online'],
        'dokumen_cv_path' => 'mentors/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 5.00,
        'rating_count' => 0,
    ]);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat Kimia',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'jenjang' => Jenjang::SMP,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 0,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'REG-DSP',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Dina',
        'nama_ortu' => 'Ibu Dina',
        'no_wa_ortu' => '08127776665',
        'email_ortu' => 'dina@aqila.test',
        'materi_dipilih' => 'Kimia',
        'alamat_siswa' => 'Online',
        'latitude' => -6.9930,
        'longitude' => 110.4200,
        'estimasi_jarak_km' => 0,
        'biaya_kelas' => 400000,
        'biaya_transport' => 0,
        'total_tagihan' => 400000,
        'sisa_kuota_pertemuan' => 4,
        'status' => PendaftaranStatus::Aktif,
    ]);

    $jadwal = Jadwal::create([
        'mentor_id' => $mentor->id,
        'materi' => 'Kimia',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->subHours(2),
        'waktu_selesai' => now()->subHour(),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Berlangsung,
    ]);

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 0,
        'status_peserta' => 'aktif',
    ]);

    $jadwal = app(CompleteSessionAction::class)->execute(
        $jadwal->id,
        $mentor->id,
        [['siswa_user_id' => $siswa->id, 'status_hadir' => StatusHadir::Hadir]],
        'Stoikiometri'
    );

    expect($pendaftaran->fresh()->sisa_kuota_pertemuan)->toBe(3);

    $dispute = app(RaiseDisputeAction::class)->execute($jadwal->id, $siswa->id, 'Mentor terlambat 45 menit');
    expect($jadwal->payoutItem->fresh()->escrow_status)->toBe(EscrowStatus::Disputed);

    $resolved = app(ResolveDisputeAction::class)->execute(
        $dispute->id,
        $admin->id,
        DisputeStatus::ResolvedStudentWin,
        'Bukti keterlambatan valid'
    );

    expect($resolved->status)->toBe(DisputeStatus::ResolvedStudentWin)
        ->and($jadwal->payoutItem->fresh()->escrow_status)->toBe(EscrowStatus::CancelledDispute)
        ->and($pendaftaran->fresh()->sisa_kuota_pertemuan)->toBe(4);
});

test('atomic rating updates mentor average and generates private dompdf report', function (): void {
    Storage::fake('private');

    $mentorUser = User::factory()->create(['role' => UserRole::Mentor]);
    $mentor = Mentor::create([
        'user_id' => $mentorUser->id,
        'keahlian_materi' => ['Bahasa Inggris'],
        'jenjang_ajar' => ['SMP'],
        'mode_layanan' => ['Online'],
        'dokumen_cv_path' => 'mentors/cv.pdf',
        'dokumen_ijazah_path' => 'mentors/ijazah.pdf',
        'verification_status' => VerificationStatus::Active,
        'revision_count' => 0,
        'is_online' => true,
        'rating_avg' => 4.00,
        'rating_count' => 1,
    ]);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat SMP',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'jenjang' => Jenjang::SMP,
        'jumlah_pertemuan' => 4,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 0,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'REG-RPT',
        'siswa_user_id' => $siswa->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => $mentor->id,
        'nama_siswa' => 'Nadia',
        'nama_ortu' => 'Ibu Nadia',
        'no_wa_ortu' => '08125554443',
        'email_ortu' => 'nadia@aqila.test',
        'materi_dipilih' => 'Bahasa Inggris',
        'alamat_siswa' => 'Online',
        'latitude' => -6.9930,
        'longitude' => 110.4200,
        'estimasi_jarak_km' => 0,
        'biaya_kelas' => 400000,
        'biaya_transport' => 0,
        'total_tagihan' => 400000,
        'sisa_kuota_pertemuan' => 3,
        'status' => PendaftaranStatus::Aktif,
    ]);

    $jadwal = Jadwal::create([
        'mentor_id' => $mentor->id,
        'materi' => 'Bahasa Inggris',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::Online,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => now()->subHours(2),
        'waktu_selesai' => now()->subHour(),
        'dispatch_status' => DispatchStatus::Diterima,
        'session_status' => SessionStatus::Selesai,
    ]);

    JadwalSiswa::create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswa->id,
        'porsi_biaya_transport' => 0,
        'status_peserta' => 'aktif',
    ]);

    app(SubmitRatingAction::class)->execute($jadwal->id, $siswa->id, 5, 'Penjelasan sangat mudah dipahami');

    expect($mentor->fresh()->rating_count)->toBe(2)
        ->and((float) $mentor->fresh()->rating_avg)->toBe(4.50);

    $laporan = app(GenerateRaporPdfAction::class)->execute(
        $pendaftaran->id,
        '2026-12',
        92.50,
        4,
        'Perkembangan grammar dan speaking sangat baik.'
    );

    expect($laporan->status)->toBe(LaporanStatus::Published);
    Storage::disk('private')->assertExists($laporan->file_pdf_path);
});
