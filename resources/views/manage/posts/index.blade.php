@extends('layouts.manage')
@section('title', 'Redaksi Berita')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div><p class="text-sm font-bold text-[#0B5FA5]">Redaksi &amp; CMS</p><h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Redaksi berita</h1><p class="mt-2 text-sm text-slate-600">Kelola naskah dan alur moderasi.</p></div>
    @if ($user->hasPermission('berita.buat'))<a href="{{ route('manage.posts.create') }}" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#064E3B]">+ Tulis berita</a>@endif
</header>

@if ($user->hasPermission('berita.moderasi'))
<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="flex items-center justify-between"><h2 class="text-lg font-extrabold">Antrean redaksi</h2><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-800">{{ $reviewQueue->total() }}</span></div>
    <div class="mt-4 divide-y divide-slate-100">
    @forelse ($reviewQueue as $post)
        <article class="grid gap-4 py-4 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-start">
            <div><h3 class="font-bold">{{ $post->title }}</h3><p class="mt-1 text-sm text-slate-500">{{ $post->author->name }} · {{ $post->ortom->name }}</p></div>
            <form
                method="POST"
                action="{{ route('manage.posts.review', $post->id) }}"
                class="grid gap-2 sm:grid-cols-[150px_minmax(0,1fr)_auto]"
            >
                @csrf
                @method('PUT')
                <select name="decision" aria-label="Keputusan moderasi" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm"><option value="published">Terbitkan</option><option value="revision">Minta revisi</option><option value="rejected">Tolak</option></select>
                <input name="note" aria-label="Catatan redaksi" placeholder="Catatan redaksi" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                <button type="submit" class="rounded-xl bg-[#006837] px-3 py-2.5 text-sm font-bold text-white">Simpan</button>
            </form>
        </article>
    @empty
        <p class="py-6 text-center text-sm text-slate-500">Tidak ada naskah menunggu moderasi.</p>
    @endforelse
    </div>
    <div class="mt-3">{{ $reviewQueue->links() }}</div>
</section>
@endif

@if ($user->hasPermission('berita.ubah_sendiri') || $user->hasPermission('berita.ubah_ortom'))
<section class="mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <h2 class="text-lg font-extrabold">Draft dan revisi</h2>
    <div class="mt-4 divide-y divide-slate-100">
    @forelse ($manageablePosts as $post)
        <article class="flex flex-wrap items-center justify-between gap-3 py-4"><div><p class="font-bold">{{ $post->title }}</p><p class="mt-1 text-xs font-medium text-slate-500">{{ ucfirst($post->status) }} · {{ $post->author->name }}</p></div>
            <div class="flex flex-wrap gap-2">
                @if ($post->user_id === $user->id || $user->hasPermission('berita.ubah_ortom'))<a class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold text-[#006837]" href="{{ route('manage.posts.edit', $post->id) }}">Edit</a>@endif
                @if ($post->trashed())
                    @if ($user->hasPermission('berita.ubah_ortom'))<form method="POST" action="{{ route('manage.posts.restore', $post->id) }}">@csrf<button class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">Pulihkan</button></form>@endif
                @else
                    <form method="POST" action="{{ route('manage.posts.destroy', $post->id) }}">@csrf<button class="rounded-xl border border-red-300 px-3 py-2 text-sm font-bold text-red-700">Hapus</button></form>
                @endif
            </div>
        </article>
    @empty
        <p class="py-6 text-center text-sm text-slate-500">Tidak ada draft atau revisi.</p>
    @endforelse
    </div>
    <div class="mt-3">{{ $manageablePosts->links() }}</div>
</section>
@endif

<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-lg font-extrabold">Semua naskah yang dapat Anda lihat</h2></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-3 font-semibold">Judul</th><th class="px-5 py-3 font-semibold">Kategori</th><th class="px-5 py-3 font-semibold">Ortom</th><th class="px-5 py-3 font-semibold">Penulis</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 font-semibold">Aksi</th></tr></thead><tbody>
    @forelse ($posts as $post)
        <tr class="border-t border-slate-100"><td class="max-w-[260px] px-5 py-4"><p class="truncate font-bold">{{ $post->title }}</p><p class="mt-1 text-xs text-slate-500">{{ $post->slug }}</p></td><td class="px-5 py-4">{{ $post->category?->name ?? '—' }}</td><td class="px-5 py-4">{{ $post->ortom?->name }}</td><td class="px-5 py-4">{{ $post->author?->name }}</td><td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $post->status }}</span></td><td class="px-5 py-4">@if ($post->status === 'published')<a class="font-bold text-[#006837] hover:underline" href="{{ route('posts.show', $post->slug) }}">Lihat</a>@endif</td></tr>
    @empty
        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada berita.</td></tr>
    @endforelse
    </tbody></table></div>
    <div class="border-t border-slate-100 p-4">{{ $posts->links() }}</div>
</section>
@endsection
