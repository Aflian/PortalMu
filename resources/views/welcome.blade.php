<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Portal Muhammadiyah Bangkinang Kota') }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap');
        :root { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex items-center justify-center p-6">
    <main class="w-full max-w-4xl rounded-3xl border border-slate-200 bg-white p-8 shadow-sm sm:p-12">
        <p class="text-sm font-semibold uppercase tracking-wider text-emerald-800">PCM Bangkinang Kota</p>
        <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Portal Berita Muhammadiyah</h1>
        <p class="mt-4 max-w-2xl text-slate-600">Pusat berita, kegiatan, informasi Amal Usaha Muhammadiyah, dan layanan dakwah Bangkinang Kota.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('login') }}" class="inline-flex rounded-xl bg-emerald-800 px-5 py-3 font-semibold text-white hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Masuk / Ajukan Akun</a>
        </div>
    </main>
</body>
</html>
