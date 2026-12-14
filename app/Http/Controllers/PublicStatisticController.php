<?php

namespace App\Http\Controllers;

use App\Models\MemberStatistic;
use App\Models\Ortom;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PublicStatisticController extends Controller
{
    public function index(): View
    {
        /** @var array<string, mixed> $summary */
        $summary = Cache::remember('portal:statistics:summary', now()->addHours(24), function (): array {
            $verified = MemberStatistic::query()->verified();

            $totals = (clone $verified)
                ->selectRaw('COALESCE(SUM(warga_male),0) as warga_male')
                ->selectRaw('COALESCE(SUM(warga_female),0) as warga_female')
                ->selectRaw('COALESCE(SUM(kader_male),0) as kader_male')
                ->selectRaw('COALESCE(SUM(kader_female),0) as kader_female')
                ->first();

            $byOrtom = (clone $verified)
                ->select('ortom_id')
                ->selectRaw('SUM(warga_male + warga_female) as warga_total')
                ->selectRaw('SUM(kader_male + kader_female) as kader_total')
                ->groupBy('ortom_id')
                ->get()
                ->keyBy('ortom_id');

            $ortoms = Ortom::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'code', 'badge_color']);
            $rows = $ortoms->map(function (Ortom $ortom) use ($byOrtom): array {
                $row = $byOrtom->get($ortom->id);

                return [
                    'name' => $ortom->name,
                    'code' => $ortom->code,
                    'color' => $ortom->badge_color ?? '#006837',
                    'warga' => (int) ($row->warga_total ?? 0),
                    'kader' => (int) ($row->kader_total ?? 0),
                ];
            })->values()->all();

            $period = (clone $verified)
                ->orderByDesc('period_year')
                ->orderByDesc('period_semester')
                ->first(['period_year', 'period_semester', 'verified_at']);

            return [
                'warga_male' => (int) ($totals->warga_male ?? 0),
                'warga_female' => (int) ($totals->warga_female ?? 0),
                'kader_male' => (int) ($totals->kader_male ?? 0),
                'kader_female' => (int) ($totals->kader_female ?? 0),
                'rows' => $rows,
                'period_label' => $period ? 'Semester '.$period->period_semester.' '.$period->period_year : null,
                'verified_at' => $period?->verified_at?->translatedFormat('d M Y'),
            ];
        });

        return view('public.statistics', ['summary' => $summary]);
    }
}
