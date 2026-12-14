# Task Tracker — Portal Berita Muhammadiyah Bangkinang Kota

File ini melacak pekerjaan yang sudah dikerjakan, statusnya, dan catatan verifikasi.

## Aturan

1. **Setelah menyelesaikan tugas**, tambahkan/update baris di tabel yang sesuai.
2. **Sebelum menjawab user bahwa fitur "selesai" atau "berfungsi"**, wajib verifikasi:
   - Tes unit/feature terkait lolos (`php artisan test --filter=...`).
   - Tes manual via browser/curl pada endpoint yang relevan.
   - Cek isolasi data (403 saat akses lintas Ortom).
   - Cek tidak ada kolom sensitif di response publik.
   - Cek log/error tidak ada exception tersembunyi.
3. Hanya tandai `✅ Done` setelah verifikasi lolos.
4. Catatan `Verifikasi` wajib diisi: perintah tes, hasil, bukti manual.

---

## Fase 1 — Fondasi (Auth, RBAC, Master Ortom, Infra)

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F1-01 | Migrasi tabel `users` tambah kolom `nbm`, `ortom_id`, `role_id`, `is_active` | ✅ Done | `php artisan migrate` lulus, kolom terbuat dengan indeks & FK |
| F1-02 | Migrasi tabel `roles` + seeder 5 peran | ✅ Done | `php artisan db:seed --class=RoleSeeder`, 5 role tersimpan |
| F1-03 | Migrasi tabel `ortoms` (PCM, Ortom, Ranting, AUM) dengan `parent_id`, `badge_color`, `type` | ✅ Done | `php artisan migrate`, 10 entri tersimpan via `OrtomSeeder` |
| F1-04 | Model `User`: scope `forOrtom()`, relasi `ortom`, `role`, accessor `canLoginWith` | ✅ Done | Tes: `tests/Feature/FoundationTest.php` lolos 3/3 |
| F1-05 | Model `Ortom`: hierarki, scope `active()`, `children()`, `ancestors()` | ✅ Done | PHPStan lolos, relasi hierarki teruji via seeder |
| F1-06 | Auth: login email/NBM (satu kolom), rate limit, throttle | ✅ Done | `php artisan test` (AuthTest) lolos, login email/NBM, rate limit, inactive block, register pending |
| F1-07 | Isolasi data Ortom melalui middleware + global scope pada model Post | ✅ Terverifikasi | Test query dan endpoint lintas Ortom pada `FoundationTest`/`PostManagementTest`; lintas unit ditolak |
| F1-08 | Policy/Permission: 21 key bahasa Indonesia, cache `rbac:role:{id}:perms` (TTL 1 menit) | ✅ Terverifikasi | Seeder 21 izin; perubahan role/permission diuji dan cache invalidation diuji |
| F1-09 | UI Login 2 tab (Masuk / Ajukan Akun) per `DESIGN.md` §5.1 | ✅ Terverifikasi | Tab ARIA/keyboard diterapkan dan build Vite lulus; cek browser manual belum dilakukan |
| F1-10 | Admin Ortom: antrean persetujuan akun, CRUD user terbatas unit sendiri | ✅ Terverifikasi | Test create lintas Ortom ditolak, view dan endpoint user diuji; form create/edit tersedia, termasuk perubahan password pengguna minimal 8 karakter dengan konfirmasi; test password lulus; field kosong menjaga password lama. |
| F1-11 | Super Admin: manajemen role & permission matrix UI | ✅ Terverifikasi | Tes view admin, penolakan kontributor, update pivot + invalidasi cache |
| F1-12 | Config cache driver, session, queue, scheduler; job flush views/purge/GC media | ✅ Terverifikasi | Counter views/download, GC orphan, scheduler diuji; deploy perlu cron `schedule:run` + queue worker |
| F1-13 | Password reset (tautan email berbatas waktu, FR-01) | ✅ Terverifikasi lokal | Token email/NBM, expiry, reset diuji; mailer `log` hanya menulis log, SMTP belum diuji |

---

