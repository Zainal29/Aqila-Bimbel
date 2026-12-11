<?php

namespace App\Models;

use App\Enums\RescheduleStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('reschedule_logs')]
#[Fillable([
    'jadwal_id',
    'requested_by_user_id',
    'waktu_lama',
    'waktu_baru',
    'alasan',
    'status',
    'reviewed_by_admin_id',
])]
class RescheduleLog extends Model
{
    protected $casts = [
        'waktu_lama' => 'datetime',
        'waktu_baru' => 'datetime',
        'status' => RescheduleStatus::class,
    ];

    /** @return BelongsTo<Jadwal, $this> */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /** @return BelongsTo<User, $this> */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function reviewedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_admin_id');
    }
}
