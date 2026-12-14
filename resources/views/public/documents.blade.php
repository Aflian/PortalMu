<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pustaka Dokumen | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Unduh surat edaran, panduan, dan materi dakwah resmi Muhammadiyah Bangkinang Kota.">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        a:focus-visible, select:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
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
                <a href="{{ route('public.agenda') }}" class="hover:text-[#006837]">Agenda</a>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#006837]">Pustaka Digital</p>
        <h1 class="font-display mt-2 text-3xl font-bold sm:text-4xl">Dokumen dan materi dakwah</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Unduh surat edaran, panduan ibadah, dan materi resmi yang diterbitkan persyarikatan.</p>

        <form method="GET" class="mt-6 flex max-w-sm items-end gap-3">
            <div class="flex-1">
                <label for="category" class="block text-sm font-semibold text-slate-800">Kategori</label>
                <select id="category" name="category" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="mt-8 grid gap-4">
            @forelse ($documents as $document)
                <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#006837]">{{ $document->category }}</p>
                        <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $document->title }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ $document->description ?: 'Dokumen resmi untuk jamaah dan pengurus.' }}</p>
                        <p class="mt-3 text-xs text-slate-500">
                            {{ $document->published_at?->translatedFormat('d M Y') ?? $document->created_at?->translatedFormat('d M Y') }}
                            @if ($document->file_size) • {{ number_format($document->file_size / 1024, 0) }} KB @endif
                            • {{ number_format($document->download_count) }} unduhan
                        </p>
                    </div>
                    <a href="{{ route('public.documents.download', $document) }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Unduh PDF</a>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h2 class="text-lg font-bold text-slate-900">Belum ada dokumen</h2>
                    <p class="mt-2 text-sm text-slate-600">Dokumen yang dipublikasikan akan tampil di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $documents->links() }}</div>
    </main>
</body>
</html>
