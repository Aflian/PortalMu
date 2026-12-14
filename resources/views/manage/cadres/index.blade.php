@extends('layouts.manage')
@section('title', 'Data Kader (Internal)')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <p class="text-sm font-bold text-[#0B5FA5]">Data internal</p>
        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Data kader ber-NBM</h1>
        <p class="mt-2 text-sm text-slate-600">Data ini bersifat internal. Tidak ditampilkan di endpoint/halaman publik.</p>
    </div>
    <a href="{{ route('manage.cadres.create') }}" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-[#064E3B]">+ Tambah kader</a>
</header>

<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead><tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500"><th class="px-3 py-3">Nama</th><th class="px-3 py-3">NBM</th><th class="px-3 py-3">Ortom</th><th class="px-3 py-3">Jabatan</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($cadres as $cadre)
                <tr>
                    <td class="px-3 py-3 font-semibold">{{ $cadre->full_name }} <span class="text-xs font-normal text-slate-500">({{ $cadre->gender }})</span></td>
                    <td class="px-3 py-3 font-mono text-xs">{{ $cadre->nbm ?? '—' }}</td>
                    <td class="px-3 py-3">{{ $cadre->ortom?->name ?? '—' }}</td>
                    <td class="px-3 py-3">{{ $cadre->position ?? '—' }}</td>
                    <td class="px-3 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $cadre->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $cadre->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-3 py-3">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('manage.cadres.edit', $cadre) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">Ubah</a>
                            <form method="POST" action="{{ route('manage.cadres.destroy', $cadre) }}" onsubmit="return confirm('Hapus data kader ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada data kader internal.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $cadres->links() }}</div>
</section>
@endsection
