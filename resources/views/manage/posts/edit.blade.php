@extends('layouts.manage')
@section('title', 'Edit Berita')
@push('head')
<script src="https://cdn.jsdelivr.net/npm/@tiptap/core@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/starter-kit@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/extension-placeholder@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/extension-image@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/extension-link@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/extension-underline@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/extension-strike@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/@tiptap/extension-code-block-lowlight@2.11.5"></script>
<script src="https://cdn.jsdelivr.net/npm/highlight.js@11.9.0"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/highlight.js@11.9.0/styles/github.min.css">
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
        <div class="mb-2 flex flex-wrap gap-1 rounded-xl border border-slate-200 bg-slate-50 p-2" id="editor-toolbar" aria-label="Toolbar isi berita">
            <button type="button" data-editor-action="bold" class="rounded-lg px-2.5 py-1.5 text-sm font-extrabold hover:bg-white" title="Tebal"><strong>B</strong></button>
            <button type="button" data-editor-action="italic" class="rounded-lg px-2.5 py-1.5 text-sm italic hover:bg-white" title="Miring">I</button>
            <button type="button" data-editor-action="strike" class="rounded-lg px-2.5 py-1.5 text-sm line-through hover:bg-white" title="Coret">S</button>
            <button type="button" data-editor-action="bullet" class="rounded-lg px-2.5 py-1.5 text-sm hover:bg-white" title="Daftar">• List</button>
            <button type="button" data-editor-action="ordered" class="rounded-lg px-2.5 py-1.5 text-sm hover:bg-white" title="Daftar bernomor">1. List</button>
            <button type="button" data-editor-action="heading" class="rounded-lg px-2.5 py-1.5 text-sm font-bold hover:bg-white" title="Subjudul">H2</button>
        </div>
        <div id="editor" class="min-h-[400px] w-full rounded-xl border border-slate-300"></div>
        <textarea id="content" name="content" class="hidden">{{ old('content',$post->content) }}</textarea>
    </section>
</div>
<aside class="space-y-5"><section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><h2 class="text-base font-extrabold">Klasifikasi</h2><div class="mt-4 space-y-4"><div><label for="category_id" class="mb-1 block text-sm font-semibold">Kategori</label><select id="category_id" name="category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">@foreach ($categories as $category)<option value="{{ $category->id }}" @selected($post->category_id==$category->id)>{{ $category->name }}</option>@endforeach</select></div></div></section><section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"><h2 class="text-base font-extrabold">Media</h2><div class="mt-4"><label for="thumbnail" class="mb-1 block text-sm font-semibold">Ganti thumbnail</label><input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs"></div></section><div class="grid gap-2"><button name="intent" value="draft" class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-slate-700">Simpan draft</button><button name="intent" value="submit" class="rounded-xl bg-[#006837] px-4 py-3 text-sm font-bold text-white hover:bg-[#064E3B]">Ajukan ulang</button></div></aside>
</form>
@push('scripts')
<script>
const editor = new TipTap.Editor({
    element: document.querySelector('#editor'),
    extensions: [StarterKit.configure({heading:{levels:[2,3]}}), Placeholder.configure({placeholder:'Tulis isi berita di sini...'}), Image.configure({HTMLAttributes:{class:'rounded-xl max-w-full'}}), Link.configure({openOnClick:false}), Underline, Strike, CodeBlockLowlight.configure({language:'html'})],
    content: document.getElementById('content').value || '',
    editorProps: {attributes: {class:'prose prose-slate max-w-none min-h-[400px] p-4 focus:outline-none'}},
    onUpdate: ({editor}) => { document.getElementById('content').value = editor.getHTML() }
});
document.querySelectorAll('[data-editor-action]').forEach((button) => {
    button.addEventListener('click', () => {
        const action = button.dataset.editorAction;
        if (action === 'bold') editor.chain().focus().toggleBold().run();
        if (action === 'italic') editor.chain().focus().toggleItalic().run();
        if (action === 'strike') editor.chain().focus().toggleStrike().run();
        if (action === 'bullet') editor.chain().focus().toggleBulletList().run();
        if (action === 'ordered') editor.chain().focus().toggleOrderedList().run();
        if (action === 'heading') editor.chain().focus().toggleHeading({level:2}).run();
    });
});
</script>
@endpush
@endsection
