<?php

namespace App\Models;

use App\Enums\Jenjang;
use App\Enums\MateriVisibility;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('materi_ajars')]
#[Fillable([
    'mentor_id',
    'paket_belajar_id',
    'jadwal_id',
    'judul',
    'jenjang',
    'mapel',
    'file_path',
    'visibility',
])]
class MateriAjar extends Model
{
    protected $casts = [
        'jenjang' => Jenjang::class,
        'visibility' => MateriVisibility::class,
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return BelongsTo<PaketBelajar, $this> */
    public function paketBelajar(): BelongsTo
    {
        return $this->belongsTo(PaketBelajar::class);
    }

    /** @return BelongsTo<Jadwal, $this> */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }
}
