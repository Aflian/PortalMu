<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aset & Wakaf | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Rekap agregat aset dan wakaf persyarikatan Muhammadiyah Bangkinang Kota.">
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
                <a href="{{ route('public.statistics') }}" class="hover:text-[#006837]">Data Kampar</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#006837]">Aset & Wakaf</p>
        <h1 class="font-display mt-2 text-3xl font-bold sm:text-4xl">Rekap aset persyarikatan</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Ringkasan agregat aset yang telah diverifikasi. Nomor sertifikat/BPKB dan nilai estimasi tidak ditampilkan di halaman publik.</p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Total aset terverifikasi</p><p class="mt-2 font-mono text-3xl font-semibold text-[#006837]">{{ number_format($summary['total_count']) }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Bidang tanah</p><p class="mt-2 font-mono text-3xl font-semibold text-[#0B5FA5]">{{ number_format($summary['tanah_count']) }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Gedung / bangunan</p><p class="mt-2 font-mono text-3xl font-semibold text-slate-900">{{ number_format($summary['gedung_count']) }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-600">Total luas tercatat</p><p class="mt-2 font-mono text-2xl font-semibold text-slate-900">{{ number_format($summary['total_area_m2'], 0, ',', '.') }} <span class="text-base font-sans text-slate-500">m²</span></p></div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Rekap per jenis aset</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Jenis</th><th class="px-3 py-3">Jumlah</th><th class="px-3 py-3">Luas (m²)</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @foreach ($summary['rows'] as $row)
                            <tr>
                                <td class="px-3 py-3 font-semibold">{{ $row['label'] }}</td>
                                <td class="px-3 py-3 font-mono">{{ number_format($row['total']) }}</td>
                                <td class="px-3 py-3 font-mono">{{ $row['area_m2'] > 0 ? number_format($row['area_m2'], 0, ',', '.') : '—' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Status wakaf/sertifikat</h2>
                <p class="mt-1 text-sm text-slate-600">Agregat status legalitas dari aset terverifikasi.</p>
                <div class="mt-5 space-y-4">
                    @php($wakafRows = [
                        ['label' => 'Bersertifikat', 'value' => $summary['wakaf_bersertifikat'], 'color' => '#006837'],
                        ['label' => 'Dalam proses', 'value' => $summary['wakaf_proses'], 'color' => '#D4AF37'],
                        ['label' => 'Belum wakaf/bersertifikat', 'value' => $summary['wakaf_belum'], 'color' => '#94A3B8'],
                    ])
                    @php($maxWakaf = max(1, $summary['total_count']))
                    @foreach ($wakafRows as $row)
                        <div>
                            <div class="flex items-center justify-between text-sm"><span class="font-medium text-slate-700">{{ $row['label'] }}</span><span class="font-mono text-slate-900">{{ number_format($row['value']) }}</span></div>
                            <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full" style="width: {{ ($row['value'] / $maxWakaf) * 100 }}%; background: {{ $row['color'] }}"></div></div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-5 text-xs text-slate-500">Detail nomor sertifikat/BPKB dan nilai aset dikelola internal oleh pengurus berwenang.</p>
            </section>
        </div>
    </main>
</body>
</html>
