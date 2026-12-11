<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('live_sharing_pesertas')]
#[Fillable([
    'live_sharing_id',
    'user_id',
    'nama_peserta',
    'email',
    'no_wa',
    'registered_at',
])]
class LiveSharingPeserta extends Model
{
    protected $casts = [
        'registered_at' => 'datetime',
    ];

    /** @return BelongsTo<LiveSharing, $this> */
    public function liveSharing(): BelongsTo
    {
        return $this->belongsTo(LiveSharing::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
