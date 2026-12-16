@extends('layouts.manage')
@section('title', 'Ringkasan Dasbor')
@section('content')
<header class="anim-enter flex flex-wrap items-start justify-between gap-4 border-b border-[#E2E8EE] pb-5">
    <div class="max-w-xl">
        <p class="text-[11px] font-bold uppercase tracking-[0.6px] text-[#0F62FE]">{{ $isGlobal ? 'Cakupan sistem' : ($user->ortom?->name ?? 'Unit pengguna') }}</p>
        <h1 class="mt-1 text-[26px] font-bold leading-[32px] tracking-tight text-[#10202E] sm:text-[32px] sm:leading-[40px]">Selamat datang, {{ $user->name }}</h1>
        <p class="mt-2 text-sm leading-5 text-[#5B6B7A]">Pantau kegiatan redaksi dan akses akun dari satu tempat.</p>
    </div>
    <div class="flex items-center gap-2">
        @if ($unreadNotifications > 0)
            <span class="inline-flex items-center rounded-full border border-[#F59E0B]/40 bg-[#FFF7D6] px-3 py-2 text-xs font-bold text-[#7C2D12]">{{ $unreadNotifications }} notifikasi</span>
        @endif
        @if ($user->hasPermission('berita.buat'))
            <a href="{{ route('manage.posts.create') }}" class="inline-flex min-h-11 items-center rounded-lg bg-[#0F62FE] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-all duration-150 hover:-translate-y-px hover:bg-[#0047C7] hover:shadow-md active:translate-y-0">+ Tulis berita</a>
        @endif
    </div>
</header>

