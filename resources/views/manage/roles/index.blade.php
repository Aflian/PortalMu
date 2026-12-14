@extends('layouts.manage')
@section('title', 'Peran & Permission')
@section('content')
<header><p class="text-sm font-bold text-[#0B5FA5]">Tata kelola akses</p><h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Peran &amp; Permission</h1><p class="mt-2 text-sm text-slate-600">Atur hak akses untuk setiap peran.</p></header>
<div class="mt-7 space-y-5">
@foreach ($roles as $role)
    <form method="POST" action="{{ route('manage.roles.update', $role) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        @csrf @method('PUT')
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div><h2 class="text-lg font-extrabold">{{ $role->display_name ?? $role->name }}</h2><p class="mt-1 text-xs font-medium text-slate-500">{{ $role->name }}</p></div>
            <button class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B] focus:outline-none focus:ring-2 focus:ring-[#006837] focus:ring-offset-2">Simpan Perubahan</button>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($permissions as $module => $modulePermissions)
                <fieldset class="rounded-xl border border-slate-200 p-4">
                    <legend class="px-1 text-sm font-extrabold capitalize text-slate-700">{{ $module }}</legend>
                    <div class="mt-2 space-y-2">
                    @foreach ($modulePermissions as $permission)
                        <label class="flex min-h-8 items-center gap-2 text-sm"><input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked($role->permissions->contains('id', $permission->id)) class="rounded border-slate-300 text-[#006837] focus:ring-[#006837]"><span>{{ $permission->name }}</span></label>
                    @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>
    </form>
@endforeach
</div>
@endsection
