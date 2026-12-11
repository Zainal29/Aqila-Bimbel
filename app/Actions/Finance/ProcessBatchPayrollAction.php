<?php

namespace App\Actions\Finance;

use App\Enums\BatchPayoutStatus;
use App\Enums\EscrowStatus;
use App\Models\PayoutItem;
use App\Models\PayoutMentor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ProcessBatchPayrollAction
{
    public function execute(int $mentorId, UploadedFile $buktiTransfer): PayoutMentor
    {
        return DB::transaction(function () use ($mentorId, $buktiTransfer): PayoutMentor {
            $items = PayoutItem::query()
                ->where('mentor_id', $mentorId)
                ->where('escrow_status', EscrowStatus::ReadyForPayout)
                ->whereNull('payout_mentor_id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw new RuntimeException('Tidak ada item honor siap cair (ready_for_payout) untuk mentor ini.');
            }

            $totalHonor = (float) $items->sum('nominal_honor');
            $totalTransport = (float) $items->sum('nominal_transport');
            $grandTotal = round($totalHonor + $totalTransport, 2);

            $kodePayout = 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            $buktiPath = $buktiTransfer->store("payouts/{$mentorId}", 'private');

            $payout = PayoutMentor::create([
                'mentor_id' => $mentorId,
                'kode_payout' => $kodePayout,
                'total_honor' => round($totalHonor, 2),
                'total_transport' => round($totalTransport, 2),
                'grand_total' => $grandTotal,
                'bukti_transfer_path' => $buktiPath,
                'status' => BatchPayoutStatus::Paid,
                'paid_at' => now(),
            ]);

            PayoutItem::whereIn('id', $items->pluck('id'))->update([
                'payout_mentor_id' => $payout->id,
                'escrow_status' => EscrowStatus::Paid,
            ]);

            return $payout->fresh();
        });
    }
}