<section class="anim-enter anim-enter-1 mt-6 grid grid-cols-2 gap-3 rounded-lg border border-[#E2E8EE] bg-white p-4 shadow-sm sm:flex sm:flex-wrap sm:items-center sm:gap-x-8 sm:gap-y-3 sm:p-5" aria-label="Ringkasan redaksi">
    <div><p class="text-xs text-[#5B6B7A]">Total berita</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-[#10202E]">{{ $statistics['totalPosts'] }}</p></div>
    <div class="hidden h-9 border-l border-[#E2E8EE] sm:block" aria-hidden="true"></div>
    <div><p class="text-xs text-[#5B6B7A]">Sudah terbit</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-emerald-600">{{ $statusCounts['published'] }}</p></div>
    @if ($user->hasPermission('berita.moderasi'))
        <div class="hidden h-9 border-l border-[#E2E8EE] sm:block" aria-hidden="true"></div>
        <div><p class="text-xs text-[#5B6B7A]">Menunggu moderasi</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-[#0F62FE]">{{ $statusCounts['pending'] }}</p></div>
    @endif
    @if ($user->hasPermission('pengguna.kelola'))
        <div class="hidden h-9 border-l border-[#E2E8EE] sm:block" aria-hidden="true"></div>
        <div><p class="text-xs text-[#5B6B7A]">Pengajuan akun</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-[#C2410C]">{{ $statistics['pendingApplications'] }}</p></div>
    @endif
    @if ($user->hasPermission('berita.buat'))
        <a href="{{ route('manage.posts.create') }}" class="col-span-2 inline-flex min-h-11 items-center justify-center rounded-lg border border-[#0F62FE]/30 bg-[#E8F0FE] px-4 text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#D6E5FD] sm:col-span-1 sm:ml-auto sm:border-[#0F62FE] sm:bg-white">Tulis naskah</a>
    @endif
</section>

<section class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(280px,.75fr)]">
    <article class="anim-enter anim-enter-2 overflow-hidden rounded-lg border border-[#E2E8EE] bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-[#EEF2F6] px-5 py-4">
            <div><h2 class="text-lg font-bold text-[#10202E]">Berita terbaru</h2><p class="mt-1 text-xs text-[#5B6B7A]">Aktivitas redaksi sesuai cakupan akses.</p></div>
            @if ($user->hasPermission('berita.buat') || $user->hasPermission('berita.moderasi') || $user->hasPermission('berita.ubah_ortom'))
                <a href="{{ route('manage.posts.index') }}" class="text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:text-[#0047C7] hover:underline">Kelola</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-[#EEF2F6] bg-[#F4F6F8] text-[#5B6B7A]"><tr><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Judul</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Ortom</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Status</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Diperbarui</th><th class="px-5 py-3 text-xs font-bold uppercase tracking-wide">Aksi</th></tr></thead>
                <tbody>
                @forelse ($recentPosts as $post)
                    @php
                        $statusStyle = match ($post->status) {'published'=>'bg-[#E6F6EA] text-[#067647]','pending'=>'bg-[#FFF3E0] text-[#B45309]','revision'=>'bg-[#E8F0FE] text-[#0F62FE]','rejected'=>'bg-[#FDE8E8] text-[#B42318]',default=>'bg-[#EEF2F6] text-[#5B6B7A]'};
                        $statusLabel = match ($post->status) {'published'=>'Terbit','pending'=>'Menunggu','revision'=>'Revisi','rejected'=>'Ditolak',default=>'Draft'};
                    @endphp
                    <tr class="border-t border-[#EEF2F6] transition-colors duration-150 hover:bg-[#F7FAFD]">
                        <td class="max-w-[280px] px-5 py-4"><p class="truncate font-bold text-[#10202E]">{{ $post->title }}</p><p class="mt-1 truncate text-xs text-[#5B6B7A]">{{ $post->author?->name }}</p></td>
                        <td class="px-5 py-4 text-[#1B2733]">{{ $post->ortom?->name ?? '—' }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $statusStyle }}">{{ $statusLabel }}</span></td>
                        <td class="px-5 py-4 font-mono text-xs tabular-nums text-[#5B6B7A]">{{ $post->updated_at?->diffForHumans() }}</td>
                        <td class="px-5 py-4"><div class="flex flex-wrap gap-2">
                            @if (! $post->trashed() && ($post->status === 'published' ? ($isGlobal || $user->hasPermission('berita.ubah_ortom')) : ($isGlobal || $user->hasPermission('berita.ubah_ortom') || ($post->user_id === $user->id && in_array($post->status, ['draft', 'revision'])))))
                                <a class="inline-flex min-h-9 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-xs font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#E8F0FE]" href="{{ route('manage.posts.edit', $post->id) }}">Edit</a>
                            @endif
                            @if ($post->status === 'published')
                                <a class="inline-flex min-h-9 items-center rounded-lg border border-[#D7DEE5] bg-white px-3 text-xs font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#E8F0FE]" href="{{ route('posts.show', $post->slug) }}">Lihat</a>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-[#5B6B7A]">Belum ada berita pada cakupan Anda.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </article>

    <aside class="anim-enter anim-enter-3 space-y-5">
        <article class="rounded-lg border border-[#E2E8EE] bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-[#10202E]">Alur berita</h2>
            <div class="mt-4 space-y-3">
                @foreach ([['draft','Draft','bg-slate-400'],['pending','Menunggu','bg-amber-500'],['revision','Revisi','bg-[#0F62FE]'],['published','Terbit','bg-emerald-500']] as [$key,$label,$color])
                    <div class="flex items-center gap-3 transition-opacity duration-150"><span class="size-2.5 rounded-full {{ $color }}"></span><span class="text-sm font-medium text-[#1B2733]">{{ $label }}</span><span class="ml-auto font-mono text-sm font-bold tabular-nums text-[#10202E]">{{ $statusCounts[$key] }}</span></div>
                @endforeach
            </div>
            @if ($user->hasPermission('berita.buat'))
                <a href="{{ route('manage.posts.create') }}" class="mt-5 block rounded-lg border border-[#0F62FE]/30 bg-[#E8F0FE] px-4 py-3 text-center text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:bg-[#D6E5FD]">Buat naskah baru</a>
            @endif
        </article>

        <article class="rounded-lg border border-[#E2E8EE] bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-[#10202E]">Akses akun</h2>
            <dl class="mt-4 grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-[#F4F6F8] p-3"><dt class="text-xs text-[#5B6B7A]">Peran</dt><dd class="mt-1 text-sm font-bold text-[#10202E]">{{ $user->role?->display_name ?? $user->role?->name }}</dd></div>
                <div class="rounded-lg bg-[#F4F6F8] p-3"><dt class="text-xs text-[#5B6B7A]">Cakupan</dt><dd class="mt-1 text-sm font-bold text-[#10202E]">{{ $isGlobal ? 'Global' : 'Unit' }}</dd></div>
            </dl>
            @if ($user->hasPermission('pengguna.kelola'))
                <a href="{{ route('manage.users') }}" class="mt-4 block text-sm font-bold text-[#0F62FE] transition-colors duration-150 hover:text-[#0047C7] hover:underline">Kelola pengguna →</a>
            @endif
        </article>
    </aside>
</section>
@endsection
