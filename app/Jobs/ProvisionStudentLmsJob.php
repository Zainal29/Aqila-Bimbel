<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Dispatch\AutoDispatchMentorAction;
use App\Enums\DispatchStatus;
use App\Enums\ModeLayanan;
use App\Enums\SessionStatus;
use App\Enums\SlotLockStatus;
use App\Enums\UserRole;
use App\Models\Jadwal;
use App\Models\JadwalSiswa;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class ProvisionStudentLmsJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $pendaftaranId) {}

    public function handle(): void
    {
        DB::transaction(function (): void {
            $pendaftaran = Pendaftaran::query()
                ->with(['paketBelajar', 'slotLock'])
                ->whereKey($this->pendaftaranId)
                ->lockForUpdate()
                ->first();

            if ($pendaftaran === null) {
                return;
            }

            $user = $pendaftaran->siswa_user_id !== null
                ? User::query()->find($pendaftaran->siswa_user_id)
                : User::query()->where('email', $pendaftaran->email_ortu)->first();

            if ($user === null) {
                $user = User::create([
                    'name' => $pendaftaran->nama_ortu,
                    'email' => $pendaftaran->email_ortu,
                    'password' => Hash::make(Str::random(16)),
                    'role' => UserRole::Siswa,
                    'no_wa' => $pendaftaran->no_wa_ortu,
                    'account_status' => 'active',
                    'email_verified_at' => now(),
                ]);
            }

            Role::firstOrCreate([
                'name' => UserRole::Siswa->value,
                'guard_name' => 'web',
            ]);

            if (! $user->hasRole(UserRole::Siswa->value)) {
                $user->assignRole(UserRole::Siswa->value);
            }

            if ($pendaftaran->siswa_user_id !== $user->id) {
                $pendaftaran->update([
                    'siswa_user_id' => $user->id,
                ]);
            }

            $slotLock = $pendaftaran->slotLock;
            if ($slotLock !== null && $slotLock->lock_status !== SlotLockStatus::Permanent) {
                $slotLock->update([
                    'lock_status' => SlotLockStatus::Permanent,
                ]);
            }

            $alreadyScheduled = JadwalSiswa::query()
                ->where('pendaftaran_id', $pendaftaran->id)
                ->exists();

            if (! $alreadyScheduled && $slotLock !== null) {
                $slaMinutes = (int) config('bimbel.mentor_sla_minutes', 30);
                $modeLayanan = $pendaftaran->paketBelajar->mode_layanan;

                $linkZoom = $modeLayanan === ModeLayanan::Online
                    ? 'https://zoom.us/j/'.random_int(10000000000, 99999999999).'?pwd='.Str::random(12)
                    : null;

                $jadwal = Jadwal::create([
                    'mentor_id' => $pendaftaran->selected_mentor_id,
                    'materi' => $pendaftaran->materi_dipilih,
                    'metode_belajar' => $pendaftaran->paketBelajar->metode_belajar,
                    'mode_layanan' => $modeLayanan,
                    'kuota_maksimal' => $pendaftaran->paketBelajar->kapasitas_maksimal,
                    'kuota_terisi' => 1,
                    'waktu_mulai' => $slotLock->waktu_mulai,
                    'waktu_selesai' => $slotLock->waktu_selesai,
                    'link_zoom' => $linkZoom,
                    'rejected_mentor_ids' => [],
                    'dispatch_status' => DispatchStatus::MenungguMentor,
                    'session_status' => SessionStatus::Scheduled,
                    'sla_expired_at' => now()->addMinutes($slaMinutes),
                ]);

                JadwalSiswa::create([
                    'jadwal_id' => $jadwal->id,
                    'pendaftaran_id' => $pendaftaran->id,
                    'siswa_user_id' => $user->id,
                    'porsi_biaya_transport' => $pendaftaran->biaya_transport,
                    'status_peserta' => 'terdaftar',
                ]);

                app(AutoDispatchMentorAction::class)->execute($jadwal->id);
            }
        });
    }
}
