<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peta AUM | Muhammadiyah Bangkinang Kota</title>
    <meta name="description" content="Peta interaktif sebaran Amal Usaha Muhammadiyah di Bangkinang Kota">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Source+Code Pro:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style type="text/tailwindcss">
        @theme {
            --color-muhammadiyah-green: #006B3F;
            --color-on-muhammadiyah-green: #FFFFFF;
            --color-pemuda-blue: #0B5FA5;
            --color-on-pemuda-blue: #FFFFFF;
            --color-light-primary: #006B3F;
            --color-light-on-primary: #FFFFFF;
            --color-light-primary-container: #D5FADE;
            --color-light-on-primary-container: #002110;
            --color-light-on-surface: #181D19;
            --color-light-surface: #F6FBF4;
            --color-light-surface-container-lowest: #FFFFFF;
            --color-light-surface-container-low: #F1F5EE;
            --color-light-surface-container: #EBEFE9;
            --color-light-on-surface-variant: #3F4941;
            --color-light-outline-variant: #BEC9BF;

            --font-display: "Playfair Display", serif;
            --font-title: "Instrument Sans", sans-serif;
            --font-body: "Instrument Sans", sans-serif;
            --font-mono: "Source Code Pro", monospace;
        }

        body { @apply bg-light-surface text-light-on-surface; font-family: "Instrument Sans", sans-serif; }
        .font-display { @apply font-display; }
        .leaflet-popup-content-wrapper { @apply rounded-2xl; }
        a:focus-visible, button:focus-visible, select:focus-visible { @apply outline-none ring-2 ring-muhammadiyah-green; }
        /* Split view layout */
        #map-sidebar { @apply transition-transform; }
        #map-main { @apply transition-margin-left; }
        @media (min-width: 1024px) {
            #map-sidebar { @apply translate-x-0; }
            #map-main.ml-0 { @apply ml-0 !important; }
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Sidebar kiri: Daftar filter + daftar AUM -->
    <aside id="map-sidebar" class="fixed left-0 top-0 bottom-0 w-64 bg-white shadow-2xl border-r border-slate-200 z-20 flex flex-col h-screen">
        <!-- Header sidebar -->
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-display text-xl font-bold">Peta AUM</h2>
            <p class="text-slate-600 text-sm mt-1">Sebaran Amal Usaha Muhammadiyah di Bangkinang Kota</p>
        </div>

        <!-- Filter kategori -->
        <div class="p-6 border-b border-slate-200">
            <label for="filter-category" class="block text-sm font-semibold text-slate-800 mb-2">Jenis AUM</label>
            <select id="filter-category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-muhammadiyah-green focus:border-transparent">
                <option value="">Semua jenis</option>
                @foreach ($categories as $value => $label)
                    <option value="{{ $value }}" {{ request('category') == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter kelurahan -->
        <div class="p-6 border-b border-slate-200">
            <label for="filter-kelurahan" class="block text-sm font-semibold text-slate-800 mb-2">Kelurahan</label>
            <select id="filter-kelurahan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-muhammadiyah-green focus:border-transparent">
                <option value="">Semua kelurahan</option>
                @foreach ($kelurahans as $kelurahan)
                    <option value="{{ $kelurahan }}" {{ request('kelurahan') == $kelurahan ? 'selected' : '' }}>{{ $kelurahan }}</option>
                @endforeach
            </select>
        </div>

        <!-- Status info -->
        <div class="p-6 text-sm text-slate-500" id="map-sidebar-status">
            Memuat lokasi terverifikasi…
        </div>
    </aside>

    <!-- Area utama: Leaflet map -->
    <main id="map-main" class="ml-64 flex flex-col h-screen overflow-hidden">
        <div class="flex border-b border-slate-200">
            <!-- Header utama -->
            <div class="w-full px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#006837]">Peta Amal Usaha</p>
                    <h1 class="font-display text-2xl font-bold">Sebaran AUM Bangkinang Kota</h1>
                </div>
                <p class="text-slate-600 text-sm">Temukan masjid, sekolah, klinik, dan amal usaha Muhammadiyah yang telah terverifikasi. Klik titik untuk melihat detail dan rute.</p>
            </div>
        </div>

        <!-- Peta Leaflet -->
        <div id="aum-map" class="flex-1 h-[68vh] min-h-[420px] overflow-hidden rounded-b-none border-t border-slate-200"></div>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlBo=" crossorigin=""></script>
    <script>
    (() => {
        const map = L.map('aum-map').setView([0.3405, 101.0247], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
        const layer = L.layerGroup().addTo(map);
        const status = document.getElementById('map-sidebar-status');
        const category = document.getElementById('filter-category');
        const kelurahan = document.getElementById('filter-kelurahan');
        const geojsonUrl = @json(route('public.map.geojson'));
        const postsBase = @json(url('/peta-aum'));

        function esc(value) {
            return String(value ?? '').replace(/[&<>"']/g, (m) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        async function load() {
            status.textContent = 'Memuat lokasi terverifikasi…';
            layer.clearLayers();
            const params = new URLSearchParams();
            if (category.value) params.set('category', category.value);
            if (kelurahan.value) params.set('kelurahan', kelurahan.value);
            const res = await fetch(geojsonUrl + (params.toString() ? '?' + params.toString() : ''), { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            const features = data.features || [];
            if (features.length === 0) {
                status.textContent = 'Belum ada lokasi terverifikasi untuk filter ini.';
                return;
            }
            const bounds = [];
            features.forEach((feature) => {
                const [lng, lat] = feature.geometry.coordinates;
                const p = feature.properties;
                bounds.push([lat, lng]);
                const marker = L.circleMarker([lat, lng], { radius: 9, color: p.ortom_color || '#006837', fillColor: p.ortom_color || '#006837', fillOpacity: 0.85, weight: 2 }).addTo(layer);
                const popup = `
                    <div style="min-width:220px">
                        ${p.photo_url ? `<img src="${esc(p.photo_url)}" alt="${esc(p.name)}" style="width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:8px">` : ''}
                        <p style="margin:0;font-size:11px;font-weight:700;color:#006837;text-transform:uppercase;letter-spacing:.04em">${esc(p.category_label || '')}</p>
                        <h3 style="margin:4px 0 0;font-size:16px;font-weight:700;line-height:1.3">${esc(p.name)}</h3>
                        <p style="margin:6px 0 0;font-size:12px;color:#475569">${esc([p.address, p.kelurahan].filter(Boolean).join(', ') || 'Alamat belum diisi')}</p>
                        ${p.phone ? `<p style="margin:4px 0 0;font-size:12px;color:#475569">Kontak: ${esc(p.phone)}</p>` : ''}
                        <div style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap">
                            <a href="${esc(p.maps_url)}" target="_blank" rel="noopener" style="display:inline-block;background:#006837;color:#fff;padding:7px 10px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none">Rute</a>
                        </div>
                        <div id="related-${p.id}" style="margin-top:10px;font-size:12px;color:#64748b">Memuat berita terkait…</div>
                    </div>`;
                marker.bindPopup(popup);
                marker.on('popupopen', async () => {
                    const target = document.getElementById(`related-${p.id}`);
                    if (!target || target.dataset.loaded) return;
                    try {
                        const r = await fetch(`${postsBase}/${p.id}/berita`, { headers: { 'Accept': 'application/json' } });
                        const json = await r.json();
                        const posts = json.posts || [];
                        if (posts.length === 0) { target.textContent = 'Belum ada berita terkait.'; target.dataset.loaded = '1'; return; }
                        target.innerHTML = '<p style="margin:0 0 6px;font-weight:700;color:#334155">Berita terkait</p>' + posts.map((post) => `<a href="${esc(post.url)}" style="display:block;color:#0B5FA5;text-decoration:none;margin-top:4px;line-height:1.35">${esc(post.title)}</a>`).join('');
                        target.dataset.loaded = '1';
                    } catch (e) {
                        target.textContent = 'Berita terkait tidak dapat dimuat.';
                    }
                });
            });
            if (bounds.length > 0) map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
            status.textContent = `${features.length} lokasi terverifikasi ditampilkan.`;
        }

        category.addEventListener('change', load);
        kelurahan.addEventListener('change', load);
        load();
    })();
    </script>
</body>
</html>