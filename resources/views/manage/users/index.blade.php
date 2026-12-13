<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna — {{ config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 p-4 sm:p-8">
    <main class="mx-auto max-w-6xl space-y-8">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">Pengelolaan pengguna</h1>
                <p class="mt-1 text-sm text-slate-600">Daftar akun dan pengajuan kader.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a class="rounded-lg px-3 py-1 text-sm underline" href="{{ route('manage.roles') }}">Matriks peran &amp; permission</a>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border px-4 py-2">Keluar</button></form>
        </header>

        @if (session('status'))<p class="rounded-lg bg-emerald-50 p-3 text-emerald-900" role="status">{{ session('status') }}</p>@endif

        <section class="rounded-2xl border bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Pengajuan akun menunggu</h2>
            @forelse ($pendingApplications as $application)
                <article class="mt-4 flex flex-wrap items-center justify-between gap-4 border-t pt-4">
                    <div><p class="font-semibold">{{ $application->name }}</p><p class="text-sm text-slate-600">{{ $application->email }} · {{ $application->nbm }} · {{ $application->ortom?->name }}</p></div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('manage.users.application', $application) }}">@csrf<input type="hidden" name="decision" value="approved"><button class="rounded-lg bg-emerald-800 px-3 py-2 text-white">Setujui & aktifkan</button></form>
                        <form method="POST" action="{{ route('manage.users.application', $application) }}">@csrf<input type="hidden" name="decision" value="rejected"><button class="rounded-lg border border-red-300 px-3 py-2 text-red-800">Tolak</button></form>
                    </div>
                </article>
            @empty
                <p class="mt-3 text-sm text-slate-600">Tidak ada pengajuan tertunda.</p>
            @endforelse
        </section>

        <section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 p-5 border-b">
                <h2 class="text-lg font-semibold">Akun terdaftar</h2>
                <button type="button" id="create-user-btn" class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2">Tambah pengguna</button>
            </div>
            <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-100 text-slate-700"><tr><th class="p-3">Nama</th><th class="p-3">Email / NBM</th><th class="p-3">Unit</th><th class="p-3">Peran</th><th class="p-3">Status</th><th class="p-3 w-[100px]">Aksi</th></tr></thead>
                <tbody>
                @foreach ($users as $user)
                    <tr class="border-t"><td class="p-3 font-medium">{{ $user->name }}</td><td class="p-3">{{ $user->email }}<br>{{ $user->nbm }}</td><td class="p-3">{{ $user->ortom?->name ?? '—' }}</td><td class="p-3">{{ $user->role?->display_name ?? $user->role?->name ?? '—' }}</td><td class="p-3">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="p-3"><button type="button" class="edit-user-btn text-emerald-800 hover:underline" data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-nbm="{{ $user->nbm }}" data-ortom="{{ $user->ortom_id }}" data-role="{{ $user->role_id }}" data-active="{{ $user->is_active ? '1' : '0' }}">Edit</button></td></tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="p-4">{{ $users->links() }}</div>
        </section>

        <dialog id="user-modal" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-lg">
            <form method="POST" id="user-form" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="user-method" value="POST">
                <input type="hidden" name="id" id="user-id">
                <h3 class="text-lg font-semibold">Tambah / Edit pengguna</h3>
                <div><label for="name" class="mb-1 block text-sm font-medium">Nama lengkap</label><input id="name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
                <div><label for="email" class="mb-1 block text-sm font-medium">Email</label><input id="email" type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
                <div><label for="nbm" class="mb-1 block text-sm font-medium">NBM</label><input id="nbm" name="nbm" class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
                <div><label for="ortom_id" class="mb-1 block text-sm font-medium">Unit</label><select id="ortom_id" name="ortom_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"><option value="">Pilih unit</option>@foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}">{{ $ortom->name }}</option>@endforeach</select></div>
                <div><label for="role_id" class="mb-1 block text-sm font-medium">Peran</label><select id="role_id" name="role_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"><option value="">Pilih peran</option>@foreach ($roles as $role)<option value="{{ $role->id }}">{{ $role->display_name ?? $role->name }}</option>@endforeach</select></div>
                <div id="password-field"><label for="user-password" class="mb-1 block text-sm font-medium">Kata sandi awal</label><input id="user-password" type="password" name="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
                <div><label class="flex items-center gap-2 text-sm"><input id="is_active" name="is_active" type="checkbox" value="1" class="rounded border-slate-300"> Aktif</label></div>
                <div class="flex gap-2 justify-end pt-2">
                    <button type="button" id="cancel-modal" class="rounded-xl border px-4 py-2.5">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-800 px-4 py-2.5 font-semibold text-white">Simpan</button>
                </div>
            </form>
        </dialog>

        <script>
            const modal = document.getElementById('user-modal');
            const form = document.getElementById('user-form');
            const createBtn = document.getElementById('create-user-btn');
            const cancelBtn = document.getElementById('cancel-modal');

            function openModal(user = null) {
                if (user) {
                    document.getElementById('user-id').value = user.id;
                    document.getElementById('user-method').value = 'PATCH';
                    document.getElementById('name').value = user.name;
                    document.getElementById('email').value = user.email;
                    document.getElementById('nbm').value = user.nbm || '';
                    document.getElementById('ortom_id').value = user.ortom_id || '';
                    document.getElementById('role_id').value = user.role_id || '';
                    document.getElementById('is_active').checked = user.is_active == 1;
                    document.getElementById('user-modal').querySelector('h3').textContent = 'Edit pengguna';
                    form.action = '{{ route('manage.users.update', ':id') }}'.replace(':id', user.id);
                } else {
                    form.reset();
                    document.getElementById('user-method').value = 'POST';
                    document.getElementById('user-id').value = '';
                    document.getElementById('user-modal').querySelector('h3').textContent = 'Tambah pengguna';
                    form.action = '{{ route('manage.users.store') }}';
                }
                modal.showModal();
            }

            createBtn.addEventListener('click', () => openModal());
            cancelBtn.addEventListener('click', () => modal.close());

            document.querySelectorAll('.edit-user-btn').forEach(btn => {
                btn.addEventListener('click', () => openModal({
                    id: btn.dataset.id,
                    name: btn.dataset.name,
                    email: btn.dataset.email,
                    nbm: btn.dataset.nbm,
                    ortom_id: btn.dataset.ortom,
                    role_id: btn.dataset.role,
                    is_active: btn.dataset.active
                }));
            });

            modal.addEventListener('close', () => form.reset());
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fd = new FormData(form);
                try {
                    const res = await fetch(form.action, {
                        method: 'POST', // Laravel honors the hidden method override for PATCH updates.
                        headers: { 'X-CSRF-TOKEN': fd.get('_token'), 'Accept': 'application/json' },
                        body: fd
                    });
                    if (res.ok) {
                        modal.close();
                        location.reload();
                    } else {
                        const data = await res.json();
                        alert(data.message || 'Gagal menyimpan');
                    }
                } catch (err) {
                    console.error(err);
                    alert('Terjadi kesalahan jaringan');
                }
            });
        </script>
</body>
</html>
