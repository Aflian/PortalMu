<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kategori & Tag</title><link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin><script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>@include('components.gtm-head')@include('components.adsense-head')</head>
<body class="min-h-screen bg-slate-50 p-4 text-slate-900 sm:p-8">@include('components.gtm-body')<main class="mx-auto max-w-5xl space-y-6">
<header><h1 class="text-2xl font-bold">Kategori & Tag</h1><p class="mt-1 text-sm text-slate-600">Kelola taksonomi berita. Slug dibuat otomatis jika tidak diisi.</p><a class="mt-2 inline-block text-sm text-emerald-800 underline" href="{{ route('manage.posts.index') }}">Kembali ke redaksi</a></header>
@if (session('status'))<p role="status" class="rounded-lg bg-emerald-50 p-3 text-emerald-900">{{ session('status') }}</p>@endif
@if ($errors->any())<x-notification>{{ $errors->first() }}</x-notification>@endif
<div class="grid gap-6 lg:grid-cols-2">
<section class="rounded-2xl border bg-white p-5 shadow-sm"><h2 class="text-lg font-semibold">Tambah kategori</h2><form method="POST" action="{{ route('manage.taxonomies.categories.store') }}" class="mt-4 space-y-3">@csrf
<label class="block text-sm font-medium" for="category-name">Nama</label><input id="category-name" name="name" required maxlength="100" class="w-full rounded-xl border px-3 py-2.5">
<label class="block text-sm font-medium" for="category-slug">Slug (opsional)</label><input id="category-slug" name="slug" class="w-full rounded-xl border px-3 py-2.5">
<label class="block text-sm font-medium" for="category-description">Deskripsi (opsional)</label><textarea id="category-description" name="description" rows="2" class="w-full rounded-xl border px-3 py-2.5"></textarea>
<label class="block text-sm font-medium" for="category-sort">Urutan</label><input id="category-sort" type="number" min="0" name="sort_order" value="0" class="w-full rounded-xl border px-3 py-2.5">
<button class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white">Tambah kategori</button></form>
<h3 class="mt-6 font-semibold">Kategori aktif</h3><ul class="mt-2 divide-y">@forelse ($categories as $category)<li class="flex justify-between py-2"><a class="underline" href="{{ route('posts.category', $category->slug) }}">{{ $category->name }}</a><span class="text-sm text-slate-500">{{ $category->slug }}</span></li>@empty<li class="py-2 text-sm text-slate-500">Belum ada kategori.</li>@endforelse</ul></section>
<section class="rounded-2xl border bg-white p-5 shadow-sm"><h2 class="text-lg font-semibold">Tambah tag</h2><form method="POST" action="{{ route('manage.taxonomies.tags.store') }}" class="mt-4 space-y-3">@csrf
<label class="block text-sm font-medium" for="tag-name">Nama tag</label><input id="tag-name" name="name" required maxlength="80" class="w-full rounded-xl border px-3 py-2.5">
<label class="block text-sm font-medium" for="tag-slug">Slug (opsional)</label><input id="tag-slug" name="slug" class="w-full rounded-xl border px-3 py-2.5">
<button class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white">Tambah tag</button></form>
<h3 class="mt-6 font-semibold">Tag aktif</h3><ul class="mt-2 divide-y">@forelse ($tags as $tag)<li class="py-2"><a class="underline" href="{{ route('posts.tag', $tag->slug) }}">#{{ $tag->name }}</a></li>@empty<li class="py-2 text-sm text-slate-500">Belum ada tag.</li>@endforelse</ul></section>
</div></main>@include('components.page-loader')</body></html>
