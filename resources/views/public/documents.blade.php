<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pustaka Dokumen | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Unduh surat edaran, panduan, dan materi dakwah resmi Muhammadiyah Bangkinang Kota.">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        .font-mono { font-family: "Source Code Pro", monospace; }
        a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        @media (prefers-reduced-motion: no-preference) {
            .reveal { opacity: 0; transform: translateY(14px); animation: reveal .5s cubic-bezier(.22,.61,.36,1) forwards; }
            .reveal-1 { animation-delay: .05s; } .reveal-2 { animation-delay: .12s; } .reveal-3 { animation-delay: .19s; }
            .doc-card:hover .doc-icon { transform: translateY(-2px) scale(1.04); }
        }
        @keyframes reveal { to { opacity: 1; transform: none; } }
    </style>
    @include('components.gtm-head')
    @include('components.adsense-head')
</head>
<body class="min-h-screen">
    @include('components.gtm-body')
    <x-public-header active="documents" />

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <section class="reveal reveal-1 relative overflow-hidden rounded-3xl bg-[#064E3B] px-6 py-10 text-white sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#006837] opacity-50 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-[#D4AF37] opacity-15 blur-3xl" aria-hidden="true"></div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#9FE3BC]">Pustaka Digital</p>
            <h1 class="font-display mt-3 max-w-2xl text-3xl font-bold leading-tight sm:text-5xl">Dokumen &amp; materi dakwah</h1>
            <p class="mt-4 max-w-xl text-sm text-emerald-50/85 sm:text-base">Unduh surat edaran, panduan ibadah, dan materi resmi yang diterbitkan persyarikatan — bebas diakses jamaah dan pengurus.</p>
            <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-4">
                <div>
                    <dd class="font-mono text-2xl font-semibold text-[#F3D57A] sm:text-3xl">{{ number_format($documents->total()) }}</dd>
                    <dt class="mt-1 text-xs uppercase tracking-wide text-emerald-100/80">Dokumen terbit</dt>
                </div>
                <div>
                    <dd class="font-mono text-2xl font-semibold text-[#F3D57A] sm:text-3xl">{{ $categories->count() }}</dd>
                    <dt class="mt-1 text-xs uppercase tracking-wide text-emerald-100/80">Kategori</dt>
                </div>
                <div>
                    <dd class="font-mono text-2xl font-semibold text-[#F3D57A] sm:text-3xl">{{ number_format($totalDownloads) }}</dd>
                    <dt class="mt-1 text-xs uppercase tracking-wide text-emerald-100/80">Total unduhan</dt>
                </div>
            </dl>
        </section>

        <nav class="reveal reveal-2 mt-8 flex flex-wrap items-center gap-2" aria-label="Filter kategori dokumen">
            <a href="{{ route('public.documents') }}"
               class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $activeCategory === '' ? 'border-[#006837] bg-[#006837] text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-[#006837] hover:text-[#006837]' }}"
               @if ($activeCategory === '') aria-current="page" @endif>Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('public.documents', ['category' => $category]) }}"
                   class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $activeCategory === $category ? 'border-[#006837] bg-[#006837] text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-[#006837] hover:text-[#006837]' }}"
                   @if ($activeCategory === $category) aria-current="page" @endif>{{ $category }}</a>
            @endforeach
        </nav>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($documents as $document)
                <article class="doc-card reveal reveal-3 group flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-[#006837]/40 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="doc-icon inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF4EC] text-[#006837] transition duration-200" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 12h4.5m-9 3.75h9a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.454-2.224-1.26-3.027A4.25 4.25 0 0 0 15.393 2.25H8.25a2.25 2.25 0 0 0-2.25 2.25v13.5a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-slate-600">{{ $document->category }}</span>
                    </div>
                    <h2 class="mt-4 text-base font-bold leading-snug text-slate-900 sm:text-lg">{{ $document->title }}</h2>
                    <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600">{{ $document->description ?: 'Dokumen resmi untuk jamaah dan pengurus.' }}</p>
                    <p class="mt-4 flex flex-wrap gap-x-2 gap-y-1 font-mono text-[11px] text-slate-500">
                        <span>{{ $document->published_at?->translatedFormat('d M Y') ?? $document->created_at?->translatedFormat('d M Y') }}</span>
                        @if ($document->file_size)<span aria-hidden="true">•</span><span>{{ number_format($document->file_size / 1024, 0) }} KB</span>@endif
                        <span aria-hidden="true">•</span><span>{{ number_format($document->download_count) }} unduhan</span>
                    </p>
                    <a href="{{ route('public.documents.download', $document) }}" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white transition group-hover:bg-[#064E3B]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        Unduh PDF
                    </a>
                </article>
            @empty
                <div class="reveal reveal-3 col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#EAF4EC] text-[#006837]" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 12h4.5m-9 3.75h9a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.454-2.224-1.26-3.027A4.25 4.25 0 0 0 15.393 2.25H8.25a2.25 2.25 0 0 0-2.25 2.25v13.5a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                    </span>
                    <h2 class="mt-4 text-lg font-bold text-slate-900">Belum ada dokumen{{ $activeCategory ? ' pada kategori ini' : '' }}</h2>
                    <p class="mt-2 text-sm text-slate-600">Dokumen yang dipublikasikan akan tampil di sini.</p>
                    @if ($activeCategory)
                        <a href="{{ route('public.documents') }}" class="mt-4 inline-block rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-[#006837] hover:text-[#006837]">Lihat semua dokumen</a>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $documents->links() }}</div>
    </main>
    <x-public-footer />
    @include('components.page-loader')
</body>
</html>
