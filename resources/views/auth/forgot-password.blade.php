@extends('layouts.auth')
@section('title', 'Lupa Kata Sandi')
@section('content')
<article class="rounded-[12px] border border-[#BEC9BF] bg-white p-6 sm:p-8">
    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-[#3F4941] underline underline-offset-4 hover:text-[#006B3F]">Kembali ke login</a>
    <p class="mt-5 text-[11px] font-bold uppercase tracking-wide text-[#006B3F]">Pemulihan akun</p>
    <h1 class="mt-1 font-display text-2xl font-bold text-[#181D19]">Lupa kata sandi</h1>
    <p class="mt-2 text-sm leading-5 text-[#3F4941]">Masukkan email atau NBM. Jika akun dapat dipulihkan, instruksi akan dikirimkan.</p>
    <form method="POST" action="{{ route('password.reset-request') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="identity" class="mb-1.5 block text-xs font-bold text-[#181D19]">Email atau NBM</label>
            <input id="identity" name="identity" value="{{ old('identity') }}" required autocomplete="username" class="min-h-12 w-full rounded-[6px] border border-[#BEC9BF] bg-white px-3 py-3 text-sm text-[#181D19] outline-none focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20">
            @error('identity') <p class="mt-1 text-sm font-semibold text-[#93000A]" role="alert">{{ $message }}</p> @enderror
        </div>
        @if ($errors->has('identity'))<x-notification>{{ $errors->first('identity') }}</x-notification>@endif
        <button type="submit" class="min-h-12 w-full rounded-[6px] bg-[#006B3F] px-4 py-3 text-sm font-bold text-white hover:bg-[#004F2F]">Kirim tautan reset</button>
    </form>
</article>
@endsection
