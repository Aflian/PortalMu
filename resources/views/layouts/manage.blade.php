<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dasbor') — {{ config('app.name') }}</title>
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --muhammadiyah-green: #006B3F;
            --sorotan-gold: #F59E0B;
            --sidebar-slate: #0F172A;
            --newsprint: #F6FBF4;
            --ink: #181D19;
            --outline: #BEC9BF;
        }
        body { font-family: "Instrument Sans", sans-serif; background: var(--newsprint); color: var(--ink); }
        .font-display { font-family: "Playfair Display", serif; }
        .font-mono { font-family: "Source Code Pro", monospace; }
        .font-arab { font-family: "Amiri", serif; direction: rtl; }
        a, button, select, input[type="checkbox"], input[type="radio"] { cursor: pointer; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        [hidden] { display: none !important; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; } }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-[#F6FBF4] text-[#181D19]">
    <div class="lg:grid lg:grid-cols-[288px_minmax(0,1fr)]">
        <aside class="border-b border-[#BEC9BF]/20 bg-[#0F172A] text-[#F8FAFC] lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r">

            <div class="flex h-full flex-col px-4 py-5 lg:px-5 lg:py-6">
                <a href="{{ route('manage.dashboard') }}" class="flex items-center gap-3 rounded-lg px-2 py-2 focus:outline-none focus:ring-2 focus:ring-[#006B3F]">
                    <svg class="size-10 shrink-0 text-[#006B3F]" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
                        <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <line x1="24" y1="3" x2="24" y2="11"></line><line x1="24" y1="37" x2="24" y2="45"></line>
                            <line x1="3" y1="24" x2="11" y2="24"></line><line x1="37" y1="24" x2="45" y2="24"></line>
                            <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line><line x1="33.2" y1="33.2" x2="38.85" y2="38.85"></line>
                            <line x1="38.85" y1="9.15" x2="33.2" y2="14.8"></line><line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
                        </g>
                        <circle cx="24" cy="24" r="5" fill="#0F172A"></circle>
                    </svg>
                    <span>
                        <span class="block text-sm font-bold leading-tight">Panel Redaksi</span>
                        <span class="mt-1 block text-xs text-[#F8FAFC]/70">Muhammadiyah Bangkinang</span>
                    </span>
                </a>

                @php($manageUser = auth()->user())
                <nav class="mt-6 flex gap-2 overflow-x-auto pb-2 lg:mt-8 lg:flex-col lg:overflow-visible" aria-label="Navigasi panel">
                    <a href="{{ route('manage.dashboard') }}" class="{{ request()->routeIs('manage.dashboard') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75h6.75v6.75H3.75V3.75Zm9.75 0h6.75v6.75H13.5V3.75ZM3.75 13.5h6.75v6.75H3.75V13.5Zm9.75 0h6.75v6.75H13.5V13.5Z"/></svg> Ringkasan
                    </a>
                    @if ($manageUser && ($manageUser->hasPermission('berita.buat') || $manageUser->hasPermission('berita.moderasi') || $manageUser->hasPermission('berita.ubah_ortom')))
                    <a href="{{ route('manage.posts.index') }}" class="{{ request()->routeIs('manage.posts.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H7.5A2.25 2.25 0 0 0 5.25 4.5v15A2.25 2.25 0 0 0 7.5 21.75h9.75A2.25 2.25 0 0 0 19.5 19.5v-5.25Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 12.75h7.5m-7.5 3h7.5m-7.5 3H12"/></svg> Berita
                    </a>
                    @if ($manageUser && ($manageUser->hasPermission('aum.kelola') || $manageUser->hasPermission('aum.verifikasi')))
                    <a href="{{ route('manage.aum.index') }}" class="{{ request()->routeIs('manage.aum.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg> Lokasi AUM
                    </a>
                    @endif
                    @if ($manageUser && $manageUser->hasPermission('agenda.kelola'))
                    <a href="{{ route('manage.events.index') }}" class="{{ request()->routeIs('manage.events.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 9h18M4.5 7.5h15A1.5 1.5 0 0 1 21 9v10.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5V9a1.5 1.5 0 0 1 1.5-1.5Z"/></svg> Agenda
                    </a>
                    @endif
                    @if ($manageUser && $manageUser->hasPermission('dokumen.kelola'))
                    <a href="{{ route('manage.documents.index') }}" class="{{ request()->routeIs('manage.documents.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-8.25A2.25 2.25 0 0 0 17.25 3.75H8.25L4.5 7.5v9.75A2.25 2.25 0 0 0 6.75 19.5h10.5A2.25 2.25 0 0 0 19.5 17.25v-3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3.75V7.5H4.5M9 12.75h6M9 16.5h3.75"/></svg> Pustaka
                    </a>
                    @endif
                    @if ($manageUser && ($manageUser->hasPermission('statistik.kirim') || $manageUser->hasPermission('statistik.verifikasi')))
                    <a href="{{ route('manage.statistics.index') }}" class="{{ request()->routeIs('manage.statistics.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg> Statistik
                    </a>
                    @endif
                    @if ($manageUser && $manageUser->hasPermission('kader.kelola'))
                    <a href="{{ route('manage.cadres.index') }}" class="{{ request()->routeIs('manage.cadres.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg> Kader
                    </a>
                    @endif
                    @if ($manageUser && ($manageUser->hasPermission('aset.kelola') || $manageUser->hasPermission('aset.verifikasi')))
                    <a href="{{ route('manage.assets.index') }}" class="{{ request()->routeIs('manage.assets.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 0h.008v.008h-.008V7.5Z"/></svg> Aset
                    </a>
                    @endif
                    @if ($manageUser && $manageUser->hasPermission('analitik.lihat'))
                    <a href="{{ route('manage.analytics.index') }}" class="{{ request()->routeIs('manage.analytics.*') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18"/><path stroke-linecap="round" stroke-linejoin="round" d="m7.5 14.25 3-3 3 3L19.5 8.25"/></svg> Analitik
                    </a>
                    @endif
                    @endif
                    @if ($manageUser && $manageUser->hasPermission('pengguna.kelola'))
                    <a href="{{ route('manage.users') }}" class="{{ request()->routeIs('manage.users') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10" cy="8" r="3.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 20.25a6.25 6.25 0 0 1 12.5 0M16 5.25a3.25 3.25 0 0 1 0 5.5m1.25 3.25a5 5 0 0 1 3 4.5"/></svg> Pengguna
                    </a>
                    @endif
                    @if ($manageUser && $manageUser->hasPermission('peran.kelola'))
                    <a href="{{ route('manage.roles') }}" class="{{ request()->routeIs('manage.roles') ? 'bg-[#006B3F] text-white' : 'text-[#F8FAFC]/80 hover:bg-white/10 hover:text-white' }} flex min-w-max items-center gap-3 rounded-md px-3 py-2.5 text-sm font-semibold transition-colors duration-120 lg:w-full">
                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 2.25 2.25L15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.333 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.25-8.25-3.286Z"/></svg> Peran &amp; Permission
                    </a>
                    @endif
                </nav>

                @if ($manageUser)
                <div class="mt-auto hidden border-t border-white/10 pt-4 lg:block">
                    <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                        <span class="grid size-9 place-items-center rounded-full bg-white/10 text-sm font-bold">{{ strtoupper(substr($manageUser->name, 0, 1)) }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ $manageUser->name }}</p>
                            <p class="mt-0.5 truncate text-xs text-emerald-100/70">{{ $manageUser->role?->display_name ?? $manageUser->role?->name }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf
                        <button class="w-full rounded-xl border border-white/15 px-3 py-2 text-sm font-semibold text-emerald-50 hover:bg-white/10">Keluar</button>
                    </form>
                </div>
                @endif
            </div>
        </aside>

        <main class="min-w-0 p-4 sm:p-6 lg:p-8">
            <div class="mb-5 flex min-h-11 items-center justify-between border-b border-[#BEC9BF] pb-3 lg:hidden">
                <p class="text-sm font-bold text-[#181D19]">Panel Muhammadiyah</p>
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center rounded-md border border-[#BEC9BF] px-3 text-sm font-semibold text-[#006B3F]">Portal publik</a>
            </div>
            @if (session('status'))
                <p role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <p role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ $errors->first() }}</p>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
