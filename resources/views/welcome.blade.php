<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Warta resmi Pimpinan Cabang Muhammadiyah Bangkinang Kota dan unit persyarikatan.">
    <style type="text/tailwindcss">
        @theme {
            --color-muhammadiyah-green: #006B3F;
            --color-on-muhammadiyah-green: #FFFFFF;
            --color-sorotan-gold: #F59E0B;
            --color-sidebar-slate: #0F172A;
            --color-light-surface: #F6FBF4;
            --color-light-surface-container-low: #F1F5EE;
            --color-light-surface-container: #EBEFE9;
            --color-light-on-surface: #181D19;
            --color-light-on-surface-variant: #3F4941;
            --color-light-outline-variant: #BEC9BF;
            --color-pemuda-blue: #0B5FA5;
            --color-aisyiyah-emerald: #047857;
            --color-ipm-amber: #D97706;
            --font-display: "Playfair Display", serif;
            --font-body: "Instrument Sans", sans-serif;
            --font-mono: "Source Code Pro", monospace;
            --spacing-gutter-md: 16px;
            --spacing-gutter-lg: 24px;
            --spacing-gutter-xl: 32px;
            --spacing-section: 40px;
            --spacing-page-margin: 24px;
            --radius-sm: 6px;
            --radius: 8px;
            --radius-md: 12px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; }
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        .font-body { font-family: "Instrument Sans", sans-serif; }
        .font-mono { font-family: "Source Code Pro", monospace; }
        a, button, select, input[type="checkbox"], input[type="radio"] { cursor: pointer; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; } }
    </style>
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-light-outline-variant bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3 sm:px-6 lg:h-16 lg:flex-nowrap lg:px-page-margin lg:py-0">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 rounded-sm" aria-label="Beranda Portal Muhammadiyah Bangkinang Kota">
                    <svg class="size-10 shrink-0 text-muhammadiyah-green" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
                        <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <line x1="24" y1="3" x2="24" y2="11"></line><line x1="24" y1="37" x2="24" y2="45"></line>
                            <line x1="3" y1="24" x2="11" y2="24"></line><line x1="37" y1="24" x2="45" y2="24"></line>
                            <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line><line x1="33.2" y1="33.2" x2="38.85" y2="38.85"></line>
                            <line x1="38.85" y1="9.15" x2="33.2" y2="14.8"></line><line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
                            <line x1="15.9" y1="4.6" x2="18.9" y2="11.9"></line><line x1="29.1" y1="36.1" x2="32.1" y2="43.4"></line>
                        </g><circle cx="24" cy="24" r="5" fill="#FFFFFF"></circle>
                    </svg>
                    <span class="flex flex-col"><span class="text-sm font-bold leading-tight text-muhammadiyah-green">Muhammadiyah</span><span class="text-[11px] font-bold leading-tight text-light-on-surface-variant">Bangkinang Kota</span></span>
                </a>
                <nav aria-label="Navigasi utama" class="order-3 flex w-full items-center gap-5 overflow-x-auto whitespace-nowrap pb-1 text-sm font-semibold lg:order-2 lg:w-auto lg:pb-0">
                    <a href="{{ route('home') }}" class="py-2 text-muhammadiyah-green">Beranda</a>
                    <a href="#kanal-ortom" class="py-2 text-light-on-surface hover:text-muhammadiyah-green">Kanal unit</a>
                    <a href="{{ route('public.map') }}" class="py-2 text-light-on-surface hover:text-muhammadiyah-green">Peta AUM</a>
                    <a href="{{ route('public.agenda') }}" class="py-2 text-light-on-surface hover:text-muhammadiyah-green">Agenda</a>
                    <a href="{{ route('public.documents') }}" class="py-2 text-light-on-surface hover:text-muhammadiyah-green">Pustaka</a>
                    <a href="{{ route('public.statistics') }}" class="py-2 text-light-on-surface hover:text-muhammadiyah-green">Data Kampar</a>
                    <a href="{{ route('public.assets') }}" class="py-2 text-light-on-surface hover:text-muhammadiyah-green">Aset Wakaf</a>
                </nav>
                @auth
                    <a href="{{ route('manage.dashboard') }}" class="order-2 inline-flex min-h-11 items-center rounded-sm bg-muhammadiyah-green px-4 py-2 text-sm font-semibold text-white hover:bg-[#004F2F] lg:order-3">Panel kader</a>
                @else
                    <a href="{{ route('login') }}" class="order-2 inline-flex min-h-11 items-center rounded-sm bg-muhammadiyah-green px-4 py-2 text-sm font-semibold text-white hover:bg-[#004F2F] lg:order-3">Masuk kader</a>
                @endauth
            </div>
        </header>

        <div class="border-b border-light-outline-variant bg-light-surface-container-low">
            <div class="mx-auto flex max-w-7xl items-center gap-4 overflow-hidden px-4 py-2 sm:px-6 lg:px-page-margin">
                <span class="shrink-0 rounded-sm bg-[#B91C1C] px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white">Warta cabang</span>
                <div class="flex min-w-0 items-center gap-5 overflow-x-auto whitespace-nowrap text-xs text-light-on-surface">
                    @forelse ($recentPosts as $post)
                        <a href="{{ route('posts.show', $post->slug) }}" class="shrink-0 hover:text-muhammadiyah-green">{{ $post->title }}</a>
                        @if (! $loop->last)<span aria-hidden="true" class="text-light-outline-variant">|</span>@endif
                    @empty
                        <span class="text-light-on-surface-variant">Belum ada berita yang diterbitkan.</span>
                    @endforelse
                </div>
            </div>
        </div>

        <main id="beranda" class="flex-1">
            <section id="sorotan-utama" class="mx-auto max-w-7xl px-4 pb-8 pt-6 sm:px-6 lg:px-page-margin lg:pb-10 lg:pt-8">
                @if ($hero)
                    <div class="grid items-stretch gap-6 lg:grid-cols-[3fr_2fr]">
                        <article class="group relative flex min-h-[360px] flex-col justify-end overflow-hidden rounded-md border border-light-outline-variant bg-[#181D19] sm:min-h-[440px]">
                            @if ($hero->thumbnail_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($hero->thumbnail_path) }}" alt="{{ $hero->title }}" width="1200" height="750" fetchpriority="high" class="absolute inset-0 size-full object-cover transition-transform duration-[220ms] group-hover:scale-[1.02]">
                            @else
                                <div class="absolute inset-0 grid place-items-center bg-[#064E3B]" aria-hidden="true"><svg class="size-24 text-white/20" viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="9" fill="currentColor"/><g stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="24" y1="3" x2="24" y2="11"/><line x1="24" y1="37" x2="24" y2="45"/><line x1="3" y1="24" x2="11" y2="24"/><line x1="37" y1="24" x2="45" y2="24"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="33" y1="33" x2="39" y2="39"/></g></svg></div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent" aria-hidden="true"></div>
                            <div class="relative z-10 flex flex-col gap-3 p-5 text-white sm:p-8">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-sm bg-sorotan-gold px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-[#181D19]">Sorotan utama</span>
                                    @if ($hero->ortom)<a href="{{ route('channels.show', $hero->ortom->code) }}" class="rounded-full px-3 py-1 text-xs font-semibold text-white underline-offset-2 hover:underline" style="background-color: {{ $hero->ortom->badge_color ?: '#006B3F' }}">{{ $hero->ortom->code }}</a>@endif
                                </div>
                                <h1 class="max-w-3xl font-display text-[28px] font-bold leading-[1.2] text-balance sm:text-[40px]">{{ $hero->title }}</h1>
                                @if ($hero->excerpt)<p class="max-w-2xl text-sm leading-6 text-white/90">{{ $hero->excerpt }}</p>@endif
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-white/25 pt-3 text-xs text-white/90">
                                    @if ($hero->author)<span>Oleh {{ $hero->author->name }}</span>@endif
                                    <time datetime="{{ $hero->published_at->toIso8601String() }}" class="font-mono">{{ $hero->published_at->translatedFormat('d M Y') }}</time>
                                </div>
                                <a href="{{ route('posts.show', $hero->slug) }}" class="inline-flex min-h-11 w-fit items-center rounded-sm border border-white/70 px-4 py-2 text-sm font-semibold text-white hover:bg-white hover:text-[#181D19]">Baca berita</a>
                            </div>
                        </article>
                        <div class="flex flex-col gap-4">
                            @forelse ($featuredPosts as $post)
                                <article class="flex min-h-[122px] flex-1 items-center gap-4 rounded border border-light-outline-variant bg-white p-3 transition-colors duration-[120ms] hover:bg-light-surface-container-low sm:p-4">
                                    @if ($post->thumbnail_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="" width="144" height="90" loading="lazy" class="h-[90px] w-28 shrink-0 rounded-sm object-cover sm:w-36">
                                    @else
                                        <div class="grid h-[90px] w-28 shrink-0 place-items-center rounded-sm bg-light-surface-container text-light-on-surface-variant sm:w-36"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H7.5A2.25 2.25 0 0 0 5.25 4.5v15A2.25 2.25 0 0 0 7.5 21.75h9.75A2.25 2.25 0 0 0 19.5 19.5v-5.25Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 12.75h7.5m-7.5 3h7.5m-7.5 3H12"/></svg><span class="sr-only">Foto berita belum tersedia</span></div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                                            @if ($post->ortom)<a href="{{ route('channels.show', $post->ortom->code) }}" class="rounded-full px-2.5 py-1 text-white underline-offset-2 hover:underline" style="background-color: {{ $post->ortom->badge_color ?: '#006B3F' }}">{{ $post->ortom->code }}</a>@endif
                                            @if ($post->category)<span class="text-light-on-surface-variant">{{ $post->category->name }}</span>@endif
                                        </div>
                                        <h2 class="mt-2 line-clamp-2 text-sm font-bold leading-5 text-light-on-surface"><a href="{{ route('posts.show', $post->slug) }}" class="hover:text-muhammadiyah-green">{{ $post->title }}</a></h2>
                                        <time datetime="{{ $post->published_at->toIso8601String() }}" class="mt-2 block font-mono text-xs text-light-on-surface-variant">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                    </div>
                                </article>
                            @empty
                                <div class="flex min-h-32 items-center rounded border border-light-outline-variant bg-white p-5 text-sm text-light-on-surface-variant">Sorotan tambahan akan tampil setelah berita diterbitkan.</div>
                            @endforelse
                        </div>
                    </div>
                @else
                    <section class="border-y border-light-outline-variant py-12 sm:py-16" aria-labelledby="empty-home-title">
                        <p class="text-xs font-bold uppercase tracking-wide text-muhammadiyah-green">PCM Bangkinang Kota</p>
                        <h1 id="empty-home-title" class="mt-3 max-w-2xl font-display text-3xl font-bold leading-tight sm:text-4xl">Warta persyarikatan dari Bangkinang Kota</h1>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-light-on-surface-variant">Belum ada berita yang diterbitkan. Naskah yang telah disetujui redaksi akan muncul di halaman ini.</p>
                    </section>
                @endif
            </section>

            <section id="kanal-ortom" class="border-y border-light-outline-variant bg-white py-7">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-page-margin">
                    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                        <div><p class="text-[11px] font-bold uppercase tracking-wide text-muhammadiyah-green">Persyarikatan</p><h2 class="mt-1 font-display text-2xl font-bold">Kanal unit</h2></div>
                        <a href="#berita-terbaru" class="text-sm font-semibold text-muhammadiyah-green underline underline-offset-4">Lihat warta</a>
                    </div>
                    @if ($ortoms->isNotEmpty())
                        <nav aria-label="Filter kanal unit" class="flex gap-2 overflow-x-auto pb-2">
                            <a href="{{ route('home') }}#berita-terbaru" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-full border border-light-outline-variant px-4 text-sm font-semibold text-light-on-surface hover:border-muhammadiyah-green hover:text-muhammadiyah-green"><span>Semua unit</span></a>
                            @foreach ($ortoms as $ortom)
                                <a href="{{ route('channels.show', $ortom->code) }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-full border border-light-outline-variant px-4 text-sm font-semibold text-light-on-surface hover:border-muhammadiyah-green hover:text-muhammadiyah-green"><span class="size-2.5 rounded-full" style="background-color: {{ $ortom->badge_color ?: '#006B3F' }}" aria-hidden="true"></span>{{ $ortom->code }}</a>
                            @endforeach
                        </nav>
                    @else
                        <p class="text-sm text-light-on-surface-variant">Kanal unit aktif belum tersedia.</p>
                    @endif
                </div>
            </section>

            <section id="berita-terbaru" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-page-margin lg:py-10">
                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-light-outline-variant pb-4">
                    <div><p class="text-[11px] font-bold uppercase tracking-wide text-muhammadiyah-green">Arsip terkini</p><h2 class="mt-1 font-display text-2xl font-bold">Warta terbaru</h2><p class="mt-1 text-sm text-light-on-surface-variant">Berita yang telah diterbitkan redaksi.</p></div>
                    <span class="font-mono text-xs text-light-on-surface-variant">{{ $resultCount }} hasil ditampilkan</span>
                </div>

                <form method="GET" action="{{ route('home') }}" class="mt-5 grid gap-3 rounded border border-light-outline-variant bg-light-surface-container-low p-4 md:grid-cols-[minmax(0,1fr)_220px_220px_auto_auto] md:items-end">
                    <div><label for="filter-keyword" class="mb-1.5 block text-xs font-bold">Kata kunci</label><input id="filter-keyword" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Judul atau ringkasan" class="min-h-11 w-full rounded-sm border-light-outline-variant bg-white text-sm focus:border-muhammadiyah-green focus:ring-muhammadiyah-green"></div>
                    <div><label for="filter-ortom" class="mb-1.5 block text-xs font-bold">Kanal unit</label><select id="filter-ortom" name="ortom" class="min-h-11 w-full rounded-sm border-light-outline-variant bg-white text-sm focus:border-muhammadiyah-green focus:ring-muhammadiyah-green"><option value="">Semua unit</option>@foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}" @selected((string) ($filters['ortom'] ?? '') === (string) $ortom->id)>{{ $ortom->name }}</option>@endforeach</select></div>
                    <div><label for="filter-category" class="mb-1.5 block text-xs font-bold">Kategori</label><select id="filter-category" name="category" class="min-h-11 w-full rounded-sm border-light-outline-variant bg-white text-sm focus:border-muhammadiyah-green focus:ring-muhammadiyah-green"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div>
                    <button type="submit" class="min-h-11 rounded-sm bg-muhammadiyah-green px-4 text-sm font-semibold text-white hover:bg-[#004F2F]">Cari berita</button>
                    @if ($filters)<a href="{{ route('home') }}#berita-terbaru" class="inline-flex min-h-11 items-center justify-center px-3 text-sm font-semibold text-light-on-surface-variant underline underline-offset-4">Hapus filter</a>@endif
                </form>

                @if ($feedPosts->count() > 0)
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($feedPosts as $post)
                            <article class="group overflow-hidden rounded border border-light-outline-variant bg-white transition-colors duration-[120ms] hover:bg-light-surface-container-low">
                                @if ($post->thumbnail_path)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="" width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                                @else
                                    <div class="grid aspect-[16/10] place-items-center bg-light-surface-container text-light-on-surface-variant"><svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H7.5A2.25 2.25 0 0 0 5.25 4.5v15A2.25 2.25 0 0 0 7.5 21.75h9.75A2.25 2.25 0 0 0 19.5 19.5v-5.25Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 12.75h7.5m-7.5 3h7.5m-7.5 3H12"/></svg><span class="sr-only">Foto berita belum tersedia</span></div>
                                @endif
                                <div class="flex min-h-[190px] flex-col p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        @if ($post->ortom)<a href="{{ route('channels.show', $post->ortom->code) }}" class="rounded-full px-2.5 py-1 text-[11px] font-semibold text-white underline-offset-2 hover:underline" style="background-color: {{ $post->ortom->badge_color ?: '#006B3F' }}">{{ $post->ortom->code }}</a>@endif
                                        @if ($post->category)<span class="text-xs text-light-on-surface-variant">{{ $post->category->name }}</span>@endif
                                    </div>
                                    <h3 class="mt-3 text-base font-bold leading-6 text-light-on-surface"><a href="{{ route('posts.show', $post->slug) }}" class="focus-visible:underline group-hover:text-muhammadiyah-green">{{ $post->title }}</a></h3>
                                    @if ($post->excerpt)<p class="mt-2 line-clamp-2 text-sm leading-5 text-light-on-surface-variant">{{ $post->excerpt }}</p>@endif
                                    <time datetime="{{ $post->published_at->toIso8601String() }}" class="mt-auto pt-4 font-mono text-xs text-light-on-surface-variant">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <nav class="mt-6" aria-label="Paginasi berita">{{ $feedPosts->links() }}</nav>
                @elseif (! $hasPosts && $filters)
                    <div class="mt-6 border border-light-outline-variant bg-white p-6" role="status">
                        <h3 class="font-semibold">Tidak ada berita yang cocok</h3>
                        <p class="mt-1 text-sm text-light-on-surface-variant">Ubah kata kunci atau filter unit dan kategori, atau tampilkan semua berita.</p>
                        <a href="{{ route('home') }}#berita-terbaru" class="mt-4 inline-flex min-h-11 items-center font-semibold text-muhammadiyah-green underline underline-offset-4">Tampilkan semua berita</a>
                    </div>
                @elseif (! $hasPosts)
                    <div class="mt-6 border border-light-outline-variant bg-white p-6" role="status">
                        <h3 class="font-semibold">Belum ada berita terbit</h3>
                        <p class="mt-1 text-sm text-light-on-surface-variant">Berita akan tampil di sini setelah disetujui redaksi dan diterbitkan.</p>
                    </div>
                @endif
            </section>
        </main>

        <footer class="border-t border-light-outline-variant bg-[#006B3F] text-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-page-margin">
                <div><p class="font-semibold">Portal Berita Muhammadiyah Bangkinang Kota</p><p class="mt-1 text-sm text-white/85">Pimpinan Cabang Muhammadiyah Bangkinang Kota, Kabupaten Kampar</p></div>
                <a href="#beranda" class="min-h-11 self-start text-sm font-semibold text-white underline underline-offset-4 sm:self-auto">Kembali ke atas</a>
            </div>
        </footer>
    </div>
</body>
</html>
