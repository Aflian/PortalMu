<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda Dakwah | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Jadwal pengajian, musyawarah, dan kegiatan Muhammadiyah Bangkinang Kota.">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        a:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
    </style>
</head>
<body class="min-h-screen">
    <x-public-header active="agenda" />
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#006837]">Agenda Dakwah</p>
        <h1 class="font-display mt-2 text-3xl font-bold sm:text-4xl">Kalender kegiatan cabang</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Jadwal pengajian, musyawarah, dan kegiatan persyarikatan yang akan datang.</p>

        <form method="GET" class="mt-6 flex flex-wrap items-end gap-3">
            <div><label for="month" class="block text-sm font-semibold text-slate-700">Bulan</label><input id="month" type="month" name="month" value="{{ $calendarMonth->format('Y-m') }}" class="mt-1 min-h-11 rounded-md border border-slate-300 bg-white px-3 text-sm"></div>
            <div><label for="ortom_id" class="block text-sm font-semibold text-slate-700">Ortom</label><select id="ortom_id" name="ortom_id" class="mt-1 min-h-11 rounded-md border border-slate-300 bg-white px-3 text-sm"><option value="0">Semua Ortom</option>@foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}" @selected($ortomId === $ortom->id)>{{ $ortom->name }}</option>@endforeach</select></div>
            <div><label for="status" class="block text-sm font-semibold text-slate-700">Status waktu</label><select id="status" name="status" class="mt-1 min-h-11 rounded-md border border-slate-300 bg-white px-3 text-sm"><option value="">Semua</option><option value="hadir" @selected($status === 'hadir')>Mendatang</option><option value="lewat" @selected($status === 'lewat')>Lewat</option></select></div>
            <button type="submit" class="min-h-11 rounded-md bg-[#006837] px-4 text-sm font-bold text-white">Tampilkan</button>
        </form>

        @php
            $calendarStart = $calendarMonth->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
            $calendarEnd = $calendarMonth->copy()->endOfMonth()->endOfWeek(\Illuminate\Support\Carbon::MONDAY);
            $calendarEventsByDay = $calendarEvents->groupBy(fn ($event) => $event->start_time->format('Y-m-d'));
        @endphp
        <section class="mt-8 overflow-x-auto rounded-lg border border-slate-200 bg-white" aria-labelledby="calendar-title">
            <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3"><h2 id="calendar-title" class="font-display text-xl font-bold">{{ $calendarMonth->translatedFormat('F Y') }}</h2><div class="flex gap-2"><a href="{{ route('public.agenda', ['month' => $calendarMonth->copy()->subMonth()->format('Y-m'), 'ortom_id' => $ortomId ?: null, 'status' => $status ?: null]) }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-3 text-sm font-bold">Bulan lalu</a><a href="{{ route('public.agenda', ['month' => $calendarMonth->copy()->addMonth()->format('Y-m'), 'ortom_id' => $ortomId ?: null, 'status' => $status ?: null]) }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-3 text-sm font-bold">Bulan depan</a></div></div>
            <div class="grid min-w-[700px] grid-cols-7 bg-slate-50 text-center text-xs font-bold uppercase text-slate-600"><div class="border-b border-r border-slate-200 py-2">Sen</div><div class="border-b border-r border-slate-200 py-2">Sel</div><div class="border-b border-r border-slate-200 py-2">Rab</div><div class="border-b border-r border-slate-200 py-2">Kam</div><div class="border-b border-r border-slate-200 py-2">Jum</div><div class="border-b border-r border-slate-200 py-2">Sab</div><div class="border-b border-slate-200 py-2">Min</div></div>
            <div class="grid min-w-[700px] grid-cols-7">
                @for ($day = $calendarStart->copy(); $day->lte($calendarEnd); $day = $day->addDay())
                    @php($dayEvents = $calendarEventsByDay->get($day->format('Y-m-d'), collect()))
                    <div class="min-h-28 border-b border-r border-slate-200 p-2 {{ $day->month !== $calendarMonth->month ? 'bg-slate-50 text-slate-400' : 'bg-white' }}">
                        <p class="text-xs font-bold">{{ $day->format('j') }}</p>
                        <div class="mt-1 space-y-1">@foreach ($dayEvents->take(3) as $event)<a href="#agenda-{{ $event->id }}" class="block truncate rounded-sm bg-[#E6F4EC] px-1.5 py-1 text-[11px] font-semibold text-[#006837]" title="{{ $event->title }}">{{ $event->start_time->format('H:i') }} {{ $event->title }}</a>@endforeach@if ($dayEvents->count() > 3)<p class="text-[11px] text-slate-500">+{{ $dayEvents->count() - 3 }} lagi</p>@endif</div>
                    </div>
                @endfor
            </div>
        </section>

        <h2 class="mt-8 border-b border-slate-200 pb-3 font-display text-xl font-bold">Daftar agenda</h2>
        <div class="mt-4 grid gap-4">
            @forelse ($events as $event)
                <article id="agenda-{{ $event->id }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                                <span class="rounded-full px-2.5 py-1" style="background: {{ ($event->ortom?->badge_color ?? '#006837') }}1A; color: {{ $event->ortom?->badge_color ?? '#006837' }}">{{ $event->ortom?->name ?? 'PCM' }}</span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-700">{{ \App\Models\Event::TYPES[$event->event_type] ?? $event->event_type }}</span>
                                @if ($event->recurrence !== 'none')
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-800">{{ $event->recurrence === 'weekly' ? 'Rutin mingguan' : 'Rutin bulanan' }}</span>
                                @endif
                            </div>
                            <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $event->title }}</h2>
                            <p class="mt-2 text-sm text-slate-600">{{ $event->description ?: 'Detail agenda akan diperbarui oleh pengelola.' }}</p>
                            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-700">
                                <span><span class="font-semibold">Waktu:</span> {{ $event->start_time?->translatedFormat('l, d F Y • H:i') }} WIB @if($event->end_time) – {{ $event->end_time->translatedFormat('H:i') }} WIB @endif</span>
                                <span><span class="font-semibold">Lokasi:</span> {{ $event->location_name ?: ($event->aumLocation?->name ?? 'Lokasi menyusul') }}</span>
                            </div>
                        </div>
                        @if ($event->aumLocation && $event->aumLocation->latitude && $event->aumLocation->longitude)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $event->aumLocation->latitude }},{{ $event->aumLocation->longitude }}" target="_blank" rel="noopener" class="inline-flex items-center rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Lihat rute</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h2 class="text-lg font-bold text-slate-900">Belum ada agenda mendatang</h2>
                    <p class="mt-2 text-sm text-slate-600">Agenda pengajian dan kegiatan akan tampil di sini setelah dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $events->links() }}</div>
    </main>
    <x-public-footer />
</body>
</html>
