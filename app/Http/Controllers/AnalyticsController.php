<?php

namespace App\Http\Controllers;

use App\Models\Ortom;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authorizedUser($request);
        [$from, $to, $filters] = $this->filters($request);
        $rows = $this->reportRows($user, $from, $to);
        $totals = [
            'posts' => $rows->sum('posts_count'),
            'views' => $rows->sum('views_count'),
        ];

        return view('manage.analytics.index', [
            'user' => $user,
            'rows' => $rows,
            'totals' => $totals,
            'filters' => $filters,
            'periodLabel' => $from->translatedFormat('F Y').' – '.$to->translatedFormat('F Y'),
            'maxPosts' => max(1, (int) $rows->max('posts_count')),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $user = $this->authorizedUser($request);
        [$from, $to] = $this->filters($request);
        $rows = $this->reportRows($user, $from, $to);
        $filename = 'laporan-keaktifan-ortom-'.$from->format('Y-m').'-'.$to->format('Y-m').'.csv';

        return response()->streamDownload(function () use ($rows, $from, $to): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Periode', $from->format('Y-m').' s/d '.$to->format('Y-m')]);
            fputcsv($handle, []);
            fputcsv($handle, ['Ortom', 'Kode', 'Jumlah publikasi', 'Total views']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['ortom_name'],
                    $row['ortom_code'],
                    $row['posts_count'],
                    $row['views_count'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: array{from:string,to:string}}
     */
    private function filters(Request $request): array
    {
        $defaultFrom = now()->startOfMonth()->subMonths(5)->format('Y-m');
        $defaultTo = now()->startOfMonth()->format('Y-m');

        $validated = $request->validate([
            'from' => ['nullable', 'date_format:Y-m'],
            'to' => ['nullable', 'date_format:Y-m'],
        ]);

        $fromValue = is_string($validated['from'] ?? null) ? $validated['from'] : $defaultFrom;
        $toValue = is_string($validated['to'] ?? null) ? $validated['to'] : $defaultTo;

        $from = Carbon::parse($fromValue.'-01')->startOfMonth();
        $to = Carbon::parse($toValue.'-01')->startOfMonth();

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to, ['from' => $from->format('Y-m'), 'to' => $to->format('Y-m')]];
    }

    /**
     * @return Collection<int, array{ortom_name:string,ortom_code:string,posts_count:int,views_count:int}>
     */
    private function reportRows(User $user, Carbon $from, Carbon $to): Collection
    {
        $ortomQuery = Ortom::query()->where('is_active', true)->orderBy('name');
        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $ortomQuery->where('id', $user->ortom_id);
        }

        $ortoms = $ortomQuery->get(['id', 'name', 'code']);

        $postsQuery = Post::query()
            ->withoutGlobalScope('ortom')
            ->selectRaw('ortom_id, COUNT(*) as posts_count, COALESCE(SUM(views_count),0) as views_count')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->whereBetween('published_at', [$from->copy()->startOfMonth(), $to->copy()->endOfMonth()])
            ->groupBy('ortom_id');

        if (! $user->hasAnyPermission(['berita.moderasi', 'ortom.kelola']) && $user->ortom_id) {
            $postsQuery->where('ortom_id', $user->ortom_id);
        }

        $stats = $postsQuery->get()->keyBy('ortom_id');

        return $ortoms->map(function (Ortom $ortom) use ($stats): array {
            $row = $stats->get($ortom->id);

            return [
                'ortom_name' => $ortom->name,
                'ortom_code' => $ortom->code,
                'posts_count' => (int) ($row->posts_count ?? 0),
                'views_count' => (int) ($row->views_count ?? 0),
            ];
        })->values();
    }

    private function authorizedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasPermission('analitik.lihat'), 403);

        return $user;
    }
}
