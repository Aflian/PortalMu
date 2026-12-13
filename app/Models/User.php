<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $nbm
 * @property int|null $ortom_id
 * @property int|null $role_id
 * @property bool $is_active
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Ortom|null $ortom
 * @property-read Role|null $role
 */
#[Fillable(['name', 'email', 'password', 'nbm', 'ortom_id', 'role_id', 'is_active', 'whatsapp_number', 'application_status', 'application_processed_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Cek apakah user memiliki permission tertentu (menggunakan nama lain agar tidak konflik dengan Auth).
     */
    public function hasPermission(string $permission): bool
    {
        if (! $this->role) {
            return false;
        }

        return in_array($permission, $this->role->cachedPermissions(), true);
    }

    /**
     * Cek apakah user memiliki salah satu dari beberapa permission.
     *
     * @param  array<int, string>  $permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        if (! $this->role) {
            return false;
        }

        $rolePerms = $this->role->cachedPermissions();
        foreach ($permissions as $perm) {
            if (in_array($perm, $rolePerms, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah user memiliki semua permission yang diberikan.
     *
     * @param  array<int, string>  $permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        if (! $this->role) {
            return false;
        }

        $rolePerms = $this->role->cachedPermissions();
        foreach ($permissions as $perm) {
            if (! in_array($perm, $rolePerms, true)) {
                return false;
            }
        }

        return true;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_reset_expires_at' => 'datetime',
            'application_processed_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    /**
     * @return BelongsTo<Ortom, $this>
     */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return HasMany<Post, $this> */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeForOrtom(Builder $query, int $ortomId): Builder
    {
        return $query->where('ortom_id', $ortomId);
    }

    /**
     * Accessor: cek apakah login dengan NBM atau email.
     */
    public function getCanLoginWithAttribute(): string
    {
        return $this->nbm ? 'nbm' : 'email';
    }

    /**
     * Cek apakah user bisa login (aktif dan punya kredensial).
     */
    public function canLogin(): bool
    {
        return $this->is_active && ($this->email || $this->nbm);
    }
}