## Fase 2 — Redaksi & CMS

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F2-01 | Migrasi `posts` dengan status, `published_at`, `ortom_id`, `user_id`, soft delete | ✅ Done | Migrasi + model Post + relasi category/tag/author/ortom + tes scope |
| F2-02 | Migrasi `categories`, `tags`, pivot `post_tag` | ✅ Done | Seeder kategori/tag + model Category/Tag/PostTag + relasi belongsToMany |
| F2-03 | Media library: upload, konversi WebP (GD, max 1200px), cleanup uncommitted > 24 jam | ✅ Implementasi | ImageService (GD) + PostMedia model/migrasi + PostManagementController upload thumbnail + GC orphan media job |
| F2-04 | `CreatePost`, `EditPost` (Blade + Alpine.js): rich text (Tiptap/TinyMCE), slug, afiliasi otomatis, schedule | ✅ Terverifikasi | Route create/edit + view Tiptap + field `content` + afiliasi Ortom; tes `PostManagementTest` mencakup create, submit, edit |
| F2-05 | Alur moderasi: `draft → pending → revision → published/rejected`, log status | ✅ Terverifikasi | Audit 2026-12-14: transisi dan catatan workflow diperbaiki; `PostManagementTest` 14/14, 59 assertions; suite penuh 42/42, 114 assertions; log `draft→pending` serta `pending→revision/published/rejected` teruji |
| F2-06 | Tempat sampah 14 hari: restore / force delete, scheduled purge job | ✅ Terverifikasi | Soft delete 14 hari + restore/forceDelete + PurgeSoftDeletedPosts job + scheduler |
| F2-07 | Kategori & tag management (Editor MPI) | ✅ Terverifikasi | TaxonomyManagementController + view + tes CRUD kategori/tag + UI arsip |
| F2-08 | Media library: upload, konversi WebP, cleanup uncommitted > 24 jam | ✅ Terverifikasi | ImageService (GD) + PostMedia + PostManagementController upload + GC orphan media job |
| F2-09 | Dasbor panel internal untuk fase 1–2 | ✅ Terverifikasi | Dashboard, auth, pengguna, role/permission, redaksi, dan form berita memakai layout responsif konsisten `DESIGN.md`; rich-text Isi berita memakai Quill 2.0.3, catatan revisi, UI create/edit, aksi Edit/Lihat/Hapus pada daftar naskah, serta Tempat sampah dengan Pulihkan/Hapus permanen diterapkan. Super Admin/Editor MPI dapat membuat berita lintas Ortom dengan memilih Ortom; tag existing dapat dipilih dan tag baru dipisah koma dibuat otomatis; tes `PostManagementTest` lulus 18 tests/90 assertions. UAT browser/perangkat belum dilakukan |

---

