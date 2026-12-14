<?php

use App\Models\Asset;
use App\Models\AumLocation;
use App\Models\CadreMember;
use App\Models\Document;
use App\Models\Event;
use App\Models\MemberStatistic;
use Illuminate\Support\Facades\Artisan;

it('seeds repeatable local demo data without publishing unverified records', function () {
    Artisan::call('db:seed');

    $counts = [
        AumLocation::query()->count(),
        Event::query()->count(),
        Document::query()->count(),
        MemberStatistic::query()->count(),
        CadreMember::query()->count(),
        Asset::query()->count(),
    ];

    Artisan::call('db:seed');

    expect([
        AumLocation::query()->count(),
        Event::query()->count(),
        Document::query()->count(),
        MemberStatistic::query()->count(),
        CadreMember::query()->count(),
        Asset::query()->count(),
    ])->toBe($counts)
        ->and(AumLocation::query()->where('is_verified', true)->count())->toBe(0)
        ->and(Document::query()->where('is_published', true)->count())->toBe(0)
        ->and(MemberStatistic::query()->where('status', 'verified')->count())->toBe(0)
        ->and(Asset::query()->where('is_verified', true)->count())->toBe(0);
});
