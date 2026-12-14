@extends('layouts.manage')
@section('title', 'Analitik Keaktifan Ortom')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <p class="text-sm font-bold text-[#0B5FA5]">Evaluasi</p>
        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Keaktifan publikasi Ortom</h1>
        <p class="mt-2 text-sm text-slate-600">Jumlah berita terbit dan total views per Ortom pada periode terpilih. Data dibatasi sesuai cakupan akses.</p>
    </div>
    <a href="{{ route('manage.analytics.export', request()->query()) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Ekspor CSV</a>
</header>

<form method="GET" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:grid-cols-[180px_180px_auto] sm:items-end">
    <div>
        <label class="block text-sm font-semibold text-slate-800">Dari bulan</label>
        <input type="month" name="from" value="{{ $filters['from'] }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Sampai bulan</label>
        <input type="month" name="to" value="{{ $filters['to'] }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <button class="rounded-xl bg-[#006837] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Terapkan filter</button>
</form>

<section class="mt-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><p class="text-sm font-semibold text-slate-600">Periode</p><p class="mt-2 text-lg font-bold text-slate-900">{{ $periodLabel }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><p class="text-sm font-semibold text-slate-600">Total publikasi</p><p class="mt-2 font-mono text-3xl font-semibold text-[#006837]">{{ number_format($totals['posts']) }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><p class="text-sm font-semibold text-slate-600">Total views</p><p class="mt-2 font-mono text-3xl font-semibold text-[#0B5FA5]">{{ number_format($totals['views']) }}</p></div>
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <h2 class="text-lg font-extrabold text-slate-900">Grafik publikasi per Ortom</h2>
    <div class="mt-5 space-y-4">
        @forelse ($rows as $row)
            <div>
                <div class="flex items-center justify-between gap-4 text-sm">
                    <span class="font-semibold text-slate-800">{{ $row['ortom_name'] }} <span class="font-normal text-slate-500">({{ $row['ortom_code'] }})</span></span>
                    <span class="font-mono text-slate-700">{{ number_format($row['posts_count']) }} berita · {{ number_format($row['views_count']) }} views</span>
                </div>
                <div class="mt-1.5 h-3 overflow-hidden rounded-full bg-slate-100" aria-label="{{ $row['ortom_name'] }} {{ $row['posts_count'] }} publikasi">
                    <div class="h-full rounded-full bg-[#006837]" style="width: {{ ($row['posts_count'] / $maxPosts) * 100 }}%"></div>
                </div>
            </div>
        @empty
            <p class="py-6 text-center text-sm text-slate-500">Belum ada data Ortom pada cakupan ini.</p>
        @endforelse
    </div>
</section>

<section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-lg font-extrabold text-slate-900">Tabel rekap</h2></div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-3 font-semibold">Ortom</th><th class="px-5 py-3 font-semibold">Kode</th><th class="px-5 py-3 font-semibold">Publikasi</th><th class="px-5 py-3 font-semibold">Views</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $row)
                <tr>
                    <td class="px-5 py-3 font-semibold text-slate-900">{{ $row['ortom_name'] }}</td>
                    <td class="px-5 py-3 font-mono text-xs">{{ $row['ortom_code'] }}</td>
                    <td class="px-5 py-3 font-mono">{{ number_format($row['posts_count']) }}</td>
                    <td class="px-5 py-3 font-mono">{{ number_format($row['views_count']) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
