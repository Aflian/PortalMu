@extends('layouts.manage')
@section('title', 'Ringkasan Dasbor')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4 border-b border-[#BEC9BF] pb-5">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.4px] text-[#006B3F]">{{ $isGlobal ? 'Cakupan sistem' : ($user->ortom?->name ?? 'Unit pengguna') }}</p>
        <h1 class="mt-1 font-display text-[28px] font-bold leading-[34px] text-[#181D19] sm:text-[32px] sm:leading-[40px]">Selamat datang, {{ $user->name }}</h1>
        <p class="mt-2 text-sm leading-5 text-[#3F4941]">Pantau kegiatan redaksi dan akses akun dari satu tempat.</p>
    </div>
    <div class="flex items-center gap-2">
        @if ($unreadNotifications > 0)
            <span class="inline-flex items-center rounded-full border border-[#F59E0B]/40 bg-[#FFF7D6] px-3 py-2 text-xs font-bold text-[#7C2D12]">{{ $unreadNotifications }} notifikasi</span>
        @endif
        @if ($user->hasPermission('berita.buat'))
            <a href="{{ route('manage.posts.create') }}" class="inline-flex min-h-10 items-center rounded-[6px] bg-[#006B3F] px-4 py-2.5 text-sm font-bold text-white transition-colors duration-120 hover:bg-[#004F2F] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2">+ Tulis berita</a>
        @endif
    </div>
</header>

<section class="mt-6 flex flex-wrap items-center gap-x-8 gap-y-3 border-y border-[#BEC9BF] py-4" aria-label="Ringkasan redaksi">
    <div><p class="text-xs text-[#3F4941]">Total berita</p><p class="mt-1 font-mono text-lg font-bold tabular-nums">{{ $statistics['totalPosts'] }}</p></div>
    <div class="hidden h-9 border-l border-[#BEC9BF] sm:block" aria-hidden="true"></div>
    <div><p class="text-xs text-[#3F4941]">Sudah terbit</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-[#006B3F]">{{ $statusCounts['published'] }}</p></div>
    @if ($user->hasPermission('berita.moderasi'))
        <div class="hidden h-9 border-l border-[#BEC9BF] sm:block" aria-hidden="true"></div>
        <div><p class="text-xs text-[#3F4941]">Menunggu moderasi</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-[#0B5FA5]">{{ $statusCounts['pending'] }}</p></div>
    @endif
    @if ($user->hasPermission('pengguna.kelola'))
        <div class="hidden h-9 border-l border-[#BEC9BF] sm:block" aria-hidden="true"></div>
        <div><p class="text-xs text-[#3F4941]">Pengajuan akun</p><p class="mt-1 font-mono text-lg font-bold tabular-nums text-[#C2410C]">{{ $statistics['pendingApplications'] }}</p></div>
    @endif
    @if ($user->hasPermission('berita.buat'))
        <a href="{{ route('manage.posts.create') }}" class="ml-auto inline-flex min-h-11 items-center rounded-[6px] border border-[#006B3F] px-4 text-sm font-bold text-[#006B3F] hover:bg-[#D5FADE]">Tulis naskah</a>
    @endif
</section>

<section class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(280px,.75fr)]">
    <article class="overflow-hidden rounded-[8px] border border-[#BEC9BF] bg-white">
        <div class="flex items-center justify-between border-b border-[#DAE5DA] px-5 py-4">
            <div><h2 class="text-lg font-bold text-[#181D19]">Berita terbaru</h2><p class="mt-1 text-xs text-[#3F4941]">Aktivitas redaksi sesuai cakupan akses.</p></div>
            @if ($user->hasPermission('berita.buat') || $user->hasPermission('berita.moderasi') || $user->hasPermission('berita.ubah_ortom'))
                <a href="{{ route('manage.posts.index') }}" class="text-sm font-bold text-[#006B3F] hover:underline">Kelola</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-[#DAE5DA] bg-[#EBEFE9] text-[#3F4941]"><tr><th class="px-5 py-3 text-xs font-bold">Judul</th><th class="px-5 py-3 text-xs font-bold">Ortom</th><th class="px-5 py-3 text-xs font-bold">Status</th><th class="px-5 py-3 text-xs font-bold">Diperbarui</th></tr></thead>
                <tbody>
                @forelse ($recentPosts as $post)
                    @php
                        $statusStyle = match ($post->status) {'published'=>'bg-[#D5FADE] text-[#006B3F]','pending'=>'bg-[#DBEAFE] text-[#0B5FA5]','revision'=>'bg-[#FFEDD5] text-[#C2410C]','rejected'=>'bg-[#FFDAD6] text-[#93000A]',default=>'bg-[#EBEFE9] text-[#3F4941]'};
                        $statusLabel = match ($post->status) {'published'=>'Terbit','pending'=>'Menunggu','revision'=>'Revisi','rejected'=>'Ditolak',default=>'Draft'};
                    @endphp
                    <tr class="border-t border-[#DAE5DA]">
                        <td class="max-w-[280px] px-5 py-4"><p class="truncate font-bold text-[#181D19]">{{ $post->title }}</p><p class="mt-1 truncate text-xs text-[#3F4941]">{{ $post->author?->name }}</p></td>
                        <td class="px-5 py-4 text-[#3F4941]">{{ $post->ortom?->name ?? '—' }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $statusStyle }}">{{ $statusLabel }}</span></td>
                        <td class="px-5 py-4 font-mono text-xs text-[#3F4941]">{{ $post->updated_at?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-[#3F4941]">Belum ada berita pada cakupan Anda.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </article>

    <aside class="space-y-5">
        <article class="rounded-[8px] border border-[#BEC9BF] bg-white p-5">
            <h2 class="text-lg font-bold text-[#181D19]">Alur berita</h2>
            <div class="mt-4 space-y-3">
                @foreach ([['draft','Draft','bg-[#6F7A71]'],['pending','Menunggu','bg-[#0B5FA5]'],['revision','Revisi','bg-[#C2410C]'],['published','Terbit','bg-[#006B3F]']] as [$key,$label,$color])
                    <div class="flex items-center gap-3"><span class="size-2.5 rounded-full {{ $color }}"></span><span class="text-sm font-medium text-[#3F4941]">{{ $label }}</span><span class="ml-auto text-sm font-bold text-[#181D19]">{{ $statusCounts[$key] }}</span></div>
                @endforeach
            </div>
            @if ($user->hasPermission('berita.buat'))
                <a href="{{ route('manage.posts.create') }}" class="mt-5 block rounded-[6px] border border-[#006B3F]/30 bg-[#D5FADE] px-4 py-3 text-center text-sm font-bold text-[#006B3F] transition-colors duration-120 hover:bg-[#C7F2D3]">Buat naskah baru</a>
            @endif
        </article>

        <article class="rounded-[8px] border border-[#BEC9BF] bg-white p-5">
            <h2 class="text-lg font-bold text-[#181D19]">Akses akun</h2>
            <dl class="mt-4 grid grid-cols-2 gap-3">
                <div class="rounded-[8px] bg-[#F1F5EE] p-3"><dt class="text-xs text-[#3F4941]">Peran</dt><dd class="mt-1 text-sm font-bold">{{ $user->role?->display_name ?? $user->role?->name }}</dd></div>
                <div class="rounded-[8px] bg-[#F1F5EE] p-3"><dt class="text-xs text-[#3F4941]">Cakupan</dt><dd class="mt-1 text-sm font-bold">{{ $isGlobal ? 'Global' : 'Unit' }}</dd></div>
            </dl>
            @if ($user->hasPermission('pengguna.kelola'))
                <a href="{{ route('manage.users') }}" class="mt-4 block text-sm font-bold text-[#0B5FA5] hover:underline">Kelola pengguna →</a>
            @endif
        </article>
    </aside>
</section>
@endsection
