# Memory Agent — Portal Berita Muhammadiyah Bangkinang Kota

File ini menyimpan konteks kerja berkelanjutan agar instance Claude Code berikutnya bisa melanjutkan tanpa kehilangan keputusan penting.

## Status Proyek Saat Ini

- **Fase**: Fase 1–5 selesai implementasi dan verifikasi otomatis. F6-01 sampai bukti Playwright tersedia; sisa F6-02 beban produksi, F6-04 restore MySQL nyata, dan UAT interaksi manual penuh.
- **Task tracker**: `task/TASK_TRACKER.md` memisahkan implementasi dari verifikasi manual. F4-07 dan F4-09 telah terverifikasi otomatis; F6-04 masih butuh restore MySQL produksi; F6-05 memiliki smoke Playwright dan UAT interaksi manual yang terbuka.
- **Verifikasi terbaru**: Agenda `/agenda` sekarang memiliki kalender bulanan/filter. Unduhan PDF memiliki Cache-Control publik 24 jam. Playwright Chromium + `scripts/uat-browser.mjs` lulus smoke desktop/mobile; login Super Admin dan form create berita terverifikasi. Script backup/restore lokal tersedia. Full suite terbaru 76 tests/376 assertions, 1 skip fallback GD, Pint dan PHPStan lulus.
- **Verifikasi lama**: `composer run test` lulus 62 tests/266 assertions (2 risky lama); Pint dan PHPStan (0 errors) lulus. Seeder demo diuji idempoten, fixture statistik/aset/AUM tidak dipublikasikan sebelum verifikasi. Peta `/peta-aum` memakai GeoJSON terverifikasi, ikon SVG per kategori, dan dialog detail; `PublicMapTest` + `PhaseFourPublicTest` lulus 4 tests/29 assertions. Leaflet SRI cocok dengan CDN, URL GeoJSON relatif satu origin, GET `/peta-aum/geojson` 200 dengan 3 fitur, Blade cache, JS syntax, contrast, dan diff check lulus; UAT browser belum dilakukan. Catatan database: `migrate:fresh` sempat dijalankan selama sesi dan menghapus data lokal lama; pulihkan backup bila data itu diperlukan.
- **Progres**: Beranda `resources/views/welcome.blade.php` dan detail artikel `resources/views/posts/show.blade.php` sudah memakai data nyata dari database. Detail artikel menampilkan penulis, Ortom, kategori, tag, thumbnail, galeri, views dari `views_count` + buffer, related posts, dan share WhatsApp dari controller; tidak ada judul/tanggal/angka/gambar contoh yang tersisa. Empty state beranda membedakan “belum ada berita terbit” dan “tidak ada hasil filter”.
- **Cache publik**: `app/Services/PublicCache.php` hanya menyimpan ID/array karena `config/cache.php` memakai `serializable_classes => false` (default Laravel 13). Jangan cache objek Eloquent/paginator. Ringkasan statistik/aset memakai cache `portal:kampar:summary`, `portal:assets:summary`, dan `portal:home:assets:summary` (24 jam, diinvalidasi saat verifikasi). Cache aset di halaman beranda dan halaman `/aset-wakaf` memiliki key terpisah karena struktur payload berbeda; controller aset rebuild cache legacy tanpa `rows`. Indeks FULLTEXT `ft_posts_search` hanya dibuat di MySQL; SQLite memakai `LIKE`. livewire/blaze tidak mengompilasi directive `@php(...)` inline dengan benar; gunakan blok `@php ... @endphp` penuh di Blade.
- **Commit**: `a16dc1a` berisi hardening Fase 6; perubahan UI, media, agenda, Playwright, dan tracker terakhir belum di-commit dalam satu rangkaian proyek.
- **Operasional**: scheduler butuh cron `schedule:run` tiap menit; queue jobs memakai `QUEUE_CONNECTION=database`, jalankan `php artisan queue:work`. Email nyata butuh SMTP/provider; `MAIL_MAILER=log` hanya mencatat.
- **Belum diverifikasi manual di browser/UAT**: interaksi editor rich text/upload media, CRUD user modal, role matrix simpan, moderasi, keyboard dialog/Leaflet, reset email end-to-end, dan viewport nyata di luar Playwright smoke.
- **State Repo**: file `.github/copilot-instructions.md` muncul sebagai untracked dan tidak terkait dengan pekerjaan ini; jangan ikut commit.

