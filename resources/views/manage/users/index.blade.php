@extends('layouts.manage')
@section('title', 'Pengguna')
@section('content')
<header class="flex flex-wrap items-start justify-between gap-4 border-b border-[#BEC9BF] pb-5"><div><p class="text-sm font-bold text-[#0B5FA5]">Tata kelola akun</p><h1 class="mt-1 font-display text-3xl font-bold sm:text-4xl">Pengelolaan pengguna</h1><p class="mt-2 text-sm text-[#3F4941]">Daftar akun dan pengajuan kader.</p></div><button type="button" id="create-user-btn" class="min-h-11 rounded-md bg-[#006837] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#064E3B]">Tambah pengguna</button></header>

<section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="flex items-center justify-between"><h2 class="text-lg font-extrabold">Pengajuan menunggu</h2><span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800">{{ count($pendingApplications) }}</span></div>
    <div class="mt-4 divide-y divide-slate-100">
    @forelse ($pendingApplications as $application)
        <article class="flex flex-wrap items-center justify-between gap-4 py-4">
            <div><p class="font-bold">{{ $application->name }}</p><p class="mt-1 text-sm text-slate-500">{{ $application->email }} · {{ $application->nbm }} · {{ $application->ortom?->name }}</p></div>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('manage.users.application', $application) }}">@csrf<input type="hidden" name="decision" value="approved"><button class="rounded-xl bg-[#006837] px-3 py-2 text-sm font-bold text-white">Setujui</button></form>
                <form method="POST" action="{{ route('manage.users.application', $application) }}">@csrf<input type="hidden" name="decision" value="rejected"><button class="rounded-xl border border-red-300 px-3 py-2 text-sm font-bold text-red-700">Tolak</button></form>
            </div>
        </article>
    @empty
        <p class="py-6 text-center text-sm text-slate-500">Tidak ada pengajuan tertunda.</p>
    @endforelse
    </div>
</section>

<section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-lg font-extrabold">Akun terdaftar</h2></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-3 font-semibold">Nama</th><th class="px-5 py-3 font-semibold">Email / NBM</th><th class="px-5 py-3 font-semibold">Unit</th><th class="px-5 py-3 font-semibold">Peran</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 font-semibold">Aksi</th></tr></thead><tbody>
    @foreach ($users as $account)
        <tr class="border-t border-slate-100"><td class="px-5 py-4 font-bold">{{ $account->name }}</td><td class="px-5 py-4 text-slate-600">{{ $account->email }}<br><span class="text-xs">{{ $account->nbm }}</span></td><td class="px-5 py-4">{{ $account->ortom?->name ?? '—' }}</td><td class="px-5 py-4">{{ $account->role?->display_name ?? $account->role?->name ?? '—' }}</td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $account->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $account->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="px-5 py-4"><button type="button" class="edit-user-btn font-bold text-[#006837] hover:underline" data-id="{{ $account->id }}" data-name="{{ $account->name }}" data-email="{{ $account->email }}" data-nbm="{{ $account->nbm }}" data-ortom="{{ $account->ortom_id }}" data-role="{{ $account->role_id }}" data-active="{{ $account->is_active ? '1' : '0' }}">Edit</button></td></tr>
    @endforeach
    </tbody></table></div>
    <div class="border-t border-slate-100 p-4">{{ $users->links() }}</div>
</section>

<dialog id="user-modal" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-lg"><form method="POST" id="user-form" class="space-y-4">@csrf<input type="hidden" name="_method" id="user-method" value="POST"><h3 class="text-xl font-extrabold">Tambah / edit pengguna</h3>
    <div><label for="name" class="mb-1 block text-sm font-semibold">Nama lengkap</label><input id="name" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
    <div><label for="email" class="mb-1 block text-sm font-semibold">Email</label><input id="email" type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
    <div class="grid gap-4 sm:grid-cols-2"><div><label for="nbm" class="mb-1 block text-sm font-semibold">NBM</label><input id="nbm" name="nbm" class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div><div><label for="ortom_id" class="mb-1 block text-sm font-semibold">Unit</label><select id="ortom_id" name="ortom_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"><option value="">Pilih unit</option>@foreach ($ortoms as $ortom)<option value="{{ $ortom->id }}">{{ $ortom->name }}</option>@endforeach</select></div></div>
    <div><label for="role_id" class="mb-1 block text-sm font-semibold">Peran</label><select id="role_id" name="role_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5"><option value="">Pilih peran</option>@foreach ($roles as $role)<option value="{{ $role->id }}">{{ $role->display_name ?? $role->name }}</option>@endforeach</select></div>
    <div id="password-field"><label for="user-password" class="mb-1 block text-sm font-semibold">Kata sandi awal</label><input id="user-password" type="password" name="password" minlength="8" class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
    <div id="password-confirmation-field" hidden><label for="password-confirmation" class="mb-1 block text-sm font-semibold">Ulangi kata sandi baru</label><input id="password-confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2.5"></div>
    <label class="flex items-center gap-2 text-sm"><input id="is_active" name="is_active" type="checkbox" value="1" class="rounded border-slate-300 text-[#006837]"> Aktif</label>
    <div class="flex justify-end gap-2 pt-2"><button type="button" id="cancel-modal" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold">Batal</button><button type="submit" class="rounded-xl bg-[#006837] px-4 py-2.5 text-sm font-bold text-white">Simpan</button></div>
</form></dialog>
@push('scripts')
<script>
const modal=document.getElementById('user-modal'),form=document.getElementById('user-form');
function openModal(account=null){if(account){document.getElementById('user-method').value='PATCH';for(const key of ['name','email','nbm','ortom_id','role_id']){const field=document.getElementById(key);if(field)field.value=account[key]||'';}document.getElementById('is_active').checked=account.active==1;document.querySelector('#user-modal h3').textContent='Edit pengguna';form.action='{{ route('manage.users.update', ':id') }}'.replace(':id',account.id);document.getElementById('password-field').hidden=false;document.querySelector('#password-field label').textContent='Kata sandi baru (kosongkan jika tidak diubah)';document.getElementById('password-confirmation-field').hidden=false}else{form.reset();document.getElementById('user-method').value='POST';document.querySelector('#user-modal h3').textContent='Tambah pengguna';form.action='{{ route('manage.users.store') }}';document.querySelector('#password-field label').textContent='Kata sandi awal';document.getElementById('password-field').hidden=false;document.getElementById('password-confirmation-field').hidden=true}modal.showModal()}
document.getElementById('create-user-btn').addEventListener('click',()=>openModal());
document.getElementById('cancel-modal').addEventListener('click',()=>modal.close());
document.querySelectorAll('.edit-user-btn').forEach(button=>button.addEventListener('click',()=>openModal({id:button.dataset.id,name:button.dataset.name,email:button.dataset.email,nbm:button.dataset.nbm,ortom_id:button.dataset.ortom,role_id:button.dataset.role,active:button.dataset.active})));
modal.addEventListener('close',()=>form.reset());
</script>
@endpush
@endsection
