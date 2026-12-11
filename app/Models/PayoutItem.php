<?php

namespace App\Models;

use App\Enums\EscrowStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('payout_items')]
#[Fillable([
    'jadwal_id',
    'mentor_id',
    'payout_mentor_id',
    'nominal_honor',
    'nominal_transport',
    'escrow_status',
    'settle_after',
])]
class PayoutItem extends Model
{
    protected $casts = [
        'nominal_honor' => 'decimal:2',
        'nominal_transport' => 'decimal:2',
        'escrow_status' => EscrowStatus::class,
        'settle_after' => 'datetime',
    ];

    /** @return BelongsTo<Jadwal, $this> */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return BelongsTo<PayoutMentor, $this> */
    public function payoutMentor(): BelongsTo
    {
        return $this->belongsTo(PayoutMentor::class);
    }
}
