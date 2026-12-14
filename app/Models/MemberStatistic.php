<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $ortom_id
 * @property int $period_year
 * @property int $period_semester
 * @property int $warga_male
 * @property int $warga_female
 * @property int $kader_male
 * @property int $kader_female
 * @property string $status
 * @property string|null $note
 * @property int $submitted_by
 * @property int|null $verified_by
 * @property Carbon|null $verified_at
 */
#[Fillable(['ortom_id', 'period_year', 'period_semester', 'warga_male', 'warga_female', 'kader_male', 'kader_female', 'status', 'note', 'submitted_by', 'verified_by', 'verified_at'])]
class MemberStatistic extends Model
{
    protected static function booted(): void
    {
        static::saved(fn (self $stat) => self::flushPublicCacheIfVerified($stat));
        static::deleted(function (): void {
            Cache::forget('portal:kampar:summary');
            Cache::forget('portal:statistics:summary');
        });
    }

    public static function flushPublicCacheIfVerified(self $stat): void
    {
        if ($stat->status === 'verified' || $stat->getOriginal('status') === 'verified') {
            Cache::forget('portal:kampar:summary');
            Cache::forget('portal:statistics:summary');
        }
    }

    protected function casts(): array
    {
        return [
            'period_year' => 'integer',
            'period_semester' => 'integer',
            'warga_male' => 'integer',
            'warga_female' => 'integer',
            'kader_male' => 'integer',
            'kader_female' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return BelongsTo<User, $this> */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /** @return BelongsTo<User, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    #[Scope]
    protected function verified(Builder $query): Builder
    {
        return $query->where('status', 'verified');
    }
}
