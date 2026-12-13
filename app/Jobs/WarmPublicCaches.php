<?php

namespace App\Jobs;

use App\Models\Ortom;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class WarmPublicCaches implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Cache::remember('portal:home', now()->addMinutes(15), fn () => Post::query()
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->with(['ortom:id,name,badge_color'])
            ->latest('published_at')
            ->limit(20)
            ->get(['id', 'ortom_id', 'title', 'slug', 'excerpt', 'thumbnail_path', 'published_at', 'views_count']));

        Cache::remember('portal:ortoms:nav', now()->addDay(), fn () => Ortom::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'type', 'badge_color']));
    }
}
