<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redaksi Berita — {{ config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 p-4 text-slate-900 sm:p-8">
<main class="mx-auto max-w-6xl space-y-6">
    <header class="flex flex-wrap items-center justify-between gap-3">
        <div><h1 class="text-2xl font-bold">Redaksi berita</h1><p class="text-sm text-slate-600">Kelola naskah dan moderasi.</p></div>
        <a href="{{ route('manage.dashboard') }}" class="underline text-emerald-800">Dashboard</a>
    </header>
    @if (session('status'))<p role="status" class="rounded-xl bg-emerald-50 p-3 text-emerald-900">{{ session('status') }}</p>@endif
    @if ($errors->any())<p role="alert" class="rounded-xl bg-red-50 p-3 text-red-800">{{ $errors->first() }}</p>@endif

    @if ($user->hasPermission('berita.buat'))
    <details class="rounded-2xl border bg-white p-5 shadow-sm">
        <summary class="cursor-pointer text-lg font-semibold">Tulis berita</summary>
        <form method="POST" action="{{ route('manage.posts.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-4 sm:grid-cols-2">
            @csrf
            <div><label class="mb-1 block text-sm font-medium" for="title">Judul</label><input class="w-full rounded-xl border px-3 py-2.5" id="title" name="title" required maxlength="255"></div>
            <div><label class="mb-1 block text-sm font-medium" for="slug">Slug (opsional)</label><input class="w-full rounded-xl border px-3 py-2.5" id="slug" name="slug"></div>
            <div><label class="mb-1 block text-sm font-medium" for="category_id">Kategori</label><select class="w-full rounded-xl border px-3 py-2.5" id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium" for="tag_ids">Tag (Ctrl/Cmd untuk memilih banyak)</label><select class="w-full rounded-xl border px-3 py-2.5" id="tag_ids" name="tag_ids[]" multiple>@foreach ($tags as $tag)<option value="{{ $tag->id }}">{{ $tag->name }}</option>@endforeach</select></div>
            <div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium" for="excerpt">Ringkasan</label><textarea class="w-full rounded-xl border px-3 py-2.5" id="excerpt" name="excerpt" rows="2" maxlength="1000"></textarea></div>
            <div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium" for="content">Isi berita</label><textarea class="w-full rounded-xl border px-3 py-2.5" id="content" name="content" rows="8"></textarea><p class="mt-1 text-xs text-slate-500">Konten ditampilkan sebagai teks aman; HTML aktif tidak diizinkan.</p></div>
            <div><label class="mb-1 block text-sm font-medium" for="thumbnail">Thumbnail (JPG, PNG, WebP; maks 5 MB)</label><input class="w-full rounded-xl border px-3 py-2.5" id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp"></div>
            <div><label class="mb-1 block text-sm font-medium" for="published_at">Waktu publikasi (opsional)</label><input class="w-full rounded-xl border px-3 py-2.5" id="published_at" name="published_at" type="datetime-local"></div>
            <div class="flex flex-wrap gap-2 sm:col-span-2"><button name="intent" value="draft" class="rounded-xl border px-4 py-2.5">Simpan Draft</button><button name="intent" value="submit" class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white">Ajukan ke Redaksi</button></div>
        </form>
    </details>
    @endif

    @if ($user->hasPermission('berita.moderasi'))
    <section class="rounded-2xl border bg-white p-5 shadow-sm">
        <h2 class="text-lg font-semibold">Antrean redaksi</h2>
        @forelse ($reviewQueue as $post)
            <article class="flex flex-wrap items-start justify-between gap-4 border-b py-4 last:border-0">
                <div><h3 class="font-semibold">{{ $post->title }}</h3><p class="text-sm text-slate-600">{{ $post->author->name }} · {{ $post->ortom->name }}</p></div>
                <form method="POST" action="{{ route('manage.posts.review', $post->id) }}" class="flex flex-wrap gap-2">
                    @csrf @method('PUT')
                    <select name="decision" aria-label="Keputusan moderasi" class="rounded-lg border px-2 py-2"><option value="published">Terbitkan</option><option value="revision">Minta revisi</option><option value="rejected">Tolak</option></select>
                    <input name="note" aria-label="Catatan redaksi" placeholder="Catatan" class="rounded-lg border px-2 py-2">
                    <button class="rounded-lg bg-emerald-800 px-3 py-2 text-white">Simpan keputusan</button>
                </form>
            </article>
        @empty <p class="mt-3 text-sm text-slate-600">Tidak ada naskah menunggu moderasi.</p> @endforelse
        <div class="mt-3">{{ $reviewQueue->links() }}</div>
    </section>
    @endif

    @if ($user->hasPermission('berita.ubah_sendiri') || $user->hasPermission('berita.ubah_ortom'))
    <section class="rounded-2xl border bg-white p-5 shadow-sm">
        <h2 class="text-lg font-semibold">Draft dan revisi</h2>
        @forelse ($manageablePosts as $post)
            <article class="flex flex-wrap items-center justify-between gap-3 border-b py-3 last:border-0">
                <div><p class="font-medium">{{ $post->title }}</p><p class="text-xs text-slate-500">{{ $post->status }} · {{ $post->author->name }}</p></div>
                <div class="flex flex-wrap gap-2">
                    @if ($post->user_id === $user->id || $user->hasPermission('berita.ubah_ortom'))<a class="rounded-lg border px-3 py-2 text-sm" href="{{ route('manage.posts.edit', $post->id) }}">Edit</a>@endif
                    @if ($post->trashed())
                        @if ($user->hasPermission('berita.ubah_ortom'))<form method="POST" action="{{ route('manage.posts.restore', $post->id) }}">@csrf<button class="rounded-lg border px-3 py-2 text-sm">Pulihkan</button></form>@endif
                    @else
                        <form method="POST" action="{{ route('manage.posts.destroy', $post->id) }}">@csrf<button class="rounded-lg border border-red-300 px-3 py-2 text-sm text-red-800">Hapus</button></form>
                    @endif
                </div>
            </article>
        @empty <p class="mt-3 text-sm text-slate-600">Tidak ada draft atau revisi.</p> @endforelse
        <div class="mt-3">{{ $manageablePosts->links() }}</div>
    </section>
    @endif

    <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
        <h2 class="border-b p-5 text-lg font-semibold">Semua naskah yang dapat Anda lihat</h2>
        <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-slate-100"><tr><th class="p-3">Judul</th><th class="p-3">Kategori</th><th class="p-3">Ortom</th><th class="p-3">Penulis</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>@forelse ($posts as $post)
                <tr class="border-t"><td class="p-3"><span class="font-medium">{{ $post->title }}</span><div class="text-xs text-slate-500">{{ $post->slug }}</div></td><td class="p-3">{{ $post->category?->name }}</td><td class="p-3">{{ $post->ortom?->name }}</td><td class="p-3">{{ $post->author?->name }}</td><td class="p-3">{{ $post->status }}</td><td class="p-3">@if ($post->status === 'published')<a class="underline text-emerald-800" href="{{ route('posts.show', $post->slug) }}">Lihat</a>@endif</td></tr>
            @empty <tr><td colspan="6" class="p-5 text-slate-600">Belum ada berita.</td></tr> @endforelse</tbody>
        </table></div>
        <div class="p-4">{{ $posts->links() }}</div>
    </section>
</main>
</body>
</html>
