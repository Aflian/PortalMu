@extends('layouts.manage')
@section('title', 'Lokasi AUM')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <p class="text-sm font-bold text-[#0B5FA5]">Pemetaan AUM</p>
        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Lokasi AUM</h1>
        <p class="mt-2 text-sm text-slate-600">Kelola titik lokasi amal usaha Muhammadiyah. Lokasi baru tampil di peta publik setelah diverifikasi.</p>
    </div>
    @if ($user->hasPermission('aum.kelola'))
        <a href="{{ route('manage.aum.create') }}" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#064E3B]">+ Tambah lokasi</a>
    @endif
</header>

<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Nama</th><th class="px-3 py-3">Jenis</th><th class="px-3 py-3">Ortom</th><th class="px-3 py-3">Kelurahan</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($locations as $location)
                <tr>
                    <td class="px-3 py-3 font-semibold">{{ $location->name }}<div class="mt-1 text-xs font-normal text-slate-500">{{ $location->address ?: 'Alamat belum diisi' }}</div></td>
                    <td class="px-3 py-3">{{ $categories[$location->aum_category] ?? $location->aum_category }}</td>
                    <td class="px-3 py-3">{{ $location->ortom?->name ?? '—' }}</td>
                    <td class="px-3 py-3">{{ $location->kelurahan ?: '—' }}</td>
                    <td class="px-3 py-3">
                        @if ($location->is_verified)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">Terverifikasi</span>
                        @else
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800">Menunggu verifikasi</span>
                        @endif
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex flex-wrap gap-2">
                            @if ($user->hasPermission('aum.kelola'))
                                <a href="{{ route('manage.aum.edit', $location) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">Ubah</a>
                            @endif
                            @if ($user->hasPermission('aum.verifikasi') && ! $location->is_verified)
                                <form method="POST" action="{{ route('manage.aum.verify', $location) }}">@csrf<button class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white">Verifikasi</button></form>
                            @endif
                            @if ($user->hasPermission('aum.verifikasi') && $location->is_verified)
                                <form method="POST" action="{{ route('manage.aum.reject', $location) }}">@csrf<button class="rounded-lg border border-amber-300 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-50">Cabut</button></form>
                            @endif
                            @if ($user->hasPermission('aum.kelola'))
                                <form method="POST" action="{{ route('manage.aum.destroy', $location) }}" onsubmit="return confirm('Hapus lokasi ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada lokasi AUM.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $locations->links() }}</div>
</section>
@endsection
