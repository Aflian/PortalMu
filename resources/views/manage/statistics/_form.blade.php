@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="block text-sm font-semibold text-slate-800">Ortom pelapor</label>
        <select name="ortom_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Pilih Ortom</option>
            @foreach ($ortoms as $ortom)
                <option value="{{ $ortom->id }}" @selected((int) old('ortom_id', $stat->ortom_id) === $ortom->id)>{{ $ortom->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-slate-800">Tahun</label>
            <input type="number" name="period_year" min="2000" max="2100" value="{{ old('period_year', $stat->period_year) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-800">Semester</label>
            <select name="period_semester" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                <option value="1" @selected((int) old('period_semester', $stat->period_semester) === 1)>1 (Jan–Jun)</option>
                <option value="2" @selected((int) old('period_semester', $stat->period_semester) === 2)>2 (Jul–Des)</option>
            </select>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <p class="text-sm font-bold text-slate-900">Warga / simpatisan</p>
        <div class="mt-3 grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-700">Laki-laki</label><input type="number" min="0" name="warga_male" value="{{ old('warga_male', $stat->warga_male ?? 0) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Perempuan</label><input type="number" min="0" name="warga_female" value="{{ old('warga_female', $stat->warga_female ?? 0) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm"></div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <p class="text-sm font-bold text-slate-900">Kader ber-NBM</p>
        <div class="mt-3 grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-700">Laki-laki</label><input type="number" min="0" name="kader_male" value="{{ old('kader_male', $stat->kader_male ?? 0) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Perempuan</label><input type="number" min="0" name="kader_female" value="{{ old('kader_female', $stat->kader_female ?? 0) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm"></div>
        </div>
    </div>
</div>
<p class="mt-4 text-xs text-slate-500">Catatan: laporan ini hanya berisi angka agregat. Data kader individu tidak disimpan di sini dan tidak ditampilkan ke publik.</p>
