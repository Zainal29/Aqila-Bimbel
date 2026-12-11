<?php

namespace App\Console\Commands;

use App\Actions\Dispatch\RejectOrderAction;
use App\Enums\DispatchStatus;
use App\Models\Jadwal;
use Illuminate\Console\Command;

class SweepExpiredDispatchSlaCommand extends Command
{
    protected $signature = 'bimbel:sweep-expired-sla';

    protected $description = 'Melepas order mentor yang melewati SLA 30 menit dan melakukan auto-dispatch ulang';

    public function handle(RejectOrderAction $rejectOrderAction): int
    {
        $expiredIds = Jadwal::query()
            ->where('dispatch_status', DispatchStatus::MenungguMentor)
            ->whereNotNull('sla_expired_at')
            ->where('sla_expired_at', '<=', now())
            ->pluck('id');

        foreach ($expiredIds as $jadwalId) {
            $rejectOrderAction->execute((int) $jadwalId);
        }

        $this->info("Processed {$expiredIds->count()} expired SLA dispatches.");

        return self::SUCCESS;
    }
}
