<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $channel->name }} | Kanal Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Warta terbit dari {{ $channel->name }}.">
    <link rel="canonical" href="{{ route('channels.show', $channel->code) }}">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        a, button { cursor: pointer; }
        a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; } }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-gradient-to-b from-emerald-50 via-slate-50 to-amber-50/40">
    @php
        // Warna label kategori: konsisten per category_id (sama dengan beranda).
        $accents = [
            'bg-emerald-100 text-emerald-800', 'bg-sky-100 text-sky-800', 'bg-amber-100 text-amber-800',
            'bg-rose-100 text-rose-800', 'bg-violet-100 text-violet-800',
        ];

        // Berita terbaru ditampilkan besar, hanya di halaman pertama.
        $items = collect($posts->items());
        $lead = $posts->onFirstPage() ? $items->first() : null;
        $rest = $lead ? $items->slice(1) : $items;
    @endphp

    <x-public-header active="channels" />

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">

        <nav class="mb-4 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
            <span aria-hidden="true">›</span>
            <span class="font-semibold text-emerald-800">{{ $channel->name }}</span>
        </nav>

        <!-- Banner Kanal -->
        <header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-700 to-teal-600 p-6 text-white shadow-xl shadow-emerald-900/20 sm:p-10">
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-amber-300/25" aria-hidden="true"></div>
            <div class="absolute -bottom-24 right-32 h-52 w-52 rounded-full bg-white/10" aria-hidden="true"></div>
            <div class="relative">
                <p class="inline-flex rounded-full bg-amber-300 px-3 py-1 text-xs font-bold uppercase tracking-wide text-emerald-950">Kanal {{ $channel->type }}</p>
                <h1 class="mt-3 font-display text-3xl font-bold leading-tight sm:text-5xl">{{ $channel->name }}</h1>
                @if ($channel->description)<p class="mt-3 max-w-3xl text-sm leading-6 text-emerald-50 sm:text-base">{{ $channel->description }}</p>@endif
                @if ($channel->kecamatan || $channel->kelurahan)
                    <p class="mt-4 inline-flex rounded-full bg-white/15 px-3 py-1 text-sm">📍 {{ collect([$channel->kelurahan, $channel->kecamatan])->filter()->implode(', ') }}</p>
                @endif
            </div>
        </header>

        @if ($posts->count())
            <section class="mt-8" aria-label="Berita dari {{ $channel->name }}">

                <!-- Berita Utama Kanal -->
                @if ($lead)
                    <article class="group mb-8 grid overflow-hidden rounded-3xl bg-white shadow-lg shadow-emerald-900/10 ring-1 ring-emerald-900/5 lg:grid-cols-2">
                        <div class="aspect-[16/10] overflow-hidden bg-gradient-to-br from-emerald-100 to-teal-200 lg:aspect-auto lg:min-h-[340px] lg:relative">
                            @if ($lead->thumbnail_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($lead->thumbnail_path) }}" alt="" width="960" height="600" fetchpriority="high" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105 lg:absolute lg:inset-0">
                            @endif
                        </div>
                        <div class="flex flex-col justify-center gap-4 p-6 sm:p-8">
                            <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase">
                                <span class="rounded-full bg-gradient-to-r from-rose-600 to-orange-500 px-3 py-1 text-white">Terbaru</span>
                                @if ($lead->category)<span class="rounded-full px-3 py-1 {{ $accents[($lead->category_id ?? 0) % count($accents)] }}">{{ $lead->category->name }}</span>@endif
                            </div>
                            <h2 class="font-display text-2xl font-bold leading-tight sm:text-3xl"><a href="{{ route('posts.show', $lead->slug) }}" class="hover:text-emerald-700">{{ $lead->title }}</a></h2>
                            @if ($lead->excerpt)<p class="line-clamp-3 leading-6 text-slate-600">{{ $lead->excerpt }}</p>@endif
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                                @if ($lead->author)<span>Oleh {{ $lead->author->name }}</span>@endif
                                <time datetime="{{ $lead->published_at?->toIso8601String() }}">{{ $lead->published_at?->translatedFormat('d M Y') }}</time>
                            </div>
                        </div>
                    </article>
                @endif

                <!-- Berita Lainnya -->
                @if ($rest->isNotEmpty())
                    <h2 class="mb-5 flex items-center gap-3 font-display text-2xl font-bold">
                        <span class="h-7 w-2 rounded-full bg-gradient-to-b from-emerald-500 to-teal-600" aria-hidden="true"></span>
                        {{ $lead ? 'Berita Lainnya' : 'Semua Berita' }}
                    </h2>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($rest as $post)
                            <article class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5 transition hover:-translate-y-1 hover:shadow-xl hover:ring-emerald-300">
                                <div class="aspect-[16/10] overflow-hidden bg-gradient-to-br from-emerald-100 to-teal-200">
                                    @if ($post->thumbnail_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="" width="640" height="400" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col p-5">
                                    <div class="flex items-center justify-between gap-3 text-xs">
                                        @if ($post->category)<span class="rounded-full px-2.5 py-0.5 font-semibold {{ $accents[($post->category_id ?? 0) % count($accents)] }}">{{ $post->category->name }}</span>@endif
                                        <time datetime="{{ $post->published_at?->toIso8601String() }}" class="ml-auto font-mono text-slate-500">{{ $post->published_at?->translatedFormat('d M Y') }}</time>
                                    </div>
                                    <h3 class="mt-3 text-lg font-bold leading-6"><a href="{{ route('posts.show', $post->slug) }}" class="hover:text-emerald-700">{{ $post->title }}</a></h3>
                                    @if ($post->excerpt)<p class="mt-2 line-clamp-3 text-sm leading-5 text-slate-600">{{ $post->excerpt }}</p>@endif
                                    @if ($post->author)<p class="mt-auto pt-4 text-xs text-slate-500">Oleh {{ $post->author->name }}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <nav class="mt-8" aria-label="Paginasi berita kanal">{{ $posts->links() }}</nav>
            </section>
        @else
            <div class="mt-8 rounded-3xl border-2 border-dashed border-emerald-200 bg-white p-10 text-center" role="status">
                <p class="text-4xl" aria-hidden="true">📰</p>
                <h2 class="mt-3 text-lg font-semibold">Belum ada berita terbit dari kanal ini</h2>
                <p class="mt-1 text-sm text-slate-600">Berita akan tampil di sini setelah diterbitkan redaksi.</p>
                <a href="{{ route('home') }}#kanal-ortom" class="mt-5 inline-flex min-h-11 items-center rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 px-6 font-semibold text-white shadow hover:brightness-110">Lihat warta lainnya</a>
            </div>
        @endif
    </main>
    <x-public-footer />
    @include('components.page-loader')
</body>
</html>
