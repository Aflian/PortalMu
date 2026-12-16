<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kampar | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Ringkasan agregat warga/simpatisan dan kader Muhammadiyah di Kampar.">
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @include('components.portal-theme')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Instrument Sans", sans-serif; background: #F6FBF4; color: #181D19; }
        .font-display { font-family: "Playfair Display", serif; }
        .font-mono { font-family: "Source Code Pro", monospace; }
        a:focus-visible, button:focus-visible { outline: 2px solid #006B3F; outline-offset: 2px; }
        @media (prefers-reduced-motion: no-preference) {
            .reveal { opacity: 0; transform: translateY(14px); animation: reveal .5s cubic-bezier(.22,.61,.36,1) forwards; }
            .reveal-1 { animation-delay: .05s; } .reveal-2 { animation-delay: .12s; } .reveal-3 { animation-delay: .19s; }
            .stat-card:hover { transform: translateY(-2px); }
        }
        @keyframes reveal { to { opacity: 1; transform: none; } }
        .stat-card { transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    </style>
    @include('components.gtm-head')
    @include('components.adsense-head')
</head>
<body class="min-h-screen">
    @include('components.gtm-body')
    <x-public-header active="statistics" />
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        @php($wargaMale = $summary['warga_male'] ?? 0)
        @php($wargaFemale = $summary['warga_female'] ?? 0)
        @php($kaderMale = $summary['kader_male'] ?? 0)
        @php($kaderFemale = $summary['kader_female'] ?? 0)
        @php($rows = $summary['rows'] ?? [])
        @php($wargaTotal = $wargaMale + $wargaFemale)
        @php($kaderTotal = $kaderMale + $kaderFemale)

        <section class="reveal reveal-1 relative overflow-hidden rounded-3xl bg-[#064E3B] px-6 py-10 text-white sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#006837] opacity-50 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-[#D4AF37] opacity-15 blur-3xl" aria-hidden="true"></div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#9FE3BC]">Data Kampar</p>
            <h1 class="font-display mt-3 max-w-2xl text-3xl font-bold leading-tight sm:text-5xl">Warga &amp; kader Muhammadiyah</h1>
            <p class="mt-4 max-w-xl text-sm text-emerald-50/85 sm:text-base">Angka agregat dari laporan semesteran yang telah diverifikasi. Halaman ini tidak menampilkan data pribadi individu.</p>
            @if ($summary['period_label'])
                <p class="mt-6 inline-flex flex-wrap items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-emerald-50 ring-1 ring-inset ring-white/15">
                    <svg class="h-4 w-4 text-[#F3D57A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                    {{ $summary['period_label'] }}@if($summary['verified_at'])<span class="font-normal text-emerald-100/70">• diperbarui {{ $summary['verified_at'] }}</span>@endif
                </p>
            @endif
        </section>

        <div class="reveal reveal-2 mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-[#006837]/40 hover:shadow-md">
                <p class="text-sm font-semibold text-slate-600">Total warga/simpatisan</p>
                <p class="mt-2 font-mono text-3xl font-semibold text-[#006837]">{{ number_format($wargaTotal) }}</p>
                <p class="mt-2 font-mono text-[11px] text-slate-500">{{ number_format($wargaMale) }} laki-laki • {{ number_format($wargaFemale) }} perempuan</p>
            </div>
            <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-[#0B5FA5]/40 hover:shadow-md">
                <p class="text-sm font-semibold text-slate-600">Total kader ber-NBM</p>
                <p class="mt-2 font-mono text-3xl font-semibold text-[#0B5FA5]">{{ number_format($kaderTotal) }}</p>
                <p class="mt-2 font-mono text-[11px] text-slate-500">{{ number_format($kaderMale) }} laki-laki • {{ number_format($kaderFemale) }} perempuan</p>
            </div>
            <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-[#006837]/40 hover:shadow-md">
                <p class="text-sm font-semibold text-slate-600">Komposisi warga</p>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ number_format($wargaMale) }} laki-laki, {{ number_format($wargaFemale) }} perempuan">
                    <div class="h-full bg-[#006837]" style="width: {{ $wargaTotal > 0 ? round($wargaMale / $wargaTotal * 100) : 0 }}%"></div>
                </div>
                <p class="mt-2 font-mono text-[11px] text-slate-500">{{ $wargaTotal > 0 ? round($wargaMale / $wargaTotal * 100) : 0 }}% laki-laki</p>
            </div>
            <div class="stat-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-[#0B5FA5]/40 hover:shadow-md">
                <p class="text-sm font-semibold text-slate-600">Komposisi kader</p>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ number_format($kaderMale) }} laki-laki, {{ number_format($kaderFemale) }} perempuan">
                    <div class="h-full bg-[#0B5FA5]" style="width: {{ $kaderTotal > 0 ? round($kaderMale / $kaderTotal * 100) : 0 }}%"></div>
                </div>
                <p class="mt-2 font-mono text-[11px] text-slate-500">{{ $kaderTotal > 0 ? round($kaderMale / $kaderTotal * 100) : 0 }}% laki-laki</p>
            </div>
        </div>

        <section class="reveal reveal-3 mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="font-display text-xl font-bold text-slate-900 sm:text-2xl">Rekap per Ortom</h2>
                <p class="text-sm text-slate-600">Total angka dari seluruh laporan terverifikasi.</p>
            </div>
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Ortom</th><th class="px-3 py-3 text-right">Warga/simpatisan</th><th class="px-3 py-3 text-right">Kader ber-NBM</th><th class="px-3 py-3">Proporsi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse ($rows as $row)
                        @php($max = max(1, collect($rows)->max(fn($r) => $r['warga'] + $r['kader'])))
                        @php($total = $row['warga'] + $row['kader'])
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-3 py-3"><span class="inline-flex items-center gap-2 font-semibold text-slate-800"><span class="h-2.5 w-2.5 rounded-full" style="background: {{ $row['color'] }}"></span>{{ $row['name'] }}</span></td>
                            <td class="px-3 py-3 text-right font-mono">{{ number_format($row['warga']) }}</td>
                            <td class="px-3 py-3 text-right font-mono">{{ number_format($row['kader']) }}</td>
                            <td class="px-3 py-3">
                                <div class="h-2.5 w-full max-w-xs overflow-hidden rounded-full bg-slate-100" role="img" aria-label="Total {{ number_format($total) }}">
                                    <div class="h-full rounded-full transition-all duration-500" style="width: {{ ($total / $max) * 100 }}%; background: {{ $row['color'] }}"></div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-10 text-center text-slate-500">Belum ada laporan terverifikasi. Rekap akan tampil setelah laporan semesteran diverifikasi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <x-public-footer />
    @include('components.page-loader')
</body>
</html>
