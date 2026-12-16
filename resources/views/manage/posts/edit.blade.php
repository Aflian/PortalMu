@extends('layouts.manage')
@php
    $uploadLimitLabel = strtoupper(ini_get('upload_max_filesize') ?: '2M');
    $unit = match (strtoupper(substr($uploadLimitLabel, -1))) { 'K' => 1, 'M' => 2, 'G' => 3, default => 0 };
    $uploadLimitBytes = (int) ((float) $uploadLimitLabel * 1024 ** $unit);
@endphp
@section('title', 'Edit Berita')
@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
<script defer src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@endpush
@section('content')
<header class="flex flex-wrap items-center justify-between gap-4"><div><p class="text-sm font-bold text-[#0B5FA5]">Naskah {{ ucfirst($post->status) }}</p><h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Edit berita</h1></div><a href="{{ route('manage.posts.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700">← Kembali</a></header>
@if ($post->status === 'revision' && $post->rejection_reason)
    <section class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-950" role="alert">
        <p class="text-sm font-extrabold">Catatan revisi editor MPI</p>
        <p class="mt-1 text-sm leading-relaxed">{{ $post->rejection_reason }}</p>
    </section>
@endif
<form method="POST" action="{{ route('manage.posts.update', $post->id) }}" enctype="multipart/form-data" class="mt-7 grid gap-5 lg:grid-cols-[minmax(0,1fr)_280px]">@csrf @method('PUT')
<div class="space-y-5">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6"><div class="grid gap-4 sm:grid-cols-2"><div><label for="title" class="mb-1 block text-sm font-semibold">Judul</label><input id="title" name="title" value="{{ old('title',$post->title) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm"></div><div><label for="slug" class="mb-1 block text-sm font-semibold">Slug</label><input id="slug" name="slug" value="{{ old('slug',$post->slug) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm"></div></div><div class="mt-4"><label for="excerpt" class="mb-1 block text-sm font-semibold">Ringkasan</label><textarea id="excerpt" name="excerpt" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm">{{ old('excerpt',$post->excerpt) }}</textarea></div></section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2"><label for="content" class="text-sm font-semibold">Isi berita</label><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">Konten aman</span></div>
        <div id="editor-toolbar" class="rounded-t-xl border border-slate-300 bg-slate-50" aria-label="Toolbar isi berita">
            <span class="ql-formats"><button type="button" class="ql-bold" aria-label="Tebal"></button><button type="button" class="ql-italic" aria-label="Miring"></button><button type="button" class="ql-underline" aria-label="Garisbawah"></button><button type="button" class="ql-strike" aria-label="Coret"></button></span>
            <span class="ql-formats"><button type="button" class="ql-header" value="2" aria-label="Subjudul"></button><button type="button" class="ql-list" value="ordered" aria-label="Daftar bernomor"></button><button type="button" class="ql-list" value="bullet" aria-label="Daftar"></button></span>
            <span class="ql-formats"><button type="button" class="ql-link" aria-label="Tautan"></button><button type="button" class="ql-clean" aria-label="Hapus format"></button></span>
        </div>
        <div id="editor" class="min-h-[400px] w-full rounded-b-xl border border-t-0 border-slate-300"></div>
        <textarea id="content" name="content" class="hidden">{{ old('content',$post->content) }}</textarea>
    </section>
</div>
<aside class="space-y-5"><section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><h2 class="text-base font-extrabold">Klasifikasi</h2><div class="mt-4 space-y-4"><div><label for="category_id" class="mb-1 block text-sm font-semibold">Kategori</label><select id="category_id" name="category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">@foreach ($categories as $category)<option value="{{ $category->id }}" @selected($post->category_id==$category->id)>{{ $category->name }}</option>@endforeach</select></div><div><label for="tag_ids" class="mb-1 block text-sm font-semibold">Tag yang ada</label><select id="tag_ids" name="tag_ids[]" multiple class="min-h-24 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">@foreach ($tags as $tag)<option value="{{ $tag->id }}" @selected($post->tags->contains('id',$tag->id))>{{ $tag->name }}</option>@endforeach</select></div><div><label for="new_tags" class="mb-1 block text-sm font-semibold">Tag baru</label><input id="new_tags" name="new_tags" value="{{ old('new_tags') }}" maxlength="1000" placeholder="Misalnya: dakwah, kader, kajian" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm"><p class="mt-1 text-xs text-slate-500">Pisahkan beberapa tag dengan koma.</p></div></div></section><section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><h2 class="text-base font-extrabold">Media</h2><div class="mt-4 space-y-4"><div><label for="thumbnail" class="mb-1 block text-sm font-semibold">Ganti thumbnail</label><input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs" data-max-bytes="{{ $uploadLimitBytes }}"><p class="mt-1 text-xs text-slate-500">Maksimal {{ $uploadLimitLabel }} per foto (jpg, jpeg, png, webp).</p><p id="upload-warning-thumbnail" hidden class="mt-1 text-xs font-semibold text-red-700" role="alert"></p></div><div><label for="gallery_images" class="mb-1 block text-sm font-semibold">Tambah galeri foto</label><input id="gallery_images" name="gallery_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="w-full text-xs" data-max-bytes="{{ $uploadLimitBytes }}"><p class="mt-1 text-xs text-slate-500">Maksimal 10 foto; setiap foto dikonversi WebP.</p><p id="upload-warning-gallery_images" hidden class="mt-1 text-xs font-semibold text-red-700" role="alert"></p></div>@if ($post->gallery->isNotEmpty())<fieldset><legend class="mb-2 text-sm font-semibold">Galeri saat ini</legend><div class="space-y-2">@foreach ($post->gallery as $gallery)<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="delete_gallery_ids[]" value="{{ $gallery->id }}" class="size-4"><span>{{ $gallery->caption ?: 'Foto galeri' }}</span></label>@endforeach</div><p class="mt-2 text-xs text-slate-500">Centang foto yang akan dihapus.</p></fieldset>@endif</div></section><div class="grid gap-2"><button name="intent" value="draft" class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-slate-700">Simpan draft</button><button name="intent" value="submit" class="rounded-xl bg-[#006837] px-4 py-3 text-sm font-bold text-white hover:bg-[#064E3B]">Ajukan ulang</button></div></aside>
</form>
@push('scripts')
<script>
window.addEventListener('DOMContentLoaded', () => {
    if (!window.Quill) {
        document.getElementById('editor').innerHTML = '<p class="p-4 text-sm text-red-700">Editor teks tidak dapat dimuat. Muat ulang halaman atau periksa koneksi CDN.</p>';
        return;
    }

    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: { toolbar: '#editor-toolbar' },
        placeholder: 'Tulis isi berita di sini...'
    });
    const content = document.getElementById('content');
    if (content.value) quill.root.innerHTML = content.value;

    content.form.addEventListener('submit', () => {
        content.value = quill.getSemanticHTML();
    });

    document.querySelectorAll('input[type=file][data-max-bytes]').forEach((input) => {
        const warning = document.getElementById(`upload-warning-${input.id}`);
        const maxBytes = Number(input.dataset.maxBytes);
        input.addEventListener('change', () => {
            if (!warning) return;
            const oversized = [...input.files].filter((file) => file.size > maxBytes);
            if (oversized.length > 0) {
                warning.textContent = `Berkas terlalu besar (maksimal ${maxBytes / (1024 * 1024)} MB): ${oversized.map((file) => file.name).join(', ')}`;
                warning.hidden = false;
                input.value = '';
            } else {
                warning.hidden = true;
            }
        });
    });
});
</script>
@endpush
@endsection
