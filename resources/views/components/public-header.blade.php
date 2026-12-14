@props(['active' => ''])

@php
    $publicNavItems = [
        ['key' => 'home', 'label' => 'Beranda', 'url' => route('home')],
        ['key' => 'channels', 'label' => 'Kanal Ortom', 'url' => route('home').'#kanal-ortom'],
        ['key' => 'map', 'label' => 'Peta AUM', 'url' => route('public.map')],
        ['key' => 'statistics', 'label' => 'Data Kampar', 'url' => route('public.statistics')],
        ['key' => 'assets', 'label' => 'Aset & Wakaf', 'url' => route('public.assets')],
        ['key' => 'agenda', 'label' => 'Agenda', 'url' => route('public.agenda')],
        ['key' => 'documents', 'label' => 'Pustaka', 'url' => route('public.documents')],
    ];
@endphp

<header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="mx-auto flex min-h-16 max-w-7xl flex-wrap items-center justify-between gap-3 px-page-margin py-2 sm:px-6 lg:flex-nowrap lg:gap-5">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 shrink-0 items-center gap-3 rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green">
            <svg class="h-9 w-9 shrink-0 text-muhammadiyah-green" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <circle cx="24" cy="24" r="9" fill="currentColor"></circle>
                <g stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                    <line x1="24" y1="3" x2="24" y2="11"></line><line x1="24" y1="37" x2="24" y2="45"></line>
                    <line x1="3" y1="24" x2="11" y2="24"></line><line x1="37" y1="24" x2="45" y2="24"></line>
                    <line x1="9.15" y1="9.15" x2="14.8" y2="14.8"></line><line x1="33.2" y1="33.2" x2="38.85" y2="38.85"></line>
                    <line x1="38.85" y1="9.15" x2="33.2" y2="14.8"></line><line x1="14.8" y1="33.2" x2="9.15" y2="38.85"></line>
                </g>
                <circle cx="24" cy="24" r="5" fill="#FFFFFF"></circle>
            </svg>
            <span class="flex flex-col leading-tight">
                <span class="font-title text-title-sm font-bold text-muhammadiyah-green">Muhammadiyah</span>
                <span class="font-label text-label-sm text-light-on-surface-variant">Bangkinang Kota</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden min-w-0 flex-1 items-center justify-center gap-2 xl:flex">
            @foreach ($publicNavItems as $item)
                <a href="{{ $item['url'] }}" @if ($active === $item['key']) aria-current="page" @endif class="inline-flex min-h-11 items-center whitespace-nowrap border-b-2 px-2 font-label text-label-md {{ $active === $item['key'] ? 'border-muhammadiyah-green text-muhammadiyah-green' : 'border-transparent text-light-on-surface-variant hover:border-light-outline hover:text-muhammadiyah-green' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            @auth
                <a href="{{ route('manage.dashboard') }}" class="inline-flex min-h-11 items-center rounded-sm bg-muhammadiyah-green px-4 font-label text-label-md font-semibold text-white hover:bg-muhammadiyah-dark">Panel redaksi</a>
            @else
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-sm bg-muhammadiyah-green px-4 font-label text-label-md font-semibold text-white hover:bg-muhammadiyah-dark">Masuk kader</a>
            @endauth
        </div>
    </div>

    <nav aria-label="Navigasi portal" class="border-t border-light-outline-variant xl:hidden">
        <div class="mx-auto flex max-w-7xl gap-2 overflow-x-auto px-page-margin sm:px-6">
            @foreach ($publicNavItems as $item)
                <a href="{{ $item['url'] }}" @if ($active === $item['key']) aria-current="page" @endif class="inline-flex min-h-11 shrink-0 items-center border-b-2 px-2 font-label text-label-md {{ $active === $item['key'] ? 'border-muhammadiyah-green text-muhammadiyah-green' : 'border-transparent text-light-on-surface-variant hover:text-muhammadiyah-green' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
</header>
