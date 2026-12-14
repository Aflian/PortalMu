<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $created_by
 * @property int|null $ortom_id
 * @property string $title
 * @property string|null $slug
 * @property string $category
 * @property string|null $description
 * @property string $file_path
 * @property string|null $file_name
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property int $download_count
 * @property bool $is_published
 * @property Carbon|null $published_at
 */
#[Fillable(['user_id', 'created_by', 'ortom_id', 'title', 'slug', 'category', 'description', 'file_path', 'file_name', 'mime_type', 'file_size', 'download_count', 'is_published', 'published_at'])]
class Document extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('portal:documents:latest'));
        static::deleted(fn () => Cache::forget('portal:documents:latest'));
        static::restored(fn () => Cache::forget('portal:documents:latest'));
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'download_count' => 'integer',
            'file_size' => 'integer',
        ];
    }

    /**
     * @param  Builder<Document>  $query
     * @return Builder<Document>
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function incrementDownload(): void
    {
        Cache::increment("dl:doc:{$this->id}");
    }
}
