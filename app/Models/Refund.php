<?php

namespace App\Models;

use App\Enums\RefundStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('refunds')]
#[Fillable([
    'pendaftaran_id',
    'nominal_refund',
    'alasan',
    'bukti_transfer_path',
    'status',
    'processed_at',
])]
#[Hidden(['bukti_transfer_path'])]
class Refund extends Model
{
    protected $casts = [
        'nominal_refund' => 'decimal:2',
        'status' => RefundStatus::class,
        'processed_at' => 'datetime',
    ];

    /** @return BelongsTo<Pendaftaran, $this> */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}
