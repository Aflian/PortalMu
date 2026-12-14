<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }} | {{ config('app.name') }}</title>
    <meta name="description" content="{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content ?? ''), 155) }}">
    <link rel="canonical" href="{{ $shareUrl }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content ?? ''), 155) }}">
    <meta property="og:url" content="{{ $shareUrl }}">
    <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
    @if ($post->thumbnail_path)
        <meta property="og:image" content="{{ url(\Illuminate\Support\Facades\Storage::url($post->thumbnail_path)) }}">
        <meta property="og:image:alt" content="{{ $post->title }}">
    @endif
    <meta name="twitter:card" content="{{ $post->thumbnail_path ? 'summary_large_image' : 'summary' }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        .font-arab { font-family: "Amiri", serif; direction: rtl; line-height: 2.3; }
        a, button { cursor: pointer; }
        a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        .article-content { color: #181D19; font-size: 1rem; line-height: 1.8; }
        .article-content > * + * { margin-top: 1.25rem; }
        .article-content h2, .article-content h3 { font-family: "Playfair Display", serif; font-weight: 700; line-height: 1.3; }
        .article-content h2 { margin-top: 2rem; font-size: 1.5rem; }
        .article-content h3 { margin-top: 1.5rem; font-size: 1.25rem; }
        .article-content a { color: #006B3F; text-decoration: underline; text-underline-offset: 3px; }
        .article-content ul, .article-content ol { padding-left: 1.5rem; }
        .article-content ul { list-style: disc; }
        .article-content ol { list-style: decimal; }
        .article-content blockquote { border-left: 3px solid #006B3F; padding-left: 1rem; color: #3F4941; }
        .article-content img { height: auto; max-width: 100%; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; } }
    </style>
</head>
<body class="min-h-screen bg-[#F6FBF4] text-[#181D19]">
    <header class="border-b border-[#BEC9BF] bg-white">
        <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="font-semibold text-[#006B3F] underline-offset-4 hover:underline">Portal Muhammadiyah Bangkinang Kota</a>
            <a href="{{ route('home') }}#berita-terbaru" class="min-h-11 inline-flex items-center text-sm font-semibold text-[#3F4941] underline underline-offset-4 hover:text-[#006B3F]">Kembali ke warta</a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="text-sm text-[#3F4941]">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-[#006B3F]">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('home') }}#berita-terbaru" class="underline underline-offset-4 hover:text-[#006B3F]">Warta terbaru</a></li>
                @if ($post->category)
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('posts.category', $post->category->slug) }}" class="underline underline-offset-4 hover:text-[#006B3F]">{{ $post->category->name }}</a></li>
                @endif
            </ol>
        </nav>

        <article class="mx-auto mt-6 max-w-4xl">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                @if ($post->ortom)
                    <a href="{{ route('channels.show', $post->ortom->code) }}" class="rounded-full px-3 py-1 text-white underline-offset-2 hover:underline" style="background-color: {{ $post->ortom->badge_color ?: '#006B3F' }}">{{ $post->ortom->name }}</a>
                @endif
                @if ($post->category)
                    <a href="{{ route('posts.category', $post->category->slug) }}" class="text-[#3F4941] underline underline-offset-4 hover:text-[#006B3F]">{{ $post->category->name }}</a>
                @endif
            </div>

            <h1 class="mt-4 font-display text-3xl font-bold leading-tight text-[#181D19] sm:text-4xl lg:text-5xl">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="mt-4 max-w-3xl text-lg leading-7 text-[#3F4941]">{{ $post->excerpt }}</p>
            @endif

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-[#BEC9BF] py-4">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                    @if ($post->author)
                        <span class="font-semibold">{{ $post->author->name }}</span>
                        @if ($post->author->nbm)<span class="font-mono text-xs text-[#3F4941]">NBM {{ $post->author->nbm }}</span>@endif
                    @endif
                    <span class="text-[#BEC9BF]" aria-hidden="true">|</span>
                    <time datetime="{{ $post->published_at->toIso8601String() }}" class="font-mono text-xs text-[#3F4941]">{{ $post->published_at->translatedFormat('d F Y') }}</time>
                    <span data-view-count data-count="{{ $viewsCount }}" class="font-mono text-xs text-[#3F4941]">{{ number_format($viewsCount, 0, ',', '.') }} pembaca</span>
                </div>
                <a href="https://wa.me/?text={{ urlencode($shareText) }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center rounded-sm bg-[#128C7E] px-4 text-sm font-semibold text-white hover:bg-[#0D7167]">Bagikan di WhatsApp</a>
            </div>

            @if ($post->thumbnail_path)
                <figure class="mt-7 overflow-hidden rounded-md border border-[#BEC9BF] bg-white">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="{{ $post->title }}" width="1200" height="750" fetchpriority="high" class="aspect-[16/10] w-full object-cover">
                </figure>
            @endif

            <div class="article-content mt-8">
                {!! \Illuminate\Support\Str::markdown($post->content ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>

            @if ($post->gallery->isNotEmpty())
                <section class="mt-10" aria-labelledby="gallery-title">
                    <h2 id="gallery-title" class="font-display text-2xl font-bold">Galeri kegiatan</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($post->gallery as $media)
                            <figure class="overflow-hidden rounded-md border border-[#BEC9BF] bg-white">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($media->file_path) }}" alt="{{ $media->caption ?: $post->title }}" width="{{ $media->width ?: 800 }}" height="{{ $media->height ?: 600 }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                @if ($media->caption)<figcaption class="px-3 py-2 text-xs text-[#3F4941]">{{ $media->caption }}</figcaption>@endif
                            </figure>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($post->tags->isNotEmpty())
                <nav aria-label="Tag berita" class="mt-8 flex flex-wrap gap-2">
                    @foreach ($post->tags as $tag)
                        <a href="{{ route('posts.tag', $tag->slug) }}" class="min-h-10 inline-flex items-center rounded-full border border-[#BEC9BF] bg-white px-3 text-sm text-[#3F4941] hover:border-[#006B3F] hover:text-[#006B3F]">#{{ $tag->name }}</a>
                    @endforeach
                </nav>
            @endif
        </article>

        @if ($relatedPosts->isNotEmpty())
            <section class="mx-auto mt-12 max-w-6xl border-t border-[#BEC9BF] pt-7" aria-labelledby="related-title">
                <div class="flex items-end justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-wide text-[#006B3F]">Lanjutan warta</p><h2 id="related-title" class="mt-1 font-display text-2xl font-bold">Berita terkait</h2></div></div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <article class="overflow-hidden rounded border border-[#BEC9BF] bg-white">
                            @if ($related->thumbnail_path)<img src="{{ \Illuminate\Support\Facades\Storage::url($related->thumbnail_path) }}" alt="" width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">@endif
                            <div class="p-4">
                                @if ($related->ortom)<p class="text-xs font-semibold text-[#006B3F]">{{ $related->ortom->name }}</p>@endif
                                <h3 class="mt-2 font-semibold leading-6"><a href="{{ route('posts.show', $related->slug) }}" class="hover:text-[#006B3F]">{{ $related->title }}</a></h3>
                                <time datetime="{{ $related->published_at->toIso8601String() }}" class="mt-3 block font-mono text-xs text-[#3F4941]">{{ $related->published_at->translatedFormat('d M Y') }}</time>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script>
        fetch('{{ route('posts.views', $post->id) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(async (response) => {
            if (!response.ok) return;
            const result = await response.json();
            const counter = document.querySelector('[data-view-count]');
            if (result.counted && counter) {
                const count = Number(counter.dataset.count || 0) + 1;
                counter.dataset.count = String(count);
                counter.textContent = `${new Intl.NumberFormat('id-ID').format(count)} pembaca`;
            }
        }).catch(() => {});
    </script>
</body>
</html>
