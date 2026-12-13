<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class FlushPostViewCounters implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        DB::transaction(function (): void {
            $counters = DB::table('post_view_counters')->lockForUpdate()->get();

            foreach ($counters as $counter) {
                if ($counter->views_count > 0) {
                    Post::query()->whereKey($counter->post_id)->increment('views_count', $counter->views_count);
                }

                DB::table('post_view_counters')->where('post_id', $counter->post_id)->update(['views_count' => 0]);
            }
        });
    }
}
