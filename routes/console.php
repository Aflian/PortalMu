<?php

use App\Jobs\FlushDocumentDownloadCounters;
use App\Jobs\FlushPostViewCounters;
use App\Jobs\GarbageCollectOrphanMedia;
use App\Jobs\PruneExpiredResetTokens;
use App\Jobs\PublishScheduledPosts;
use App\Jobs\PurgeSoftDeletedPosts;
use App\Jobs\WarmPublicCaches;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new PurgeSoftDeletedPosts)->daily()->name('purge-soft-deleted-posts');
Schedule::job(new PublishScheduledPosts)->everyMinute()->name('publish-scheduled-posts');
Schedule::job(new FlushPostViewCounters)->everyFiveMinutes()->name('flush-view-counters');
Schedule::job(new FlushDocumentDownloadCounters)->everyTenMinutes()->name('flush-download-counters');
Schedule::job(new GarbageCollectOrphanMedia)->hourly()->name('gc-orphan-media');
Schedule::job(new PruneExpiredResetTokens)->hourly()->name('prune-expired-reset-tokens');
Schedule::job(new WarmPublicCaches)->dailyAt('03:00')->name('warm-public-caches');

// `documents.download_count` flush runs with F2-08 when the documents model/schema exists.

// Run `php artisan schedule:work` locally; production cron runs `schedule:run` each minute.
