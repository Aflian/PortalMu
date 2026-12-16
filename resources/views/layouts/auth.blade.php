<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <style>
        .anim-enter { animation: enter 220ms ease-out both; }
        .anim-enter-late { animation: enter 220ms ease-out 60ms both; }
        @keyframes enter { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
        .auth-aside { display: none; }
        @media (min-width: 1024px) { .auth-aside { display: flex; flex-direction: column; justify-content: space-between; } }
    </style>
    @include('components.gtm-head')
    @include('components.adsense-head')
</head>
<body class="min-h-screen">
    @include('components.gtm-body')
    <div class="grid min-h-screen lg:grid-cols-[5fr_4fr] xl:grid-cols-[3fr_2fr]">
        <section class="auth-aside relative overflow-hidden bg-[#064E3B] p-10 text-white" aria-hidden="true">
            <div class="absolute inset-0"><img src="{{ asset('images/template/template-1.jpg') }}" alt="" class="size-full object-cover opacity-15" width="1200" height="800" loading="eager"></div>
            <div class="relative">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/template/logo.png') }}" alt="" class="size-12 rounded-sm bg-white/95 object-contain p-1" width="48" height="48">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[1px] text-[#F59E0B]">PCM Bangkinang Kota</p>
                        <p class="font-display text-xl font-bold leading-7">Portal Berita Persyarikatan</p>
                    </div>
                </div>
            </div>
            <div class="relative max-w-md">
                <h2 class="font-display text-3xl font-bold leading-[1.15] md:text-4xl md:tracking-[-0.5px]">Satu portal untuk warta, agenda, dan dakwah lintas Ortom.</h2>
                <p class="mt-5 text-sm leading-6 text-white/75">Redaksi terpusat dengan moderasi berjenjang, peta AUM terverifikasi, dan arsip pustaka digital — dikelola kader untuk jamaah.</p>
            </div>
            <dl class="relative grid grid-cols-3 gap-6 border-t border-white/15 pt-6">
                <div><dt class="text-[11px] font-bold uppercase tracking-[0.8px] text-white/60">Kanal Ortom</dt><dd class="font-mono-tab mt-1 text-2xl font-semibold">8</dd></div>
                <div><dt class="text-[11px] font-bold uppercase tracking-[0.8px] text-white/60">Jenis konten</dt><dd class="font-mono-tab mt-1 text-2xl font-semibold">6</dd></div>
                <div><dt class="text-[11px] font-bold uppercase tracking-[0.8px] text-white/60">Moderasi</dt><dd class="mt-1 text-2xl font-semibold">Berjenjang</dd></div>
            </dl>
        </section>

        <main class="flex items-center justify-center p-4 sm:p-6">
            <div class="w-full max-w-md">
                <div class="anim-enter mb-5 flex items-center justify-between lg:hidden">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/template/logo.png') }}" alt="Logo Muhammadiyah Bangkinang Kota" class="size-10 shrink-0 rounded-sm object-contain" width="40" height="40" loading="eager">
                        <span class="text-sm font-bold leading-5 text-[#181D19]">Portal PCM<br>Bangkinang Kota</span>
                    </a>
                    <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center rounded-[6px] border border-[#BEC9BF] px-3 text-sm font-semibold text-[#3F4941] transition-colors duration-[120ms] hover:border-[#006B3F] hover:text-[#006B3F] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2">Beranda</a>
                </div>
                <div class="anim-enter-late rounded-[12px] border border-[#BEC9BF] bg-white p-6 sm:p-8">
                    @yield('content')
                </div>
                <p class="anim-enter-late mt-5 hidden text-center text-xs text-[#3F4941] lg:block">&copy; {{ date('Y') }} Pimpinan Cabang Muhammadiyah Bangkinang Kota</p>
            </div>
        </main>
    </div>
    @include('components.page-loader')
</body>
</html>
