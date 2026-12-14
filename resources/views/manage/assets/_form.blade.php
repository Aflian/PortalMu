@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Nama aset</label>
        <input name="name" value="{{ old('name', $asset->name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Ortom pengelola</label>
        <select name="ortom_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Pilih Ortom</option>
            @foreach ($ortoms as $ortom)
                <option value="{{ $ortom->id }}" @selected((int) old('ortom_id', $asset->ortom_id) === $ortom->id)>{{ $ortom->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Tautan lokasi AUM (opsional)</label>
        <select name="aum_location_id" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Tidak ditautkan</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected((int) old('aum_location_id', $asset->aum_location_id) === $location->id)>{{ $location->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Jenis aset</label>
        <select name="asset_type" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(old('asset_type', $asset->asset_type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Status wakaf/sertifikat</label>
        <select name="wakaf_status" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            @foreach ($wakafStatuses as $value => $label)
                <option value="{{ $value }}" @selected(old('wakaf_status', $asset->wakaf_status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Luas (m², opsional)</label>
        <input type="number" step="0.01" min="0" name="area_m2" value="{{ old('area_m2', $asset->area_m2) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Jenis kendaraan (opsional)</label>
        <input name="vehicle_kind" value="{{ old('vehicle_kind', $asset->vehicle_kind) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Ambulans / mobil operasional">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Nomor sertifikat/BPKB (sensitif)</label>
        <input name="certificate_number" value="{{ old('certificate_number', $asset->certificate_number) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Nilai estimasi (sensitif)</label>
        <input type="number" step="0.01" min="0" name="estimated_value" value="{{ old('estimated_value', $asset->estimated_value) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Tahun perolehan</label>
        <input type="number" min="1900" max="2100" name="acquired_year" value="{{ old('acquired_year', $asset->acquired_year) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Keterangan</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">{{ old('description', $asset->description) }}</textarea>
    </div>
</div>
<p class="mt-4 text-xs text-amber-700">Nomor sertifikat/BPKB dan nilai estimasi bersifat sensitif dan tidak boleh muncul di halaman publik.</p>
