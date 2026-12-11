<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $user_id
 * @property array<int, string> $keahlian_materi
 * @property array<int, string> $jenjang_ajar
 * @property array<int, string> $mode_layanan
 * @property string $dokumen_cv_path
 * @property string $dokumen_ijazah_path
 * @property VerificationStatus $verification_status
 * @property int $revision_count
 * @property string|null $catatan_revisi
 * @property bool $is_online
 * @property string $rating_avg
 * @property int $rating_count
 */
#[Table('mentors')]
#[Fillable([
    'user_id',
    'keahlian_materi',
    'jenjang_ajar',
    'mode_layanan',
    'dokumen_cv_path',
    'dokumen_ijazah_path',
    'verification_status',
    'revision_count',
    'catatan_revisi',
    'is_online',
    'rating_avg',
    'rating_count',
    'verified_at',
])]
#[Hidden(['dokumen_cv_path', 'dokumen_ijazah_path'])]
class Mentor extends Model
{
    protected $casts = [
        'keahlian_materi' => 'array',
        'jenjang_ajar' => 'array',
        'mode_layanan' => 'array',
        'verification_status' => VerificationStatus::class,
        'revision_count' => 'integer',
        'is_online' => 'boolean',
        'rating_avg' => 'decimal:2',
        'rating_count' => 'integer',
        'verified_at' => 'datetime',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasOne<LokasiMentor, $this> */
    public function lokasi(): HasOne
    {
        return $this->hasOne(LokasiMentor::class);
    }

    /** @return HasMany<Jadwal, $this> */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    /** @return HasMany<PayoutItem, $this> */
    public function payoutItems(): HasMany
    {
        return $this->hasMany(PayoutItem::class);
    }

    /** @return HasMany<PayoutMentor, $this> */
    public function payoutMentors(): HasMany
    {
        return $this->hasMany(PayoutMentor::class);
    }

    /** @return HasMany<MateriAjar, $this> */
    public function materiAjars(): HasMany
    {
        return $this->hasMany(MateriAjar::class);
    }

    /** @return HasMany<Tugas, $this> */
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }

    /** @return HasMany<Rating, $this> */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /** @return HasMany<LiveSharing, $this> */
    public function liveSharings(): HasMany
    {
        return $this->hasMany(LiveSharing::class);
    }
}
