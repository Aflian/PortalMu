<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $channel->name }} | Kanal Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Warta terbit dari {{ $channel->name }}.">
    <link rel="canonical" href="{{ route('channels.show', $channel->code) }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        a, button { cursor: pointer; }
        a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; } }
    </style>
</head>
<body class="min-h-screen bg-[#F6FBF4] text-[#181D19]">
    <header class="border-b border-[#BEC9BF] bg-white">
        <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="font-semibold text-[#006B3F] underline-offset-4 hover:underline">Portal Muhammadiyah Bangkinang Kota</a>
            <a href="{{ route('home') }}#kanal-ortom" class="min-h-11 inline-flex items-center text-sm font-semibold text-[#3F4941] underline underline-offset-4 hover:text-[#006B3F]">Semua kanal</a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="border-b border-[#BEC9BF] pb-6">
            <p class="text-xs font-bold uppercase tracking-wide text-[#006B3F]">Kanal {{ $channel->type }}</p>
            <h1 class="mt-2 font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $channel->name }}</h1>
            @if ($channel->description)<p class="mt-3 max-w-3xl text-sm leading-6 text-[#3F4941]">{{ $channel->description }}</p>@endif
            @if ($channel->kecamatan || $channel->kelurahan)
                <p class="mt-2 text-sm text-[#3F4941]">{{ collect([$channel->kelurahan, $channel->kecamatan])->filter()->implode(', ') }}</p>
            @endif
        </header>

        @if ($posts->count())
            <section class="mt-7" aria-label="Berita dari {{ $channel->name }}">
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="overflow-hidden rounded border border-[#BEC9BF] bg-white">
                            @if ($post->thumbnail_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="" width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                            @endif
                            <div class="flex min-h-[180px] flex-col p-4">
                                <div class="flex items-center justify-between gap-3 text-xs">
                                    @if ($post->category)<span class="font-semibold text-[#006B3F]">{{ $post->category->name }}</span>@endif
                                    <time datetime="{{ $post->published_at->toIso8601String() }}" class="ml-auto font-mono text-[#3F4941]">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                </div>
                                <h2 class="mt-3 text-lg font-bold leading-6"><a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#006B3F]">{{ $post->title }}</a></h2>
                                @if ($post->excerpt)<p class="mt-2 line-clamp-3 text-sm leading-5 text-[#3F4941]">{{ $post->excerpt }}</p>@endif
                                @if ($post->author)<p class="mt-auto pt-4 text-xs text-[#3F4941]">Oleh {{ $post->author->name }}</p>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
                <nav class="mt-7" aria-label="Paginasi berita kanal">{{ $posts->links() }}</nav>
            </section>
        @else
            <div class="mt-7 border border-[#BEC9BF] bg-white p-6" role="status">
                <h2 class="font-semibold">Belum ada berita terbit dari kanal ini</h2>
                <p class="mt-1 text-sm text-[#3F4941]">Berita akan tampil di sini setelah diterbitkan redaksi.</p>
                <a href="{{ route('home') }}#berita-terbaru" class="mt-4 inline-flex min-h-11 items-center font-semibold text-[#006B3F] underline underline-offset-4">Lihat warta lainnya</a>
            </div>
        @endif
    </main>
</body>
</html>
