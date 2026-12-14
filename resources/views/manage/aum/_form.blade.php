@csrf
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Nama lokasi</label>
        <input name="name" value="{{ old('name', $location->name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="Contoh: Masjid Taqwa Muhammadiyah">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Slug (opsional)</label>
        <input name="slug" value="{{ old('slug', $location->slug) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="otomatis dari nama">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Jenis AUM</label>
        <select name="aum_category" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            @foreach ($categories as $value => $label)
                <option value="{{ $value }}" @selected(old('aum_category', $location->aum_category) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Ortom pengelola</label>
        <select name="ortom_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Pilih Ortom</option>
            @foreach ($ortoms as $ortom)
                <option value="{{ $ortom->id }}" @selected((int) old('ortom_id', $location->ortom_id) === $ortom->id)>{{ $ortom->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Kelurahan</label>
        <input name="kelurahan" value="{{ old('kelurahan', $location->kelurahan) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Kecamatan</label>
        <input name="kecamatan" value="{{ old('kecamatan', $location->kecamatan) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Alamat</label>
        <input name="address" value="{{ old('address', $location->address) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Latitude</label>
        <input id="latitude" name="latitude" value="{{ old('latitude', $location->latitude) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="0.34000000">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Longitude</label>
        <input id="longitude" name="longitude" value="{{ old('longitude', $location->longitude) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm" placeholder="101.02000000">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Pilih titik di peta</label>
        <p class="mt-1 text-xs text-slate-500">Geser pin atau klik peta untuk mengisi koordinat secara presisi.</p>
        <div id="map-picker" class="mt-2 h-80 overflow-hidden rounded-xl border border-slate-300"></div>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Nomor kontak</label>
        <input name="phone" value="{{ old('phone', $location->phone) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-800">Foto lokasi</label>
        <input type="file" name="photo" accept="image/*" class="mt-1 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-semibold">
        @if ($location->photo_path)
            <p class="mt-2 text-xs text-slate-500">Foto saat ini tersimpan. Unggah file baru untuk mengganti.</p>
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-800">Deskripsi</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">{{ old('description', $location->description) }}</textarea>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const lat = parseFloat(latInput.value) || 0.3405;
    const lng = parseFloat(lngInput.value) || 101.0247;
    const map = L.map('map-picker').setView([lat, lng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
    function sync(latlng) {
        latInput.value = latlng.lat.toFixed(8);
        lngInput.value = latlng.lng.toFixed(8);
    }
    marker.on('dragend', (e) => sync(e.target.getLatLng()));
    map.on('click', (e) => { marker.setLatLng(e.latlng); sync(e.latlng); });
})();
</script>
@endpush