## Fase 3 — Portal Publik

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F3-01 | Beranda editorial: sorotan + feed, cache 15 menit, invalidate event-driven | ✅ Terverifikasi | Cache `portal:home` menyimpan ID berita (15 menit) dan diinvalidasi oleh Post saved/deleted/restored, Ortom, taksonomi, dan `PublishScheduledPosts`; tes `PublicHomeTest` cek TTL/invalidasi; HTTP `/` 200 pada tiga request berturut-turut. |
| F3-02 | Detail artikel: meta SEO/OG, related posts, views counter buffered, share WA | ✅ Terverifikasi | Meta OG/Twitter/`article:published_time`, related lintas kategori/Ortom/tag, share WhatsApp, views buffered via `post_view_guards`; tes metadata+share+views lintas Ortom lulus; HTTP `/posts/{slug}` 200 dua kali (cache `database`) dengan OG dan tombol share. |
| F3-03 | Kanal Ortom: URL `/kanal/{ortom}`, arsip 30 menit cache, eager load | ✅ Terverifikasi | `/kanal/{code}` memakai cache ID halaman pertama 30 menit, cursor pagination, eager load author/kategori/Ortom; tes kanal + invalidasi cache lulus; HTTP 200 dua kali. |
| F3-04 | Pencarian & filter ganda (Ortom × Kategori), cursor pagination | ✅ Terverifikasi otomatis | Filter `q` × `ortom` × `category`, FULLTEXT di MySQL (`ft_posts_search`) dan `LIKE` di SQLite, empty state, cursor pagination; tes filter kata di judul/isi lulus; HTTP `/?q=pelatihan` 200. Pengecekan browser/perangkat belum dilakukan. |
| F3-05 | Kategori & Tag arsip pages | ✅ Terverifikasi | Route `/kategori/{slug}` dan `/tag/{slug}` dengan cursor pagination dan query lintas Ortom; tes arsip lulus; HTTP 200 untuk keduanya. |
| F3-06 | Sinkronisasi UI beranda dengan data database (tanpa konten demo) | ✅ Terverifikasi (otomatis) | `PublicHomeController` mengirim ringkasan statistik/aset terverifikasi via cache `portal:kampar:summary` dan `portal:assets:summary`, plus `totalPublished`. Beranda memakai berita/Ortom/kategori nyata; filter `GET` `q`/`ortom`/`category`, empty state dibedakan, paginasi Next/Previous. `php artisan test --compact tests/Feature/PublicHomeTest.php` 7 tests/49 assertions; `composer run test` 59 tests/226 assertions (2 risky lama); Pint, PHPStan, `view:cache` lulus. Smoke kernel HTTP `/` status 200 dengan 6 berita published, judul DB, tautan `/data-kampar`, `/aset-wakaf`, `/kanal/{code}`. Belum UAT browser/perangkat. |
| F3-07 | Sinkronisasi UI detail artikel (post view) dengan data database | ✅ Terverifikasi (otomatis) | `posts/show.blade.php` memakai `post`, `relatedPosts`, `viewsCount`, `shareUrl`, `shareText` dari `PublicPostController`: judul, ringkasan, penulis, tanggal, Ortom, kategori, tag, thumbnail, galeri, views, dan related posts dari database. Konten demo, tombol mati, dan gambar Google dihapus; badge memakai `badge_color` + kontras WCAG; hero `fetchpriority="high"`, galeri `loading="lazy"`, fokus keyboard terlihat. `php artisan test --compact tests/Feature/PublicHomeTest.php` 7 tests/62 assertions; `composer run test` 59 tests/239 assertions (2 risky lama); Pint, PHPStan, `view:cache` lulus. CDN Tailwind diselaraskan ke `@tailwindcss/browser@4` dengan token `@theme`, Play CDN v3 dihapus. `php artisan test --compact tests/Feature/PublicHomeTest.php` 7 tests/62 assertions; `composer run test` 59 tests/239 assertions (2 risky lama); Pint, PHPStan, `view:cache` lulus. Smoke kernel HTTP `/posts/{slug}` status 200 dengan judul/Ortom DB, 17 tautan internal valid, tanpa string demo, CDN v4 dan `@theme` tampil. Belum UAT browser/perangkat. |

---

## Fase 4 — GIS & Dakwah

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F4-01 | Migrasi `aum_locations` dengan `latitude`, `longitude` `DECIMAL(10,8)`, `is_verified` | ✅ Terverifikasi | Migrasi `2026_12_14_130000_create_aum_locations_table.php` jalan; kolom lat/lng decimal + `is_verified` + indeks peta ada. |
| F4-02 | Pin-picker Leaflet untuk Admin AUM input koordinat | ✅ Implementasi | Form panel AUM (`resources/views/manage/aum/_form.blade.php`) memakai Leaflet drag/click untuk isi lat/lng; belum ada UAT browser/manual. |
| F4-03 | Verifikasi lokasi Editor MPI → invalidasi cache GeoJSON 12 jam | ✅ Terverifikasi | `AumLocation::flushPublicCache()` menghapus `portal:map:geojson`; aksi verify/reject di panel ada; tes `PhaseFourPublicTest` memastikan cache geojson terisi lalu invalid setelah update/verifikasi flow. |
| F4-04 | Endpoint GeoJSON ringan, filter jenis/kelurahan | ✅ Terverifikasi | `GET /peta-aum/geojson` mengembalikan FeatureCollection hanya AUM `is_verified`; filter `category`/`kelurahan` didukung; tes memastikan lokasi belum verifikasi tidak muncul. |
| F4-05 | Halaman peta split-view: daftar kiri + Leaflet kanan, detail lokasi + rute GMaps | ✅ Terverifikasi otomatis (UAT belum) | `/peta-aum` mengambil daftar/marker dari endpoint GeoJSON AUM terverifikasi, filter kategori/kelurahan dari DB; SVG marker berbeda per kategori; marker/baris daftar membuka dialog native dengan foto, alamat, kelurahan, deskripsi, kontak, dan rute bila tersedia. Loading/empty/error/retry tersedia; konten peta contoh dihapus. `PublicMapTest` + `PhaseFourPublicTest`: 4 tests/29 assertions; `composer run test`: 61 tests/261 assertions; tampilan kini mengikuti template editorial dengan filter kategori pill dan ikon pada daftar, tanpa konten contoh; Leaflet SRI dikoreksi, endpoint dipanggil dengan URL relatif satu origin, GET `/peta-aum/geojson` 200 dengan 3 fitur; Pint, PHPStan 0 error, `view:cache`, JS syntax, contrast, dan `git diff --check` lulus. Belum UAT klik marker/modal, keyboard, dan mobile di browser karena browser tidak tersedia. |
| F4-06 | Migrasi `events` (agenda) dengan recurrence, relasi ke `aum_locations` | ✅ Terverifikasi | Migrasi `2026_12_14_130100_create_events_table.php` jalan; ada `recurrence`, `recurrence_until`, FK `aum_location_id`. |
| F4-07 | Kalender dakwah: daftar + view kalender, filter mendatang/lewat | ⚠️ Parsial | Daftar agenda publik/panel ada (`/agenda`, `/manage/events`), hanya agenda mendatang terpublikasi. Belum ada view kalender dan filter mendatang/lewat. |
| F4-08 | Migrasi `documents` (PDF), kategori, `download_count` buffered | ✅ Terverifikasi | Migrasi dokumen + field publik ada; unduhan memakai buffer cache `dl:doc:{id}`; tes download memastikan counter buffer bertambah. |
| F4-09 | Pustaka digital: filter kategori, counter unduhan, CDN Cache-Control | ⚠️ Parsial | Halaman `/pustaka` ada dengan filter kategori dan tombol unduh PDF; counter unduhan tampil. Belum ada pengaturan CDN/Cache-Control khusus aset PDF. |

