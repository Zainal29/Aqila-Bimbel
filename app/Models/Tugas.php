<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('tugas')]
#[Fillable([
    'mentor_id',
    'jadwal_id',
    'judul',
    'instruksi',
    'deadline',
])]
class Tugas extends Model
{
    protected $casts = [
        'deadline' => 'datetime',
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return BelongsTo<Jadwal, $this> */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /** @return HasMany<PengumpulanTugas, $this> */
    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }
}
