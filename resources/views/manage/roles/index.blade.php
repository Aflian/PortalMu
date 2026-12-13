<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Role & Permission — {{ config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 p-4 text-slate-900 sm:p-8">
    <main class="mx-auto max-w-6xl space-y-6">
        <header><h1 class="text-2xl font-bold">Role & Permission</h1><p class="mt-1 text-sm text-slate-600">Atur hak akses untuk setiap peran.</p></header>
        @if (session('status'))<p class="rounded-lg bg-emerald-50 p-3 text-emerald-900" role="status">{{ session('status') }}</p>@endif
        @foreach ($roles as $role)
            <form method="POST" action="{{ route('manage.roles.update', $role) }}" class="rounded-2xl border bg-white p-5 shadow-sm">
                @csrf @method('PUT')
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div><h2 class="text-lg font-semibold">{{ $role->display_name ?? $role->name }}</h2><p class="text-sm text-slate-500">{{ $role->name }}</p></div>
                    <button class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Simpan Perubahan</button>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($permissions as $module => $modulePermissions)
                        <fieldset class="space-y-2 rounded-xl border border-slate-200 p-3">
                            <legend class="px-1 text-sm font-semibold capitalize text-slate-700">{{ $module }}</legend>
                            @foreach ($modulePermissions as $permission)
                                <label class="flex min-h-8 items-center gap-2 text-sm">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked($role->permissions->contains('id', $permission->id)) class="rounded border-slate-300 text-emerald-800 focus:ring-emerald-700">
                                    <span>{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </fieldset>
                    @endforeach
                </div>
            </form>
        @endforeach
    </main>
</body>
</html>
