<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tulis Berita</title><script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script></head>
<body class="min-h-screen bg-slate-50 p-4 text-slate-900 sm:p-8"><main class="mx-auto max-w-3xl rounded-2xl border bg-white p-6 shadow-sm">
<header class="flex justify-between items-center mb-6"><h1 class="text-2xl font-bold">Tulis berita</h1><a class="underline text-emerald-800" href="{{ route('manage.posts.index') }}">Kembali</a></header>
@if ($errors->any())<p class="rounded-lg bg-red-50 p-3 text-red-800" role="alert">{{ $errors->first() }}</p>@endif
<form method="POST" action="{{ route('manage.posts.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 sm:grid-cols-2">
@csrf
<div><label class="mb-1 block font-medium" for="title">Judul</label><input id="title" name="title" required maxlength="255" class="w-full rounded-xl border px-3 py-2.5"></div>
<div><label class="mb-1 block font-medium" for="slug">Slug (opsional)</label><input id="slug" name="slug" class="w-full rounded-xl border px-3 py-2.5"></div>
<div><label class="mb-1 block font-medium" for="category_id">Kategori</label><select class="w-full rounded-xl border px-3 py-2.5" id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
<div><label class="mb-1 block font-medium" for="tag_ids">Tag (tahan Ctrl/Cmd untuk pilih banyak)</label><select class="w-full rounded-xl border px-3 py-2.5" id="tag_ids" name="tag_ids[]" multiple>@foreach ($tags as $tag)<option value="{{ $tag->id }}">{{ $tag->name }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="mb-1 block font-medium" for="excerpt">Ringkasan</label><textarea class="w-full rounded-xl border px-3 py-2.5" id="excerpt" name="excerpt" rows="2" maxlength="1000"></textarea></div>
<div class="sm:col-span-2"><label class="mb-1 block font-medium" for="content">Isi berita</label><textarea class="w-full rounded-xl border px-3 py-2.5" id="content" name="content" rows="10"></textarea></div>
<div><label class="mb-1 block font-medium" for="thumbnail">Thumbnail (JPG, PNG, WebP; maks 5 MB)</label><input class="w-full rounded-xl border px-3 py-2.5" id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp"></div>
<div><label class="mb-1 block font-medium" for="published_at">Jadwalkan publikasi (opsional)</label><input class="w-full rounded-xl border px-3 py-2.5" id="published_at" name="published_at" type="datetime-local"></div>
<div class="sm:col-span-2 flex flex-wrap gap-2"><button name="intent" value="draft" class="rounded-xl border px-4 py-2.5">Simpan Draft</button><button name="intent" value="submit" class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white">Ajukan ke Redaksi</button></div>
</form>
</main></body></html>
