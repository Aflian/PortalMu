@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="block text-sm font-semibold text-slate-800">Nama lengkap</label>
        <input name="full_name" value="{{ old('full_name', $cadre->full_name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">NBM</label>
        <input name="nbm" value="{{ old('nbm', $cadre->nbm) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Opsional">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Ortom</label>
        <select name="ortom_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Pilih Ortom</option>
            @foreach ($ortoms as $ortom)
                <option value="{{ $ortom->id }}" @selected((int) old('ortom_id', $cadre->ortom_id) === $ortom->id)>{{ $ortom->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Gender</label>
        <select name="gender" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="L" @selected(old('gender', $cadre->gender) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('gender', $cadre->gender) === 'P')>Perempuan</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Jabatan</label>
        <input name="position" value="{{ old('position', $cadre->position) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Tahun bergabung</label>
        <input type="number" name="join_year" min="1900" max="2100" value="{{ old('join_year', $cadre->join_year) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Tanggal lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', optional($cadre->birth_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Nomor HP</label>
        <input name="phone" value="{{ old('phone', $cadre->phone) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Alamat</label>
        <input name="address" value="{{ old('address', $cadre->address) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $cadre->is_active)) class="rounded border-slate-300 text-[#006837]">
        Kader aktif
    </label>
</div>
<p class="mt-4 text-xs text-amber-700">Data ini sensitif/internal. Jangan menyalin ke halaman publik.</p>
