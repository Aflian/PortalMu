<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $user_id
 * @property int $ortom_id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string|null $content
 * @property string|null $thumbnail_path
 * @property string $status
 * @property Carbon|null $published_at
 * @property int $views_count
 * @property Carbon|null $deleted_at
 * @property-read User $author
 * @property-read Ortom $ortom
 * @property-read Collection<int, MediaFile> $media
 */
#[Fillable(['user_id', 'ortom_id', 'category_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail_path', 'status', 'published_at', 'views_count', 'reviewed_by', 'rejection_reason'])]
class Post extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::addGlobalScope('ortom', function (Builder $query): void {
            $user = auth()->user();

            if ($user && ! in_array($user->role?->name, ['super-admin', 'editor-mpi'], true)) {
                $query->where('posts.ortom_id', $user->ortom_id);
            }
        });

        static::saved(function (Post $post): void {
            self::flushPublicCaches($post);
        });

        static::deleted(function (Post $post): void {
            self::flushPublicCaches($post);
        });

        static::restored(function (Post $post): void {
            self::flushPublicCaches($post);
        });

        static::updated(function (Post $post): void {
            if ($post->wasChanged('status')) {
                $fromStatus = $post->getOriginal('status');

                PostWorkflowLog::query()->updateOrCreate([
                    'post_id' => $post->id,
                    'user_id' => auth()->id() ?? $post->user_id,
                    'from_status' => $fromStatus,
                    'to_status' => $post->status,
                ], ['note' => $post->rejection_reason]);
            }
        });

        static::deleting(function (Post $post): void {
            if (! $post->isForceDeleting()) {
                PostWorkflowLog::query()->create([
                    'post_id' => $post->id,
                    'user_id' => auth()->id() ?? $post->user_id,
                    'from_status' => $post->status,
                    'to_status' => 'deleted',
                ]);
            }
        });

        static::restored(function (Post $post): void {
            PostWorkflowLog::query()->create([
                'post_id' => $post->id,
                'user_id' => auth()->id() ?? $post->user_id,
                'from_status' => 'deleted',
                'to_status' => $post->status,
            ]);
        });

    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    /**
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeForOrtom(Builder $query, int $ortomId): Builder
    {
        return $query->where('ortom_id', $ortomId);
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<Ortom, $this> */
    public function ortom(): BelongsTo
    {
        return $this->belongsTo(Ortom::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsToMany<Tag, $this> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tags');
    }

    /** @return HasMany<MediaFile, $this> */
    public function media(): HasMany
    {
        return $this->hasMany(MediaFile::class);
    }

    /** @return HasMany<PostMedia, $this> */
    public function gallery(): HasMany
    {
        return $this->hasMany(PostMedia::class)->orderBy('sort_order');
    }

    private static function flushPublicCaches(self $post): void
    {
        Cache::forget('portal:home');
        Cache::forget('portal:categories');
        Cache::forget("portal:post:{$post->slug}");
        Cache::forget("portal:post:{$post->getOriginal('slug')}");
        Cache::forget("portal:channel:{$post->ortom_id}:p1");
        Cache::forget("portal:channel:{$post->getOriginal('ortom_id')}:p1");
    }
}
