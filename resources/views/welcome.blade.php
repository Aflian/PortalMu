<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ config('app.name') }} — PCM Bangkinang Kota, Kab. Kampar</title>
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  @include('components.portal-theme')
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'muhammadiyah-green': '#006B3F', 'on-muhammadiyah-green': '#FFFFFF',
        'pemuda-blue': '#0B5FA5', 'on-pemuda-blue': '#FFFFFF',
        'aisyiyah-emerald': '#047857', 'on-aisyiyah-emerald': '#FFFFFF',
        'ipm-amber': '#D97706', 'on-ipm-amber': '#181D19',
        'sorotan-gold': '#F59E0B', 'on-sorotan-gold': '#181D19',
        'ticker-red': '#B91C1C', 'on-ticker-red': '#FFFFFF',
        'sidebar-slate': '#0F172A', 'on-sidebar-slate': '#F8FAFC',
        'revision-orange': '#C2410C', 'on-revision-orange': '#FFFFFF',
        'light-primary': '#006B3F', 'light-on-primary': '#FFFFFF',
        'light-primary-container': '#D5FADE', 'light-on-primary-container': '#002110',
        'light-secondary': '#0B5FA5', 'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#DBEAFE', 'light-on-secondary-container': '#1E3A8A',
        'light-tertiary': '#047857', 'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#D1FAE5', 'light-on-tertiary-container': '#064E3B',
        'light-error': '#BA1A1A', 'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6', 'light-on-error-container': '#93000A',
        'light-background': '#F6FBF4', 'light-on-background': '#181D19',
        'light-surface': '#F6FBF4', 'light-surface-dim': '#E5E9E3', 'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF', 'light-surface-container-low': '#F1F5EE',
        'light-surface-container': '#EBEFE9', 'light-surface-container-high': '#E5E9E3',
        'light-surface-container-highest': '#DFE4DD', 'light-on-surface': '#181D19',
        'light-surface-variant': '#DAE5DA', 'light-on-surface-variant': '#3F4941',
        'light-outline': '#6F7A71', 'light-outline-variant': '#BEC9BF',
        'light-inverse-surface': '#181D19', 'light-inverse-on-surface': '#EEF2EB',
        'light-scrim': '#000000',
      },
      borderRadius: { 'none': '0px', 'sm': '6px', 'DEFAULT': '8px', 'md': '12px', 'lg': '16px', 'full': '9999px' },
      spacing: {
        'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px',
        'gutter-xl': '32px', 'section': '40px', 'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'sans-serif'], 'headline': ['"Playfair Display"', 'sans-serif'],
        'arabic': ['"Amiri"', 'sans-serif'], 'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'], 'label': ['"Instrument Sans"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '700' }],
        'article-headline': ['32px', { lineHeight: '40px', letterSpacing: '-0.3px', fontWeight: '700' }],
        'arabic-quote': ['24px', { lineHeight: '44px', letterSpacing: '0px', fontWeight: '400' }],
        'headline-sm': ['18px', { lineHeight: '24px', letterSpacing: '-0.1px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
        'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.4px', fontWeight: '700' }],
        'mono-lg': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
      },
      transitionDuration: { 'state-change': '120ms', 'surface-enter': '220ms' },
      transitionDelay: { 'state-change': '0ms', 'surface-enter': '0ms' },
      transitionTimingFunction: { 'state-change': 'ease-out', 'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)' },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Playfair+Display:ital,wght@0,600;0,700;1,600&amp;family=Source+Code+Pro:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
    html { scroll-behavior: smooth; }
    @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
  </style>
