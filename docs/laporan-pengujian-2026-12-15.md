# Laporan Pengujian Seluruh Fitur — Portal Berita Muhammadiyah Bangkinang Kota

Tanggal: 15 Desember 2026 (WIB) · Lingkungannya: lokal (SQLite), PHP 8.5.4, Laravel 13.46

## 1. Ringkasan

| Pemeriksaan | Hasil |
|---|---|
| Suite tes Pest (`php artisan test`) | 75 passed / 385 assertions, 2 risky, 1 skip |
| Pint (`composer run lint:check`) | PASS (133 file) |
| PHPStan (`composer run types:check`) | No errors |
| Smoke browser publik (12 rute × 2 ukuran layar) | 24/24 lulus, tanpa error konsol, tanpa overflow |
| Alur nyata terlogin (Playwright) | 23 pemeriksaan lulus (lihat §3) |
| Browser check preview `http://127.0.0.1:3000/` (desktop 1440px & ponsel 390px) | Lulus; halaman interaktif, tanpa page error |
| GeoJSON API `/peta-aum/geojson` | 200, FeatureCollection, 3 fitur |

Tidak ada kegagalan tes yang tersisa. Satu temuan tampilan di ponsel dan beberapa catatan (§5).

## 2. Cakupan tes otomatis (12 file fitur, 1 unit)

- `AuthTest` — login email/NBM, reset token, logout.
- `FoundationTest`, `DatabaseSeederTest` — RBAC, master Ortom, seeder idempoten.
- `PostManagementTest` — siklus berita: draft → pending → published/revision, isolasi Ortom 403, sanitasi rich text, tempat sampah 14 hari.
- `PublicHomeTest` — beranda hanya published, cursor pagination, halaman kosong jujur.
- `PhaseFourPublicTest` — kanal Ortom, agenda, dokumen, pustaka.
- `PhaseFiveDataTest` — privasi `cadre_members` (tidak bocor ke publik), statistik publik sinkron dengan data internal, rekap aset/wakaf tanpa `estimated_value`.
- `PhaseSixHardeningTest` — penguatan (rate limit, header keamanan, dsb.).
- `PublicMapTest` — GeoJSON hanya AUM terverifikasi.
- `MemberStatisticTest`, `AnalyticsDashboardTest` — statistik kader, dasbor keaktifan.
- 1 skip: uji error validasi thumbnail tergantung ekstensi GD (fallback lingkungan tanpa GD).
- 2 risky: tes yang tidak melakukan asersi eksplisit (`ExampleTest`, render halaman login) — tidak gagal, tapi memberi peringatan.

## 3. Uji alur nyata (Playwright, server dev port 8000)

Halaman publik (1440px & 390px, semua HTTP 200, tanpa overflow, tanpa error konsol aplikasi):
`/`, `/agenda`, `/peta-aum`, `/data-kampar`, `/pustaka`, `/aset-wakaf`, `/kanal/PCM`, `/kategori/dakwah`, `/tag/aum`, `/posts/coba-coba`, `/login`, `/password/reset`.

Sebagai Super Admin (login nyata via form):
- 14 halaman panel dimuat 200 tanpa overflow: dasbor, daftar & buat berita, taksonomi, pengguna, peran, agenda, dokumen, aset, AUM, kader, statistik, analitik, profil.
- Export CSV analitik: 200, `content-type: text/csv`.
- **E2E buat berita**: isi judul/ringkasan/isi, pilih Ortom & kategori, klik "Ajukan ke redaksi" → tersimpan, masuk antrean moderasi di dasbor.

Sebagai Kontributor (isolasi hak akses):
- `/manage/users`, `/manage/roles`, `/manage/analytics` → **403** (sesuai desain).
- `/manage/posts` → 200.

## 4. Perbaikan yang ditemukan & dilakukan saat pengujian

1. **Symlink storage hilang** — gambar berita (`/storage/posts/*.webp`) balas 403, thumbnail & galeri rusak di halaman publik. Diperbaiki dengan `php artisan storage:link`; keduanya kini 200. Catatan: symlink tidak ikut ke git — jalankan `php artisan storage:link` setiap kali setup ulang (sudah termasuk di `composer run setup`? — verifikasi saat setup berikutnya).
2. (Dari sesi sebelumnya, hari yang sama) **Jadwal tayang salah zona waktu** — input `published_at` kini diartikan WIB lalu dikonversi ke UTC di `PostManagementController` (`scheduledAt()`).

