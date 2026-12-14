@extends('layouts.manage')
@section('title', 'Ubah Laporan Statistik')
@section('content')
<header>
    <p class="text-sm font-bold text-[#0B5FA5]">Data Kampar</p>
    <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Ubah laporan statistik</h1>
    @if ($stat->status === 'rejected' && $stat->note)
        <p class="mt-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><span class="font-semibold">Catatan verifikator:</span> {{ $stat->note }}</p>
    @endif
</header>
<form method="POST" action="{{ route('manage.statistics.update', $stat) }}" class="mt-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @method('PUT')
    @include('manage.statistics._form')
    <div class="mt-6 flex flex-wrap gap-3">
        <button name="action" value="draft" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Simpan draf</button>
        <button name="action" value="submit" class="rounded-xl bg-[#006837] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Kirim untuk verifikasi</button>
        <a href="{{ route('manage.statistics.index') }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
