<?php

namespace App\Models;

use App\Enums\StatusHadir;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('absensis')]
#[Fillable([
    'jadwal_id',
    'siswa_user_id',
    'status_hadir',
    'catatan_materi',
    'foto_dokumentasi_path',
])]
class Absensi extends Model
{
    protected $casts = [
        'status_hadir' => StatusHadir::class,
    ];

    /** @return BelongsTo<Jadwal, $this> */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /** @return BelongsTo<User, $this> */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_user_id');
    }
}
