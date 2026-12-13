<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class PublishScheduledPosts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Post::query()
            ->where('status', 'draft')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->chunkById(100, function ($posts): void {
                foreach ($posts as $post) {
                    $post->update(['status' => 'published']);
                    Cache::forget('portal:home');
                    Cache::forget("portal:post:{$post->slug}");
                    Cache::forget("portal:channel:{$post->ortom_id}:p1");
                }
            });
    }
}