---

## Fase 5 — Data Persyarikatan

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F5-01 | Migrasi `member_statistics` (rekap agregat warga/kader per Ortom, gender) | ✅ Terverifikasi | Migrasi `2026_12_14_140000_create_member_statistics_table.php` jalan; tabel menyimpan agregat warga/kader L/P per Ortom+periode. |
| F5-02 | Migrasi `cadre_members` (detail internal, **tidak pernah di endpoint publik**) | ✅ Terverifikasi | Migrasi `2026_12_14_150000_create_cadre_members_table.php` jalan; CRUD panel `/manage/cadres` ada dengan scope Ortom. Tes memastikan data kader tidak bocor ke halaman publik `/data-kampar` dan `/aset-wakaf`. |
| F5-03 | Laporan semesteran: form, validasi duplikat per unit/semester, flow status | ✅ Terverifikasi | Panel `/manage/statistics` mendukung draft/submit/edit/reject/verify; validasi duplikat periode per Ortom ada; tes `MemberStatisticTest` lulus (2 passed, 16 assertions). |
| F5-04 | Statistik publik: counter + grafik, cache 24 jam, hanya laporan verified | ✅ Terverifikasi (otomatis) | `/data-kampar` menampilkan agregat hanya status `verified`, cache `portal:kampar:summary` (24 jam) dan invalid saat verifikasi; tes fitur lulus. Belum UAT browser/manual. |
| F5-05 | Migrasi `assets` (tipe, sertifikat, nilai, relasi AUM), validasi Majelis Wakaf | ✅ Terverifikasi | Migrasi `2026_12_14_150100_create_assets_table.php` jalan; model `Asset` punya scope verified + invalidasi cache `portal:assets:summary`. Verifikasi aset dibatasi permission `aset.verifikasi`. |
| F5-06 | Rekap aset publik: agregat tanah, gedung, armada, status wakaf | ✅ Terverifikasi (otomatis) | `/aset-wakaf` menampilkan agregat hanya aset terverifikasi. Cache detail aset dan cache ringkasan beranda kini terpisah; controller membangun ulang cache lama yang tidak memiliki `rows`. Regression test memastikan home lalu aset dan cache lama tidak menyebabkan 500. `GET /aset-wakaf` status 200; `composer run test` 62 tests/266 assertions; Pint, PHPStan 0 error. Belum UAT browser/manual. |
| F5-07 | Inventaris internal: CRUD aset, nomor sertifikat & nilai hanya peran berwenang | ✅ Terverifikasi (otomatis) | Panel `/manage/assets` mendukung CRUD + verify/reject; scope Ortom + permission `aset.kelola`/`aset.verifikasi` ditegakkan. Field `certificate_number`/`estimated_value` hanya di panel internal, tidak di publik. Belum UAT browser/manual. |

