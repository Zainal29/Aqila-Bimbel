<?php

namespace App\Models;

use App\Enums\PembayaranStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('pembayarans')]
#[Fillable([
    'pendaftaran_id',
    'xendit_invoice_id',
    'external_id',
    'invoice_url',
    'payment_method',
    'payment_channel',
    'amount',
    'status',
    'paid_at',
    'expired_at',
])]
class Pembayaran extends Model
{
    protected $casts = [
        'amount' => 'decimal:2',
        'status' => PembayaranStatus::class,
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    /** @return BelongsTo<Pendaftaran, $this> */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}
