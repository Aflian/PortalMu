# Memory Agent — Portal Berita Muhammadiyah Bangkinang Kota

File ini menyimpan konteks kerja berkelanjutan agar instance Claude Code berikutnya bisa melanjutkan tanpa kehilangan keputusan penting.

## Status Proyek Saat Ini

- **Fase**: Implementasi Fase 1 Fondasi.
- **Task tracker**: `task/TASK_TRACKER.md` memisahkan pekerjaan selesai, belum selesai, dan hasil verifikasi.
- **Verifikasi terakhir**: `composer run lint:check`, `composer run types:check`, `php artisan test` lolos (20 tes, 39 assertions).
- **Progres**: F1-01 s.d. F1-10 selesai; F1-11 (UI matriks permission) dan F1-12 (scheduler jobs) belum selesai.
- **Commit terakhir**: `23ef20c feat(foundation): tambah peran, ortom, relasi user, dan tes fondasi`. Perubahan Auth/RBAC berikutnya belum di-commit.
- **Keterbatasan**: Password reset email belum diimplementasikan; isolasi aktif berupa route/input checks, bukan global scopes otomatis; scheduler jobs ditunda sampai model terkait tersedia.
- **State Repo**: Laravel Livewire starter kit, fitur fondasi sedang dikembangkan.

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
- Tailwind 4, Vite (vite-plus)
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
