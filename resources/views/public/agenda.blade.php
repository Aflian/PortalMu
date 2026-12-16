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
        body { font-family: "Instrument Sans", sans-serif; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
    </style>
    @include('components.gtm-head')
    @include('components.adsense-head')
</head>
<body class="flex min-h-screen flex-col bg-gradient-to-b from-emerald-50 via-slate-50 to-amber-50/40">
    @include('components.gtm-body')
    @php
        $calendarStart = $calendarMonth->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
        $calendarEnd = $calendarMonth->copy()->endOfMonth()->endOfWeek(\Illuminate\Support\Carbon::MONDAY);
        $calendarEventsByDay = $calendarEvents->groupBy(fn ($event) => $event->start_time->format('Y-m-d'));
        $monthParams = fn ($month) => ['month' => $month->format('Y-m'), 'ortom_id' => $ortomId ?: null, 'status' => $status ?: null];
        $field = 'mt-1 min-h-11 w-full rounded-xl border border-emerald-200 bg-emerald-50 px-3 text-sm';
    @endphp

    <x-public-header active="agenda" />

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">

        <nav class="mb-4 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
            <span aria-hidden="true">›</span>
            <span class="font-semibold text-emerald-800">Agenda</span>
        </nav>

        <!-- Banner -->
        <header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-700 to-teal-600 p-6 text-white shadow-xl shadow-emerald-900/20 sm:p-10">
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-amber-300/25" aria-hidden="true"></div>
            <div class="relative max-w-2xl">
                <p class="inline-flex rounded-full bg-amber-300 px-3 py-1 text-xs font-bold uppercase tracking-wide text-emerald-950">Agenda Dakwah</p>
                <h1 class="font-display mt-3 text-3xl font-bold sm:text-5xl">Kalender kegiatan cabang</h1>
                <p class="mt-3 text-sm leading-6 text-emerald-50 sm:text-base">Jadwal pengajian, musyawarah, dan kegiatan persyarikatan yang akan datang.</p>
            </div>
        </header>

        <!-- Filter -->
        <form method="GET" class="mt-5 grid gap-3 rounded-3xl bg-white p-4 shadow-md shadow-emerald-900/5 sm:grid-cols-2 sm:p-5 lg:grid-cols-[1fr_1fr_1fr_auto] lg:items-end">
            <div class="min-w-0"><label for="month" class="block text-sm font-semibold text-slate-700">Bulan</label><input id="month" type="month" name="month" value="{{ $calendarMonth->format('Y-m') }}" class="{{ $field }}"></div>
            <div class="min-w-0"><label for="ortom_id" class="block text-sm font-semibold text-slate-700">Ortom</label><select id="ortom_id" name="ortom_id" class="{{ $field }}"><option value="0">Semua Ortom</option>@foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}" @selected($ortomId === $ortom->id)>{{ $ortom->name }}</option>@endforeach</select></div>
            <div class="min-w-0"><label for="status" class="block text-sm font-semibold text-slate-700">Status waktu</label><select id="status" name="status" class="{{ $field }}"><option value="">Semua</option><option value="hadir" @selected($status === 'hadir')>Mendatang</option><option value="lewat" @selected($status === 'lewat')>Lewat</option></select></div>
            <button type="submit" class="min-h-11 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-6 text-sm font-bold text-white shadow hover:brightness-110">Tampilkan</button>
        </form>

        <!-- Kalender -->
        <section class="mt-6 overflow-hidden rounded-3xl bg-white shadow-lg shadow-emerald-900/10" aria-labelledby="calendar-title">
            <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-emerald-700 to-teal-600 px-5 py-4 text-white">
                <h2 id="calendar-title" class="font-display text-2xl font-bold">{{ $calendarMonth->translatedFormat('F Y') }}</h2>
                <div class="flex gap-2">
                    <a href="{{ route('public.agenda', $monthParams($calendarMonth->copy()->subMonth())) }}" class="inline-flex min-h-11 items-center rounded-full bg-white/15 px-4 text-sm font-bold hover:bg-white/30">← Bulan lalu</a>
                    <a href="{{ route('public.agenda', $monthParams($calendarMonth->copy()->addMonth())) }}" class="inline-flex min-h-11 items-center rounded-full bg-white/15 px-4 text-sm font-bold hover:bg-white/30">Bulan depan →</a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <div class="min-w-[700px]">
                    <div class="grid grid-cols-7 bg-emerald-50 text-center text-xs font-bold uppercase text-emerald-800">
                        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
                            <div class="py-2.5 {{ $dayName === 'Min' ? 'text-rose-600' : '' }}">{{ $dayName }}</div>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-7">
                        @for ($day = $calendarStart->copy(); $day->lte($calendarEnd); $day = $day->addDay())
                            @php
                                $dayEvents = $calendarEventsByDay->get($day->format('Y-m-d'), collect());
                            @endphp
                            <div class="min-h-28 min-w-0 border-b border-r border-slate-100 p-2 {{ $day->month !== $calendarMonth->month ? 'bg-slate-50 text-slate-400' : ($dayEvents->isNotEmpty() ? 'bg-amber-50/60' : 'bg-white') }}">
                                <p class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold {{ $day->isToday() ? 'bg-gradient-to-br from-rose-500 to-orange-500 text-white shadow' : '' }}">{{ $day->format('j') }}</p>
                                <div class="mt-1 space-y-1">
                                    @foreach ($dayEvents->take(3) as $event)
                                        <a href="#agenda-{{ $event->id }}" class="block truncate rounded-lg bg-emerald-100 px-2 py-1 text-[11px] font-semibold text-emerald-800 hover:bg-emerald-200" title="{{ $event->title }}">{{ $event->start_time->format('H:i') }} {{ $event->title }}</a>
                                    @endforeach
                                    @if ($dayEvents->count() > 3)<p class="text-[11px] text-slate-500">+{{ $dayEvents->count() - 3 }} lagi</p>@endif
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </section>

        <!-- Daftar Agenda -->
        <h2 class="mt-8 flex items-center gap-3 font-display text-2xl font-bold">
            <span class="h-7 w-2 rounded-full bg-gradient-to-b from-amber-400 to-orange-500" aria-hidden="true"></span>
            Daftar agenda
        </h2>
        <div class="mt-4 grid gap-4">
            @forelse ($events as $event)
                <article id="agenda-{{ $event->id }}" class="flex scroll-mt-24 flex-col gap-4 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-emerald-900/5 transition target:ring-2 target:ring-amber-400 hover:shadow-lg sm:flex-row sm:p-5">
                    <div class="flex w-24 shrink-0 flex-col items-center justify-center self-start rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 py-4 text-white">
                        <span class="font-display text-4xl font-bold leading-none">{{ $event->start_time?->format('d') ?? '—' }}</span>
                        <span class="mt-1 text-xs font-bold uppercase">{{ $event->start_time?->translatedFormat('M Y') }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                            <span class="rounded-full px-2.5 py-1" style="background: {{ ($event->ortom?->badge_color ?? '#006837') }}1A; color: {{ $event->ortom?->badge_color ?? '#006837' }}">{{ $event->ortom?->name ?? 'PCM' }}</span>
                            <span class="rounded-full bg-sky-100 px-2.5 py-1 text-sky-800">{{ \App\Models\Event::TYPES[$event->event_type] ?? $event->event_type }}</span>
                            @if ($event->recurrence !== 'none')
                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-amber-800">{{ $event->recurrence === 'weekly' ? 'Rutin mingguan' : 'Rutin bulanan' }}</span>
                            @endif
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-slate-900">{{ $event->title }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $event->description ?: 'Detail agenda akan diperbarui oleh pengelola.' }}</p>
                        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-700">
                            <span><span aria-hidden="true">🕒</span> <span class="font-semibold">Waktu:</span> {{ $event->start_time?->translatedFormat('l, d F Y • H:i') }} WIB @if ($event->end_time) – {{ $event->end_time->translatedFormat('H:i') }} WIB @endif</span>
                            <span><span aria-hidden="true">📍</span> <span class="font-semibold">Lokasi:</span> {{ $event->location_name ?: ($event->aumLocation?->name ?? 'Lokasi menyusul') }}</span>
                        </div>
                    </div>
                    @if ($event->aumLocation && $event->aumLocation->latitude && $event->aumLocation->longitude)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $event->aumLocation->latitude }},{{ $event->aumLocation->longitude }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center justify-center self-start rounded-full bg-gradient-to-r from-amber-400 to-orange-500 px-5 text-sm font-bold text-emerald-950 shadow hover:brightness-105">Lihat rute</a>
                    @endif
                </article>
            @empty
                <div class="rounded-3xl border-2 border-dashed border-emerald-200 bg-white p-10 text-center">
                    <p class="text-4xl" aria-hidden="true">📅</p>
                    <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $status === 'lewat' ? 'Belum ada agenda yang sudah lewat' : 'Belum ada agenda' }}</h3>
                    <p class="mt-2 text-sm text-slate-600">Agenda pengajian dan kegiatan akan tampil di sini setelah dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $events->links() }}</div>
    </main>
    <x-public-footer />
    @include('components.page-loader')
</body>
</html>
