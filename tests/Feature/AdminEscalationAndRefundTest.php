<?php

use App\Actions\Admin\ManualReassignMentorAction;
use App\Actions\Finance\ProcessProrataRefundAction;
use App\Enums\DispatchStatus;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PendaftaranStatus;
use App\Enums\RefundStatus;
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

function seedEscalatedBooking(ModeLayanan $mode = ModeLayanan::Online, int $totalSesi = 4, int $sisaSesi = 3): array
{
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $mentorUser1 = User::factory()->create(['role' => UserRole::Mentor]);
    $mentorUser2 = User::factory()->create(['role' => UserRole::Mentor]);
    $siswaUser = User::factory()->create(['role' => UserRole::Siswa]);

    $mentor1 = Mentor::query()->create([
        'user_id' => $mentorUser1->id,
        'keahlian_materi' => ['IPA'],
        'jenjang_ajar' => ['SMP'],
        'mode_layanan' => [$mode->value],
        'dokumen_cv_path' => 'private/cv1.pdf',
        'dokumen_ijazah_path' => 'private/ijazah1.pdf',
        'verification_status' => 'active',
        'is_online' => true,
    ]);

    $mentor2 = Mentor::query()->create([
        'user_id' => $mentorUser2->id,
        'keahlian_materi' => ['IPA'],
        'jenjang_ajar' => ['SMP'],
        'mode_layanan' => [$mode->value],
        'dokumen_cv_path' => 'private/cv2.pdf',
        'dokumen_ijazah_path' => 'private/ijazah2.pdf',
        'verification_status' => 'active',
        'is_online' => true,
    ]);

    $paket = PaketBelajar::query()->create([
        'nama_paket' => 'Privat SMP IPA',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => $mode,
        'jenjang' => 'SMP',
        'jumlah_pertemuan' => $totalSesi,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 400000,
        'tarif_transport_per_km' => 0,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::query()->create([
        'kode_pendaftaran' => 'AQL-ESC-'.uniqid(),
        'siswa_user_id' => $siswaUser->id,
        'paket_belajar_id' => $paket->id,
        'selected_mentor_id' => null,
        'nama_siswa' => 'Siti',
        'nama_ortu' => 'Ibu Siti',
        'no_wa_ortu' => '081299988877',
        'email_ortu' => 'ibusiti@example.com',
        'materi_dipilih' => 'IPA',
        'alamat_siswa' => 'Semarang',
        'latitude' => -6.9932,
        'longitude' => 110.4203,
        'estimasi_jarak_km' => 0,
        'biaya_kelas' => 400000,
        'biaya_transport' => 0,
        'total_tagihan' => 400000,
        'sisa_kuota_pertemuan' => $sisaSesi,
        'status' => PendaftaranStatus::EskalasiAdmin,
    ]);

    $start = now()->addDays(2)->setHour(16)->startOfHour();
    $jadwal = Jadwal::query()->create([
        'mentor_id' => null,
        'materi' => 'IPA',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => $mode,
        'kuota_maksimal' => 1,
        'kuota_terisi' => 1,
        'waktu_mulai' => $start,
        'waktu_selesai' => $start->copy()->addMinutes(90),
        'rejected_mentor_ids' => [$mentor1->id],
        'dispatch_status' => DispatchStatus::EskalasiAdmin,
        'session_status' => SessionStatus::Scheduled,
    ]);

    JadwalSiswa::query()->create([
        'jadwal_id' => $jadwal->id,
        'pendaftaran_id' => $pendaftaran->id,
        'siswa_user_id' => $siswaUser->id,
        'porsi_biaya_transport' => 0,
        'status_peserta' => 'terdaftar',
    ]);

    return compact('admin', 'mentor1', 'mentor2', 'pendaftaran', 'jadwal');
}

it('allows admin to manually reassign escalated online session with zoom link and 30m sla', function (): void {
    $data = seedEscalatedBooking(ModeLayanan::Online);
    $action = app(ManualReassignMentorAction::class);

    $updatedJadwal = $action->execute($data['jadwal'], $data['mentor2'], $data['admin']);

    expect($updatedJadwal->mentor_id)->toBe($data['mentor2']->id)
        ->and($updatedJadwal->dispatch_status)->toBe(DispatchStatus::MenungguMentor)
        ->and($updatedJadwal->sla_expired_at)->not->toBeNull()
        ->and($updatedJadwal->link_zoom)->toStartWith('https://zoom.us/j/')
        ->and($data['pendaftaran']->fresh()->status)->toBe(PendaftaranStatus::LunasMenungguMentor)
        ->and($data['pendaftaran']->fresh()->selected_mentor_id)->toBe($data['mentor2']->id);
});

it('calculates prorata refund accurately and releases remaining jadwal slots', function (): void {
    // Total 4 sesi @ Rp100.000 = Rp400.000, sisa 3 sesi -> refund harus Rp300.000
    $data = seedEscalatedBooking(ModeLayanan::HomeVisit, totalSesi: 4, sisaSesi: 3);
    $action = app(ProcessProrataRefundAction::class);

    $refund = $action->execute(
        $data['pendaftaran'],
        $data['admin'],
        'Orang tua meminta refund karena belum mendapat mentor pengganti.',
        'private/refunds/bukti-001.pdf',
    );

    expect($refund->status)->toBe(RefundStatus::Processed)
        ->and((float) $refund->nominal_refund)->toBe(300000.00)
        ->and($refund->bukti_transfer_path)->toBe('private/refunds/bukti-001.pdf')
        ->and($data['pendaftaran']->fresh()->status)->toBe(PendaftaranStatus::BatalRefund)
        ->and($data['pendaftaran']->fresh()->sisa_kuota_pertemuan)->toBe(0)
        ->and($data['jadwal']->fresh()->session_status)->toBe(SessionStatus::BatalSiswa)
        ->and($data['jadwal']->fresh()->kuota_terisi)->toBe(0);
});
