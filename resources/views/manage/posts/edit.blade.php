<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit berita</title><script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script></head>
<body class="min-h-screen bg-slate-50 p-4 text-slate-900 sm:p-8">
<main class="mx-auto max-w-3xl rounded-2xl border bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold">Edit berita</h1>
    @if ($errors->any()) <p role="alert" class="mt-3 rounded bg-red-50 p-3 text-red-800">{{ $errors->first() }}</p> @endif
    <form method="POST" enctype="multipart/form-data" action="{{ route('manage.posts.update', $post->id) }}" class="mt-6 space-y-4">
        @csrf @method('PUT')
        <div><label for="title" class="mb-1 block font-medium">Judul</label><input id="title" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-xl border px-3 py-2.5"></div>
        <div><label for="slug" class="mb-1 block font-medium">Slug</label><input id="slug" name="slug" value="{{ old('slug', $post->slug) }}" required class="w-full rounded-xl border px-3 py-2.5"></div>
        <div><label for="category_id" class="mb-1 block font-medium">Kategori</label><select id="category_id" name="category_id" required class="w-full rounded-xl border px-3 py-2.5">@foreach ($categories as $category)<option value="{{ $category->id }}" @selected($post->category_id === $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div><label for="excerpt" class="mb-1 block font-medium">Ringkasan</label><textarea id="excerpt" name="excerpt" class="w-full rounded-xl border px-3 py-2.5" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea></div>
        <div><label for="content" class="mb-1 block font-medium">Isi berita</label><textarea id="content" name="content" class="w-full rounded-xl border px-3 py-2.5" rows="12">{{ old('content', $post->content) }}</textarea></div>
        <div><label for="thumbnail" class="mb-1 block font-medium">Ganti thumbnail</label><input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border px-3 py-2.5"></div>
        <div class="flex gap-2"><button name="intent" value="draft" class="rounded-xl border px-4 py-2.5">Simpan draft</button><button name="intent" value="submit" class="rounded-xl bg-emerald-800 px-4 py-2.5 text-white">Ajukan ulang</button></div>
    </form>
</main>
</body>
</html>
 fsyntax.