## 5. Temuan & hal terbuka

- **Bug tampilan ponsel (perlu perbaikan)**: di lebar 390px, halaman bergeser ke samping karena gambar hero artikel "coba coba" (`img.absolute.inset-0`, lebar natural 1200×570) meluber 818px melewati tepi kanan. Gambar latar absolute itu perlu `object-cover` + pembatas lebar induk, atau `max-w-full`. Belum diperbaiki (di luar cakupan pengujian ini).
- **Gambar agak gepeng**: thumbnail yang sama tampil 1200×750 padahal natural 1200×570 (rasio tidak terjaga) di semua ukuran layar.
- **Aksesibilitas (advisory)**: 18 target ketuk di ponsel lebih kecil dari 24×24px (mis. "Masuk kader", "Terapkan filter"); 5 catatan kontras/landmark axe tingkat ringan.
- **2 risky test** (`Tests\Unit\ExampleTest`, render halaman login di `AuthTest`): tidak melakukan asersi — sebaiknya diberi asersi nyata agar tidak menutupi kegagalan.
- **Error konsol CDN**: `net::ERR_FAILED` untuk Tailwind CDN & Google Fonts diblokir jaringan workspace — bukan bug aplikasi; di produksi tersaji normal.
- Scheduler (`php artisan schedule:work`) tidak berjalan di lokal, jadi counter views/unduhan dan publish terjadwal tidak berjalan otomatis kecuali dijalankan manual.
- Perubahan kode hari ini (`PostManagementController.php`) belum di-commit.

## 6. Pembaruan — pengujian E2E menyeluruh (15 Desember, putaran kedua)

Cakupan: 46 pemeriksaan browser (Playwright di preview :3000) + suite otomatis + lint + PHPStan.

**Alur end-to-end yang lulus:**
- Publik: 14 rute (beranda, agenda, peta, data Kampar, pustaka, aset, kanal, kategori, tag, artikel, arsip, pencarian, login, reset) semua 200; filter ortom, pencarian, dan GeoJSON (3 fitur) bekerja.
- Redaksi: Kontributor membuat berita → masuk antrean moderasi → Editor memutuskan "Terbitkan" → berita tampil di beranda publik. Isolasi hak akses terverifikasi (Kontributor 403 di users/roles/analytics).
- Super Admin: seluruh halaman & form panel 200, export CSV analitik, counter pembaca naik, endpoint SSE hidup.
- Privasi: tidak ada `cadre_members` / `certificate_number` / `estimated_value` bocor ke halaman publik.

**Bug ditemukan & diperbaiki pada putaran ini:**
- Hero beranda meluber di ponsel (halaman bergeser 818px di 390px): `img` hero di `resources/views/welcome.blade.php:176` diberi `max-w-full object-center`. Hasil setelahnya: **tanpa overflow** di 10 rute × 2 ukuran layar.
- Rute `/arsip` dan `/cari` tidak ada (404) — arsip & pencarian memakai query `?q=` di beranda (`/?q=kata`); uji disesuaikan, bukan bug aplikasi.

**Verifikasi ulang setelah perbaikan:** `php artisan test` 75 passed / 385 assertions; Pint PASS 133 file; PHPStan no errors; E2E browser lulus tanpa kegagalan tersisa.

## 7. Investigasi performa — "web terasa lambat"

**Temuan:**
1. Server dev (preview :3000) mati saat diakses — halaman menunggu sampai timeout sebelum `php artisan serve` hidup lagi. Ini penyebab utama kesan lambat. Setelah hidup, semua halaman balas 40–95 ms.
2. Tailwind dimuat dari CDN (`@tailwindcss/browser@4`) dan font dari Google Fonts — di jaringan yang lambat/blokir CDN, render tertunda lama meski HTML sudah balas.
3. `manage/taxonomies/index.blade.php` memuat Tailwind tanpa `defer` (memblokir render).

**Yang dilakukan:**
- `preconnect` ke `cdn.jsdelivr.net` (+`unpkg.com` di peta, +Google Fonts di beranda) ditambahkan di `welcome.blade.php`, `public/map.blade.php`, `layouts/auth.blade.php`, `layouts/manage.blade.php`, `manage/taxonomies/index.blade.php`.
- Script Tailwind di `manage/taxonomies/index.blade.php` diberi `defer`.
- Cache route & view diaktifkan (`php artisan optimize`).

