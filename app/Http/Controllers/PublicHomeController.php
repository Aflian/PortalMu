<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MemberStatistic;
use App\Models\Post;
use App\Services\PublicCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicHomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'ortom' => ['nullable', 'integer', 'exists:ortoms,id'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $hasFilters = ($filters['q'] ?? null) !== null
            || ($filters['ortom'] ?? null) !== null
            || ($filters['category'] ?? null) !== null;

        $home = PublicCache::home();
        $latestPosts = PublicCache::posts($home['featured']);
        $recentPosts = $latestPosts->take(3);
        $featuredPosts = $latestPosts;
        $feedPosts = PublicCache::paginatePosts($home['feed'], 9);

        if ($hasFilters || $request->filled('cursor')) {
            $filtered = Post::query()
                ->withoutGlobalScope('ortom')
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->with(['author:id,name', 'ortom:id,name,code,badge_color', 'category:id,name'])
                ->when($filters['q'] ?? null, function ($query, string $keyword): void {
                    if (DB::connection()->getDriverName() === 'mysql') {
                        $query->whereFullText(['title', 'excerpt', 'content'], $keyword);

                        return;
                    }

                    $query->where(function ($query) use ($keyword): void {
                        $query->where('title', 'like', "%{$keyword}%")
                            ->orWhere('excerpt', 'like', "%{$keyword}%")
                            ->orWhere('content', 'like', "%{$keyword}%");
                    });
                })
                ->when($filters['ortom'] ?? null, fn ($query, int $ortomId) => $query->where('ortom_id', $ortomId))
                ->when($filters['category'] ?? null, fn ($query, int $categoryId) => $query->where('category_id', $categoryId));

            if ($hasFilters) {
                $featuredPosts = (clone $filtered)->orderByDesc('published_at')->orderByDesc('id')->limit(4)->get();
            }

            $feedPosts = (clone $filtered)
                ->when($featuredPosts->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $featuredPosts->modelKeys()))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->cursorPaginate(9)
                ->withQueryString();
        }

        $statsSummary = Cache::remember('portal:kampar:summary', now()->addHours(24), function (): array {
            $verified = MemberStatistic::query()->verified();
            $totals = (clone $verified)
                ->selectRaw('COALESCE(SUM(warga_male),0) as warga_male')
                ->selectRaw('COALESCE(SUM(warga_female),0) as warga_female')
                ->selectRaw('COALESCE(SUM(kader_male),0) as kader_male')
                ->selectRaw('COALESCE(SUM(kader_female),0) as kader_female')
                ->first();
            $period = (clone $verified)
                ->orderByDesc('period_year')
                ->orderByDesc('period_semester')
                ->first(['period_year', 'period_semester', 'verified_at']);

            return [
                'warga_male' => (int) ($totals->warga_male ?? 0),
                'warga_female' => (int) ($totals->warga_female ?? 0),
                'kader_male' => (int) ($totals->kader_male ?? 0),
                'kader_female' => (int) ($totals->kader_female ?? 0),
                'period_label' => $period ? 'Semester '.$period->period_semester.' '.$period->period_year : null,
                'verified_at' => $period?->verified_at?->translatedFormat('M Y'),
            ];
        });

        $assetSummary = Cache::remember('portal:home:assets:summary', now()->addHours(24), function (): array {
            $verified = Asset::query()->verified();
            $totals = (clone $verified)
                ->selectRaw('COUNT(*) as total_count')
                ->selectRaw("SUM(CASE WHEN asset_type = 'tanah' THEN 1 ELSE 0 END) as tanah_count")
                ->selectRaw("SUM(CASE WHEN asset_type = 'gedung' THEN 1 ELSE 0 END) as gedung_count")
                ->selectRaw("SUM(CASE WHEN asset_type = 'kendaraan' THEN 1 ELSE 0 END) as kendaraan_count")
                ->selectRaw('COALESCE(SUM(area_m2),0) as total_area_m2')
                ->selectRaw("SUM(CASE WHEN wakaf_status = 'bersertifikat' THEN 1 ELSE 0 END) as wakaf_bersertifikat")
                ->first();

            return [
                'tanah_count' => (int) ($totals->tanah_count ?? 0),
                'gedung_count' => (int) ($totals->gedung_count ?? 0),
                'kendaraan_count' => (int) ($totals->kendaraan_count ?? 0),
                'total_area_m2' => (float) ($totals->total_area_m2 ?? 0),
                'total_count' => (int) ($totals->total_count ?? 0),
                'wakaf_bersertifikat' => (int) ($totals->wakaf_bersertifikat ?? 0),
            ];
        });

        $totalPublished = (int) Post::query()
            ->withoutGlobalScope('ortom')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->count();

        return view('welcome', [
            'hero' => $featuredPosts->first(),
            'featuredPosts' => $featuredPosts->slice(1, 3),
            'feedPosts' => $feedPosts,
            'recentPosts' => $recentPosts,
            'ortoms' => PublicCache::ortoms(),
            'categories' => PublicCache::categories(),
            'filters' => $filters,
            'resultCount' => $featuredPosts->count() + $feedPosts->count(),
            'hasPosts' => $featuredPosts->isNotEmpty() || $feedPosts->count() > 0,
            'hasFilters' => $hasFilters,
            'statsSummary' => $statsSummary,
            'assetSummary' => $assetSummary,
            'totalPublished' => $totalPublished,
        ]);
    }
}
