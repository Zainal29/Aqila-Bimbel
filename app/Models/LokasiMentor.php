<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('lokasi_mentors')]
#[Fillable([
    'mentor_id',
    'alamat_lengkap',
    'latitude',
    'longitude',
    'radius_km',
])]
class LokasiMentor extends Model
{
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius_km' => 'integer',
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }
}
