<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class PurgeSoftDeletedPosts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Post::onlyTrashed()
            ->where('deleted_at', '<=', now()->subDays(14))
            ->with(['media', 'gallery'])
            ->chunkById(100, function ($posts): void {
                foreach ($posts as $post) {
                    foreach ($post->media as $media) {
                        $media->deleteFile();
                        $media->delete();
                    }

                    foreach ($post->gallery as $media) {
                        $media->deleteFile();
                        $media->delete();
                    }

                    if ($post->thumbnail_path) {
                        Storage::disk('public')->delete($post->thumbnail_path);
                    }

                    $post->media()->delete();
                    $post->forceDelete();
                }
            });
    }
}
