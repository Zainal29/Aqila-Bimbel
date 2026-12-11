<?php

namespace App\Models;

use App\Enums\LaporanStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('laporans')]
#[Fillable([
    'pendaftaran_id',
    'siswa_user_id',
    'periode',
    'rata_rata_nilai',
    'total_hadir',
    'catatan_akhir',
    'file_pdf_path',
    'status',
    'published_at',
])]
#[Hidden(['file_pdf_path'])]
class Laporan extends Model
{
    protected $casts = [
        'rata_rata_nilai' => 'decimal:2',
        'total_hadir' => 'integer',
        'status' => LaporanStatus::class,
        'published_at' => 'datetime',
    ];

    /** @return BelongsTo<Pendaftaran, $this> */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    /** @return BelongsTo<User, $this> */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_user_id');
    }
}
