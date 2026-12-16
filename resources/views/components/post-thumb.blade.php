@props([
    'post',
    'alt' => '',
    'loading' => null,
    'fetchpriority' => null,
    'width' => 640,
    'height' => 400,
    'compact' => false,
    'label' => null,
])

@php
    $title = trim((string) ($post->title ?? ''));
    $letter = mb_substr(ltrim($title, " \t\n\r\0\x0B\"'“”‘’(-–—.:"), 0, 1);
    $initial = $letter !== '' ? mb_strtoupper($letter) : 'M';

    $eyebrow = $label
        ?: ($post->relationLoaded('category') ? $post->category?->name : null)
        ?: ($post->relationLoaded('ortom') ? $post->ortom?->name : null)
        ?: 'Warta Muhammadiyah';
@endphp

@if ($post->thumbnail_path)
    <img
        src="{{ \Illuminate\Support\Facades\Storage::url($post->thumbnail_path) }}"
        alt="{{ $alt }}"
        width="{{ $width }}"
        height="{{ $height }}"
        @if ($loading) loading="{{ $loading }}" @endif
        @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
        {{ $attributes }}
    >
@else
    <div {{ $attributes->class(['relative flex h-full w-full flex-col overflow-hidden bg-gradient-to-br from-[#064E3B] via-[#006B3F] to-[#0B3B2E] text-white']) }} @if ($alt !== '') role="img" aria-label="{{ $alt }}" @else aria-hidden="true" @endif>
        <span class="pointer-events-none absolute -bottom-5 -right-2 select-none font-display text-[6.5rem] font-bold leading-none text-white/10" aria-hidden="true">{{ $initial }}</span>
        @if ($compact)
            <span class="relative z-10 m-auto font-display text-3xl font-bold leading-none" aria-hidden="true">{{ $initial }}</span>
        @else
            <span class="relative z-10 flex items-center gap-1.5 px-3 pt-2.5 font-label text-[10px] font-bold uppercase tracking-wider text-amber-200">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-amber-300" aria-hidden="true"></span>
                <span class="truncate">{{ $eyebrow }}</span>
            </span>
            <div class="relative z-10 mt-auto flex items-end justify-between gap-2 p-3 pt-2">
                <span class="font-display text-4xl font-bold leading-none sm:text-5xl" aria-hidden="true">{{ $initial }}</span>
                <span class="text-right font-label text-[9px] font-semibold uppercase tracking-[0.14em] text-emerald-50/80" aria-hidden="true">Warta<br>Muhammadiyah</span>
            </div>
        @endif
    </div>
@endif