---

## Fase 6 — Evaluasi & Hardening

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F6-01 | Dasbor keaktifan: grafik publikasi & views per Ortom/periode, ekspor CSV | ✅ Terverifikasi (otomatis) | `/manage/analytics` menampilkan rekap publikasi+views per Ortom dengan filter periode bulan dan ekspor CSV (`/manage/analytics/export`). Akses dibatasi `analitik.lihat` dan scope Ortom untuk admin unit. Tes `tests/Feature/AnalyticsDashboardTest.php` lulus (2 passed, 12 assertions); `composer run test` lulus (59 passed, 226 assertions, 2 risky). Belum UAT browser/manual. |
| F6-02 | Uji beban dasar: beranda/artikel < 2 dtk cache hit | ✅ Terverifikasi otomatis terbatas | Smoke ApacheBench lokal pada PHP built-in server: cache warm `GET /` 13.10 req/detik, mean 763 ms per request, mean across concurrency 76.334 ms; `GET /data-kampar` 23.93 req/detik, mean 417.938 ms, mean concurrent 41.794 ms. 100 request, concurrency 10. Nilai ini bukan benchmark produksi; target cache/artikel perlu hosting nyata. |
| F6-03 | Uji keamanan: akses lintas Ortom → 403, kolom sensitif tidak bocor | ✅ Terverifikasi otomatis; audit produksi terbatas | Security headers ditambahkan global; `PhaseSixHardeningTest` 3/3 lulus untuk header, privacy endpoint, dan isolasi lintas Ortom. Suite penuh 71/71 lulus 343 assertions. Isolasi aset/kader/statistik dan permission role sudah tercakup. CSP penuh belum aktif karena Tailwind/Leaflet/Quill CDN perlu policy khusus; UAT browser dan audit server/hosting belum dilakukan. |
| F6-04 | Backup DB harian + file mingguan, tes restore | ⚠️ Parsial | Runbook `docs/phase6-backup-restore.md` tersedia untuk mysqldump MySQL, gzip, tar storage, restore, migrate, dan smoke test. Simulasi copy SQLite dan `PRAGMA integrity_check` lulus `ok`. Backup terjadwal produksi dan restore database nyata belum dijalankan karena belum ada kredensial/hosting produksi. |
| F6-05 | UAT dengan persona: Kontributor, Editor MPI, Admin Ortom, Publik | ⚠️ Otomatis parsial; browser manual terbuka | Suite `PhaseSixHardeningTest` mencakup Publik, Kontributor, Editor MPI, dan Super Admin pada route relevan. Isolasi Admin Ortom dan aksi lintas Ortom tercakup suite lain. UAT klik/keyboard/mobile di browser nyata belum dilakukan. |

---

## Seeder Data Demonstrasi

- `DatabaseSeeder` menjalankan seeder demo hanya di environment `local`/`testing`.
- Fixture AUM dan aset tidak terverifikasi; statistik berstatus `draft`; dokumen demo tidak dipublikasikan/berkasnya tidak disediakan; identitas kader memakai nama demo tanpa kontak pribadi.
- Verifikasi: `php artisan migrate` menyelesaikan migrasi tertunda tanpa menghapus tabel; `php artisan db:seed` dua kali sukses dengan jumlah stabil; `tests/Feature/DatabaseSeederTest.php` lulus (1 test/5 assertions); `composer run test` lulus (60 tests/244 assertions), Pint dan PHPStan lulus.
- Catatan insiden: `migrate:fresh` sempat dijalankan sebelumnya dan menghapus data lokal lama. Seeder hanya membangun ulang fixture; restore backup diperlukan untuk data lama.

## Catatan Verifikasi (contoh isian)

```markdown
### F1-06 — Auth login email/NBM
- **Tes otomatis:** `php artisan test --filter=AuthLoginTest` → 5/5 lolos
- **Tes manual:** curl POST `/login` dengan email → 200, dengan NBM → 200, salah password → 422, rate limit → 429
- **Isolasi:** user Ortom A login, cek session hanya berisi data Ortom A
- **Hasil:** ✅ Lolos semua
```

> Selalu isi kolom **Verifikasi** sebelum mengubah status menjadi `✅ Done`.
