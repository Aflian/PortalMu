@extends('layouts.manage')
@section('title', 'Agenda')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div><p class="text-sm font-bold text-[#0B5FA5]">Layanan Dakwah</p><h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Agenda kegiatan</h1><p class="mt-2 text-sm text-slate-600">Jadwal pengajian, musyawarah, dan kegiatan persyarikatan.</p></div>
    <a href="{{ route('manage.events.create') }}" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#064E3B]">+ Tambah agenda</a>
</header>
<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Agenda</th><th class="px-3 py-3">Waktu</th><th class="px-3 py-3">Lokasi</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($events as $event)
                <tr>
                    <td class="px-3 py-3 font-semibold">{{ $event->title }}<div class="mt-1 text-xs font-normal text-slate-500">{{ $event->ortom?->name ?? '—' }} • {{ $types[$event->event_type] ?? $event->event_type }}</div></td>
                    <td class="px-3 py-3">{{ $event->start_time?->format('d M Y H:i') }}</td>
                    <td class="px-3 py-3">{{ $event->location_name ?: ($event->aumLocation?->name ?? '—') }}</td>
                    <td class="px-3 py-3">@if($event->is_published)<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">Terbit</span>@else<span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">Draf</span>@endif</td>
                    <td class="px-3 py-3"><div class="flex flex-wrap gap-2"><a href="{{ route('manage.events.edit', $event) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">Ubah</a><form method="POST" action="{{ route('manage.events.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-3 py-8 text-center text-slate-500">Belum ada agenda.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
</section>
@endsection
