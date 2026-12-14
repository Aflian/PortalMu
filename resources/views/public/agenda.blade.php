<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda Dakwah | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Jadwal pengajian, musyawarah, dan kegiatan Muhammadiyah Bangkinang Kota.">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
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
    <header class="border-b border-[#BEC9BF]/60 bg-white/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#006837] text-sm font-bold text-white">M</span>
                <span class="leading-tight"><span class="block text-sm font-bold text-[#006837]">Muhammadiyah</span><span class="block text-xs text-slate-600">Bangkinang Kota</span></span>
            </a>
            <nav class="flex flex-wrap items-center gap-4 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}" class="hover:text-[#006837]">Beranda</a>
                <a href="{{ route('public.map') }}" class="hover:text-[#006837]">Peta AUM</a>
                <a href="{{ route('public.documents') }}" class="hover:text-[#006837]">Pustaka</a>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#006837]">Agenda Dakwah</p>
        <h1 class="font-display mt-2 text-3xl font-bold sm:text-4xl">Kalender kegiatan cabang</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Jadwal pengajian, musyawarah, dan kegiatan persyarikatan yang akan datang.</p>

        <div class="mt-8 grid gap-4">
            @forelse ($events as $event)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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
</body>
</html>
