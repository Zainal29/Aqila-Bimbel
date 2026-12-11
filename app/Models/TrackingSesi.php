<?php

namespace App\Models;

use App\Enums\TrackingMilestone;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('tracking_sesis')]
#[Fillable([
    'jadwal_id',
    'milestone',
    'mentor_lat',
    'mentor_lng',
    'distance_to_target_m',
    'geofence_valid',
    'recorded_at',
])]
class TrackingSesi extends Model
{
    protected $casts = [
        'milestone' => TrackingMilestone::class,
        'mentor_lat' => 'decimal:8',
        'mentor_lng' => 'decimal:8',
        'distance_to_target_m' => 'decimal:2',
        'geofence_valid' => 'boolean',
        'recorded_at' => 'datetime',
    ];

    /** @return BelongsTo<Jadwal, $this> */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }
}
