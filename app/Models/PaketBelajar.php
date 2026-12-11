<?php

namespace App\Models;

use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('paket_belajars')]
#[Fillable([
    'nama_paket',
    'metode_belajar',
    'mode_layanan',
    'jenjang',
    'jumlah_pertemuan',
    'kapasitas_maksimal',
    'harga_paket',
    'tarif_transport_per_km',
    'is_active',
])]
class PaketBelajar extends Model
{
    protected $casts = [
        'metode_belajar' => MetodeBelajar::class,
        'mode_layanan' => ModeLayanan::class,
        'jenjang' => Jenjang::class,
        'jumlah_pertemuan' => 'integer',
        'kapasitas_maksimal' => 'integer',
        'harga_paket' => 'decimal:2',
        'tarif_transport_per_km' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /** @return HasMany<Pendaftaran, $this> */
    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    /** @return HasMany<MateriAjar, $this> */
    public function materiAjars(): HasMany
    {
        return $this->hasMany(MateriAjar::class);
    }
}
