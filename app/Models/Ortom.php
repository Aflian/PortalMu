<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $type
 * @property int|null $parent_id
 * @property string|null $badge_color
 * @property string|null $kecamatan
 * @property string|null $kelurahan
 * @property string|null $description
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read Ortom|null $parent
 * @property-read Collection<int, Ortom> $children
 * @property-read Collection<int, User> $users
 */
#[Fillable(['code', 'name', 'type', 'parent_id', 'badge_color', 'kecamatan', 'kelurahan', 'description', 'is_active'])]
class Ortom extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /**
     * @param  Builder<Ortom>  $query
     * @return Builder<Ortom>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ortoms visible to a user. Master navigation may still use active().
     *
     * @param  Builder<Ortom>  $query
     * @return Builder<Ortom>
     */
    public function scopeForUser(Builder $query, User $user): Builder
    {
        if (in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)) {
            return $query;
        }

        return $query->whereKey($user->ortom_id);
    }

    /** @return BelongsTo<Ortom, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** @return HasMany<Ortom, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** @return Builder<Ortom> */
    public function ancestors(): Builder
    {
        $ids = [];
        $parentId = $this->parent_id;

        while ($parentId !== null && ! in_array($parentId, $ids, true)) {
            $ids[] = $parentId;
            $parentId = self::query()->whereKey($parentId)->value('parent_id');
        }

        return self::query()->whereKey($ids);
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            cache()->forget('portal:ortoms:nav');
            cache()->forget('portal:home');
        });
        static::deleted(function (): void {
            cache()->forget('portal:ortoms:nav');
            cache()->forget('portal:home');
        });
        static::restored(function (): void {
            cache()->forget('portal:ortoms:nav');
            cache()->forget('portal:home');
        });
    }
}
