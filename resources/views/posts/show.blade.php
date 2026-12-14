<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $post->title }} | {{ config('app.name') }}</title>
  @php
    $description = $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content ?? ''), 155);
  @endphp
  <meta name="description" content="{{ $description }}">
  <link rel="canonical" href="{{ $shareUrl }}">
  <meta property="og:type" content="article">
  <meta property="og:title" content="{{ $post->title }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:url" content="{{ $shareUrl }}">
  @if ($post->published_at)
    <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
  @endif
  @if ($post->thumbnail_path)
    <meta property="og:image" content="{{ url(\Illuminate\Support\Facades\Storage::url($post->thumbnail_path)) }}">
    <meta property="og:image:alt" content="{{ $post->title }}">
    <meta name="twitter:card" content="summary_large_image">
  @else
    <meta name="twitter:card" content="summary">
  @endif

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @theme {
      --color-muhammadiyah-green: #006B3F;
      --color-on-muhammadiyah-green: #FFFFFF;
      --color-pemuda-blue: #0B5FA5;
      --color-on-pemuda-blue: #FFFFFF;
      --color-aisyiyah-emerald: #047857;
      --color-on-aisyiyah-emerald: #FFFFFF;
      --color-ipm-amber: #D97706;
      --color-on-ipm-amber: #181D19;
      --color-sorotan-gold: #F59E0B;
      --color-on-sorotan-gold: #181D19;
      --color-light-primary: #006B3F;
      --color-light-on-primary: #FFFFFF;
      --color-light-primary-container: #D5FADE;
      --color-light-on-primary-container: #002110;
      --color-light-on-surface: #181D19;
      --color-light-surface: #F6FBF4;
      --color-light-surface-container-lowest: #FFFFFF;
      --color-light-surface-container-low: #F1F5EE;
      --color-light-surface-container: #EBEFE9;
      --color-light-on-surface-variant: #3F4941;
      --color-light-outline-variant: #BEC9BF;

      --font-display: "Playfair Display", serif;
      --font-title: "Instrument Sans", sans-serif;
      --font-body: "Instrument Sans", sans-serif;
      --font-label: "Instrument Sans", sans-serif;
      --font-mono: "Source Code Pro", monospace;
      --font-arabic: "Amiri", serif;

      --text-headline-sm: 18px;
      --text-headline-sm--line-height: 24px;
      --text-headline-sm--font-weight: 700;
      --text-headline-md: 24px;
      --text-headline-md--line-height: 30px;
      --text-headline-md--font-weight: 700;
      --text-title-md: 16px;
      --text-title-md--line-height: 22px;
      --text-title-md--font-weight: 600;
      --text-title-sm: 14px;
      --text-title-sm--line-height: 20px;
      --text-title-sm--font-weight: 600;
      --text-body-lg: 16px;
      --text-body-lg--line-height: 24px;
      --text-body-md: 14px;
      --text-body-md--line-height: 21px;
      --text-body-sm: 12px;
      --text-body-sm--line-height: 18px;
      --text-label-lg: 14px;
      --text-label-lg--line-height: 18px;
      --text-label-lg--font-weight: 600;
      --text-label-md: 12px;
      --text-label-md--line-height: 16px;
      --text-label-md--font-weight: 600;
      --text-label-sm: 11px;
      --text-label-sm--line-height: 14px;
      --text-label-sm--font-weight: 700;
      --text-mono-sm: 12px;
      --text-mono-sm--line-height: 16px;
      --text-mono-sm--font-weight: 500;

      --spacing-gutter-sm: 8px;
      --spacing-gutter-md: 16px;
      --spacing-gutter-lg: 24px;
      --spacing-gutter-xl: 32px;
      --spacing-section: 40px;
      --spacing-page-margin: 24px;

      --radius-sm: 6px;
      --radius-md: 12px;
    }
  </style>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Playfair+Display:wght@600;700&amp;family=Source+Code+Pro:wght@500;600;700&amp;family=Amiri:wght@400;700&amp;display=swap" rel="stylesheet">
  <style>
    a, button { cursor: pointer; }
    a:active, button:active { opacity: 0.72; }
    a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
    .article-content { color: #181D19; font-size: 1rem; line-height: 1.8; }
    .article-content > * + * { margin-top: 1.25rem; }
    .article-content h2, .article-content h3 { font-family: "Playfair Display", serif; font-weight: 700; line-height: 1.3; }
    .article-content h2 { font-size: 1.5rem; }
    .article-content h3 { font-size: 1.25rem; }
    .article-content a { color: #006B3F; text-decoration: underline; text-underline-offset: 3px; }
    .article-content ul, .article-content ol { padding-left: 1.5rem; }
    .article-content ul { list-style: disc; }
    .article-content ol { list-style: decimal; }
    .article-content blockquote { border-left: 3px solid #006B3F; padding-left: 1rem; color: #3F4941; }
    .article-content img { height: auto; max-width: 100%; }
    .article-content [lang="ar"] { font-family: "Amiri", serif; direction: rtl; line-height: 2.3; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; }
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <a href="#isi-artikel" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-sm focus:bg-muhammadiyah-green focus:px-4 focus:py-2 focus:font-label focus:text-label-md focus:text-on-muhammadiyah-green">Lewati ke isi artikel</a>

  @php
    $nav = [
      ['label' => 'Beranda', 'url' => route('home')],
      ['label' => 'Peta AUM', 'url' => route('public.map')],
      ['label' => 'Data Kampar', 'url' => route('public.statistics')],
      ['label' => 'Aset & Wakaf', 'url' => route('public.assets')],
      ['label' => 'Agenda', 'url' => route('public.agenda')],
      ['label' => 'Pustaka', 'url' => route('public.documents')],
    ];
  @endphp

  <div class="flex min-h-screen flex-col">
    <header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface-container-lowest">
      <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-gutter-md px-page-margin">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-3 rounded-sm focus-visible:outline-solid focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green">
          <svg class="h-9 w-9 shrink-0 text-muhammadiyah-green" viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
            <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
              <line x1="24" y1="3" x2="24" y2="11"></line>
              <line x1="24" y1="37" x2="24" y2="43"></line>
              <line x1="3" y1="24" x2="11" y2="24"></line>
              <line x1="37" y1="24" x2="45" y2="24"></line>
              <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line>
              <line x1="33.2" y1="9.15" x2="38.85" y2="3.5"></line>
              <line x1="38.85" y1="9.15" x2="33.2" y2="3.5"></line>
              <line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
            </g>
            <circle cx="24" cy="24" r="5" fill="#FFFFFF"></circle>
          </svg>
          <span class="flex flex-col leading-tight">
            <span class="font-title text-title-sm text-muhammadiyah-green">Muhammadiyah</span>
            <span class="font-label text-label-sm text-light-on-surface-variant">Bangkinang Kota</span>
          </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden items-center gap-gutter-lg lg:flex">
          @foreach ($nav as $item)
            <a href="{{ $item['url'] }}" class="inline-flex min-h-11 items-center font-label text-label-lg text-light-on-surface-variant hover:text-muhammadiyah-green">{{ $item['label'] }}</a>
          @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-gutter-sm">
          <a href="{{ route('home') }}#berita-terbaru" class="inline-flex min-h-11 items-center rounded-sm px-3 font-label text-label-md text-light-on-surface-variant hover:text-muhammadiyah-green">Warta terbaru</a>
          @auth
            <a href="{{ route('manage.dashboard') }}" class="inline-flex min-h-11 items-center rounded-sm bg-muhammadiyah-green px-4 font-label text-label-md text-on-muhammadiyah-green hover:bg-light-on-primary-container">Dasbor</a>
          @else
            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-sm bg-muhammadiyah-green px-4 font-label text-label-md text-on-muhammadiyah-green hover:bg-light-on-primary-container">Masuk Kader</a>
          @endauth
        </div>
      </div>

      <nav aria-label="Navigasi Ringkas" class="border-t border-light-outline-variant lg:hidden">
        <div class="mx-auto flex max-w-7xl gap-gutter-lg overflow-x-auto px-page-margin py-1">
          @foreach ($nav as $item)
            <a href="{{ $item['url'] }}" class="inline-flex min-h-11 shrink-0 items-center font-label text-label-md text-light-on-surface-variant hover:text-muhammadiyah-green">{{ $item['label'] }}</a>
          @endforeach
        </div>
      </nav>
    </header>

    <main id="isi-artikel" class="flex-1">
      <div class="mx-auto max-w-7xl px-page-margin py-gutter-lg">
        <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-surface-variant">
          <ol class="flex flex-wrap items-center gap-2">
            <li><a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-muhammadiyah-green">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('home') }}#berita-terbaru" class="underline underline-offset-4 hover:text-muhammadiyah-green">Warta terbaru</a></li>
            @if ($post->ortom)
              <li aria-hidden="true">/</li>
              <li><a href="{{ route('channels.show', $post->ortom->code) }}" class="underline underline-offset-4 hover:text-muhammadiyah-green">{{ $post->ortom->name }}</a></li>
            @endif
            @if ($post->category)
              <li aria-hidden="true">/</li>
              <li><a href="{{ route('posts.category', $post->category->slug) }}" class="underline underline-offset-4 hover:text-muhammadiyah-green">{{ $post->category->name }}</a></li>
            @endif
          </ol>
        </nav>

        <article class="mx-auto mt-gutter-lg max-w-4xl">
          @php
            $badgeColor = $post->ortom?->badge_color ?: '#006B3F';
            if (! preg_match('/^#?[0-9a-f]{6}$/i', $badgeColor)) {
                $badgeColor = '#006B3F';
            }
            $badgeColor = '#'.ltrim($badgeColor, '#');
            $luminance = function (string $color): float {
                $channels = [
                    hexdec(substr($color, 1, 2)) / 255,
                    hexdec(substr($color, 3, 2)) / 255,
                    hexdec(substr($color, 5, 2)) / 255,
                ];
                $linear = array_map(fn (float $channel): float => $channel <= 0.03928
                    ? $channel / 12.92
                    : (($channel + 0.055) / 1.055) ** 2.4, $channels);

                return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
            };
            $badgeLuminance = $luminance($badgeColor);
            $darkContrast = ($badgeLuminance + 0.05) / ($luminance('#181D19') + 0.05);
            $lightContrast = 1.05 / ($badgeLuminance + 0.05);
            $badgeText = $darkContrast >= $lightContrast ? '#181D19' : '#FFFFFF';
          @endphp

          <div class="flex flex-wrap items-center gap-2">
            @if ($post->ortom)
              <a href="{{ route('channels.show', $post->ortom->code) }}" class="inline-flex min-h-11 items-center rounded-full px-3 font-label text-label-sm" style="background-color: {{ $badgeColor }}; color: {{ $badgeText }}">{{ $post->ortom->name }}</a>
            @endif
            @if ($post->category)
              <a href="{{ route('posts.category', $post->category->slug) }}" class="inline-flex min-h-11 items-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3 font-label text-label-sm text-light-on-surface-variant hover:border-muhammadiyah-green hover:text-muhammadiyah-green">{{ $post->category->name }}</a>
            @endif
          </div>

          <h1 class="mt-gutter-md font-display text-3xl font-bold leading-tight text-balance sm:text-4xl lg:text-5xl">{{ $post->title }}</h1>

          @if ($post->excerpt)
            <p class="mt-gutter-md max-w-3xl text-body-lg text-light-on-surface-variant">{{ $post->excerpt }}</p>
          @endif

          <div class="mt-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md border-y border-light-outline-variant py-4">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-body text-body-sm text-light-on-surface-variant">
              @if ($post->author)
                <span class="font-label text-label-md text-light-on-surface">{{ $post->author->name }}</span>
              @endif
              @if ($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}" class="font-mono text-mono-sm">{{ $post->published_at->translatedFormat('d F Y · H:i') }} WIB</time>
              @endif
              <span data-view-count data-count="{{ $viewsCount }}" class="font-mono text-mono-sm tabular-nums">{{ number_format($viewsCount, 0, ',', '.') }} pembaca</span>
            </div>
            <a href="https://wa.me/?text={{ urlencode($shareText) }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center rounded-sm bg-[#0D7167] px-4 font-label text-label-lg text-white hover:bg-[#07564C] active:bg-[#064E3B]">Bagikan di WhatsApp</a>
          </div>

          @if ($post->thumbnail_path)
            <figure class="mt-gutter-lg overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
              <img src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}" alt="{{ $post->title }}" width="1200" height="750" fetchpriority="high" class="aspect-[16/10] w-full object-cover">
            </figure>
          @endif

          @if (trim(strip_tags($post->content ?? '')) !== '')
            <div class="article-content mt-gutter-lg">
              {!! \Illuminate\Support\Str::markdown($post->content ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
          @else
            <p class="mt-gutter-lg rounded-sm border border-light-outline-variant bg-light-surface-container-low p-4 font-body text-body-md text-light-on-surface-variant">Isi artikel belum tersedia.</p>
          @endif

          @if ($post->gallery->isNotEmpty())
            <section class="mt-section" aria-labelledby="gallery-title">
              <h2 id="gallery-title" class="font-display text-headline-sm">Galeri kegiatan</h2>
              <div class="mt-gutter-md grid gap-gutter-md sm:grid-cols-2">
                @foreach ($post->gallery as $media)
                  <figure class="overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($media->file_path) }}" alt="{{ $media->caption ?: $post->title }}" width="800" height="600" loading="lazy" class="aspect-[4/3] w-full object-cover">
                    @if ($media->caption)
                      <figcaption class="px-3 py-2 font-body text-body-sm text-light-on-surface-variant">{{ $media->caption }}</figcaption>
                    @endif
                  </figure>
                @endforeach
              </div>
            </section>
          @endif

          @if ($post->tags->isNotEmpty())
            <nav aria-label="Tag berita" class="mt-gutter-xl flex flex-wrap gap-2">
              @foreach ($post->tags as $tag)
                <a href="{{ route('posts.tag', $tag->slug) }}" class="inline-flex min-h-11 items-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3 font-label text-label-md text-light-on-surface-variant hover:border-muhammadiyah-green hover:text-muhammadiyah-green">#{{ $tag->name }}</a>
              @endforeach
            </nav>
          @endif
        </article>

        @if ($relatedPosts->isNotEmpty())
          <section class="mx-auto mt-section max-w-6xl border-t border-light-outline-variant pt-gutter-lg" aria-labelledby="related-title">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
              <div>
                <p class="font-label text-label-sm text-muhammadiyah-green">Lanjutan warta</p>
                <h2 id="related-title" class="mt-1 font-display text-headline-md">Berita terkait untuk artikel</h2>
              </div>
              <a href="{{ route('home') }}#berita-terbaru" class="inline-flex min-h-11 items-center font-label text-label-md text-muhammadiyah-green hover:underline">Lihat warta lain</a>
            </div>

            <div class="mt-gutter-lg grid gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
              @foreach ($relatedPosts as $related)
                <article class="overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface-container-lowest">
                  @if ($related->thumbnail_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($related->thumbnail_path) }}" alt="" width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                  @else
                    <div class="aspect-[16/10] w-full bg-light-surface-container"></div>
                  @endif
                  <div class="p-4">
                    @if ($related->ortom)
                      <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-on-surface">
                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $related->ortom->badge_color ?: '#006B3F' }}" aria-hidden="true"></span>
                        {{ $related->ortom->name }}
                      </span>
                    @endif
                    <h3 class="mt-2 font-title text-title-md leading-6 text-balance">
                      <a href="{{ route('posts.show', $related->slug) }}" class="hover:text-muhammadiyah-green">{{ $related->title }}</a>
                    </h3>
                    @if ($related->published_at)
                      <time datetime="{{ $related->published_at->toIso8601String() }}" class="mt-3 block font-mono text-mono-sm text-light-on-surface-variant">{{ $related->published_at->translatedFormat('d M Y') }}</time>
                    @endif
                  </div>
                </article>
              @endforeach
            </div>
          </section>
        @else
          <section class="mx-auto mt-section max-w-6xl border-t border-light-outline-variant pt-gutter-lg">
            <h2 class="font-display text-headline-sm">Berita terkait untuk artikel</h2>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Belum ada berita lain dari kategori atau unit ini.</p>
          </section>
        @endif
      </div>
    </main>

    <footer class="mt-auto bg-muhammadiyah-green text-on-muhammadiyah-green">
      <div class="mx-auto max-w-7xl px-page-margin py-gutter-xl">
        <div class="grid gap-gutter-lg md:grid-cols-12">
          <div class="md:col-span-6">
            <p class="font-title text-title-md">Portal Berita Muhammadiyah Bangkinang Kota</p>
            <p class="mt-1 font-body text-body-sm text-on-muhammadiyah-green/85">Pimpinan Cabang Muhammadiyah Bangkinang Kota, Kabupaten Kampar.</p>
          </div>
          <nav aria-label="Navigasi Footer" class="md:col-span-6">
            <h2 class="font-label text-label-lg">Navigasi Portal</h2>
            <ul class="mt-2 grid grid-cols-2 gap-2 font-body text-body-sm text-on-muhammadiyah-green/85">
              @foreach ($nav as $item)
                <li><a href="{{ $item['url'] }}" class="inline-flex min-h-11 items-center hover:underline">{{ $item['label'] }}</a></li>
              @endforeach
              <li><a href="{{ route('home') }}#kanal-ortom" class="inline-flex min-h-11 items-center hover:underline">Kanal Ortom</a></li>
            </ul>
          </nav>
        </div>
        <div class="mt-gutter-lg border-t border-on-muhammadiyah-green/20 pt-4">
          <p class="font-body text-body-sm text-on-muhammadiyah-green/80">© {{ date('Y') }} PCM Bangkinang Kota, Kabupaten Kampar, Riau.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const counter = document.querySelector('[data-view-count]');
      if (!counter) return;

      fetch('{{ route('posts.views', $post->id) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
      }).then(function (response) {
        if (!response.ok) throw new Error('Gagal mencatat pembaca');
        return response.json();
      }).then(function (result) {
        if (!result.counted) return;
        const count = Number(counter.dataset.count || 0) + 1;
        counter.dataset.count = String(count);
        counter.textContent = new Intl.NumberFormat('id-ID').format(count) + ' pembaca';
      }).catch(function () {});
    })();
  </script>
</body>
</html>
