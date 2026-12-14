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
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string $event_type
 * @property string|null $location_name
 * @property Carbon $start_time
 * @property Carbon|null $end_time
 * @property string $recurrence
 * @property Carbon|null $recurrence_until
 * @property bool $is_published
 * @property int $created_by
 */
#[Fillable(['ortom_id', 'aum_location_id', 'title', 'slug', 'description', 'event_type', 'location_name', 'start_time', 'end_time', 'recurrence', 'recurrence_until', 'is_published', 'created_by'])]
class Event extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'pengajian' => 'Pengajian',
        'musyawarah' => 'Musyawarah',
        'kegiatan' => 'Kegiatan',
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
        Cache::forget('portal:events:upcoming');
        Cache::forget('portal:home');
    }

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'recurrence_until' => 'date',
            'is_published' => 'boolean',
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
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function upcoming(Builder $query): Builder
    {
        return $query->published()->where('start_time', '>=', now()->startOfDay())->orderBy('start_time');
    }
}