</head>
<body class="bg-gradient-to-b from-emerald-50 via-slate-50 to-amber-50/40 text-light-on-surface font-body antialiased">
  @php
    // Pakai $popularPosts dari controller bila ada; jika tidak, urutkan berita pada halaman ini.
    $hasPopularData = isset($popularPosts);
    $trending = $hasPopularData
      ? collect($popularPosts)->take(5)
      : collect($feedPosts->items())->sortByDesc('views_count')->take(5)->values();

    $wargaTotal = $statsSummary['warga_male'] + $statsSummary['warga_female'];
    $kaderTotal = $statsSummary['kader_male'] + $statsSummary['kader_female'];
    $kaderMalePct = $kaderTotal ? $statsSummary['kader_male'] / $kaderTotal * 100 : 0;
    $kaderFemalePct = $kaderTotal ? 100 - $kaderMalePct : 0;

    // Warna label kategori: konsisten per category_id.
    $accents = [
      'bg-emerald-100 text-emerald-800', 'bg-sky-100 text-sky-800', 'bg-amber-100 text-amber-800',
      'bg-rose-100 text-rose-800', 'bg-violet-100 text-violet-800',
    ];
  @endphp

  <div class="flex min-h-screen flex-col">

    <!-- Bar Utilitas -->
    <div class="bg-gradient-to-r from-emerald-950 to-teal-900 text-emerald-50">
      <div class="max-w-7xl mx-auto px-page-margin py-1.5 flex items-center justify-between gap-gutter-md font-label text-label-md">
        <time datetime="{{ now()->toDateString() }}">{{ now()->translatedFormat('l, d F Y') }}</time>
        <nav class="hidden sm:flex items-center gap-gutter-md" aria-label="Tautan cepat">
          <a href="{{ route('public.agenda') }}" class="hover:underline">Agenda</a>
          <a href="{{ route('public.documents') }}" class="hover:underline">Pustaka</a>
          <a href="{{ route('public.map') }}" class="hover:underline">Peta AUM</a>
        </nav>
      </div>
    </div>

    <x-public-header active="home" />

    <!-- Navigasi Kanal -->
    <nav class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-600 text-white shadow-lg" aria-label="Kanal unit organisasi">
      <div class="max-w-7xl mx-auto px-page-margin py-2.5 flex items-center gap-2 overflow-x-auto no-scrollbar">
        <a href="{{ route('home') }}" class="shrink-0 px-4 py-1.5 rounded-full font-label text-label-lg transition-colors {{ empty($filters['ortom']) ? 'bg-amber-300 text-emerald-950 shadow' : 'hover:bg-white/15' }}">Beranda</a>
        @foreach ($ortoms as $ortom)
          <a href="{{ route('channels.show', $ortom->code) }}" class="shrink-0 px-4 py-1.5 rounded-full font-label text-label-lg transition-colors hover:bg-white/15">{{ $ortom->name }}</a>
        @endforeach
      </div>
    </nav>

    <!-- Ticker Warta -->
    <div class="max-w-7xl w-full mx-auto px-page-margin pt-gutter-md">
      <div class="flex items-center gap-gutter-md overflow-hidden rounded-full bg-white shadow-md shadow-emerald-900/5 p-1.5 pr-5">
        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-gradient-to-r from-rose-600 to-orange-500 text-white font-label text-label-sm uppercase shrink-0">
          <span class="material-symbols-outlined text-[14px]" aria-hidden="true">campaign</span>
          <span>Warta Cabang</span>
        </span>
        <div class="flex items-center gap-gutter-lg overflow-x-auto no-scrollbar">
          @forelse ($recentPosts as $item)
            <a href="{{ route('posts.show', $item->slug) }}" class="font-body text-body-md hover:text-muhammadiyah-green shrink-0"><span class="text-rose-500" aria-hidden="true">● </span>{{ $item->title }}</a>
          @empty
            <span class="font-body text-body-sm text-light-on-surface-variant">Belum ada berita terbit.</span>
          @endforelse
        </div>
      </div>
    </div>

    <main id="beranda" class="flex-1">

      <!-- Headline -->
      <section id="sorotan-utama" class="max-w-7xl mx-auto px-page-margin py-gutter-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">

          <div class="lg:col-span-8 min-w-0">
            @if ($hero)
              <article class="relative rounded-3xl overflow-hidden shadow-xl shadow-emerald-900/20 min-h-[360px] lg:min-h-[500px] h-full flex flex-col justify-end group bg-gradient-to-br from-emerald-700 to-teal-900">
                @if ($hero->thumbnail_path)
                  <img src="{{ \Illuminate\Support\Facades\Storage::url($hero->thumbnail_path) }}" alt="{{ $hero->title }}" width="1200" height="750" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-[1.02]">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/45 to-transparent" aria-hidden="true"></div>
                <div class="relative z-10 p-6 md:p-8 flex flex-col gap-3 text-light-inverse-on-surface">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-gradient-to-r from-amber-300 to-orange-400 text-emerald-950 font-label text-label-sm uppercase tracking-wider">Sorotan Utama</span>
                    @if ($hero->ortom)
                      <a href="{{ route('channels.show', $hero->ortom->code) }}" class="px-3 py-1 rounded-full font-label text-label-sm text-white" style="background-color: {{ $hero->ortom->badge_color ?: '#0B5FA5' }}">{{ $hero->ortom->name }}</a>
                    @endif
                  </div>
                  <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-balance">
                    <a href="{{ route('posts.show', $hero->slug) }}" class="hover:underline">{{ $hero->title }}</a>
                  </h1>
                  @if ($hero->excerpt)<p class="font-body text-body-lg max-w-prose line-clamp-2">{{ $hero->excerpt }}</p>@endif
                  <div class="flex flex-wrap items-center gap-4 font-label text-label-md">
                    @if ($hero->author)<span>Oleh {{ $hero->author->name }}</span>@endif
                    <time datetime="{{ $hero->published_at?->toIso8601String() }}">{{ $hero->published_at?->translatedFormat('d M Y · H:i') }} WIB</time>
                  </div>
                </div>
              </article>
            @else
              <article class="rounded-3xl border-2 border-dashed border-emerald-200 min-h-[360px] h-full flex flex-col items-center justify-center gap-2 bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant" aria-hidden="true">newspaper</span>
                <p class="font-title text-title-md">Belum ada berita unggulan</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Terbitkan berita untuk mengisi sorotan utama.</p>
              </article>
            @endif
          </div>

          <div class="lg:col-span-4 min-w-0 flex flex-col">
            <h2 class="flex items-center gap-3 font-headline text-headline-sm mb-3"><span class="w-2 h-7 rounded-full bg-gradient-to-b from-amber-400 to-orange-500" aria-hidden="true"></span>Pilihan Redaksi</h2>
            <div class="flex flex-col gap-3">
              @forelse ($featuredPosts as $item)
                <article class="p-3 flex gap-4 group rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5 transition hover:-translate-y-0.5 hover:shadow-lg">
                  <a href="{{ route('posts.show', $item->slug) }}" class="w-28 aspect-[4/3] shrink-0 rounded-xl overflow-hidden bg-gradient-to-br from-emerald-100 to-teal-200 self-start" tabindex="-1" aria-hidden="true">
                    @if ($item->thumbnail_path)
                      <img src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail_path) }}" alt="" width="640" height="480" loading="lazy" class="w-full h-full object-cover">
                    @endif
                  </a>
                  <div class="min-w-0 flex flex-col gap-1.5">
                    @if ($item->ortom)
                      <a href="{{ route('channels.show', $item->ortom->code) }}" class="self-start font-label text-label-sm uppercase text-muhammadiyah-green hover:underline">{{ $item->ortom->name }}</a>
                    @endif
                    <h3 class="font-title text-title-md line-clamp-3"><a href="{{ route('posts.show', $item->slug) }}" class="group-hover:text-muhammadiyah-green">{{ $item->title }}</a></h3>
                    <time class="font-mono text-mono-sm text-light-on-surface-variant" datetime="{{ $item->published_at?->toIso8601String() }}">{{ $item->published_at?->translatedFormat('d M Y') }}</time>
                  </div>
                </article>
              @empty
                <p class="py-4 font-body text-body-sm text-light-on-surface-variant">Berita pendamping belum tersedia.</p>
              @endforelse
            </div>
          </div>
        </div>
      </section>

      <!-- Konten Utama + Sidebar -->
      <div class="max-w-7xl mx-auto px-page-margin pb-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

        <!-- Berita Terkini -->
        <section id="kanal-ortom" class="lg:col-span-8 min-w-0 flex flex-col gap-gutter-md">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="flex items-center gap-3 font-headline text-headline-md"><span class="w-2 h-8 rounded-full bg-gradient-to-b from-emerald-500 to-teal-600" aria-hidden="true"></span>Berita Terkini</h2>
            <span class="font-mono text-mono-sm text-light-on-surface-variant" id="news-count-label">{{ $resultCount }} hasil ditampilkan</span>
          </div>

          <form method="GET" action="{{ route('home') }}" id="news-filter-form" class="bg-white rounded-2xl shadow-md shadow-emerald-900/5 p-3 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-[2fr_1fr_1fr_auto] gap-gutter-sm">
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari berita..." aria-label="Cari kata kunci berita" class="min-w-0 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-body text-body-md focus:border-muhammadiyah-green focus:ring-1 focus:ring-muhammadiyah-green">
            <select name="ortom" aria-label="Filter Ortom" class="min-w-0 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-body text-body-md">
              <option value="">Semua Ortom &amp; Unit</option>
              @foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}" @selected(($filters['ortom'] ?? null) == $ortom->id)>{{ $ortom->name }}</option>@endforeach
            </select>
            <select name="category" aria-label="Filter Kategori" class="min-w-0 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-body text-body-md">
              <option value="">Semua Kategori</option>
              @foreach ($categories as $category)<option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>@endforeach
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 font-label text-label-lg text-white shadow hover:brightness-110">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span> Cari
            </button>
          </form>

          <div id="berita-terbaru" class="flex flex-col gap-gutter-md">
            @foreach ($feedPosts as $item)
              <a href="{{ route('posts.show', $item->slug) }}" class="news-card group flex flex-col sm:flex-row gap-4 p-3 rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5 transition hover:-translate-y-0.5 hover:shadow-xl hover:ring-emerald-300">
                <div class="w-full sm:w-60 aspect-[16/10] shrink-0 self-start rounded-xl overflow-hidden bg-gradient-to-br from-emerald-100 to-teal-200">
                  @if ($item->thumbnail_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail_path) }}" alt="{{ $item->title }}" width="640" height="400" loading="lazy" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-[1.03]">
                  @endif
                </div>
                <div class="min-w-0 flex flex-col gap-2">
                  <div class="flex flex-wrap items-center gap-2 font-label text-label-sm uppercase">
                    <span class="px-2.5 py-0.5 rounded-full {{ $accents[($item->category_id ?? 0) % count($accents)] }}">{{ $item->category?->name ?? 'Berita' }}</span>
                    @if ($item->ortom)
                      <span class="px-2.5 py-0.5 rounded-full text-white" style="background-color: {{ $item->ortom->badge_color ?: '#006B3F' }}">{{ $item->ortom->name }}</span>
                    @endif
                  </div>
                  <h3 class="font-headline text-headline-sm group-hover:text-muhammadiyah-green text-balance">{{ $item->title }}</h3>
                  @if ($item->excerpt)<p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $item->excerpt }}</p>@endif
                  <div class="flex items-center gap-4 font-mono text-mono-sm text-light-on-surface-variant">
                    <time datetime="{{ $item->published_at?->toIso8601String() }}">{{ $item->published_at?->translatedFormat('d M Y') }}</time>
                    <span class="inline-flex items-center gap-1">
                      <span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span>
                      <span>{{ number_format($item->views_count, 0, ',', '.') }}</span>
                    </span>
                  </div>
                </div>
              </a>
            @endforeach
          </div>

          @if (! $hasPosts)
            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-2xl p-8 text-center flex flex-col items-center gap-2">
              <span class="material-symbols-outlined text-[32px] text-light-on-surface-variant" aria-hidden="true">newspaper</span>
              @if ($hasFilters)
                <p class="font-title text-title-md">Tidak ada berita yang cocok</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Coba ubah kata kunci atau pilih kategori/Ortom lain.</p>
              @else
                <p class="font-title text-title-md">Belum ada berita yang diterbitkan.</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Naskah yang telah disetujui redaksi akan muncul di halaman ini.</p>
              @endif
            </div>
          @endif

          @if ($feedPosts->hasPages() || $feedPosts->nextCursor())
            <nav class="flex justify-center gap-gutter-sm pt-2" aria-label="Paginasi berita">
              @if ($feedPosts->previousPageUrl())
                <a href="{{ $feedPosts->previousPageUrl() }}" class="px-6 py-2.5 rounded-full bg-white shadow-sm border border-emerald-200 font-label text-label-lg hover:border-muhammadiyah-green">← Sebelumnya</a>
              @endif
              @if ($feedPosts->nextPageUrl())
                <a href="{{ $feedPosts->nextPageUrl() }}" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow font-label text-label-lg">Berikutnya →</a>
              @endif
            </nav>
          @endif
        </section>

        <!-- Sidebar -->
        <aside class="lg:col-span-4 min-w-0 flex flex-col gap-gutter-xl" aria-label="Informasi tambahan">

          @if ($trending->isNotEmpty())
            <section class="rounded-3xl bg-white p-5 shadow-md shadow-rose-900/5">
              <h2 class="font-headline text-headline-sm text-rose-700 pb-1">{{ $hasPopularData ? 'Terpopuler' : 'Banyak Dibaca di Halaman Ini' }}</h2>
              <ol class="flex flex-col divide-y divide-light-outline-variant">
                @foreach ($trending as $item)
                  <li class="py-3 flex gap-4">
                    <span class="w-8 h-8 shrink-0 rounded-full flex items-center justify-center bg-gradient-to-br from-rose-500 to-amber-400 text-white font-label text-label-lg shadow" aria-hidden="true">{{ $loop->iteration }}</span>
                    <a href="{{ route('posts.show', $item->slug) }}" class="min-w-0 font-title text-title-sm hover:text-muhammadiyah-green">{{ $item->title }}</a>
                  </li>
                @endforeach
              </ol>
            </section>
          @endif

          <div id="data-kampar" class="flex flex-col gap-gutter-xl">
            <section class="rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-600 text-white shadow-xl shadow-emerald-900/20 p-5 flex flex-col gap-4">
              <header class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-sm">Warga &amp; Kader Kampar</h2>
                <span class="font-label text-label-sm text-emerald-100">{{ $statsSummary['period_label'] ?? 'Belum ada data terverifikasi' }}</span>
              </header>
              <div class="grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-white/10 py-2"><p class="font-mono text-mono-lg">{{ number_format($wargaTotal, 0, ',', '.') }}</p><p class="font-body text-body-sm">Warga</p></div>
                <div class="rounded-xl bg-white/10 py-2"><p class="font-mono text-mono-lg text-amber-200">{{ number_format($kaderTotal, 0, ',', '.') }}</p><p class="font-body text-body-sm">Kader ber-NBM</p></div>
                <div class="rounded-xl bg-white/10 py-2"><p class="font-mono text-mono-lg">{{ number_format($totalPublished, 0, ',', '.') }}</p><p class="font-body text-body-sm">Berita</p></div>
              </div>
              <div class="flex flex-col gap-1.5">
                <div class="w-full h-2.5 rounded-full bg-white/20 overflow-hidden flex" aria-hidden="true">
                  <div class="h-full bg-emerald-300" style="width: {{ $kaderMalePct }}%"></div>
                  <div class="h-full bg-amber-300" style="width: {{ $kaderFemalePct }}%"></div>
                </div>
                <span class="font-mono text-mono-sm text-emerald-100">Kader putra {{ round($kaderMalePct) }}% · putri {{ round($kaderFemalePct) }}%</span>
              </div>
              <a href="{{ route('public.statistics') }}" class="font-label text-label-md text-amber-200 hover:underline">Lihat rincian statistik →</a>
            </section>

            <section id="aset-wakaf" class="rounded-3xl bg-white shadow-md shadow-emerald-900/5 p-5 flex flex-col gap-3">
              <h2 class="font-headline text-headline-sm">Aset &amp; Wakaf</h2>
              <dl class="grid grid-cols-2 gap-2">
                <div class="rounded-2xl p-3 flex flex-col-reverse bg-emerald-50 text-emerald-800"><dt class="font-body text-body-sm">Bidang tanah</dt><dd class="font-mono text-mono-lg">{{ number_format($assetSummary['tanah_count'], 0, ',', '.') }}</dd></div>
                <div class="rounded-2xl p-3 flex flex-col-reverse bg-sky-50 text-sky-800"><dt class="font-body text-body-sm">Luas (m²)</dt><dd class="font-mono text-mono-lg">{{ number_format($assetSummary['total_area_m2'], 0, ',', '.') }}</dd></div>
                <div class="rounded-2xl p-3 flex flex-col-reverse bg-amber-50 text-amber-800"><dt class="font-body text-body-sm">Gedung AUM</dt><dd class="font-mono text-mono-lg">{{ number_format($assetSummary['gedung_count'], 0, ',', '.') }}</dd></div>
                <div class="rounded-2xl p-3 flex flex-col-reverse bg-rose-50 text-rose-800"><dt class="font-body text-body-sm">Armada</dt><dd class="font-mono text-mono-lg">{{ number_format($assetSummary['kendaraan_count'], 0, ',', '.') }}</dd></div>
              </dl>
              <p class="font-body text-body-sm text-light-on-surface-variant">Sertifikat wakaf: {{ number_format($assetSummary['wakaf_bersertifikat'], 0, ',', '.') }} dari {{ number_format($assetSummary['total_count'], 0, ',', '.') }} aset</p>
              <a href="{{ route('public.assets') }}" class="font-label text-label-md text-muhammadiyah-green hover:underline">Lihat rekap aset →</a>
            </section>
          </div>
        </aside>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-800 text-white mt-auto rounded-t-[2.5rem]">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-3">
          <div class="flex items-center gap-3">
            <svg class="w-9 h-9 shrink-0" viewBox="0 0 48 48" fill="none" aria-hidden="true">
              <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
              <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                <line x1="24" y1="3" x2="24" y2="11"></line><line x1="24" y1="37" x2="24" y2="45"></line>
                <line x1="3" y1="24" x2="11" y2="24"></line><line x1="37" y1="24" x2="45" y2="24"></line>
                <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line><line x1="33.2" y1="33.2" x2="38.85" y2="38.85"></line>
                <line x1="38.85" y1="9.15" x2="33.2" y2="14.8"></line><line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
              </g>
              <circle cx="24" cy="24" r="5" fill="#065f46"></circle>
            </svg>
            <div class="flex flex-col">
              <span class="font-title text-title-md">Portal Berita Muhammadiyah Bangkinang Kota</span>
              <span class="font-body text-body-sm opacity-80">Pimpinan Cabang Muhammadiyah Bangkinang Kota · Kab. Kampar</span>
            </div>
          </div>
          <p class="font-body text-body-sm max-w-prose">Gedung Dakwah Muhammadiyah, Jl. Prof. M. Yamin SH, Bangkinang Kota, Kabupaten Kampar, Riau 28411.</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
          <h3 class="font-label text-label-lg">Navigasi Portal</h3>
          <ul class="flex flex-col gap-1.5 font-body text-body-sm">
            <li><a href="{{ route('home') }}" class="hover:underline">Beranda</a></li>
            <li><a href="{{ route('home') }}#kanal-ortom" class="hover:underline">Berita Terkini</a></li>
            <li><a href="{{ route('public.map') }}" class="hover:underline">Peta AUM</a></li>
            <li><a href="{{ route('public.statistics') }}" class="hover:underline">Data Kampar</a></li>
            <li><a href="{{ route('public.assets') }}" class="hover:underline">Aset &amp; Wakaf</a></li>
            <li><a href="{{ route('public.agenda') }}" class="hover:underline">Agenda</a></li>
            <li><a href="{{ route('public.documents') }}" class="hover:underline">Pustaka</a></li>
          </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-2">
          <h3 class="font-label text-label-lg">Kanal Ortom Cabang</h3>
          <ul class="grid grid-cols-2 gap-1.5 font-body text-body-sm">
            @forelse ($ortoms as $ortom)
              <li><a href="{{ route('channels.show', $ortom->code) }}" class="hover:underline">{{ $ortom->name }}</a></li>
            @empty
              <li>Belum ada Ortom aktif.</li>
            @endforelse
          </ul>
        </div>
      </div>
      <div class="border-t border-white/20">
        <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-sm">
          <span>© {{ now()->year }} PCM Bangkinang Kota — Kabupaten Kampar, Riau.</span>
          <span class="font-mono text-mono-sm">MPI PCM Bangkinang Kota</span>
        </div>
      </div>
    </footer>
  </div>

  @include('components.page-loader')
</body>
</html>
