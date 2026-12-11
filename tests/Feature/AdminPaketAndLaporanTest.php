<?php

declare(strict_types=1);

use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\LaporanKeuanganPage;
use App\Livewire\Admin\PaketBelajarPage;
use App\Models\PaketBelajar;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

it('allows admin to create, update, toggle, and safely delete paket belajar', function (): void {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $admin->assignRole(UserRole::Admin->value);

    // 1. Create Paket
    Livewire::actingAs($admin)
        ->test(PaketBelajarPage::class)
        ->set('nama_paket', 'Reguler SMP 12 Sesi')
        ->set('jenjang', Jenjang::SMP->value)
        ->set('metode_belajar', MetodeBelajar::Reguler->value)
        ->set('mode_layanan', ModeLayanan::TempatMentor->value)
        ->set('jumlah_pertemuan', 12)
        ->set('kapasitas_maksimal', 4)
        ->set('harga_paket', '450000')
        ->set('tarif_transport_per_km', '0')
        ->call('save')
        ->assertHasNoErrors();

    $paket = PaketBelajar::query()->where('nama_paket', 'Reguler SMP 12 Sesi')->firstOrFail();
    expect($paket->kapasitas_maksimal)->toBe(4);
    expect((int) $paket->harga_paket)->toBe(450000);

    // 2. Edit & Toggle Active
    Livewire::actingAs($admin)
        ->test(PaketBelajarPage::class)
        ->call('edit', $paket->id)
        ->set('harga_paket', '500000')
        ->call('save')
        ->call('toggleActive', $paket->id)
        ->assertHasNoErrors();

    $paket->refresh();
    expect((int) $paket->harga_paket)->toBe(500000);
    expect($paket->is_active)->toBeFalse();

    // 3. Delete unused paket
    Livewire::actingAs($admin)
        ->test(PaketBelajarPage::class)
        ->call('delete', $paket->id)
        ->assertHasNoErrors();

    expect(PaketBelajar::query()->find($paket->id))->toBeNull();
});

it('streams financial csv report and blocks non-admin access to admin pages', function (): void {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $admin->assignRole(UserRole::Admin->value);

    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $siswa->assignRole(UserRole::Siswa->value);

    $paket = PaketBelajar::create([
        'nama_paket' => 'Privat TK Calistung',
        'metode_belajar' => MetodeBelajar::Privat,
        'mode_layanan' => ModeLayanan::HomeVisit,
        'jenjang' => Jenjang::TK,
        'jumlah_pertemuan' => 8,
        'kapasitas_maksimal' => 1,
        'harga_paket' => 550000,
        'tarif_transport_per_km' => 2000,
        'is_active' => true,
    ]);

    $pendaftaran = Pendaftaran::create([
        'kode_pendaftaran' => 'AQL-CSV2026',
        'paket_belajar_id' => $paket->id,
        'nama_siswa' => 'Zaki',
        'nama_ortu' => 'Ibu Lina',
        'no_wa_ortu' => '081211112222',
        'email_ortu' => 'ibulina@example.com',
        'materi_dipilih' => 'Calistung',
        'alamat_siswa' => 'Semarang',
        'latitude' => -6.99320000,
        'longitude' => 110.42030000,
        'estimasi_jarak_km' => 2.0,
        'biaya_kelas' => 550000,
        'biaya_transport' => 4000,
        'total_tagihan' => 554000,
        'sisa_kuota_pertemuan' => 8,
        'status' => PendaftaranStatus::Aktif,
    ]);

    Pembayaran::create([
        'pendaftaran_id' => $pendaftaran->id,
        'xendit_invoice_id' => 'MANUAL-AQL-CSV2026',
        'external_id' => 'AQL-CSV2026-MAN',
        'invoice_url' => '',
        'payment_method' => 'MANUAL_ADMIN',
        'payment_channel' => 'TUNAI_TRANSFER_ADMIN',
        'amount' => 554000,
        'status' => PembayaranStatus::Paid,
        'paid_at' => now(),
    ]);

    // Admin dapat mengunduh CSV
    Livewire::actingAs($admin)
        ->test(LaporanKeuanganPage::class)
        ->assertSee('AQL-CSV2026')
        ->call('exportCsv')
        ->assertFileDownloaded();

    // Non-admin ditolak (403)
    $this->actingAs($siswa)->get(route('admin.paket-belajar'))->assertForbidden();
    $this->actingAs($siswa)->get(route('admin.laporan-keuangan'))->assertForbidden();
});
