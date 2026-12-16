@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
@php
    $field = 'min-h-12 w-full rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2.5 text-sm text-[#181D19] outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-500/20';
    $label = 'mb-1.5 block text-xs font-bold text-slate-700';
    $tab = 'min-h-11 rounded-full px-3 py-2.5 text-sm font-bold text-slate-600 transition hover:text-emerald-700 aria-selected:bg-gradient-to-r aria-selected:from-emerald-600 aria-selected:to-teal-600 aria-selected:text-white aria-selected:shadow focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2';
    $isApply = $errors->any() && old('name');
@endphp
<article>
    <header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-700 to-teal-600 p-6 text-white shadow-lg shadow-emerald-900/20">
        <div class="absolute -right-10 -top-12 h-36 w-36 rounded-full bg-amber-300/30" aria-hidden="true"></div>
        <div class="relative">
            <p class="inline-flex rounded-full bg-amber-300 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-emerald-950">Akses kader</p>
            <h1 class="mt-3 font-display text-[28px] font-bold leading-[34px]">Masuk ke Portal</h1>
            <p class="mt-1.5 text-sm leading-5 text-emerald-50">Masuk atau ajukan akun kader persyarikatan.</p>
        </div>
    </header>

    <div class="mt-5 grid grid-cols-2 gap-1 rounded-full bg-emerald-50 p-1 ring-1 ring-emerald-200" role="tablist" aria-label="Akses akun">
        <button type="button" id="login-tab" role="tab" aria-controls="login-panel" aria-selected="true" class="{{ $tab }}">Masuk</button>
        <button type="button" id="apply-tab" role="tab" aria-controls="apply-panel" aria-selected="false" tabindex="-1" class="{{ $tab }}">Ajukan Akun</button>
    </div>

    <section id="login-panel" role="tabpanel" aria-labelledby="login-tab" class="mt-5">
        @if ($errors->any() && ! $isApply)
            <x-notification>{{ $errors->first() }}</x-notification>
        @endif
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="identity" class="{{ $label }}">Email atau NBM</label>
                <input id="identity" name="identity" value="{{ old('identity') }}" required autocomplete="username" class="{{ $field }}">
                @error('identity') <p class="mt-1 text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="{{ $label }}">Kata sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="{{ $field }}">
                @error('password') <p class="mt-1 text-sm text-rose-700" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap items-center justify-between gap-x-3">
                <label class="flex min-h-11 items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="size-4 accent-emerald-600"> Ingat saya</label>
                <a href="{{ route('password.reset-link') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-emerald-700 hover:underline">Lupa kata sandi?</a>
            </div>
            <button type="submit" class="min-h-12 w-full rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/20 transition hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">Masuk</button>
        </form>
    </section>

    <section id="apply-panel" role="tabpanel" aria-labelledby="apply-tab" class="mt-5" hidden>
        <p class="mb-4 rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200">Pengajuan akun baru menunggu persetujuan administrator.</p>
        @if ($isApply)
            <x-notification>{{ $errors->first() }}</x-notification>
        @endif
        <form method="POST" action="{{ route('register') }}" class="space-y-3">
            @csrf
            <div><label for="name" class="{{ $label }}">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="{{ $field }}"></div>
            <div><label for="apply-email" class="{{ $label }}">Email</label><input id="apply-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="{{ $field }}"></div>
            <div><label for="nbm" class="{{ $label }}">NBM</label><input id="nbm" name="nbm" value="{{ old('nbm') }}" required class="{{ $field }}"></div>
            <div><label for="whatsapp" class="{{ $label }}">Nomor WhatsApp</label><input id="whatsapp" name="whatsapp_number" value="{{ old('whatsapp_number') }}" autocomplete="tel" class="{{ $field }}"></div>
            <div>
                <label for="ortom_id" class="{{ $label }}">Unit</label>
                <select id="ortom_id" name="ortom_id" required class="{{ $field }}">
                    <option value="">Pilih unit</option>
                    @foreach (\App\Models\Ortom::query()->active()->orderBy('name')->get() as $ortom)
                        <option value="{{ $ortom->id }}" @selected(old('ortom_id') == $ortom->id)>{{ $ortom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label for="apply-password" class="{{ $label }}">Kata sandi</label><input id="apply-password" type="password" name="password" required autocomplete="new-password" class="{{ $field }}"></div>
            <div><label for="password-confirmation" class="{{ $label }}">Ulangi kata sandi</label><input id="password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="{{ $field }}"></div>
            <button type="submit" class="min-h-12 w-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500 px-4 py-3 text-sm font-bold text-emerald-950 shadow-lg shadow-amber-900/15 transition hover:brightness-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-600 focus-visible:ring-offset-2">Kirim pengajuan</button>
        </form>
    </section>
</article>
<script>
const tabs = [...document.querySelectorAll('[role="tab"]')];
function activateTab(index, focus = false) {
    tabs.forEach((tab, i) => {
        const active = i === index;
        tab.setAttribute('aria-selected', String(active));
        tab.tabIndex = active ? 0 : -1;
        document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
    });
    if (focus) tabs[index].focus();
}
tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(index));
    tab.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
            e.preventDefault();
            activateTab((index + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length, true);
        }
    });
});
@if ($isApply) activateTab(1); @endif
</script>
@endsection
