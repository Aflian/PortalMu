@props(['type' => 'error'])
@php
    $styles = [
        'error' => ['role' => 'alert', 'icon' => 'M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z', 'title' => 'Terjadi kesalahan'],
        'success' => ['role' => 'status', 'icon' => 'M20 6 9 17l-5-5', 'title' => 'Berhasil'],
    ];
    $style = $styles[$type] ?? $styles['error'];
@endphp
<div data-notification="{{ $type }}" role="{{ $style['role'] }}" aria-live="{{ $type === 'success' ? 'polite' : 'assertive' }}"
     class="anim-enter mb-5 flex items-start gap-3 rounded-lg border px-4 py-3 text-sm font-semibold {{ $type === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-red-200 bg-red-50 text-red-800' }}">
    <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="{{ $style['icon'] }}"/>
        @if ($type !== 'success')<path d="M12 8h.01"/>@endif
    </svg>
    <div class="min-w-0 flex-1">
        <p class="font-extrabold">{{ $style['title'] }}</p>
        <div class="mt-0.5 font-medium">{{ $slot }}</div>
    </div>
    <button type="button" onclick="this.closest('[data-notification]').remove()" class="shrink-0 rounded p-0.5 hover:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-2" aria-label="Tutup notifikasi">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
</div>
<script>
    (function () {
        var box = document.currentScript.previousElementSibling;
        if (!box || !box.hasAttribute('data-notification')) return;
        setTimeout(function () { box.remove(); }, 8000);
    })();
</script>
