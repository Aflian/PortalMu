@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<article>
    <div class="border-b border-[#DAE5DA] pb-5">
        <p class="text-[11px] font-bold uppercase tracking-[0.4px] text-[#006B3F]">Akses kader</p>
        <h1 class="mt-1 font-display text-[26px] font-bold leading-[32px] tracking-[-0.25px] text-[#181D19]">Masuk ke Portal</h1>
        <p class="mt-2 text-sm leading-5 text-[#3F4941]">Masuk atau ajukan akun kader persyarikatan.</p>
    </div>

    <div class="mt-5 grid grid-cols-2 rounded-md border border-[#BEC9BF] bg-[#F1F5EE] p-1" role="tablist" aria-label="Akses akun">
        <button type="button" id="login-tab" role="tab" aria-controls="login-panel" aria-selected="true" class="min-h-11 rounded-[6px] bg-[#006B3F] px-3 py-2.5 text-sm font-bold text-white transition-colors duration-[120ms] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2">Masuk</button>
        <button type="button" id="apply-tab" role="tab" aria-controls="apply-panel" aria-selected="false" tabindex="-1" class="min-h-11 rounded-[6px] px-3 py-2.5 text-sm font-bold text-[#3F4941] transition-colors duration-[120ms] hover:text-[#006B3F] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2">Ajukan Akun</button>
    </div>

    <section id="login-panel" role="tabpanel" aria-labelledby="login-tab" class="mt-5">
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="identity" class="mb-1 block text-xs font-bold text-[#181D19]">Email atau NBM</label>
                <input id="identity" name="identity" value="{{ old('identity') }}" required autocomplete="username" class="min-h-12 w-full rounded-[6px] border border-[#BEC9BF] bg-white px-3 py-3 text-sm text-[#181D19] outline-none transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20">
                @error('identity') <p class="mt-1 text-sm text-[#93000A]" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-xs font-bold text-[#181D19]">Kata sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="min-h-12 w-full rounded-[6px] border border-[#BEC9BF] bg-white px-3 py-3 text-sm text-[#181D19] outline-none transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20">
                @error('password') <p class="mt-1 text-sm text-[#93000A]" role="alert">{{ $message }}</p> @enderror
            </div>
            <label class="flex min-h-11 items-center gap-2 text-sm text-[#3F4941]"><input type="checkbox" name="remember" value="1" class="size-4 rounded-[6px] border-[#BEC9BF] text-[#006B3F]"> Ingat saya</label>
            <button type="submit" class="min-h-12 w-full rounded-[6px] bg-[#006B3F] px-4 py-3 text-sm font-bold text-white transition-colors duration-[120ms] hover:bg-[#004F2F] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2 active:bg-[#003D24]">Masuk</button>
        </form>
        <a href="{{ route('password.reset-link') }}" class="mt-4 flex min-h-11 items-center justify-center text-center text-sm font-semibold text-[#3F4941] transition-colors duration-[120ms] hover:text-[#006B3F] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2">Lupa kata sandi?</a>
    </section>

    <section id="apply-panel" role="tabpanel" aria-labelledby="apply-tab" class="mt-5" hidden>
        <p class="mb-4 text-sm text-[#3F4941]">Pengajuan akun baru menunggu persetujuan administrator.</p>
        <form method="POST" action="{{ route('register') }}" class="space-y-3">
            @csrf
            <div><label for="name" class="mb-1 block text-xs font-bold">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"></div>
            <div><label for="apply-email" class="mb-1 block text-xs font-bold">Email</label><input id="apply-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"></div>
            <div><label for="nbm" class="mb-1 block text-xs font-bold">NBM</label><input id="nbm" name="nbm" value="{{ old('nbm') }}" required class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"></div>
            <div><label for="whatsapp" class="mb-1 block text-xs font-bold">Nomor WhatsApp</label><input id="whatsapp" name="whatsapp_number" value="{{ old('whatsapp_number') }}" autocomplete="tel" class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"></div>
            <div><label for="ortom_id" class="mb-1 block text-xs font-bold">Unit</label><select id="ortom_id" name="ortom_id" required class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"><option value="">Pilih unit</option>@foreach (\App\Models\Ortom::query()->active()->orderBy('name')->get() as $ortom)<option value="{{ $ortom->id }}">{{ $ortom->name }}</option>@endforeach</select></div>
            <div><label for="apply-password" class="mb-1 block text-xs font-bold">Kata sandi</label><input id="apply-password" type="password" name="password" required autocomplete="new-password" class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"></div>
            <div><label for="password-confirmation" class="mb-1 block text-xs font-bold">Ulangi kata sandi</label><input id="password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="min-h-11 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-2.5 text-sm transition-colors duration-[120ms] focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20"></div>
            <button type="submit" class="min-h-12 w-full rounded-[6px] border border-[#006B3F] px-4 py-3 text-sm font-bold text-[#006B3F] transition-colors duration-[120ms] hover:bg-[#D5FADE] focus:outline-none focus:ring-2 focus:ring-[#006B3F] focus:ring-offset-2">Kirim pengajuan</button>
        </form>
    </section>
</article>
<script>
const tabs=[...document.querySelectorAll('[role="tab"]')];
function activateTab(index,focus=false){tabs.forEach((tab,i)=>{const active=i===index;tab.setAttribute('aria-selected',String(active));tab.tabIndex=active?0:-1;tab.classList.toggle('bg-[#006B3F]',active);tab.classList.toggle('text-white',active);tab.classList.toggle('text-[#3F4941]',!active);document.getElementById(tab.getAttribute('aria-controls')).hidden=!active});if(focus)tabs[index].focus()}
tabs.forEach((tab,index)=>{tab.addEventListener('click',()=>activateTab(index));tab.addEventListener('keydown',e=>{if(e.key==='ArrowRight'||e.key==='ArrowLeft'){e.preventDefault();activateTab((index+(e.key==='ArrowRight'?1:tabs.length-1))%tabs.length,true)}})});
@if ($errors->any() && old('name')) activateTab(1); @endif
</script>
@endsection
