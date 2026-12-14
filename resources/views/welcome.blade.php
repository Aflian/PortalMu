<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ config('app.name') }} — PCM Bangkinang Kota, Kab. Kampar</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'muhammadiyah-green': '#006B3F',
        'on-muhammadiyah-green': '#FFFFFF',
        'pemuda-blue': '#0B5FA5',
        'on-pemuda-blue': '#FFFFFF',
        'aisyiyah-emerald': '#047857',
        'on-aisyiyah-emerald': '#FFFFFF',
        'ipm-amber': '#D97706',
        'on-ipm-amber': '#181D19',
        'sorotan-gold': '#F59E0B',
        'on-sorotan-gold': '#181D19',
        'ticker-red': '#B91C1C',
        'on-ticker-red': '#FFFFFF',
        'sidebar-slate': '#0F172A',
        'on-sidebar-slate': '#F8FAFC',
        'revision-orange': '#C2410C',
        'on-revision-orange': '#FFFFFF',
        'light-primary': '#006B3F',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#D5FADE',
        'light-on-primary-container': '#002110',
        'light-secondary': '#0B5FA5',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#DBEAFE',
        'light-on-secondary-container': '#1E3A8A',
        'light-tertiary': '#047857',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#D1FAE5',
        'light-on-tertiary-container': '#064E3B',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F6FBF4',
        'light-on-background': '#181D19',
        'light-surface': '#F6FBF4',
        'light-surface-dim': '#E5E9E3',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F1F5EE',
        'light-surface-container': '#EBEFE9',
        'light-surface-container-high': '#E5E9E3',
        'light-surface-container-highest': '#DFE4DD',
        'light-on-surface': '#181D19',
        'light-surface-variant': '#DAE5DA',
        'light-on-surface-variant': '#3F4941',
        'light-outline': '#6F7A71',
        'light-outline-variant': '#BEC9BF',
        'light-inverse-surface': '#181D19',
        'light-inverse-on-surface': '#EEF2EB',
        'light-scrim': '#000000',
      },
      borderRadius: {
        'none': '0px',
        'sm': '6px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '40px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'sans-serif'],
        'headline': ['"Playfair Display"', 'sans-serif'],
        'arabic': ['"Amiri"', 'sans-serif'],
        'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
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
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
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
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-md">
        <!-- Brand Logo Left -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green rounded-sm">
          <!-- Muhammadiyah Sunburst Emblem SVG -->
          <svg class="w-10 h-10 text-muhammadiyah-green shrink-0" viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
            <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
              <line x1="24" y1="3" x2="24" y2="11"></line>
              <line x1="24" y1="37" x2="24" y2="45"></line>
              <line x1="3" y1="24" x2="11" y2="24"></line>
              <line x1="37" y1="24" x2="45" y2="24"></line>
              <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line>
              <line x1="33.2" y1="33.2" x2="38.85" y2="38.85"></line>
              <line x1="38.85" y1="9.15" x2="33.2" y2="14.8"></line>
              <line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
              <line x1="15.9" y1="4.6" x2="18.9" y2="11.9"></line>
              <line x1="29.1" y1="36.1" x2="32.1" y2="43.4"></line>
              <line x1="4.6" y1="32.1" x2="11.9" y2="29.1"></line>
              <line x1="36.1" y1="18.9" x2="43.4" y2="15.9"></line>
              <line x1="32.1" y1="4.6" x2="29.1" y2="11.9"></line>
              <line x1="18.9" y1="36.1" x2="15.9" y2="43.4"></line>
              <line x1="4.6" y1="15.9" x2="11.9" y2="18.9"></line>
              <line x1="36.1" y1="29.1" x2="43.4" y2="32.1"></line>
            </g>
            <circle cx="24" cy="24" r="5" fill="#FFFFFF"></circle>
          </svg>
          <div class="flex flex-col">
            <span data-design-text-token="title-sm" class="font-title text-title-sm text-muhammadiyah-green leading-tight">Muhammadiyah</span>
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant leading-tight">Bangkinang Kota</span>
          </div>
        </a>

        <!-- Primary Navigation Links -->
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
          <a href="{{ route('home') }}" class="font-label text-label-lg {{ request()->routeIs('home') ? 'text-muhammadiyah-green border-b-2 border-muhammadiyah-green' : 'text-light-on-surface hover:text-muhammadiyah-green' }} py-1">Beranda</a>
          <a href="{{ route('home') }}#kanal-ortom" class="font-label text-label-lg text-light-on-surface hover:text-muhammadiyah-green transition-colors duration-state-change py-1">Kanal Ortom</a>
          <a href="{{ route('public.map') }}" class="font-label text-label-lg text-light-on-surface hover:text-muhammadiyah-green transition-colors duration-state-change py-1">Peta AUM</a>
          <a href="{{ route('public.statistics') }}" class="font-label text-label-lg text-light-on-surface hover:text-muhammadiyah-green transition-colors duration-state-change py-1">Data Kampar</a>
          <a href="{{ route('public.assets') }}" class="font-label text-label-lg text-light-on-surface hover:text-muhammadiyah-green transition-colors duration-state-change py-1">Aset &amp; Wakaf</a>
          <a href="{{ route('public.agenda') }}" class="font-label text-label-lg text-light-on-surface hover:text-muhammadiyah-green transition-colors duration-state-change py-1">Agenda</a>
          <a href="{{ route('public.documents') }}" class="font-label text-label-lg text-light-on-surface hover:text-muhammadiyah-green transition-colors duration-state-change py-1">Pustaka</a>
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
          @auth
            <a href="{{ route('manage.dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-sm bg-muhammadiyah-green text-on-muhammadiyah-green font-label text-label-lg hover:bg-light-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green">Dasbor</a>
          @else
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-sm bg-muhammadiyah-green text-on-muhammadiyah-green font-label text-label-lg hover:bg-light-on-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green">Masuk Kader</a>
          @endauth
        </div>
      </div>
    </header>

    <!-- Slim Breaking News Ticker Bar -->
    <div class="bg-light-surface-container-low border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin py-2 flex items-center gap-gutter-md overflow-hidden">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-sm bg-ticker-red text-on-ticker-red font-label text-label-sm uppercase shrink-0">
          <span class="material-symbols-outlined text-[14px]" aria-hidden="true">campaign</span>
          <span>WARTA CABANG</span>
        </span>
        <div class="flex items-center gap-gutter-lg overflow-x-auto no-scrollbar">
          @forelse ($recentPosts as $item)
            <a href="{{ route('posts.show', $item->slug) }}" class="font-body text-body-sm text-light-on-surface hover:text-muhammadiyah-green shrink-0">{{ $item->title }}</a>
            @if (! $loop->last)<span class="text-light-outline-variant shrink-0" aria-hidden="true">|</span>@endif
          @empty
            <span class="font-body text-body-sm text-light-on-surface-variant">Belum ada berita terbit.</span>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <main id="beranda" class="flex-1">

      <!-- Hero Section -->
      <section id="sorotan-utama" class="max-w-7xl mx-auto px-page-margin pt-gutter-lg pb-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-[3fr_2fr] gap-gutter-lg items-stretch">
          @if ($hero)
          <article class="relative rounded-md overflow-hidden border border-light-outline-variant min-h-[440px] flex flex-col justify-end group bg-light-inverse-surface">
            @if ($hero->thumbnail_path)
              <img src="{{ \Illuminate\Support\Facades\Storage::url($hero->thumbnail_path) }}" alt="{{ $hero->title }}" width="1200" height="750" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-[1.02]">
            @else
              <div class="absolute inset-0 bg-light-surface-container-highest" aria-hidden="true"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-light-scrim/95 via-light-scrim/60 to-transparent" aria-hidden="true"></div>
            <div class="relative z-10 p-6 md:p-8 flex flex-col gap-3">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-sm bg-sorotan-gold text-on-sorotan-gold font-label text-label-sm uppercase tracking-wider">SOROTAN UTAMA</span>
                @if ($hero->ortom)
                  <a href="{{ route('channels.show', $hero->ortom->code) }}" class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm text-white" style="background-color: {{ $hero->ortom->badge_color ?: '#0B5FA5' }}">{{ $hero->ortom->name }}</a>
                @endif
              </div>
              <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-inverse-on-surface text-balance">
                <a href="{{ route('posts.show', $hero->slug) }}" class="hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sorotan-gold">{{ $hero->title }}</a>
              </h1>
              @if ($hero->excerpt)<p class="font-body text-body-md text-light-inverse-on-surface/90 max-w-prose text-pretty">{{ $hero->excerpt }}</p>@endif
              <div class="flex flex-wrap items-center gap-4 pt-2 border-t border-light-inverse-on-surface/20 text-light-inverse-on-surface/90">
                @if ($hero->author)<span class="font-label text-label-md inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit_note</span><span>{{ $hero->author->name }}</span></span>@endif
                <span class="font-mono text-mono-sm tabular-nums inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span><time datetime="{{ $hero->published_at?->toIso8601String() }}">{{ $hero->published_at?->translatedFormat('d M Y · H:i') }} WIB</time></span>
              </div>
            </div>
          </article>
          @else
          <article class="relative rounded-md overflow-hidden border border-light-outline-variant min-h-[440px] flex flex-col items-center justify-center gap-2 bg-light-surface-container-low">
            <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant" aria-hidden="true">newspaper</span>
            <p class="font-title text-title-md">Belum ada berita unggulan</p>
            <p class="font-body text-body-sm text-light-on-surface-variant">Terbitkan berita untuk mengisi sorotan utama.</p>
          </article>
          @endif

          <div class="flex flex-col gap-gutter-md justify-between">
            @forelse ($featuredPosts as $item)
            <article class="flex-1 bg-light-surface-container-lowest border border-light-outline-variant rounded p-4 flex items-center gap-4 transition-colors duration-state-change hover:bg-light-surface-container-low">
              <div class="w-32 sm:w-36 aspect-[16/10] rounded-sm overflow-hidden shrink-0 bg-light-surface-container">
                @if ($item->thumbnail_path)
                  <img src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail_path) }}" alt="{{ $item->title }}" width="640" height="400" loading="lazy" class="w-full h-full object-cover">
                @endif
              </div>
              <div class="flex flex-col gap-1.5 min-w-0">
                @if ($item->ortom)
                  <a href="{{ route('channels.show', $item->ortom->code) }}" class="self-start inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm text-white" style="background-color: {{ $item->ortom->badge_color ?: '#0B5FA5' }}">{{ $item->ortom->name }}</a>
                @endif
                <h2 class="font-title text-title-sm text-light-on-surface text-balance"><a href="{{ route('posts.show', $item->slug) }}" class="hover:text-muhammadiyah-green">{{ $item->title }}</a></h2>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums"><time datetime="{{ $item->published_at?->toIso8601String() }}">{{ $item->published_at?->translatedFormat('d M Y · H:i') }} WIB</time></span>
              </div>
            </article>
            @empty
            <article class="flex-1 rounded border border-light-outline-variant bg-light-surface-container-lowest p-4 font-body text-body-sm text-light-on-surface-variant">Berita pendamping belum tersedia.</article>
            @endforelse
          </div>
        </div>
      </section>

      <!-- Middle Section: 10 Ortom Quick-Access Pills + Dual-Filter Search Bar + 3-Column Latest News Grid -->
      <section id="kanal-ortom" class="border-t border-light-outline-variant bg-light-surface-container-lowest/60 py-gutter-xl">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-lg">

          <!-- Section Header & Quick-Access Strip of 10 Organization Unit Pills -->
          <div class="flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
              <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Kanal Unit &amp; Berita Terkini</h2>
              <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" id="news-count-label">{{ $resultCount }} hasil ditampilkan</span>
            </div>

            <!-- Organization Quick Access -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1" role="group" aria-label="Filter Cepat Unit Organisasi">
              <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-1.5 rounded-full font-label text-label-md shrink-0 {{ empty($filters['ortom']) ? 'bg-muhammadiyah-green text-on-muhammadiyah-green' : 'border border-light-outline-variant text-light-on-surface hover:border-muhammadiyah-green' }}">Semua</a>
              @foreach ($ortoms as $ortom)
                <a href="{{ route('channels.show', $ortom->code) }}" class="inline-flex items-center px-4 py-1.5 rounded-full font-label text-label-md shrink-0 border border-light-outline-variant text-light-on-surface hover:border-muhammadiyah-green hover:bg-light-primary-container hover:text-light-on-primary-container">{{ $ortom->name }}</a>
              @endforeach
            </div>
          </div>

          <!-- Dual-Filter Search Bar -->
          <form method="GET" action="{{ route('home') }}" id="news-filter-form" class="bg-light-surface-container-low border border-light-outline-variant rounded p-4 grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-center">
            <div class="md:col-span-6">
              <label class="flex flex-col">
                <span class="sr-only font-label text-label-md">Cari kata kunci berita</span>
                <div class="relative flex items-center">
                  <span aria-hidden="true" class="absolute left-3 text-light-on-surface-variant pointer-events-none flex items-center"><span class="material-symbols-outlined text-[18px]">search</span></span>
                  <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari berita, rilis cabang, atau nama AUM di Bangkinang..." class="w-full pl-10 pr-3.5 py-2.5 rounded-sm bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-muhammadiyah-green focus:ring-1 focus:ring-muhammadiyah-green">
                </div>
              </label>
            </div>
            <div class="md:col-span-3">
              <label class="flex flex-col">
                <span class="sr-only font-label text-label-md">Pilih Ortom</span>
                <select name="ortom" aria-label="Filter Ortom" class="w-full px-3.5 py-2.5 rounded-sm bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-muhammadiyah-green focus:ring-1 focus:ring-muhammadiyah-green">
                  <option value="">Semua Ortom &amp; Unit</option>
                  @foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}" @selected(($filters['ortom'] ?? null) == $ortom->id)>{{ $ortom->name }}</option>@endforeach
                </select>
              </label>
            </div>
            <div class="md:col-span-3">
              <label class="flex flex-col">
                <span class="sr-only font-label text-label-md">Pilih Kategori</span>
                <select name="category" aria-label="Filter Kategori" class="w-full px-3.5 py-2.5 rounded-sm bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-muhammadiyah-green focus:ring-1 focus:ring-muhammadiyah-green">
                  <option value="">Semua Kategori</option>
                  @foreach ($categories as $category)<option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>@endforeach
                </select>
              </label>
            </div>
            <div class="md:col-span-12 md:flex md:justify-end">
              <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-sm bg-muhammadiyah-green px-5 py-2.5 font-label text-label-lg text-on-muhammadiyah-green hover:bg-light-on-primary-container">Terapkan filter</button>
            </div>
          </form>

          <!-- 3-Column Grid of Latest News Cards -->
          <div id="berita-terbaru" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($feedPosts as $item)
            <a href="{{ route('posts.show', $item->slug) }}" class="news-card group bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col h-full transition-colors duration-state-change hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green">
              <div class="aspect-[16/10] w-full bg-light-surface-container overflow-hidden">
                @if ($item->thumbnail_path)
                  <img src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail_path) }}" alt="{{ $item->title }}" width="640" height="400" loading="lazy" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-[1.02]">
                @endif
              </div>
              <div class="p-5 flex flex-col gap-3 flex-1 justify-between">
                <div class="flex flex-col gap-2.5">
                  <div class="flex items-center justify-between gap-2">
                    @if ($item->ortom)
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm text-white" style="background-color: {{ $item->ortom->badge_color ?: '#006B3F' }}">{{ $item->ortom->name }}</span>
                    @endif
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums"><time datetime="{{ $item->published_at?->toIso8601String() }}">{{ $item->published_at?->translatedFormat('d M Y') }}</time></span>
                  </div>
                  <h3 class="font-title text-title-md text-light-on-surface group-hover:text-muhammadiyah-green transition-colors duration-state-change text-balance">{{ $item->title }}</h3>
                  @if ($item->excerpt)<p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $item->excerpt }}</p>@endif
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-light-outline-variant text-light-on-surface-variant">
                  <span class="font-label text-label-md">{{ $item->category?->name ?? 'Berita' }}</span>
                  <span class="font-mono text-mono-sm tabular-nums inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]" aria-hidden="true">visibility</span><span>{{ number_format($item->views_count, 0, ',', '.') }}</span></span>
                </div>
              </div>
            </a>
            @endforeach
          </div>

          @if (! $hasPosts)
          <div class="bg-light-surface-container-low border border-light-outline-variant rounded p-8 text-center flex flex-col items-center gap-2">
            <span class="material-symbols-outlined text-[32px] text-light-on-surface-variant" aria-hidden="true">newspaper</span>
            @if ($hasFilters)
              <p class="font-title text-title-md text-light-on-surface">Tidak ada berita yang cocok</p>
              <p class="font-body text-body-sm text-light-on-surface-variant">Coba ubah kata kunci atau pilih kategori/Ortom lain.</p>
            @else
              <p class="font-title text-title-md text-light-on-surface">Belum ada berita yang diterbitkan.</p>
              <p class="font-body text-body-sm text-light-on-surface-variant">Naskah yang telah disetujui redaksi akan muncul di halaman ini.</p>
            @endif
          </div>
          @endif

          @if ($feedPosts->hasPages() || $feedPosts->nextCursor())
          <div class="flex justify-center pt-2" aria-label="Paginasi berita">
            @if ($feedPosts->previousPageUrl())
              <a href="{{ $feedPosts->previousPageUrl() }}" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-sm bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low hover:border-muhammadiyah-green">Previous</a>
            @endif
            @if ($feedPosts->nextPageUrl())
              <a href="{{ $feedPosts->nextPageUrl() }}" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-sm bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low hover:border-muhammadiyah-green">Next</a>
            @endif
          </div>
          @endif


        </div>
      </section>

      <!-- Bottom Summary Band -->
      <section id="data-kampar" class="max-w-7xl mx-auto px-page-margin py-gutter-xl">
        <div id="aset-wakaf" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-6 flex flex-col justify-between gap-5">
            <header class="flex items-center justify-between border-b border-light-outline-variant pb-4">
              <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[22px] text-muhammadiyah-green" aria-hidden="true">groups</span>
                <h2 class="font-title text-headline-sm text-light-on-surface">Statistik Warga &amp; Kader Kampar</h2>
              </div>
              <span class="px-2.5 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $statsSummary['period_label'] ?? 'Belum ada data terverifikasi' }}</span>
            </header>
            @php
              $wargaTotal = $statsSummary['warga_male'] + $statsSummary['warga_female'];
              $kaderTotal = $statsSummary['kader_male'] + $statsSummary['kader_female'];
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ number_format($wargaTotal, 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Total Warga</p></div>
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-muhammadiyah-green tabular-nums">{{ number_format($kaderTotal, 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Kader ber-NBM</p></div>
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ number_format($totalPublished, 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Berita Terbit</p></div>
            </div>
            <div class="flex flex-col gap-2 pt-2">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface">Komposisi Gender Kader</span>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">Putra {{ $kaderTotal ? round($statsSummary['kader_male'] / $kaderTotal * 100) : 0 }}% · Putri {{ $kaderTotal ? round($statsSummary['kader_female'] / $kaderTotal * 100) : 0 }}%</span>
              </div>
              <div class="w-full h-2.5 rounded-full bg-light-surface-container-high overflow-hidden flex" aria-label="Proporsi gender kader">
                <div class="h-full bg-muhammadiyah-green" style="width: {{ $kaderTotal ? ($statsSummary['kader_male'] / $kaderTotal) * 100 : 0 }}%"></div>
                <div class="h-full bg-aisyiyah-emerald" style="width: {{ $kaderTotal ? ($statsSummary['kader_female'] / $kaderTotal) * 100 : 0 }}%"></div>
              </div>
              <a href="{{ route('public.statistics') }}" class="font-label text-label-md text-muhammadiyah-green hover:underline">Lihat rincian statistik</a>
            </div>
          </article>

          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-6 flex flex-col justify-between gap-5">
            <header class="flex items-center justify-between border-b border-light-outline-variant pb-4">
              <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[22px] text-muhammadiyah-green" aria-hidden="true">domain</span>
                <h2 class="font-title text-headline-sm text-light-on-surface">Rekapitulasi Aset &amp; Wakaf</h2>
              </div>
              <span class="px-2.5 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Terverifikasi</span>
            </header>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ number_format($assetSummary['tanah_count'], 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Bidang Tanah</p></div>
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-muhammadiyah-green tabular-nums">{{ number_format($assetSummary['total_area_m2'], 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Luas m²</p></div>
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ number_format($assetSummary['gedung_count'], 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Gedung AUM</p></div>
              <div class="bg-light-surface-container-low rounded-sm p-4 border border-light-outline-variant"><p class="font-mono text-mono-lg text-light-on-surface tabular-nums">{{ number_format($assetSummary['kendaraan_count'], 0, ',', '.') }}</p><p class="font-body text-body-sm text-light-on-surface-variant mt-1">Armada</p></div>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-light-outline-variant">
              <span class="font-body text-body-sm text-light-on-surface-variant">Sertifikat Wakaf: {{ number_format($assetSummary['wakaf_bersertifikat'], 0, ',', '.') }} dari {{ number_format($assetSummary['total_count'], 0, ',', '.') }} aset</span>
              <a href="{{ route('public.assets') }}" class="font-label text-label-md text-muhammadiyah-green hover:underline">Lihat rekap aset</a>
            </div>
          </article>
        </div>
      </section>

    </main>

    <!-- Green Muhammadiyah Footer -->
    <footer class="bg-muhammadiyah-green text-on-muhammadiyah-green mt-auto">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-3">
          <div class="flex items-center gap-3">
            <svg class="w-9 h-9 text-on-muhammadiyah-green shrink-0" viewBox="0 0 48 48" fill="none" aria-hidden="true">
              <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
              <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                <line x1="24" y1="3" x2="24" y2="11"></line>
                <line x1="24" y1="37" x2="24" y2="45"></line>
                <line x1="3" y1="24" x2="11" y2="24"></line>
                <line x1="37" y1="24" x2="45" y2="24"></line>
                <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line>
                <line x1="33.2" y1="33.2" x2="38.85" y2="38.85"></line>
                <line x1="38.85" y1="9.15" x2="33.2" y2="14.8"></line>
                <line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
              </g>
              <circle cx="24" cy="24" r="5" fill="#006B3F"></circle>
            </svg>
            <div class="flex flex-col">
              <span data-design-text-token="title-md" class="font-title text-title-md text-on-muhammadiyah-green">Portal Berita Muhammadiyah Bangkinang Kota</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-on-muhammadiyah-green/80">Pimpinan Cabang Muhammadiyah Bangkinang Kota · Kab. Kampar</span>
            </div>
          </div>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-on-muhammadiyah-green/85 max-w-prose">
            Gedung Dakwah Muhammadiyah, Jl. Prof. M. Yamin SH, Bangkinang Kota, Kabupaten Kampar, Riau 28411.
          </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
          <h3 class="font-label text-label-lg text-on-muhammadiyah-green">Navigasi Portal</h3>
          <ul class="flex flex-col gap-1.5 text-on-muhammadiyah-green/85 font-body text-body-sm">
            <li><a href="{{ route('home') }}" class="hover:underline">Beranda</a></li>
            <li><a href="{{ route('home') }}#kanal-ortom" class="hover:underline">Kanal Ortom</a></li>
            <li><a href="{{ route('public.map') }}" class="hover:underline">Peta AUM</a></li>
            <li><a href="{{ route('public.statistics') }}" class="hover:underline">Data Kampar</a></li>
            <li><a href="{{ route('public.assets') }}" class="hover:underline">Aset &amp; Wakaf</a></li>
            <li><a href="{{ route('public.agenda') }}" class="hover:underline">Agenda</a></li>
            <li><a href="{{ route('public.documents') }}" class="hover:underline">Pustaka</a></li>
          </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-2">
          <h3 class="font-label text-label-lg text-on-muhammadiyah-green">Kanal Ortom Cabang</h3>
          <ul class="grid grid-cols-2 gap-1.5 text-on-muhammadiyah-green/85 font-body text-body-sm">
            @forelse ($ortoms as $ortom)
              <li><a href="{{ route('channels.show', $ortom->code) }}" class="hover:underline">{{ $ortom->name }}</a></li>
            @empty
              <li>Belum ada Ortom aktif.</li>
            @endforelse
          </ul>
        </div>
      </div>
      <div class="border-t border-on-muhammadiyah-green/20">
        <div class="max-w-7xl mx-auto px-page-margin py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-on-muhammadiyah-green/80 font-body text-body-sm">
          <span>© 2026 PCM Bangkinang Kota — Kabupaten Kampar, Riau.</span>
          <span class="font-mono text-mono-sm">MPI PCM Bangkinang Kota</span>
        </div>
      </div>
    </footer>

  </div>



</body></html>
