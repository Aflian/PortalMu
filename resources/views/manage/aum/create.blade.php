@extends('layouts.manage')
@section('title', 'Tambah Lokasi AUM')
@section('content')
<header>
    <p class="text-sm font-bold text-[#0B5FA5]">Pemetaan AUM</p>
    <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Tambah lokasi AUM</h1>
</header>
<form method="POST" action="{{ route('manage.aum.store') }}" enctype="multipart/form-data" class="mt-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @include('manage.aum._form')
    <div class="mt-6 flex gap-3">
        <button class="rounded-xl bg-[#006837] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Simpan lokasi</button>
        <a href="{{ route('manage.aum.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
