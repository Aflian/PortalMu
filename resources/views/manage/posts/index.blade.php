@extends('layouts.manage')
@section('title', 'Redaksi Berita')
@section('content')
<header class="anim-enter flex flex-wrap items-start justify-between gap-4 border-b border-[#E2E8EE] pb-5">
    <div class="max-w-xl">
        <p class="text-[11px] font-bold uppercase tracking-[0.6px] text-[#0F62FE]">Ruang Redaksi</p>
        <h1 class="mt-1 text-[26px] font-bold leading-[32px] tracking-tight text-[#10202E] sm:text-[32px] sm:leading-[40px]">Kerja editorial yang tenang dan terukur</h1>
        <p class="mt-2 text-sm leading-5 text-[#5B6B7A]">Draf, antrean moderasi, dan arsip dalam satu tampilan padat namun lapang.</p>
    </div>
    @if ($user->hasPermission('berita.buat'))<a href="{{ route('manage.posts.create') }}" class="anim-enter inline-flex min-h-11 items-center rounded-lg bg-[#0F62FE] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-all duration-150 hover:-translate-y-px hover:bg-[#0047C7] hover:shadow-md active:translate-y-0">Buka draf saya</a>@endif
</header>

@if ($user->hasPermission('berita.moderasi'))
<section class="anim-enter anim-enter-1 mt-7 rounded-lg border border-[#E2E8EE] bg-white shadow-sm">
    <div class="flex items-center justify-between px-5 pt-5"><h2 class="text-lg font-bold text-[#10202E]">Antrean redaksi</h2><span class="rounded-full bg-[#E8F0FE] px-2.5 py-1 text-xs font-bold text-[#0F62FE]">{{ $reviewQueue->total() }} menunggu</span></div>
    <div class="mt-4 divide-y divide-[#EEF2F6]">
    @forelse ($reviewQueue as $post)
        <article class="grid gap-4 px-5 py-4 transition-colors duration-150 hover:bg-[#F7FAFD] lg:grid-cols-[minmax(0,1fr)_420px] lg:items-start">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF3E0] px-2 py-0.5 text-[11px] font-bold text-[#B45309]"><span class="size-1.5 rounded-full bg-[#F59E0B]"></span>Menunggu</span>
                </div>
                <h3 class="mt-2 font-bold text-[#10202E]">{{ $post->title }}</h3>
                <p class="mt-1 text-sm text-[#5B6B7A]">{{ $post->author->name }} · {{ $post->ortom->name }}</p>
            </div>
            <form
                method="POST"
                action="{{ route('manage.posts.review', $post->id) }}"
                class="grid gap-2 sm:grid-cols-[150px_minmax(0,1fr)_auto]"
            >
                @csrf
                @method('PUT')
                <select name="decision" aria-label="Keputusan moderasi" class="min-h-11 rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-sm transition-colors duration-150 focus:border-[#0F62FE]"><option value="published">Terbitkan</option><option value="revision">Minta revisi</option><option value="rejected">Tolak</option></select>
                <input name="note" aria-label="Catatan redaksi" placeholder="Catatan redaksi" class="min-h-11 rounded-lg border border-[#D7DEE5] bg-white px-3 py-2.5 text-sm transition-colors duration-150 focus:border-[#0F62FE]">
                <button type="submit" class="min-h-11 rounded-lg bg-[#0F62FE] px-4 py-2.5 text-sm font-bold text-white transition-colors duration-150 hover:bg-[#0047C7]">Simpan</button>
            </form>
        </article>
    @empty
        <div class="flex flex-col items-center gap-2 px-5 py-8 text-center">
            <svg class="size-8 text-[#C3CDD6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <p class="text-sm text-[#5B6B7A]">Tidak ada naskah menunggu moderasi. Antrean akan terisi saat kontributor mengajukan berita.</p>
        </div>
    @endforelse
    </div>
    <div class="px-5 pb-4 pt-3">{{ $reviewQueue->links() }}</div>
</section>
@endif

@if ($user->hasPermission('berita.ubah_sendiri') || $user->hasPermission('berita.ubah_ortom'))
<section class="anim-enter anim-enter-2 mt-5 rounded-lg border border-[#E2E8EE] bg-white shadow-sm">
    <h2 class="px-5 pt-5 text-lg font-bold text-[#10202E]">Draft dan revisi</h2>
    <div class="mt-4 divide-y divide-[#EEF2F6]">
    @forelse ($manageablePosts as $post)
        @php($pill = ['published' => 'bg-[#E6F6EA] text-[#067647]', 'pending' => 'bg-[#FFF3E0] text-[#B45309]', 'revision' => 'bg-[#E8F0FE] text-[#0F62FE]', 'rejected' => 'bg-[#FDE8E8] text-[#B42318]'][$post->status] ?? 'bg-[#EEF2F6] text-[#5B6B7A]')
        @php($dot = ['published' => 'bg-emerald-500', 'pending' => 'bg-amber-500', 'revision' => 'bg-[#0F62FE]', 'rejected' => 'bg-red-500'][$post->status] ?? 'bg-slate-400')
        <article class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 transition-colors duration-150 hover:bg-[#F7FAFD]">
            <div class="min-w-0">
                <p class="truncate font-bold text-[#10202E]">{{ $post->title }}</p>
                <p class="mt-1 flex items-center gap-1.5 text-xs font-medium text-[#5B6B7A]">
                    <span class="inline-flex items-center gap-1.5 rounded-full {{ $pill }} px-2 py-0.5 text-[11px] font-bold"><span class="size-1.5 rounded-full {{ $dot }}"></span>{{ ucfirst($post->status) }}</span>
                    · {{ $post->author->name }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($post->user_id === $user->id || $user->hasPermission('berita.ubah_ortom'))<a class="inline-flex min-h-11 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 py-2 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:border-[#0F62FE]/50 hover:bg-[#E8F0FE]" href="{{ route('manage.posts.edit', $post->id) }}">Edit</a>@endif
                @if ($post->trashed())
                    @if ($user->hasPermission('berita.ubah_ortom'))<form method="POST" action="{{ route('manage.posts.restore', $post->id) }}">@csrf<button class="min-h-11 rounded-lg border border-[#D7DEE5] bg-white px-3 py-2 text-sm font-bold transition-colors duration-150 hover:bg-[#F4F6F8]">Pulihkan</button></form>@endif
                @else
                    <form method="POST" action="{{ route('manage.posts.destroy', $post->id) }}">@csrf<button class="min-h-11 rounded-lg border border-[#F2C1BC] bg-white px-3 py-2 text-sm font-bold text-[#B42318] transition-colors duration-150 hover:bg-[#FDECEA]">Hapus</button></form>
                @endif
            </div>
        </article>
    @empty
        <div class="flex flex-col items-center gap-2 px-5 py-8 text-center">
            <svg class="size-8 text-[#C3CDD6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487 18.549 2.8a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
            <p class="text-sm text-[#5B6B7A]">Belum ada draf. Klik "Buka draf saya" untuk mulai menulis naskah pertama.</p>
        </div>
    @endforelse
    </div>
    <div class="px-5 pb-4 pt-3">{{ $manageablePosts->links() }}</div>
</section>
@endif

<section class="anim-enter anim-enter-3 mt-5 overflow-hidden rounded-lg border border-[#E2E8EE] bg-white shadow-sm">
    <div class="border-b border-[#EEF2F6] px-5 py-4"><h2 class="text-lg font-extrabold text-[#10202E]">Semua naskah yang dapat Anda lihat</h2></div>
    <div class="overflow-x-auto max-lg:hidden"><table class="w-full min-w-[760px] text-left text-sm"><thead class="bg-[#F4F6F8] text-[#5B6B7A]"><tr><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Judul</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Kategori</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Ortom</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Penulis</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Aksi</th></tr></thead><tbody>
    @forelse ($posts as $post)
        @php($pill = ['published' => 'bg-[#E6F6EA] text-[#067647]', 'pending' => 'bg-[#FFF3E0] text-[#B45309]', 'revision' => 'bg-[#E8F0FE] text-[#0F62FE]', 'rejected' => 'bg-[#FDE8E8] text-[#B42318]'][$post->status] ?? 'bg-[#EEF2F6] text-[#5B6B7A]')
        <tr class="border-t border-[#EEF2F6] transition-colors duration-150 hover:bg-[#F7FAFD]"><td class="max-w-[260px] px-5 py-4"><p class="truncate font-bold text-[#10202E]">{{ $post->title }}</p><p class="mt-1 truncate text-xs text-[#5B6B7A]">{{ $post->slug }}</p></td><td class="px-5 py-4 text-[#1B2733]">{{ $post->category?->name ?? '—' }}</td><td class="px-5 py-4 text-[#1B2733]">{{ $post->ortom?->name }}</td><td class="px-5 py-4 text-[#1B2733]">{{ $post->author?->name }}</td><td class="px-5 py-4"><span class="rounded-full {{ $pill }} px-2.5 py-1 text-xs font-bold">{{ $post->status }}</span></td><td class="px-5 py-4"><div class="flex min-w-[160px] flex-wrap gap-2">
            @if (in_array($post->status, ['draft', 'revision']) && ($post->user_id === $user->id || $user->hasPermission('berita.ubah_ortom')))
                <a class="inline-flex min-h-11 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:border-[#0F62FE]/50 hover:bg-[#E8F0FE]" href="{{ route('manage.posts.edit', $post->id) }}">Edit</a>
            @endif
            @if ($post->status === 'published')
                <a class="inline-flex min-h-11 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:border-[#0F62FE]/50 hover:bg-[#E8F0FE]" href="{{ route('posts.show', $post->slug) }}">Lihat</a>
            @endif
            @if ($user->hasPermission('berita.hapus'))
                <form method="POST" action="{{ route('manage.posts.destroy', $post->id) }}" onsubmit="return confirm('Pindahkan berita ini ke tempat sampah?')">@csrf<button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-[#F2C1BC] bg-white px-3 text-sm font-bold text-[#B42318] transition-colors duration-150 hover:bg-[#FDECEA]">Hapus</button></form>
            @endif
        </div></td></tr>
    @empty
        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-[#5B6B7A]">Belum ada berita pada cakupan Anda.</td></tr>
    @endforelse
    </tbody></table></div>
    <div class="divide-y divide-[#EEF2F6] lg:hidden">
    @forelse ($posts as $post)
        @php($pill = ['published' => 'bg-[#E6F6EA] text-[#067647]', 'pending' => 'bg-[#FFF3E0] text-[#B45309]', 'revision' => 'bg-[#E8F0FE] text-[#0F62FE]', 'rejected' => 'bg-[#FDE8E8] text-[#B42318]'][$post->status] ?? 'bg-[#EEF2F6] text-[#5B6B7A]')
        <article class="px-4 py-4 transition-colors duration-150 hover:bg-[#F7FAFD]">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0"><p class="truncate font-bold text-[#10202E]">{{ $post->title }}</p><p class="mt-0.5 truncate text-xs text-[#5B6B7A]">{{ $post->slug }}</p></div>
                <span class="shrink-0 rounded-full {{ $pill }} px-2.5 py-1 text-xs font-bold">{{ $post->status }}</span>
            </div>
            <dl class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1 text-xs text-[#5B6B7A]">
                <div class="flex gap-1"><dt class="font-semibold">Kategori:</dt><dd class="truncate text-[#1B2733]">{{ $post->category?->name ?? '—' }}</dd></div>
                <div class="flex gap-1"><dt class="font-semibold">Ortom:</dt><dd class="truncate text-[#1B2733]">{{ $post->ortom?->name }}</dd></div>
                <div class="col-span-2 flex gap-1"><dt class="font-semibold">Penulis:</dt><dd class="truncate text-[#1B2733]">{{ $post->author?->name }}</dd></div>
            </dl>
            <div class="mt-3 flex flex-wrap gap-2">
                @if (! $post->trashed() && ($post->status === 'published' ? (in_array($user->role?->name, ['super-admin', 'editor-mpi'], true) || $user->hasPermission('berita.ubah_ortom')) : (in_array($user->role?->name, ['super-admin', 'editor-mpi'], true) || $user->hasPermission('berita.ubah_ortom') || ($post->user_id === $user->id && in_array($post->status, ['draft', 'revision'])))))
                    <a class="inline-flex min-h-11 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#E8F0FE]" href="{{ route('manage.posts.edit', $post->id) }}">Edit</a>
                @endif
                @if ($post->status === 'published')
                    <a class="inline-flex min-h-11 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#E8F0FE]" href="{{ route('posts.show', $post->slug) }}">Lihat</a>
                @endif
                @if ($user->hasPermission('berita.hapus'))
                    <form method="POST" action="{{ route('manage.posts.destroy', $post->id) }}" onsubmit="return confirm('Pindahkan berita ini ke tempat sampah?')">@csrf<button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-[#F2C1BC] bg-white px-3 text-sm font-bold text-[#B42318] transition-colors duration-150 hover:bg-[#FDECEA]">Hapus</button></form>
                @endif
            </div>
        </article>
    @empty
        <p class="px-4 py-10 text-center text-sm text-[#5B6B7A]">Belum ada berita pada cakupan Anda.</p>
    @endforelse
    </div>
    <div class="border-t border-[#EEF2F6] p-4">{{ $posts->links() }}</div>
</section>

@if ($user->hasPermission('berita.hapus'))
<section class="mt-5 overflow-hidden rounded-lg border border-[#E2E8EE] bg-white shadow-sm">
    <div class="border-b border-[#EEF2F6] px-5 py-4"><h2 class="text-lg font-bold text-[#10202E]">Tempat sampah</h2><p class="mt-1 text-sm text-[#5B6B7A]">Berita dapat dipulihkan dalam 14 hari.</p></div>
    <div class="divide-y divide-[#EEF2F6] px-5">
    @forelse ($trashedPosts as $post)
        <article class="flex flex-wrap items-center justify-between gap-3 py-4 transition-colors duration-150 hover:bg-[#F7FAFD]">
            <div><p class="font-bold text-[#10202E]">{{ $post->title }}</p><p class="mt-1 text-xs text-[#5B6B7A]">{{ $post->ortom?->name }} · Dihapus {{ $post->deleted_at?->translatedFormat('d M Y H:i') }}</p></div>
            <div class="flex flex-wrap gap-2">
                @if ($user->role?->name === 'super-admin' || $user->role?->name === 'editor-mpi' || $user->hasPermission('berita.ubah_ortom'))
                    <form method="POST" action="{{ route('manage.posts.restore', $post->id) }}" onsubmit="return confirm('Pulihkan berita ini?')">@csrf<button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#E8F0FE]">Pulihkan</button></form>
                @endif
                @if ($user->role?->name === 'super-admin' || $user->role?->name === 'editor-mpi')
                    <form method="POST" action="{{ route('manage.posts.force-delete', $post->id) }}" onsubmit="return confirm('Hapus permanen berita ini? Tindakan ini tidak dapat dibatalkan.')">@csrf @method('DELETE')<button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-[#F2C1BC] bg-white px-3 text-sm font-bold text-[#B42318] transition-colors duration-150 hover:bg-[#FDECEA]">Hapus permanen</button></form>
                @endif
            </div>
        </article>
    @empty
        <p class="py-8 text-center text-sm text-[#5B6B7A]">Tempat sampah kosong.</p>
    @endforelse
    </div>
    <div class="border-t border-[#EEF2F6] p-4">{{ $trashedPosts->links() }}</div>
</section>
@endif
@endsection
