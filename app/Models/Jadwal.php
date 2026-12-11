<?php

namespace App\Models;

use App\Enums\DispatchStatus;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\SessionStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('jadwals')]
#[Fillable([
    'mentor_id',
    'materi',
    'metode_belajar',
    'mode_layanan',
    'kuota_maksimal',
    'kuota_terisi',
    'waktu_mulai',
    'waktu_selesai',
    'link_zoom',
    'rejected_mentor_ids',
    'dispatch_status',
    'session_status',
    'sla_expired_at',
    'completed_at',
    'dispute_deadline',
])]
class Jadwal extends Model
{
    protected $casts = [
        'metode_belajar' => MetodeBelajar::class,
        'mode_layanan' => ModeLayanan::class,
        'kuota_maksimal' => 'integer',
        'kuota_terisi' => 'integer',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'rejected_mentor_ids' => 'array',
        'dispatch_status' => DispatchStatus::class,
        'session_status' => SessionStatus::class,
        'sla_expired_at' => 'datetime',
        'completed_at' => 'datetime',
        'dispute_deadline' => 'datetime',
    ];

    /** @return BelongsTo<Mentor, $this> */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    /** @return HasMany<JadwalSiswa, $this> */
    public function jadwalSiswas(): HasMany
    {
        return $this->hasMany(JadwalSiswa::class);
    }

    /**
     * @return HasMany<JadwalSiswa, $this>
     */
    public function siswas(): HasMany
    {
        return $this->hasMany(JadwalSiswa::class);
    }

    /** @return HasMany<TrackingSesi, $this> */
    public function trackingSesis(): HasMany
    {
        return $this->hasMany(TrackingSesi::class);
    }

    /** @return HasMany<Absensi, $this> */
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    /** @return HasMany<RescheduleLog, $this> */
    public function rescheduleLogs(): HasMany
    {
        return $this->hasMany(RescheduleLog::class);
    }

    /** @return HasOne<SessionDispute, $this> */
    public function sessionDispute(): HasOne
    {
        return $this->hasOne(SessionDispute::class);
    }

    /** @return HasOne<PayoutItem, $this> */
    public function payoutItem(): HasOne
    {
        return $this->hasOne(PayoutItem::class);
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
}
