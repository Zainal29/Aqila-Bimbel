<?php

namespace App\Models;

use App\Enums\SlotLockStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('slot_locks')]
#[Fillable([
    'pendaftaran_id',
    'mentor_id',
    'waktu_mulai',
    'waktu_selesai',
    'lock_status',
    'expires_at',
])]
class SlotLock extends Model
{
    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'lock_status' => SlotLockStatus::class,
        'expires_at' => 'datetime',
    ];

    /** @return BelongsTo<Pendaftaran, $this> */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }
}
