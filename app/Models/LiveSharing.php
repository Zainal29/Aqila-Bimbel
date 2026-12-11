<?php

namespace App\Models;

use App\Enums\Jenjang;
use App\Enums\LiveSharingStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('live_sharings')]
#[Fillable([
    'mentor_id',
    'judul',
    'deskripsi',
    'jenjang',
    'waktu_mulai',
    'waktu_selesai',
    'link_zoom',
    'kuota_maksimal',
    'status',
])]
class LiveSharing extends Model
{
    protected $casts = [
        'jenjang' => Jenjang::class,
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'kuota_maksimal' => 'integer',
        'status' => LiveSharingStatus::class,
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return HasMany<LiveSharingPeserta, $this> */
    public function pesertas(): HasMany
    {
        return $this->hasMany(LiveSharingPeserta::class);
    }
}
