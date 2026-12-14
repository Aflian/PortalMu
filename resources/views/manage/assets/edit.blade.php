@extends('layouts.manage')
@section('title', 'Ubah Aset')
@section('content')
<header><p class="text-sm font-bold text-[#0B5FA5]">Aset & wakaf</p><h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Ubah aset</h1></header>
<form method="POST" action="{{ route('manage.assets.update', $asset) }}" class="mt-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @method('PUT')
    @include('manage.assets._form')
    <div class="mt-6 flex gap-3"><button class="rounded-xl bg-[#006837] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Simpan perubahan</button><a href="{{ route('manage.assets.index') }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a></div>
</form>
@endsection
