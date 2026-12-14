<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $taxonomy->name }} | Arsip Berita</title>
    <meta name="description" content="Arsip berita {{ $taxonomy->name }} yang telah diterbitkan oleh redaksi Muhammadiyah Bangkinang Kota.">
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
            <a href="{{ route('home') }}#berita-terbaru" class="min-h-11 inline-flex items-center text-sm font-semibold text-[#3F4941] underline underline-offset-4 hover:text-[#006B3F]">Beranda</a>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="border-b border-[#BEC9BF] pb-5">
            <p class="text-xs font-bold uppercase tracking-wide text-[#006B3F]">{{ $type === 'category' ? 'Kategori berita' : 'Tag berita' }}</p>
            <h1 class="mt-2 font-display text-3xl font-bold">{{ $type === 'tag' ? '#' : '' }}{{ $taxonomy->name }}</h1>
            <p class="mt-2 text-sm text-[#3F4941]">Arsip berita yang telah diterbitkan redaksi.</p>
        </header>

        @if ($posts->count())
            <section class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-label="Berita dalam arsip">
                @foreach ($posts as $post)
                    <article class="overflow-hidden rounded border border-[#BEC9BF] bg-white">
                        @if ($post->thumbnail_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="" width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                        @endif
                        <div class="p-4">
                            @if ($post->ortom)<p class="text-xs font-semibold text-[#006B3F]">{{ $post->ortom->name }}</p>@endif
                            <h2 class="mt-2 text-lg font-bold leading-6"><a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#006B3F]">{{ $post->title }}</a></h2>
                            @if ($post->excerpt)<p class="mt-2 line-clamp-3 text-sm leading-5 text-[#3F4941]">{{ $post->excerpt }}</p>@endif
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-[#DAE5DA] pt-3 text-xs text-[#3F4941]">
                                <time datetime="{{ $post->published_at->toIso8601String() }}" class="font-mono">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                @if ($post->author)<span>{{ $post->author->name }}</span>@endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
            <nav class="mt-7" aria-label="Paginasi arsip">{{ $posts->links() }}</nav>
        @else
            <div class="mt-6 border border-[#BEC9BF] bg-white p-6" role="status">
                <h2 class="font-semibold">Belum ada berita dalam arsip ini</h2>
                <p class="mt-1 text-sm text-[#3F4941]">Berita akan tampil setelah diterbitkan dan menggunakan {{ $type === 'category' ? 'kategori' : 'tag' }} ini.</p>
                <a href="{{ route('home') }}#berita-terbaru" class="mt-4 inline-flex min-h-11 items-center font-semibold text-[#006B3F] underline underline-offset-4">Lihat warta lainnya</a>
            </div>
        @endif
    </main>
</body>
</html>
