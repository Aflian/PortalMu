@extends('layouts.manage')
@section('title', 'Inventaris Aset')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <p class="text-sm font-bold text-[#0B5FA5]">Aset & wakaf</p>
        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Inventaris aset persyarikatan</h1>
        <p class="mt-2 text-sm text-slate-600">Nomor sertifikat/BPKB dan nilai estimasi hanya untuk panel internal berwenang. Rekap publik hanya menampilkan agregat.</p>
    </div>
    @if ($user->hasPermission('aset.kelola'))
        <a href="{{ route('manage.assets.create') }}" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#064E3B]">+ Tambah aset</a>
    @endif
</header>

<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Aset</th><th class="px-3 py-3">Ortom</th><th class="px-3 py-3">Jenis</th><th class="px-3 py-3">Wakaf</th><th class="px-3 py-3">Verifikasi</th><th class="px-3 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($assets as $asset)
                <tr>
                    <td class="px-3 py-3">
                        <div class="font-semibold">{{ $asset->name }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ $asset->aumLocation?->name ?? 'Tanpa tautan lokasi AUM' }}</div>
                        @if ($asset->certificate_number)<div class="mt-1 text-xs text-amber-700">No. sertifikat/BPKB: {{ $asset->certificate_number }}</div>@endif
                        @if ($asset->estimated_value !== null)<div class="mt-1 text-xs text-slate-500">Nilai estimasi: Rp {{ number_format((float) $asset->estimated_value, 0, ',', '.') }}</div>@endif
                    </td>
                    <td class="px-3 py-3">{{ $asset->ortom?->name ?? '—' }}</td>
                    <td class="px-3 py-3">{{ $types[$asset->asset_type] ?? $asset->asset_type }}</td>
                    <td class="px-3 py-3">{{ $wakafStatuses[$asset->wakaf_status] ?? $asset->wakaf_status }}</td>
                    <td class="px-3 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $asset->is_verified ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">{{ $asset->is_verified ? 'Terverifikasi' : 'Menunggu' }}</span>
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex flex-wrap gap-2">
                            @if ($user->hasPermission('aset.kelola') && ($user->hasAnyPermission(['berita.moderasi','ortom.kelola','aset.verifikasi']) || $asset->ortom_id === $user->ortom_id))
                                <a href="{{ route('manage.assets.edit', $asset) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">Ubah</a>
                                <form method="POST" action="{{ route('manage.assets.destroy', $asset) }}" onsubmit="return confirm('Hapus aset ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button></form>
                            @endif
                            @if ($user->hasPermission('aset.verifikasi'))
                                @if (! $asset->is_verified)
                                    <form method="POST" action="{{ route('manage.assets.verify', $asset) }}">@csrf<button class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white">Verifikasi</button></form>
                                @else
                                    <form method="POST" action="{{ route('manage.assets.reject', $asset) }}">@csrf<button class="rounded-lg border border-amber-300 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-50">Cabut</button></form>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada data aset.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $assets->links() }}</div>
</section>
@endsection
