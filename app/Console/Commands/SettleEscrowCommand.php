<?php

namespace App\Console\Commands;

use App\Enums\EscrowStatus;
use App\Models\PayoutItem;
use Illuminate\Console\Command;

class SettleEscrowCommand extends Command
{
    protected $signature = 'bimbel:settle-escrow';

    protected $description = 'Mencairkan escrow sesi belajar yang telah melewati 24 jam tanpa komplain';

    public function handle(): int
    {
        $settledCount = PayoutItem::query()
            ->where('escrow_status', EscrowStatus::PendingSettlement)
            ->whereNotNull('settle_after')
            ->where('settle_after', '<=', now())
            ->update([
                'escrow_status' => EscrowStatus::ReadyForPayout,
            ]);

        $this->info("Settled {$settledCount} escrow payout items.");

        return self::SUCCESS;
    }
}
