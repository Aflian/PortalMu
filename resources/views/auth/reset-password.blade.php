@extends('layouts.auth')
@section('title', 'Atur Ulang Kata Sandi')
@section('content')
<article class="rounded-[12px] border border-[#BEC9BF] bg-white p-6 sm:p-8">
    <p class="text-[11px] font-bold uppercase tracking-wide text-[#006B3F]">Pemulihan akun</p>
    <h1 class="mt-1 font-display text-2xl font-bold text-[#181D19]">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm leading-5 text-[#3F4941]">Gunakan kata sandi baru untuk melanjutkan masuk.</p>
    <form method="POST" action="{{ route('password.reset.store', ['token' => $token]) }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="password" class="mb-1.5 block text-xs font-bold text-[#181D19]">Kata sandi baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="min-h-12 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-3 text-sm outline-none focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20">
            @error('password') <p class="mt-1 text-sm font-semibold text-[#93000A]" role="alert">{{ $message }}</p> @enderror
        </div>
        @if ($errors->any())<x-notification>{{ $errors->first() }}</x-notification>@endif
        <div>
            <label for="password-confirmation" class="mb-1.5 block text-xs font-bold text-[#181D19]">Ulangi kata sandi</label>
            <input id="password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="min-h-12 w-full rounded-[6px] border border-[#BEC9BF] px-3 py-3 text-sm outline-none focus:border-[#006B3F] focus:ring-2 focus:ring-[#006B3F]/20">
        </div>
        <button type="submit" class="min-h-12 w-full rounded-[6px] bg-[#006B3F] px-4 py-3 text-sm font-bold text-white hover:bg-[#004F2F]">Simpan kata sandi</button>
    </form>
</article>
@endsection
