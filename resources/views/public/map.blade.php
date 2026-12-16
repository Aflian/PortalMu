<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peta AUM | {{ config('app.name') }}</title>
  <meta name="description" content="Peta lokasi Amal Usaha Muhammadiyah Bangkinang Kota yang telah diverifikasi.">
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="preconnect" href="https://unpkg.com" crossorigin>
  <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  @include('components.portal-theme')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <style>
    select:hover { border-color: #006B3F; }
    #aum-map { min-height: 430px; }
    .aum-marker { display: grid; width: 42px; height: 48px; place-items: start center; color: #fff; filter: drop-shadow(0 1px 2px rgb(24 29 25 / 35%)); }
    .aum-marker.leaflet-div-icon { border: 0; background: transparent; }
    .aum-marker__body { display: grid; width: 38px; height: 38px; place-items: center; border: 2px solid white; border-radius: 50% 50% 50% 8px; transform: rotate(-45deg); }
    .aum-marker__body svg { width: 20px; height: 20px; transform: rotate(45deg); }
    .aum-marker--masjid .aum-marker__body, .aum-list-icon--masjid { background: linear-gradient(135deg, #059669, #047857); }
    .aum-marker--sekolah .aum-marker__body, .aum-list-icon--sekolah { background: linear-gradient(135deg, #0ea5e9, #1d4ed8); }
    .aum-marker--klinik .aum-marker__body, .aum-list-icon--klinik { background: linear-gradient(135deg, #f43f5e, #be123c); }
    .aum-marker--panti .aum-marker__body, .aum-list-icon--panti { background: linear-gradient(135deg, #f59e0b, #ea580c); }
    .aum-marker--sekretariat .aum-marker__body, .aum-list-icon--sekretariat { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
    .aum-marker--lainnya .aum-marker__body, .aum-list-icon--lainnya { background: linear-gradient(135deg, #14b8a6, #0f766e); }
    .aum-list-icon { display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border-radius: 14px; color: #fff; }
    .aum-list-icon svg { width: 21px; height: 21px; }
    .category-filter { border: 1px solid #a7f3d0; background: #fff; color: #065f46; transition: all 150ms ease-out; }
    .category-filter[aria-pressed="false"]:hover { background: #d1fae5; }
    .category-filter[aria-pressed="true"] { border-color: transparent; background: linear-gradient(90deg, #059669, #0d9488); color: #fff; box-shadow: 0 6px 14px rgb(5 150 105 / 30%); }
    .leaflet-popup-content-wrapper { border-radius: 16px; }
    @media (max-width: 639px) { #aum-map { min-height: 390px; } }
  </style>
  @include('components.gtm-head')
  @include('components.adsense-head')
</head>
<body class="min-h-screen bg-gradient-to-b from-emerald-50 via-slate-50 to-amber-50/40 text-light-on-surface antialiased">
  @include('components.gtm-body')
  <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[1000] focus:bg-white focus:px-4 focus:py-3">Lewati ke peta AUM</a>
  <x-public-header active="map" />

  <main id="konten-utama" class="mx-auto max-w-7xl px-page-margin py-6 sm:px-6 lg:py-8">
    <nav class="mb-4 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
      <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a><span aria-hidden="true">›</span><span class="font-semibold text-emerald-800">Peta AUM</span>
    </nav>
    <section aria-labelledby="map-title" class="mb-6 rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-700 to-teal-600 p-6 text-white shadow-xl shadow-emerald-900/20 sm:p-10">
      <div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
        <div class="max-w-3xl">
          <p class="font-mono text-xs font-semibold uppercase tracking-[0.16em] text-amber-200">Sistem Informasi Geografis Cabang</p>
          <h1 id="map-title" class="mt-2 font-headline text-3xl font-bold leading-tight sm:text-4xl lg:text-[42px]">Peta Sebaran <span class="text-amber-300">Amal Usaha Muhammadiyah</span></h1>
          <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-50">Lokasi yang telah diverifikasi, dari masjid dan sekolah hingga layanan kesehatan. Pilih titik untuk melihat informasi dan petunjuk arah.</p>
        </div>
        <div class="min-w-44 rounded-2xl bg-white/15 p-4">
          <p class="font-label text-label-sm font-semibold uppercase tracking-wide text-emerald-100">Lokasi terverifikasi</p>
          <p id="aum-count" class="mt-1 font-mono text-2xl font-semibold tabular-nums text-amber-200" aria-live="polite">Memuat…</p>
        </div>
      </div>
    </section>

    <section aria-label="Filter lokasi AUM" class="mb-5 rounded-3xl bg-white p-4 shadow-md shadow-emerald-900/5 sm:p-5">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="min-w-0 flex-1">
          <p class="mb-2 font-label text-label-md font-semibold text-light-on-surface">Jenis AUM</p>
          <div class="flex items-center gap-2 overflow-x-auto pb-1" role="group" aria-label="Filter jenis AUM">
            <button type="button" data-category-filter="" aria-pressed="true" class="category-filter inline-flex min-h-11 shrink-0 items-center rounded-full px-4 font-label text-label-md font-semibold">Semua jenis</button>
            @foreach ($categories as $value => $label)
              <button type="button" data-category-filter="{{ $value }}" aria-pressed="false" class="category-filter inline-flex min-h-11 shrink-0 items-center rounded-full px-4 font-label text-label-md font-semibold">{{ $label }}</button>
            @endforeach
          </div>
        </div>
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3 lg:w-64 lg:shrink-0">
          <label for="filter-kelurahan" class="shrink-0 font-label text-label-md font-semibold text-light-on-surface-variant">Kelurahan</label>
          <select id="filter-kelurahan" class="min-h-11 w-full rounded-xl border border-emerald-200 bg-emerald-50 px-3 text-sm">
            <option value="">Semua kelurahan</option>
            @foreach ($kelurahans as $kelurahan)
              <option value="{{ $kelurahan }}">{{ $kelurahan }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="mt-3 flex min-h-11 items-center gap-3 border-t border-light-outline-variant pt-3">
        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-500" aria-hidden="true"></span>
        <span id="map-status" class="text-sm text-light-on-surface-variant" role="status" aria-live="polite">Memuat lokasi terverifikasi…</span>
        <button id="retry-load" type="button" class="hidden min-h-11 px-3 text-sm font-semibold text-muhammadiyah-green underline hover:text-[#064E3B]" aria-label="Coba muat lokasi lagi">Coba lagi</button>
      </div>
    </section>

    <section class="grid items-stretch gap-5 lg:grid-cols-12" aria-label="Daftar lokasi dan peta">
      <div class="flex max-h-[640px] min-h-72 flex-col overflow-hidden rounded-3xl bg-white shadow-lg shadow-emerald-900/10 lg:col-span-4">
        <div class="flex items-center justify-between bg-gradient-to-r from-emerald-700 to-teal-600 px-5 py-4 text-white">
          <div>
            <h2 class="font-title text-title-sm font-bold">Daftar lokasi</h2>
            <p class="mt-0.5 font-body text-xs text-emerald-100">Pilih lokasi untuk melihat detail</p>
          </div>
          <span class="rounded-full bg-white/20 px-3 py-1 font-mono text-xs" aria-hidden="true">AUM</span>
        </div>
        <div id="aum-list" class="flex-1 overflow-y-auto space-y-2 p-3" aria-label="Daftar lokasi AUM">
          <p class="p-5 text-sm text-light-on-surface-variant">Memuat data lokasi…</p>
        </div>
      </div>
      <div class="relative overflow-hidden rounded-3xl border-4 border-white bg-emerald-100 shadow-lg shadow-emerald-900/10 lg:col-span-8">
        <div class="pointer-events-none absolute right-3 top-3 z-[500] rounded-full bg-white/95 px-4 py-2 font-label text-label-sm font-semibold text-emerald-800 shadow-md">Bangkinang Kota</div>
        <div id="aum-map" role="region" aria-label="Peta interaktif lokasi Amal Usaha Muhammadiyah"></div>
      </div>
    </section>

    <p class="mt-3 text-xs leading-5 text-light-on-surface-variant">Peta dasar © OpenStreetMap contributors. Lokasi hanya ditampilkan setelah diverifikasi pengelola.</p>
  </main>

  <x-public-footer />

  <dialog id="aum-info" aria-labelledby="dialog-title" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-3xl border-0 bg-white p-0 shadow-2xl text-light-on-surface backdrop:bg-slate-950/50">
    <div class="flex items-start justify-between gap-4 bg-gradient-to-r from-emerald-50 to-amber-50 p-5">
      <div>
        <p id="dialog-category" class="font-mono text-xs font-semibold uppercase tracking-wide text-muhammadiyah-green"></p>
        <h2 id="dialog-title" class="mt-1 font-display text-2xl font-bold leading-tight"></h2>
      </div>
      <button id="dialog-close" type="button" class="grid min-h-11 min-w-11 shrink-0 place-items-center rounded-full bg-white text-2xl leading-none shadow-sm hover:bg-emerald-100" aria-label="Tutup informasi lokasi">×</button>
    </div>
    <div class="p-5">
      <img id="dialog-photo" class="mb-4 hidden aspect-[16/9] w-full rounded-2xl object-cover" width="640" height="360" alt="">
      <dl class="space-y-3 text-sm">
        <div><dt class="font-semibold">Alamat</dt><dd id="dialog-address" class="mt-0.5 text-light-on-surface-variant"></dd></div>
        <div><dt class="font-semibold">Kelurahan</dt><dd id="dialog-kelurahan" class="mt-0.5 text-light-on-surface-variant"></dd></div>
        <div id="dialog-description-row" class="hidden"><dt class="font-semibold">Informasi</dt><dd id="dialog-description" class="mt-0.5 whitespace-pre-line text-light-on-surface-variant"></dd></div>
        <div id="dialog-phone-row" class="hidden"><dt class="font-semibold">Kontak</dt><dd><a id="dialog-phone" class="mt-0.5 inline-flex min-h-11 items-center text-muhammadiyah-green underline" rel="nofollow"></a></dd></div>
      </dl>
      <a id="dialog-directions" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-3 text-sm font-semibold text-white shadow hover:brightness-110">Buka rute Google Maps</a>
    </div>
  </dialog>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script>
    (() => {
      const fallbackCenter = [0.3385, 101.0252];
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const map = L.map('aum-map', {
        zoomAnimation: !reduceMotion,
        fadeAnimation: !reduceMotion,
        markerZoomAnimation: !reduceMotion,
      }).setView(fallbackCenter, 13);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
      }).addTo(map);

      const markerLayer = L.featureGroup().addTo(map);
      const list = document.getElementById('aum-list');
      const status = document.getElementById('map-status');
      const count = document.getElementById('aum-count');
      const categoryButtons = [...document.querySelectorAll('.category-filter')];
      const kelurahanFilter = document.getElementById('filter-kelurahan');
      let activeCategory = '';
      const retryButton = document.getElementById('retry-load');
      const dialog = document.getElementById('aum-info');
      const geojsonUrl = @json(route('public.map.geojson', [], false));
      let previousFocus = null;
      let latestRequest = 0;

      const markerIcons = {
        masjid: '<path d="M3 19h18M5 19v-7l7-5 7 5v7M9 19v-5h6v5M12 3v4M9 5l3-2 3 2"/>',
        sekolah: '<path d="M3 21h18M5 21V5h14v16M9 9h2m2 0h2M9 13h2m2 0h2M10 21v-4h4v4"/>',
        klinik: '<path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/>',
        panti: '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-4 2-6 6-6s6 2 6 6m0-4c3-1 6 1 6 4"/>',
        sekretariat: '<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/>',
        lainnya: '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
      };
      const iconCategories = Object.keys(markerIcons);

      function categoryType(category) {
        return iconCategories.includes(category) ? category : 'lainnya';
      }

      function iconMarkup(category) {
        const type = categoryType(category);
        return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${markerIcons[type]}</svg>`;
      }

      function iconFor(category) {
        const type = categoryType(category);

        return L.divIcon({
          className: `aum-marker aum-marker--${type}`,
          html: `<span class="aum-marker__body">${iconMarkup(type)}</span>`,
          iconSize: [42, 48],
          iconAnchor: [21, 44],
          popupAnchor: [0, -42],
        });
      }

      function setText(id, value, fallback = 'Belum tersedia') {
        document.getElementById(id).textContent = value || fallback;
      }

      function showInformation(properties, trigger) {
        previousFocus = trigger || document.activeElement;
        setText('dialog-category', properties.category_label);
        setText('dialog-title', properties.name);
        setText('dialog-address', properties.address);
        setText('dialog-kelurahan', properties.kelurahan);

        const descriptionRow = document.getElementById('dialog-description-row');
        descriptionRow.classList.toggle('hidden', !properties.description);
        setText('dialog-description', properties.description, '');

        const phoneRow = document.getElementById('dialog-phone-row');
        const phoneLink = document.getElementById('dialog-phone');
        const phoneValue = String(properties.phone || '').trim();
        phoneRow.classList.toggle('hidden', !phoneValue);
        phoneLink.textContent = phoneValue;
        phoneLink.href = `tel:${phoneValue.replace(/[^+\d]/g, '')}`;

        const photo = document.getElementById('dialog-photo');
        let photoUrl = null;
        try {
          if (properties.photo_url) photoUrl = new URL(properties.photo_url, window.location.origin);
        } catch {
          photoUrl = null;
        }
        const hasPhoto = photoUrl && ['http:', 'https:'].includes(photoUrl.protocol);
        photo.classList.toggle('hidden', !hasPhoto);
        if (hasPhoto) {
          photo.src = photoUrl.href;
          photo.alt = `Foto ${properties.name}`;
        } else {
          photo.removeAttribute('src');
          photo.alt = '';
        }

        const directions = document.getElementById('dialog-directions');
        directions.href = properties.maps_url;
        dialog.showModal();
      }

      function clearList(message) {
        list.replaceChildren();
        const empty = document.createElement('p');
        empty.className = 'p-5 text-sm text-light-on-surface-variant';
        empty.textContent = message;
        list.append(empty);
      }

      function renderList(features) {
        list.replaceChildren();
        if (features.length === 0) {
          clearList('Belum ada lokasi terverifikasi untuk filter ini.');
          return;
        }

        for (const feature of features) {
          const properties = feature.properties;
          const button = document.createElement('button');
          button.type = 'button';
          button.className = 'flex min-h-24 w-full items-start gap-3.5 rounded-2xl border border-slate-100 p-3 text-left transition hover:border-emerald-300 hover:bg-emerald-50 hover:shadow-md focus-visible:bg-emerald-50';
          button.setAttribute('aria-label', `Lihat ${properties.name}, ${properties.category_label}`);

          const icon = document.createElement('span');
          icon.className = `aum-list-icon aum-list-icon--${categoryType(properties.category)}`;
          icon.innerHTML = iconMarkup(properties.category);

          const content = document.createElement('span');
          content.className = 'min-w-0 flex-1';
          const meta = document.createElement('span');
          meta.className = 'block font-mono text-xs text-light-on-surface-variant';
          meta.textContent = [properties.category_label, properties.kelurahan].filter(Boolean).join(' · ');
          const title = document.createElement('span');
          title.className = 'mt-1 block font-title text-title-sm font-semibold text-light-on-surface';
          title.textContent = properties.name;
          const address = document.createElement('span');
          address.className = 'mt-1 block font-body text-sm leading-5 text-light-on-surface-variant';
          address.textContent = properties.address || 'Alamat belum tersedia';
          content.append(meta, title, address);
          button.append(icon, content);
          button.addEventListener('click', () => {
            const marker = markerLayer.getLayers().find((layer) => layer.featureId === properties.id);
            if (marker) map.setView(marker.getLatLng(), Math.max(map.getZoom(), 15));
            showInformation(properties, button);
          });
          list.append(button);
        }
      }

      async function loadLocations() {
        const requestId = ++latestRequest;
        status.textContent = 'Memuat lokasi terverifikasi…';
        count.textContent = 'Memuat lokasi…';
        retryButton.classList.add('hidden');
        markerLayer.clearLayers();
        clearList('Memuat data lokasi…');

        const params = new URLSearchParams();
        if (activeCategory) params.set('category', activeCategory);
        if (kelurahanFilter.value) params.set('kelurahan', kelurahanFilter.value);

        try {
          const response = await fetch(`${geojsonUrl}${params.size ? `?${params}` : ''}`, {
            headers: { Accept: 'application/json' },
          });
          if (!response.ok) throw new Error(`HTTP ${response.status}`);
          const data = await response.json();
          if (requestId !== latestRequest) return;
          const features = Array.isArray(data.features) ? data.features : [];

          renderList(features);
          for (const feature of features) {
            const [lng, lat] = feature.geometry.coordinates;
            const marker = L.marker([lat, lng], {
              icon: iconFor(feature.properties.category),
              title: feature.properties.name,
              alt: `Lokasi ${feature.properties.name}, ${feature.properties.category_label}`,
            });
            marker.featureId = feature.properties.id;
            marker.on('click', () => showInformation(feature.properties, marker.getElement()));
            marker.addTo(markerLayer);
          }

          if (features.length) map.fitBounds(markerLayer.getBounds(), { padding: [28, 28], maxZoom: 15 });
          status.textContent = features.length ? `${features.length} lokasi terverifikasi ditampilkan.` : 'Tidak ada lokasi terverifikasi untuk filter ini.';
          count.textContent = `${features.length} lokasi`;
        } catch (error) {
          if (requestId !== latestRequest) return;
          clearList('Data lokasi gagal dimuat. Periksa koneksi lalu coba lagi.');
          status.textContent = 'Peta tidak dapat memuat data lokasi.';
          count.textContent = 'Data tidak tersedia';
          retryButton.classList.remove('hidden');
        }
      }

      categoryButtons.forEach((button) => {
        button.addEventListener('click', () => {
          activeCategory = button.dataset.categoryFilter || '';
          categoryButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
          loadLocations();
        });
      });
      kelurahanFilter.addEventListener('change', loadLocations);
      retryButton.addEventListener('click', loadLocations);
      document.getElementById('dialog-close').addEventListener('click', () => dialog.close());
      dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
      });
      dialog.addEventListener('close', () => previousFocus?.focus?.());
      loadLocations();
    })();
  </script>
    @include('components.page-loader')
</body>
</html>
