<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Ortom;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;

/**
 * Cache publik hanya menyimpan ID/array primitif agar aman dibaca kembali
 * dengan konfigurasi `cache.serializable_classes` bawaan Laravel 13.
 */
class PublicCache
{
    private const HOME_MINUTES = 15;

    private const CHANNEL_MINUTES = 30;

    private const ARTICLE_MINUTES = 60;

    /**
     * @return array{featured: array<int, int>, feed: array<int, int>}
     */
    public static function home(): array
    {
        /** @var array{featured: array<int, int>, feed: array<int, int>} $ids */
        $ids = Cache::remember('portal:home', now()->addMinutes(self::HOME_MINUTES), function (): array {
            $base = Post::query()
                ->withoutGlobalScope('ortom')
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now());

            $featured = (clone $base)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(4)
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            $feed = (clone $base)
                ->whereNotIn('id', $featured)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(10)
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            return ['featured' => $featured, 'feed' => $feed];
        });

        return $ids;
    }

    /**
     * @param  array<int, int>  $ids
     * @return Collection<int, Post>
     */
    public static function posts(array $ids): Collection
    {
        $ids = array_values(array_unique($ids));

        if ($ids === []) {
            return new Collection;
        }

        $order = array_flip($ids);

        return Post::query()
            ->withoutGlobalScope('ortom')
            ->whereKey($ids)
            ->with(['author:id,name', 'ortom:id,name,code,badge_color', 'category:id,name'])
            ->get()
            ->sortBy(fn (Post $post): int => $order[$post->id])
            ->values();
    }

    /**
     * @param  array<int, int>  $ids
     * @return CursorPaginator<int, Post>
     */
    public static function paginatePosts(array $ids, int $perPage): CursorPaginator
    {
        return new CursorPaginator(self::posts($ids), $perPage, null, [
            'path' => Paginator::resolveCurrentPath(),
            'cursorName' => 'cursor',
            'parameters' => ['published_at', 'id'],
        ]);
    }

    /** @return Collection<int, Ortom> */
    public static function ortoms(): Collection
    {
        /** @var array<int, array<string, mixed>> $rows */
        $rows = Cache::remember('portal:ortoms:nav', now()->addDay(), fn (): array => Ortom::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'badge_color'])
            ->toArray());

        return Ortom::hydrate($rows);
    }

    /** @return Collection<int, Category> */
    public static function categories(): Collection
    {
        /** @var array<int, array<string, mixed>> $rows */
        $rows = Cache::remember('portal:categories', now()->addHour(), fn (): array => Category::query()
            ->whereHas('posts', fn ($query) => $query
                ->withoutGlobalScope('ortom')
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now()))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->toArray());

        return Category::hydrate($rows);
    }

    public static function articleId(string $slug): int
    {
        return Cache::remember("portal:post:{$slug}", now()->addMinutes(self::ARTICLE_MINUTES), fn (): int => Post::query()
            ->withoutGlobalScope('ortom')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail(['id'])
            ->id);
    }

    /** @return array<int, int> */
    public static function channelPostIds(int $ortomId): array
    {
        return Cache::remember("portal:channel:{$ortomId}:p1", now()->addMinutes(self::CHANNEL_MINUTES), fn (): array => Post::query()
            ->withoutGlobalScope('ortom')
            ->where('ortom_id', $ortomId)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(13)
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all());
    }
}