**Hasil pengukuran (dua run berurutan):** `/` 95→58 ms, `/posts/coba-coba` 58→56 ms, `/kanal/PCM` 54→47 ms — semua halaman publik < 100 ms.

**Catatan penting:** `php artisan optimize` (config cache) membuat 38 tes gagal karena `.env` dibekukan saat tes berjalan; `composer run test` sudah menjalankan `config:clear` lebih dulu. Setelah `config:clear`, suite kembali 75 passed / 385 assertions — sama seperti baseline. Di produksi config cache aman dan disarankan.

## 8. Investigasi performa — tindak lanjut (15 Desember, malam)

**Akar masalah "web lambat":**
1. Server dev (preview :3000) mati saat diakses — permintaan menunggu sampai timeout. Ini penyebab utama. Setelah hidup: semua halaman 40–95 ms.
2. Tailwind & font dari CDN (jsdelivr, Google Fonts, unpkg) — di jaringan yang lambat/memblokir CDN, render tertunda meski HTML sudah balas.
3. `manage/taxonomies/index.blade.php` memuat Tailwind tanpa `defer`.
4. Cache route & view belum aktif.

**Optimasi:** preconnect ke CDN di 5 file view (`welcome`, `public/map`, `layouts/auth`, `layouts/manage`, `manage/taxonomies/index`), `defer` pada Tailwind di taksonomi, `php artisan optimize`.

**Hasil:** `/` 95→58 ms, `/posts/coba-coba` 58→56 ms, `/kanal/PCM` 54→47 ms (dua run berurutan; semua < 100 ms).

**Insiden terkait & perbaikan permanen:** menjalankan `php artisan test` saat config cache aktif membuat `RefreshDatabase` memakai DB dev (MySQL `portalmu`) dan mengosongkannya. Data dev dipulihkan dengan `migrate:fresh --seed`. Pencegahan permanen: `tests/TestCase.php` kini memeriksa koneksi sebelum migrasi dan menolak berjalan (dengan pesan jelas) bila koneksi bukan SQLite `:memory:` — terverifikasi: tanpa cache → 75 passed; dengan cache → tes menolak dan DB dev tetap utuh. Pitfall juga dicatat di `AGENTS.md`.

**Verifikasi browser (kode final):** ponsel 390px & desktop 1280px — klik "Masuk kader" → login Super Admin → masuk dasbor → buka Redaksi Berita: semua lulus, tanpa page error, tanpa overflow, tanpa clipped text/overlap. Error konsol tersisa hanya CDN yang diblokir jaringan workspace.

## 9. Notifikasi galat (error handler UI) — 15 Desember, malam

**Yang dibuat:**
- Komponen `resources/views/components/notification.blade.php` — banner notifikasi merah (galat) / hijau (sukses), ikon, tombol tutup, hilang otomatis 8 detik, `role="alert"`/`status`, tanpa dependensi JS eksternal.
- Dipasang di: `layouts/manage.blade.php` (semua error validasi ditampilkan sebagai daftar, bukan hanya yang pertama; `session('error')` & `session('status')` ikut), `auth/login.blade.php`, `auth/forgot-password.blade.php`, `auth/reset-password.blade.php`, `manage/taxonomies/index.blade.php`.
- Terjemahan validasi bahasa Indonesia: `lang/id/validation.php` baru (±100 pesan: wajib diisi, format gambar, ukuran maksimum, konfirmasi sandi, dll.), locale default `id` di `config/app.php` dan `.env`.

**Verifikasi (browser nyata, semua lulus):**
- Sandi salah → banner merah "Kredensial tidak valid."
- Form berita kosong → banner berisi daftar: "Kolom Ortom wajib diisi. Kolom judul wajib diisi. Kolom kategori wajib diisi."
- Upload berkas bukan gambar → banner: "Thumbnail harus berupa gambar. Format thumbnail harus: jpg, jpeg, png, webp."
- Tombol tutup menghilangkan banner; banner hilang sendiri setelah 8 detik.
- `php artisan test` 75 passed / 385 assertions; Pint PASS 134 file; PHPStan no errors.