## Keputusan Arsitektur yang Telah Disepakati

| Aspek | Keputusan | Referensi |
|---|---|---|
| Auth | Email atau NBM di satu kolom | PRD FR-01 |
| RBAC | 5 peran, isolasi per Ortom via global scope | PRD FR-02 |
| Master data | PCM → Ortom → Ranting/AUM hierarki | PRD FR-03 |
| Soft delete | Berita 14 hari di tempat sampah | PRD FR-04 |
| Cache | Event-driven invalidasi + TTL | PRD §11 |
| Privasi | Kolom whitelist di query publik | PRD §10 |
| GIS | GeoJSON + Leaflet/OSM | PRD FR-11, FR-12 |
| Laporan semesteran | 1 per unit per semester, flow draft→submitted→verified | PRD FR-14 |

## Stack & Tools Confirmed

- PHP 8.3, Laravel 13, Livewire 4 + Blaze
- Tailwind 4 via CDN browser `https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4`; token di `<style type="text/tailwindcss"> @theme`, tanpa build Vite untuk Blade server-rendered. `welcome.blade.php` masih memakai Play CDN v3 dan belum dikonversi.
- Pest, Pint, PHPStan/Larastan
- SQLite (dev), MySQL utf8mb4 (prod)

## Konvensi Kode

- Pesan commit: Conventional Commits bahasa Indonesia (lihat `SKILL.md`).
- Penamaan class/method/field: ikuti PSR-12, bahasa Inggris standar Laravel.
- Penamaan route/controller/action: mengikuti pola RESTful Laravel.
- Migration: nama deskriptif, indeks komposit per `DATABASE.md`.
- Model: gunakan `HasFactory`, `SoftDeletes`, scope isolasi Ortom.
- Livewire: component per fitur, pakai `#[Layout]` dan `#[Title]`.

## Hal yang Perlu Diperhatikan Saat Mulai Bekerja

1. Selalu baca `PRD.md`, `DATABASE.md`, `DESIGN.md`, `FLOWWORK.md` sebelum menulis kode fitur baru.
2. Periksa `CLAUDE.md` untuk command dan konvensi.
3. Cek `log/CHANGELOG.md` untuk riwayat perubahan.
4. Pastikan isolasi data Ortom lolos test (403 saat akses lintas unit).
5. Jangan ekspos kolom sensitif di endpoint publik.
6. Gunakan design token dari `DESIGN.md` — jangan hardcode warna/font.
7. Setiap perubahan signifikan: tambah entri di `log/CHANGELOG.md` dan perbarui file ini bila perlu.

## Blokir / Pertanyaan Terbuka (dari PRD §15)

1. Stack final (framework PHP, cache driver, hosting) belum ditetapkan — PRD mengasumsikan PHP-FPM + MySQL.
2. Peran terpisah **Majelis Wakaf** untuk validasi aset (usulan: ya, hak tambahan `asset.verify`)?
3. Pengguna boleh lebih dari satu peran? (usulan v1: satu peran)
4. Sumber data awal warga/kader/aset: impor Excel atau input ulang?
5. Kebijakan retensi data kader & persetujuan pribadi perlu disepakati.
6. Domain, branding (logo, palet warna), dan dukungan Cloudflare perlu dikonfirmasi.

## Rencana Implementasi Fase 1 (dari PRD §13)

| Urutan | Cakupan | Fitur |
|---|---|---|
| 1 | Fondasi | FR-01 auth, FR-02 RBAC, FR-03 master Ortom, FR-20 infra |
| 2 | Redaksi | FR-04 menulis, FR-05 moderasi, FR-06 kategori/tag, FR-07 media |
| 3 | Portal Publik | FR-08 beranda/artikel, FR-09 kanal, FR-10 pencarian/filter |
| 4 | GIS & Dakwah | FR-11 peta AUM, FR-12 pin-picker, FR-17 agenda, FR-18 pustaka |
| 5 | Data Persyarikatan | FR-13 statistik, FR-14 laporan, FR-15 rekap aset, FR-16 inventaris |
| 6 | Evaluasi & Hardening | FR-19 dasbor, uji beban, keamanan, UAT |

---

> Update file ini saat ada keputusan baru, perubahan rencana, atau temuan penting selama pengembangan.
