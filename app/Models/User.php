<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property UserRole $role
 * @property string|null $no_wa
 * @property string $account_status
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'role', 'no_wa', 'account_status'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    protected static function booted(): void
    {
        static::saved(function (User $user): void {
            if (! empty($user->role)) {
                Role::firstOrCreate([
                    'name' => $user->role,
                    'guard_name' => 'web',
                ]);

                if (! $user->hasRole($user->role)) {
                    $user->syncRoles([$user->role]);
                }
            }
        });
    }

    public function dashboardUrl(): string
    {
        if ($this->hasRole('admin') || $this->role === UserRole::Admin) {
            return route('admin.dashboard', absolute: false);
        }

        if ($this->hasRole('mentor') || $this->role === UserRole::Mentor) {
            return route('mentor.dashboard', absolute: false);
        }

        return route('siswa.dashboard', absolute: false);
    }

    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => UserRole::class,
    ];

    /** @return HasOne<Mentor, $this> */
    public function mentor(): HasOne
    {
        return $this->hasOne(Mentor::class);
    }

    /** @return HasMany<Pendaftaran, $this> */
    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'siswa_user_id');
    }

    /** @return HasMany<JadwalSiswa, $this> */
    public function jadwalSiswas(): HasMany
    {
        return $this->hasMany(JadwalSiswa::class, 'siswa_user_id');
    }

    /** @return HasMany<Laporan, $this> */
    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'siswa_user_id');
    }

    /** @return HasMany<Rating, $this> */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'siswa_user_id');
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
