<?php

namespace App\Jobs;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class FlushDocumentDownloadCounters implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Document::query()->select('id')->chunkById(100, function ($documents): void {
            foreach ($documents as $document) {
                $key = "dl:doc:{$document->id}";
                $count = Cache::pull($key, 0);
                if (is_numeric($count) && (int) $count > 0) {
                    DB::table('documents')->where('id', $document->id)->increment('download_count', (int) $count);
                }
            }
        });
    }
}
