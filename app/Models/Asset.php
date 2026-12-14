<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $ortom_id
 * @property int|null $aum_location_id
 * @property string $asset_type
 * @property string $name
 * @property string|null $description
 * @property string|null $area_m2
 * @property string|null $vehicle_kind
 * @property string $wakaf_status
 * @property string|null $certificate_number
 * @property string|null $estimated_value
 * @property int|null $acquired_year
 * @property bool $is_verified
 * @property int|null $verified_by
 * @property Carbon|null $verified_at
 * @property int $created_by
 */
#[Fillable(['ortom_id', 'aum_location_id', 'asset_type', 'name', 'description', 'area_m2', 'vehicle_kind', 'wakaf_status', 'certificate_number', 'estimated_value', 'acquired_year', 'is_verified', 'verified_by', 'verified_at', 'created_by'])]
class Asset extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'tanah' => 'Tanah',
        'gedung' => 'Gedung',
        'kendaraan' => 'Kendaraan',
        'lainnya' => 'Lainnya',
    ];

    public const WAKAF_STATUSES = [
        'bersertifikat' => 'Bersertifikat',
        'proses' => 'Dalam proses',
        'belum' => 'Belum wakaf/bersertifikat',
    ];

    protected static function booted(): void
    {
        static::saved(fn (self $asset) => self::flushPublicCacheIfNeeded($asset));
        static::deleted(fn () => self::flushPublicSummaryCaches());
        static::restored(fn () => self::flushPublicSummaryCaches());
    }

    public static function flushPublicCacheIfNeeded(self $asset): void
    {
        if ($asset->is_verified || (bool) $asset->getOriginal('is_verified') === true) {
            self::flushPublicSummaryCaches();
        }
    }

    public static function flushPublicSummaryCaches(): void
    {
        Cache::forget('portal:assets:summary');
        Cache::forget('portal:home:assets:summary');
    }

    protected function casts(): array
    {
        return [
            'area_m2' => 'decimal:2',
            'estimated_value' => 'decimal:2',
            'acquired_year' => 'integer',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return BelongsTo<AumLocation, $this> */
    public function aumLocation(): BelongsTo
    {
        return $this->belongsTo(AumLocation::class);
    }

    /** @return BelongsTo<User, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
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
