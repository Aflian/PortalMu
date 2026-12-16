<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Berkas terlalu besar — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    @include('components.gtm-head')
    @include('components.adsense-head')
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F8FAFC] p-4">
    @include('components.gtm-body')
    <div class="w-full max-w-md">
        <x-notification type="error">
            Berkas yang Anda unggah <strong>terlalu besar</strong> atau tidak sesuai kriteria.
            Batas server: maksimal {{ $uploadMax }} per berkas dan total pengiriman {{ $postMax }} (gambar: jpg, jpeg, png, webp).
        </x-notification>
        <div class="rounded-[12px] border border-[#BEC9BF] bg-white p-6 sm:p-8">
            <img src="{{ asset('images/template/logo.png') }}" alt="Logo Muhammadiyah Bangkinang Kota" class="size-12 rounded-sm bg-white object-contain ring-1 ring-[#BEC9BF]" width="48" height="48">
            <h1 class="mt-4 font-display text-2xl font-bold tracking-[-0.5px] text-[#181D19]">Unggahan ditolak</h1>
            <p class="mt-2 text-sm leading-6 text-[#3F4941]">
                Permintaan melebihi batas ukuran yang diizinkan server, sehingga data yang Anda kirim tidak dapat diproses.
                Kompres gambar terlebih dahulu, lalu coba lagi — isian form sebelumnya mungkin sudah tidak tersimpan.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ url()->previous() ?: route('home') }}" class="inline-flex min-h-11 items-center rounded-[6px] bg-[#006837] px-4 text-sm font-semibold text-white transition-colors duration-[120ms] hover:bg-[#00562D] focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#006837]">Kembali ke halaman sebelumnya</a>
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center rounded-[6px] border border-[#BEC9BF] px-4 text-sm font-semibold text-[#3F4941] transition-colors duration-[120ms] hover:border-[#006B3F] hover:text-[#006B3F] focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#006837]">Ke beranda</a>
            </div>
        </div>
    </div>
</body>
</html>
