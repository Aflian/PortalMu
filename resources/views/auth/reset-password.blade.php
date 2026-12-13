<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Kata Sandi — {{ config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex items-center justify-center p-4">
    <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold">Atur ulang kata sandi</h1>
        <p class="mt-2 text-sm text-slate-600">Pilih kata sandi baru (minimal 8 karakter).</p>

        <form method="POST" action="{{ route('password.reset.store', ['token' => $token]) }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label for="password" class="mb-1 block text-sm font-medium">Kata sandi baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            @error('password') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
            <label for="password-confirmation" class="mb-1 block text-sm font-medium">Ulangi kata sandi</label>
            <input id="password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
            <button class="w-full rounded-xl bg-emerald-800 px-4 py-3 font-semibold text-white">Simpan Kata Sandi</button>
        </form>
    </main>
</body>
</html>
