<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kampar | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Ringkasan agregat warga/simpatisan dan kader Muhammadiyah di Kampar.">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        .font-mono { font-family: "Source Code Pro", monospace; }
        a:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
    </style>
</head>
<body class="min-h-screen">
    <header class="border-b border-[#BEC9BF]/60 bg-white/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#006837] text-sm font-bold text-white">M</span>
                <span class="leading-tight"><span class="block text-sm font-bold text-[#006837]">Muhammadiyah</span><span class="block text-xs text-slate-600">Bangkinang Kota</span></span>
            </a>
            <nav class="flex flex-wrap items-center gap-4 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}" class="hover:text-[#006837]">Beranda</a>
                <a href="{{ route('public.map') }}" class="hover:text-[#006837]">Peta AUM</a>
                <a href="{{ route('public.agenda') }}" class="hover:text-[#006837]">Agenda</a>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#006837]">Data Kampar</p>
        <h1 class="font-display mt-2 text-3xl font-bold sm:text-4xl">Warga & kader Muhammadiyah</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Angka agregat dari laporan semesteran yang telah diverifikasi. Halaman ini tidak menampilkan data pribadi individu.</p>
        @if ($summary['period_label'])
            <p class="mt-3 text-sm text-slate-500">Periode terakhir terverifikasi: <span class="font-semibold text-slate-700">{{ $summary['period_label'] }}</span>@if($summary['verified_at']) • diperbarui {{ $summary['verified_at'] }}@endif</p>
        @endif

        @php($wargaTotal = $summary['warga_male'] + $summary['warga_female'])
        @php($kaderTotal = $summary['kader_male'] + $summary['kader_female'])
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Total warga/simpatisan</p><p class="mt-2 font-mono text-3xl font-semibold text-[#006837]">{{ number_format($wargaTotal) }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Total kader ber-NBM</p><p class="mt-2 font-mono text-3xl font-semibold text-[#0B5FA5]">{{ number_format($kaderTotal) }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Warga L / P</p><p class="mt-2 text-xl font-bold text-slate-900">{{ number_format($summary['warga_male']) }} <span class="text-slate-400">/</span> {{ number_format($summary['warga_female']) }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Kader L / P</p><p class="mt-2 text-xl font-bold text-slate-900">{{ number_format($summary['kader_male']) }} <span class="text-slate-400">/</span> {{ number_format($summary['kader_female']) }}</p></div>
        </div>

        <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Rekap per Ortom</h2>
            <p class="mt-1 text-sm text-slate-600">Menampilkan total angka dari seluruh laporan yang sudah diverifikasi.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Ortom</th><th class="px-3 py-3">Warga/simpatisan</th><th class="px-3 py-3">Kader ber-NBM</th><th class="px-3 py-3">Komposisi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse ($summary['rows'] as $row)
                        @php($max = max(1, collect($summary['rows'])->max(fn($r) => $r['warga'] + $r['kader'])))
                        @php($total = $row['warga'] + $row['kader'])
                        <tr>
                            <td class="px-3 py-3"><span class="inline-flex items-center gap-2 font-semibold"><span class="h-2.5 w-2.5 rounded-full" style="background: {{ $row['color'] }}"></span>{{ $row['name'] }}</span></td>
                            <td class="px-3 py-3 font-mono">{{ number_format($row['warga']) }}</td>
                            <td class="px-3 py-3 font-mono">{{ number_format($row['kader']) }}</td>
                            <td class="px-3 py-3">
                                <div class="h-2.5 w-full max-w-xs overflow-hidden rounded-full bg-slate-100" aria-label="Total {{ number_format($total) }}">
                                    <div class="h-full rounded-full" style="width: {{ ($total / $max) * 100 }}%; background: {{ $row['color'] }}"></div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-8 text-center text-slate-500">Belum ada laporan terverifikasi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
