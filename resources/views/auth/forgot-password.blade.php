<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi — {{ config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex items-center justify-center p-4">
    <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('login') }}" class="text-sm text-slate-600 hover:text-slate-900">← Kembali ke login</a>
        <h1 class="mt-5 text-2xl font-bold">Lupa kata sandi</h1>
        <p class="mt-2 text-sm text-slate-600">Masukkan email atau NBM Anda. Jika terdaftar, tautan reset akan dikirim ke email.</p>

        <form method="POST" action="{{ route('password.reset-request') }}" class="mt-6 space-y-4">
            @csrf
            <label for="identity" class="mb-1 block text-sm font-medium">Email atau NBM</label>
            <input id="identity" name="identity" value="{{ old('identity') }}" required autocomplete="off" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
            @error('identity') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
            <button class="w-full rounded-xl bg-emerald-800 px-4 py-3 font-semibold text-white hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Kirim Tautan Reset</button>
        </form>
    </main>
</body>
</html>
