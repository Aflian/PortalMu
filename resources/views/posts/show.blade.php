<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }} — {{ config('app.name') }}</title>
    <meta name="description" content="{{ $post->excerpt }}">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ $post->excerpt }}">
    @if ($post->thumbnail_path)<meta property="og:image" content="{{ Storage::url($post->thumbnail_path) }}">@endif
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto max-w-3xl px-4 py-10">
        <a href="{{ route('home') }}" class="text-sm text-emerald-800 underline">Kembali ke beranda</a>
        <article class="mt-6 rounded-2xl border bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm text-emerald-800">{{ $post->ortom->name }}</p>
            <h1 class="mt-2 text-3xl font-bold leading-tight">{{ $post->title }}</h1>
            <p class="mt-3 text-sm text-slate-600">{{ $post->author->name }} · {{ $post->published_at->translatedFormat('d F Y') }}</p>
            @if ($post->thumbnail_path)<img class="mt-6 w-full rounded-xl object-cover" src="{{ Storage::url($post->thumbnail_path) }}" alt="{{ $post->title }}">@endif
            @if ($post->excerpt)<p class="mt-6 text-lg text-slate-700">{{ $post->excerpt }}</p>@endif
            <div class="prose prose-slate mt-8 max-w-none">{!! \Illuminate\Support\Str::markdown(strip_tags($post->content ?? '')) !!}</div>
        </article>
    </main>
    <script>
        fetch('{{ route('posts.views', $post) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).catch(() => {});
    </script>
</body>
</html>
