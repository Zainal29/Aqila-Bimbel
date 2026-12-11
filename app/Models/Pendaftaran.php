<?php

namespace App\Models;

use App\Enums\PendaftaranStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('pendaftarans')]
#[Fillable([
    'kode_pendaftaran',
    'siswa_user_id',
    'paket_belajar_id',
    'selected_mentor_id',
    'nama_siswa',
    'nama_ortu',
    'no_wa_ortu',
    'email_ortu',
    'materi_dipilih',
    'alamat_siswa',
    'latitude',
    'longitude',
    'estimasi_jarak_km',
    'biaya_kelas',
    'biaya_transport',
    'total_tagihan',
    'sisa_kuota_pertemuan',
    'status',
])]
class Pendaftaran extends Model
{
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'estimasi_jarak_km' => 'decimal:2',
        'biaya_kelas' => 'decimal:2',
        'biaya_transport' => 'decimal:2',
        'total_tagihan' => 'decimal:2',
        'sisa_kuota_pertemuan' => 'integer',
        'status' => PendaftaranStatus::class,
    ];

    /** @return BelongsTo<User, $this> */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_user_id');
    }

    /** @return BelongsTo<PaketBelajar, $this> */
    public function paketBelajar(): BelongsTo
    {
        return $this->belongsTo(PaketBelajar::class);
    }

    /** @return BelongsTo<Mentor, $this> */
    public function selectedMentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class, 'selected_mentor_id');
    }

    /** @return HasOne<SlotLock, $this> */
    public function slotLock(): HasOne
    {
        return $this->hasOne(SlotLock::class);
    }

    /** @return HasMany<Pembayaran, $this> */
    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    /** @return HasMany<JadwalSiswa, $this> */
    public function jadwalSiswas(): HasMany
    {
        return $this->hasMany(JadwalSiswa::class);
    }

    /** @return HasOne<Refund, $this> */
    public function refund(): HasOne
    {
        return $this->hasOne(Refund::class);
    }

    /** @return HasMany<Laporan, $this> */
    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
