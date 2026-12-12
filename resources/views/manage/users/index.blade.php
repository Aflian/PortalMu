<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 p-4 sm:p-8">
    <main class="mx-auto max-w-6xl space-y-8">
        <header class="flex items-center justify-between">
            <div><h1 class="text-2xl font-bold">Pengelolaan pengguna</h1><p class="mt-1 text-sm text-slate-600">Daftar akun dan pengajuan kader.</p>
<div class="mt-3 flex flex-wrap gap-2"><a class="rounded-lg px-3 py-1 text-sm underline" href="{{ route('manage.roles') }}">Matriks peran &amp; permission</a></div></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border px-4 py-2">Keluar</button></form>
        </header>

        @if (session('status'))<p class="rounded-lg bg-emerald-50 p-3 text-emerald-900" role="status">{{ session('status') }}</p>@endif

        <section class="rounded-2xl border bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Pengajuan akun menunggu</h2>
            @forelse ($pendingApplications as $application)
                <article class="mt-4 flex flex-wrap items-center justify-between gap-4 border-t pt-4">
                    <div><p class="font-semibold">{{ $application->name }}</p><p class="text-sm text-slate-600">{{ $application->email }} · {{ $application->nbm }} · {{ $application->ortom?->name }}</p></div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('manage.users.application', $application) }}">@csrf<input type="hidden" name="decision" value="approved"><button class="rounded-lg bg-emerald-800 px-3 py-2 text-white">Setujui & aktifkan</button></form>
                        <form method="POST" action="{{ route('manage.users.application', $application) }}">@csrf<input type="hidden" name="decision" value="rejected"><button class="rounded-lg border border-red-300 px-3 py-2 text-red-800">Tolak</button></form>
                    </div>
                </article>
            @empty
                <p class="mt-3 text-sm text-slate-600">Tidak ada pengajuan tertunda.</p>
            @endforelse
        </section>

        <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
            <h2 class="p-5 text-lg font-semibold">Akun terdaftar</h2>
            <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-100 text-slate-700"><tr><th class="p-3">Nama</th><th class="p-3">Email / NBM</th><th class="p-3">Unit</th><th class="p-3">Peran</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @foreach ($users as $user)
                    <tr class="border-t"><td class="p-3 font-medium">{{ $user->name }}</td><td class="p-3">{{ $user->email }}<br>{{ $user->nbm }}</td><td class="p-3">{{ $user->ortom?->name ?? '—' }}</td><td class="p-3">{{ $user->role?->display_name ?? $user->role?->name ?? '—' }}</td><td class="p-3">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="p-4">{{ $users->links() }}</div>
        </section>
    </main>
</body>
</html>
