<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'display_name'])]
class Role extends Model
{
    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return BelongsToMany<Permission, $this>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function setPermissions(array $permissionIds): void
    {
        $this->permissions()->sync($permissionIds);
        $this->clearPermissionCache();
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->cachedPermissions(), true);
    }

    /**
     * Cache daftar permission untuk peran.
     *
     * @return array<int, string>
     */
    public function cachedPermissions(): array
    {
        $cacheKey = "rbac:role:{$this->id}:perms";

        return cache()->remember($cacheKey, now()->addMinute(), function () {
            return $this->permissions()->pluck('name')->all();
        });
    }

    /**
     * Clear cache permission untuk peran.
     */
    public function clearPermissionCache(): void
    {
        cache()->forget("rbac:role:{$this->id}:perms");
    }
}
