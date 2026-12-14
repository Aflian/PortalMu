<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $ortom_id
 * @property string $name
 * @property string $slug
 * @property string $aum_category
 * @property string|null $kecamatan
 * @property string|null $kelurahan
 * @property string|null $address
 * @property string $latitude
 * @property string $longitude
 * @property string|null $description
 * @property string|null $photo_path
 * @property string|null $phone
 * @property bool $is_verified
 * @property int|null $verified_by
 * @property Carbon|null $verified_at
 * @property int $created_by
 * @property Carbon|null $deleted_at
 */
#[Fillable(['ortom_id', 'name', 'slug', 'aum_category', 'kecamatan', 'kelurahan', 'address', 'latitude', 'longitude', 'description', 'photo_path', 'phone', 'is_verified', 'verified_by', 'verified_at', 'created_by'])]
class AumLocation extends Model
{
    use SoftDeletes;

    public const CATEGORIES = [
        'masjid' => 'Masjid/Mushala',
        'sekolah' => 'Sekolah/Madrasah',
        'klinik' => 'Klinik/Kesehatan',
        'panti' => 'Panti/Asuhan',
        'sekretariat' => 'Sekretariat/Kantor',
        'lainnya' => 'Lainnya',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => self::flushPublicCache());
        static::deleted(fn () => self::flushPublicCache());
        static::restored(fn () => self::flushPublicCache());
    }

    public static function flushPublicCache(): void
    {
        Cache::forget('portal:map:geojson');
        Cache::forget('portal:home');
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return BelongsTo<User, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** @return HasMany<Event, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function verified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }
}
