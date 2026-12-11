<?php

use App\Enums\PembayaranStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\SlotLockStatus;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\SlotLock;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('bimbel:sweep-expired-locks', function () {
    $releasedCount = DB::transaction(function (): int {
        $expiredLocks = SlotLock::query()
            ->where('lock_status', SlotLockStatus::SoftLocked)
            ->where('expires_at', '<=', now())
            ->lockForUpdate()
            ->get();

        $count = 0;

        foreach ($expiredLocks as $lock) {
            $lock->update([
                'lock_status' => SlotLockStatus::Released,
            ]);

            Pendaftaran::query()
                ->whereKey($lock->pendaftaran_id)
                ->where('status', PendaftaranStatus::MenungguBayar)
                ->update([
                    'status' => PendaftaranStatus::BatalExpired->value,
                ]);

            Pembayaran::query()
                ->where('pendaftaran_id', $lock->pendaftaran_id)
                ->where('status', PembayaranStatus::Pending)
                ->update([
                    'status' => PembayaranStatus::Expired->value,
                    'expired_at' => now(),
                ]);

            $count++;
        }

        return $count;
    });

    $this->info("Released {$releasedCount} expired slot lock(s).");
})->purpose('Release expired 60-minute soft locks and mark unpaid bookings as batal_expired');

Schedule::command('bimbel:sweep-expired-locks')->everyMinute();
Schedule::command('bimbel:sweep-expired-sla')->everyMinute()->withoutOverlapping();
Schedule::command('bimbel:settle-escrow')
    ->everyFiveMinutes()
    ->withoutOverlapping();
