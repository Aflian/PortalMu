<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex items-center justify-center p-4">
    <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('home') }}" class="text-sm text-slate-600 hover:text-slate-900">← Kembali ke beranda</a>
        <h1 class="mt-5 text-2xl font-bold">Masuk akun kader</h1>
        <p class="mt-2 text-sm text-slate-600">Gunakan email atau Nomor Baku Muhammadiyah.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="identity" class="mb-1 block text-sm font-medium">Email atau NBM</label>
                <input id="identity" name="identity" value="{{ old('identity') }}" required autocomplete="username" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
                @error('identity') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Kata sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/20">
                @error('password') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya</label>
            <button class="w-full rounded-xl bg-emerald-800 px-4 py-3 font-semibold text-white hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Masuk</button>
        </form>

        <a href="{{ route('password.reset-request') }}" class="mt-4 block text-center text-sm text-slate-600 hover:text-emerald-800">Lupa kata sandi?</a>

        <div class="my-6 border-t border-slate-200"></div>
        <h2 class="text-lg font-semibold">Ajukan akun</h2>
        <p class="mt-1 text-sm text-slate-600">Akun baru menunggu persetujuan administrator.</p>
        <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-3">
            @csrf
            <label class="sr-only" for="name">Nama lengkap</label>
            <input id="name" name="name" placeholder="Nama lengkap" required autocomplete="name" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <label class="sr-only" for="apply-email">Email</label>
            <input id="apply-email" type="email" name="email" placeholder="Email" required autocomplete="email" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <label class="sr-only" for="nbm">NBM</label>
            <input id="nbm" name="nbm" placeholder="NBM" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <label class="sr-only" for="whatsapp">Nomor WhatsApp</label>
            <input id="whatsapp" name="whatsapp_number" placeholder="Nomor WhatsApp" autocomplete="tel" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <label for="ortom_id" class="block text-sm font-medium">Unit</label>
            <select id="ortom_id" name="ortom_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
                <option value="">Pilih unit</option>
                @foreach (\App\Models\Ortom::query()->active()->orderBy('name')->get() as $ortom)
                    <option value="{{ $ortom->id }}">{{ $ortom->name }}</option>
                @endforeach
            </select>
                        <label class="sr-only" for="apply-password">Kata sandi</label>
            <input id="apply-password" type="password" name="password" placeholder="Kata sandi (min. 8 karakter)" required autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <label class="sr-only" for="password-confirmation">Ulangi kata sandi</label>
            <input id="password-confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <button class="w-full rounded-xl border border-emerald-800 px-4 py-3 font-semibold text-emerald-900 hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Kirim pengajuan</button>
        </form>
    </main>
</body>
</html>
