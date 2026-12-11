<?php

namespace App\Models;

use App\Enums\BatchPayoutStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('payout_mentors')]
#[Fillable([
    'mentor_id',
    'kode_payout',
    'total_honor',
    'total_transport',
    'grand_total',
    'bukti_transfer_path',
    'status',
    'paid_at',
])]
#[Hidden(['bukti_transfer_path'])]
class PayoutMentor extends Model
{
    protected $casts = [
        'total_honor' => 'decimal:2',
        'total_transport' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'status' => BatchPayoutStatus::class,
        'paid_at' => 'datetime',
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return HasMany<PayoutItem, $this> */
    public function payoutItems(): HasMany
    {
        return $this->hasMany(PayoutItem::class);
    }
}
