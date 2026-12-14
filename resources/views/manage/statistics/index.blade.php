@extends('layouts.manage')
@section('title', 'Statistik Warga & Kader')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <p class="text-sm font-bold text-[#0B5FA5]">Data Kampar</p>
        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Laporan statistik warga & kader</h1>
        <p class="mt-2 text-sm text-slate-600">Laporan semesteran per Ortom. Hanya laporan berstatus <span class="font-semibold">terverifikasi</span> yang dihitung di halaman publik.</p>
    </div>
    @if ($user->hasPermission('statistik.kirim'))
        <a href="{{ route('manage.statistics.create') }}" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#064E3B]">+ Buat laporan</a>
    @endif
</header>

<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Ortom</th><th class="px-3 py-3">Periode</th><th class="px-3 py-3">Warga (L/P)</th><th class="px-3 py-3">Kader (L/P)</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($stats as $stat)
                <tr>
                    <td class="px-3 py-3 font-semibold">{{ $stat->ortom?->name ?? '—' }}</td>
                    <td class="px-3 py-3">Semester {{ $stat->period_semester }} / {{ $stat->period_year }}</td>
                    <td class="px-3 py-3">{{ number_format($stat->warga_male) }} / {{ number_format($stat->warga_female) }}</td>
                    <td class="px-3 py-3">{{ number_format($stat->kader_male) }} / {{ number_format($stat->kader_female) }}</td>
                    <td class="px-3 py-3">
                        @php($colors = ['draft' => 'bg-slate-100 text-slate-700', 'submitted' => 'bg-blue-50 text-blue-800', 'verified' => 'bg-emerald-50 text-emerald-800', 'rejected' => 'bg-red-50 text-red-800'])
                        @php($labels = ['draft' => 'Draf', 'submitted' => 'Diajukan', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'])
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $colors[$stat->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $labels[$stat->status] ?? $stat->status }}</span>
                        @if ($stat->note)<div class="mt-1 max-w-xs text-xs text-slate-500">{{ $stat->note }}</div>@endif
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex flex-wrap gap-2">
                            @if ($user->hasPermission('statistik.kirim') && in_array($stat->status, ['draft', 'rejected'], true) && ($user->hasAnyPermission(['berita.moderasi','ortom.kelola','statistik.verifikasi']) || $stat->ortom_id === $user->ortom_id))
                                <a href="{{ route('manage.statistics.edit', $stat) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">Ubah</a>
                            @endif
                            @if ($user->hasPermission('statistik.verifikasi') && $stat->status === 'submitted')
                                <form method="POST" action="{{ route('manage.statistics.verify', $stat) }}">@csrf<button class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white">Verifikasi</button></form>
                                <form method="POST" action="{{ route('manage.statistics.reject', $stat) }}" class="flex items-center gap-1">@csrf<input name="note" placeholder="Catatan (opsional)" class="w-36 rounded-lg border border-slate-300 px-2 py-1.5 text-xs"><button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Tolak</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada laporan statistik.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $stats->links() }}</div>
</section>
@endsection
