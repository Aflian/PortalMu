<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PublicAssetController extends Controller
{
    public function index(): View
    {
        $cachedSummary = Cache::get('portal:assets:summary');
        if (! is_array($cachedSummary) || ! array_key_exists('rows', $cachedSummary)) {
            Cache::forget('portal:assets:summary');
        }

        /** @var array<string, mixed> $summary */
        $summary = Cache::remember('portal:assets:summary', now()->addHours(24), function (): array {
            $verified = Asset::query()->verified();

            $totals = (clone $verified)
                ->selectRaw('COUNT(*) as total_count')
                ->selectRaw("SUM(CASE WHEN asset_type = 'tanah' THEN 1 ELSE 0 END) as tanah_count")
                ->selectRaw("SUM(CASE WHEN asset_type = 'gedung' THEN 1 ELSE 0 END) as gedung_count")
                ->selectRaw("SUM(CASE WHEN asset_type = 'kendaraan' THEN 1 ELSE 0 END) as kendaraan_count")
                ->selectRaw('COALESCE(SUM(area_m2),0) as total_area_m2')
                ->selectRaw("SUM(CASE WHEN wakaf_status = 'bersertifikat' THEN 1 ELSE 0 END) as wakaf_bersertifikat")
                ->selectRaw("SUM(CASE WHEN wakaf_status = 'proses' THEN 1 ELSE 0 END) as wakaf_proses")
                ->selectRaw("SUM(CASE WHEN wakaf_status = 'belum' THEN 1 ELSE 0 END) as wakaf_belum")
                ->first();

            $byType = (clone $verified)
                ->select('asset_type')
                ->selectRaw('COUNT(*) as total')
                ->selectRaw('COALESCE(SUM(area_m2),0) as area_m2')
                ->groupBy('asset_type')
                ->get()
                ->keyBy('asset_type');

            $rows = collect(Asset::TYPES)->map(fn (string $label, string $type): array => [
                'type' => $type,
                'label' => $label,
                'total' => (int) ($byType[$type]->total ?? 0),
                'area_m2' => (float) ($byType[$type]->area_m2 ?? 0),
            ])->values()->all();

            return [
                'total_count' => (int) ($totals->total_count ?? 0),
                'tanah_count' => (int) ($totals->tanah_count ?? 0),
                'gedung_count' => (int) ($totals->gedung_count ?? 0),
                'kendaraan_count' => (int) ($totals->kendaraan_count ?? 0),
                'total_area_m2' => (float) ($totals->total_area_m2 ?? 0),
                'wakaf_bersertifikat' => (int) ($totals->wakaf_bersertifikat ?? 0),
                'wakaf_proses' => (int) ($totals->wakaf_proses ?? 0),
                'wakaf_belum' => (int) ($totals->wakaf_belum ?? 0),
                'rows' => $rows,
            ];
        });

        return view('public.assets', ['summary' => $summary]);
    }
}
