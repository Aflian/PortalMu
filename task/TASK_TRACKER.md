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
| F1-09 | UI Login 2 tab (Masuk / Ajukan Akun) per `DESIGN.md` §5.1 | ✅ Terverifikasi otomatis | Login/register tab ARIA dan keyboard diimplementasikan; `AuthTest` mencakup alur auth. Klaim build Vite di catatan lama tidak dipakai sebagai bukti terkini; UAT keyboard/browser belum dilakukan. |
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
| F2-03 | Unggah thumbnail/galeri dan pencatatan file media | ✅ Terverifikasi (otomatis + manual) | Thumbnail dan galeri create/update memakai `ImageService`, disk `public`, `MediaFile` committed, serta `PostMedia` untuk daftar galeri. Penggantian/hapus galeri menghapus file dan record; force-delete/purge juga membersihkan galeri. UI create/edit mendukung unggah multi-foto. Test media: `PostManagementTest` 22 tests/112 assertions lulus (15/12/2026). Verifikasi manual HTTP 15/12/2026: unggah PNG 1600x800 saat create post → WebP tersimpan di `storage/app/public/posts/` dan tercatat di `posts.thumbnail_path`. Catatan: `public/storage` (symlink) belum ada; `php artisan storage:link` wajib dijalankan agar media tersaji. |
| F2-04 | `CreatePost`, `EditPost`: editor rich text, slug, afiliasi Ortom, jadwal | ✅ Terverifikasi (otomatis + manual) | UI create/edit memakai Quill 2.0.3 dan mengirim semantic HTML. `RichTextSanitizer` mempertahankan tag format yang diizinkan, menghapus script/event attributes, serta menolak skema link berbahaya; sanitasi diterapkan saat simpan/update dan sebelum render publik. Tes `PostManagementTest` memastikan format tetap tersimpan saat create/update dan payload berbahaya dibuang; `PublicHomeTest` memastikan HTML aman dirender. Verifikasi manual HTTP 15/12/2026: payload `<script>`/`onerror`/`javascript:` dibuang saat simpan (`<p>Isi <strong>berita</strong> uji.</p>` tersisa), tag baru dari form terbuat dan terhubung via `post_tags`, isolasi Ortom 403 untuk kontributor lintas unit, artikel publik `/posts/{slug}` 200 menampilkan konten tersanitasi. Full suite 73 tests/376 assertions lulus, Pint PASS 133 file, PHPStan no errors. UAT browser belum dilakukan. |
| F2-05 | Alur moderasi: `draft → pending → revision → published/rejected`, log status | ✅ Terverifikasi (otomatis + manual) | Tes `PostManagementTest` dan full suite membuktikan create/submit, review, catatan workflow. Verifikasi manual HTTP 15/12/2026: kontributor submit → `pending` (log `draft→pending`), editor-mpi publish → `published` dengan `published_at` dan reviewer terisi (log `pending→published`). `composer run test` lulus 73 tests/376 assertions, 1 skip fallback GD. UAT browser moderasi belum dilakukan. |
| F2-06 | Tempat sampah 14 hari: restore / force delete, scheduled purge job | ✅ Terverifikasi (otomatis + manual) | Route restore/force delete, guard usia 14 hari, job `PurgeSoftDeletedPosts`, dan scheduler tersedia; `PostManagementTest` mencakup tampilan hapus/pulihkan. Verifikasi manual HTTP 15/12/2026: soft delete 302 → artikel publik 404 → restore superadmin mengembalikan `published` dan publik 200 (log `published→deleted→published`); force delete 409 untuk item berumur <14 hari sesuai guard `PostManagementController.php:409` (pembersihan permanen ranah job purge). UAT browser belum dilakukan. |
| F2-07 | Kategori & tag management (Editor MPI) | ✅ Terverifikasi (otomatis + manual) | Route/controller CRUD kategori-tag dan arsip tersedia; tes `PostManagementTest` lulus. Verifikasi manual HTTP 15/12/2026: arsip kategori `/kategori/dakwah` 200, tag baru `uji`/`verifikasi` dari form berita terbuat dan terhubung. Izin pembuatan langsung tidak dibatasi ke `kategori.kelola`; konfirmasi kebijakan peran perlu dilakukan. |
| F2-08 | Konversi WebP max 1200px dan pembersihan unggahan yatim | ✅ Terverifikasi | PHP GD permanen aktif pada PHP 8.5. Tes nyata mengonversi gambar 1600x800 menjadi WebP 1200x600. Verifikasi manual HTTP 15/12/2026 mengulang bukti: unggah PNG 1600x800 via form create → file WebP lebar 1200 di `storage/app/public/posts/`, tersaji 200 `image/webp` setelah `storage:link`. `GarbageCollectOrphanMedia` serta purge post menggunakan disk `public`; lifecycle thumbnail/galeri/GC lulus. |
| F2-09 | Dasbor panel internal untuk fase 1–2 | ✅ Terverifikasi | Dashboard, auth, pengguna, role/permission, redaksi, dan form berita memakai layout responsif konsisten `DESIGN.md`; rich-text Isi berita memakai Quill 2.0.3, catatan revisi, UI create/edit, aksi Edit/Lihat/Hapus pada daftar naskah, serta Tempat sampah dengan Pulihkan/Hapus permanen diterapkan. Super Admin/Editor MPI dapat membuat berita lintas Ortom dengan memilih Ortom; tag existing dapat dipilih dan tag baru dipisah koma dibuat otomatis; tes `PostManagementTest` lulus 23 tests/112 assertions. UAT browser/perangkat belum dilakukan |

---

## Fase 3 — Portal Publik

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F3-01 | Beranda editorial: sorotan + feed, cache 15 menit, invalidate event-driven | ✅ Terverifikasi | Cache `portal:home` menyimpan ID berita (15 menit) dan diinvalidasi oleh Post saved/deleted/restored, Ortom, taksonomi, dan `PublishScheduledPosts`; tes `PublicHomeTest` cek TTL/invalidasi; HTTP `/` 200 pada tiga request berturut-turut. |
| F3-02 | Detail artikel: meta SEO/OG, related posts, views counter buffered, share WA | ✅ Terverifikasi | Meta OG/Twitter/`article:published_time`, related lintas kategori/Ortom/tag, share WhatsApp, views buffered via `post_view_guards`; tes metadata+share+views lintas Ortom lulus; HTTP `/posts/{slug}` 200 dua kali (cache `database`) dengan OG dan tombol share. |
| F3-03 | Kanal Ortom: URL `/kanal/{ortom}`, arsip 30 menit cache, eager load | ✅ Terverifikasi | `/kanal/{code}` memakai cache ID halaman pertama 30 menit, cursor pagination, eager load author/kategori/Ortom; tes kanal + invalidasi cache lulus; HTTP 200 dua kali. |
| F3-04 | Pencarian & filter ganda (Ortom × Kategori), cursor pagination | ✅ Terverifikasi otomatis | Filter `q` × `ortom` × `category`, FULLTEXT di MySQL (`ft_posts_search`) dan `LIKE` di SQLite, empty state, cursor pagination; tes filter kata di judul/isi lulus; HTTP `/?q=pelatihan` 200. Pengecekan browser/perangkat belum dilakukan. |
| F3-05 | Kategori & Tag arsip pages | ✅ Terverifikasi | Route `/kategori/{slug}` dan `/tag/{slug}` dengan cursor pagination dan query lintas Ortom; tes arsip lulus; HTTP 200 untuk keduanya. |
| F3-06 | Sinkronisasi UI beranda dengan data database (tanpa konten demo) | ✅ Terverifikasi otomatis | `PublicHomeController` mengambil agregat laporan verified dari `portal:kampar:summary` dan aset verified dari `portal:home:assets:summary` (key aset bukan `portal:assets:summary`); menampilkan total berita dan konten DB. Filter `q`/`ortom`/`category`, empty state, dan cursor pagination tersedia. Audit terkini: `PublicHomeTest` 7 tests/64 assertions, `composer run test` 76 tests/376 assertions, 1 skip fallback GD; Pint/PHPStan lulus. UAT browser belum dilakukan. |
| F3-07 | Sinkronisasi UI detail artikel (post view) dengan data database | ✅ Terverifikasi otomatis | `PublicPostController` menyediakan artikel, related posts, views, share URL/text, metadata, dan galeri dari DB; rich text disanitasi allowlist sebelum dirender. `PublicHomeTest` 7 tests/64 assertions menguji metadata/share, format aman, dan payload script yang tidak dirender. Full suite terkini 76 tests/376 assertions, 1 skip fallback GD; UAT browser belum dilakukan. |
| F3-08 | Jumlah pembaca realtime di halaman artikel (SSE) | ✅ Terverifikasi | Endpoint `GET /posts/{post}/views/stream` (SSE, event ber-version `post.views v1`, ping antar-tick, retry 3 detik, stream maks 25 detik, throttle 30/menit, hanya berita published) + `EventSource` di `resources/views/posts/show.blade.php`; total = `posts.views_count` + buffer `post_view_counters`. Verifikasi dua klien (server multi-worker, 15/12/2026): klien A stream (total 1), klien B POST views `counted:true`, klien A menerima `total: 2` ±5 detik; guard anti-spam `counted:false` pada baca kedua IP sama <15 menit. Pint PASS 133 file, PHPStan no errors, `php artisan test` 73 passed/376 assertions (sama baseline). Catatan: `php artisan serve` satu worker menahan worker selama stream; dev banyak tab pakai `PHP_CLI_SERVER_WORKERS=4`. |

---

## Fase 4 — GIS & Dakwah

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F4-01 | Migrasi `aum_locations` dengan `latitude`, `longitude` `DECIMAL(10,8)`, `is_verified` | ✅ Terverifikasi | Migrasi `2026_12_14_130000_create_aum_locations_table.php` jalan; kolom lat/lng decimal + `is_verified` + indeks peta ada. |
| F4-02 | Pin-picker Leaflet untuk Admin AUM input koordinat | ✅ Implementasi | Form panel AUM (`resources/views/manage/aum/_form.blade.php`) memakai Leaflet drag/click untuk isi lat/lng; belum ada UAT browser/manual. |
| F4-03 | Verifikasi lokasi Editor MPI → invalidasi cache GeoJSON 12 jam | ✅ Terverifikasi | `AumLocation::flushPublicCache()` menghapus `portal:map:geojson`; aksi verify/reject di panel ada; tes `PhaseFourPublicTest` memastikan cache geojson terisi lalu invalid setelah update/verifikasi flow. |
| F4-04 | Endpoint GeoJSON ringan, filter jenis/kelurahan | ✅ Terverifikasi | `GET /peta-aum/geojson` mengembalikan FeatureCollection hanya AUM `is_verified`; filter `category`/`kelurahan` didukung; tes memastikan lokasi belum verifikasi tidak muncul. |
| F4-05 | Halaman peta split-view: daftar kiri + Leaflet kanan, detail lokasi + rute GMaps | ✅ Terverifikasi otomatis (UAT belum) | `/peta-aum` mengambil lokasi terverifikasi dari GeoJSON, filter kategori/kelurahan, dialog detail, dan rute bila tersedia; loading/empty/error/retry disediakan. `PublicMapTest` + `PhaseFourPublicTest`: 4 tests/29 assertions lulus; endpoint GeoJSON smoke test pernah HTTP 200. Full suite terkini 76 tests/376 assertions, 1 skip fallback GD; UAT klik marker/modal, keyboard, dan mobile belum dilakukan di browser. | |
| F4-06 | Migrasi `events` (agenda) dengan recurrence, relasi ke `aum_locations` | ✅ Terverifikasi | Migrasi `2026_12_14_130100_create_events_table.php` jalan; ada `recurrence`, `recurrence_until`, FK `aum_location_id`. |
| F4-07 | Kalender dakwah: daftar + view kalender, filter mendatang/lewat | ✅ Terverifikasi otomatis | `/agenda` menambahkan grid kalender bulanan, navigasi bulan, filter status mendatang/lewat dan filter Ortom. Anchor kalender menuju agenda daftar. `PhaseFourPublicTest` lulus 3 tests/21 assertions; UAT Playwright desktop/mobile lulus. |
| F4-08 | Migrasi `documents` (PDF), kategori, `download_count` buffered | ✅ Terverifikasi | Migrasi dokumen + field publik ada; unduhan memakai buffer cache `dl:doc:{id}`; tes download memastikan counter buffer bertambah. |
| F4-09 | Pustaka digital: filter kategori, counter unduhan, Cache-Control PDF | ✅ Terverifikasi otomatis | `/pustaka` menyediakan filter kategori, daftar dokumen, tombol unduh, dan counter buffered. Respons unduh menambahkan `Cache-Control public, max-age=86400, immutable` serta `X-Content-Type-Options: nosniff`; test download lulus dengan 21 assertions Fase 4. |

---

## Fase 5 — Data Persyarikatan

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F5-01 | Migrasi `member_statistics` (rekap agregat warga/kader per Ortom, gender) | ✅ Terverifikasi | Migrasi `2026_12_14_140000_create_member_statistics_table.php` jalan; tabel menyimpan agregat warga/kader L/P per Ortom+periode. |
| F5-02 | Migrasi `cadre_members` (detail internal, **tidak pernah di endpoint publik**) | ✅ Terverifikasi | Migrasi `2026_12_14_150000_create_cadre_members_table.php` jalan; CRUD panel `/manage/cadres` ada dengan scope Ortom. Tes memastikan data kader tidak bocor ke halaman publik `/data-kampar` dan `/aset-wakaf`. |
| F5-03 | Laporan semesteran: form, validasi duplikat per unit/semester, flow status | ✅ Terverifikasi | Panel `/manage/statistics` mendukung draft/submit/edit/reject/verify; validasi duplikat periode per Ortom ada; tes `MemberStatisticTest` lulus (2 passed, 16 assertions). |
| F5-04 | Statistik publik: counter + grafik, cache 24 jam, hanya laporan verified | ✅ Terverifikasi otomatis | `/data-kampar` menampilkan agregat hanya laporan `verified`; controller detail memakai `portal:statistics:summary`, sedangkan ringkasan beranda memakai `portal:kampar:summary`. Model menginvalidasi kedua key saat laporan verified berubah/dihapus. `MemberStatisticTest` + `PhaseFiveDataTest`: 7 tests/53 assertions lulus; UAT browser belum dilakukan. |
| F5-05 | Migrasi `assets` (tipe, sertifikat, nilai, relasi AUM), validasi Majelis Wakaf | ✅ Terverifikasi | Migrasi `2026_12_14_150100_create_assets_table.php` jalan; model `Asset` punya scope verified + invalidasi cache `portal:assets:summary`. Verifikasi aset dibatasi permission `aset.verifikasi`. |
| F5-06 | Rekap aset publik: agregat tanah, gedung, armada, status wakaf | ✅ Terverifikasi otomatis | `/aset-wakaf` hanya memakai agregat aset verified dan memisahkan cache detail `portal:assets:summary` dari ringkasan beranda `portal:home:assets:summary`; regression test mencakup cache lama. `PhaseFiveDataTest`: privasi/cache lulus; full suite terkini 76 tests/376 assertions, 1 skip fallback GD. UAT browser belum dilakukan. |
| F5-07 | Inventaris internal: CRUD aset, nomor sertifikat & nilai hanya peran berwenang | ✅ Terverifikasi (otomatis) | Panel `/manage/assets` mendukung CRUD + verify/reject; scope Ortom + permission `aset.kelola`/`aset.verifikasi` ditegakkan. Field `certificate_number`/`estimated_value` hanya di panel internal, tidak di publik. Belum UAT browser/manual. |

---

## Fase 6 — Evaluasi & Hardening

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F6-01 | Dasbor keaktifan: grafik publikasi & views per Ortom/periode, ekspor CSV | ✅ Terverifikasi otomatis | `/manage/analytics` menampilkan rekap publikasi/views dan ekspor CSV, akses memakai `analitik.lihat` serta scope Ortom. `AnalyticsDashboardTest`: 2 tests/12 assertions lulus; full suite saat audit: 76 tests/376 assertions, 1 skip fallback GD, PHPStan 0 error dan Pint lulus. UAT browser belum dilakukan. |
| F6-02 | Uji beban dasar: beranda/artikel < 2 dtk cache hit | ✅ Terverifikasi otomatis terbatas | Smoke ApacheBench lokal pada PHP built-in server: cache warm `GET /` 13.10 req/detik, mean 763 ms per request, mean across concurrency 76.334 ms; `GET /data-kampar` 23.93 req/detik, mean 417.938 ms, mean concurrent 41.794 ms. 100 request, concurrency 10. Nilai ini bukan benchmark produksi; target cache/artikel perlu hosting nyata. |
| F6-03 | Uji keamanan: akses lintas Ortom → 403, kolom sensitif tidak bocor | ✅ Terverifikasi otomatis; audit produksi terbatas | Security headers global; `PhaseSixHardeningTest`: 4 tests/38 assertions lulus untuk header, privacy endpoint, persona, dan isolasi lintas Ortom. Full suite 76 tests/376 assertions, 1 skip fallback GD. CSP belum aktif karena CDN belum memiliki policy terkunci; audit browser, dependency, server, dan hosting produksi belum dilakukan. |
| F6-04 | Backup DB harian + file mingguan, tes restore | ⚠️ Parsial | Script `scripts/backup-portal.sh` dan `scripts/verify-sqlite-restore.sh` tersedia; runbook MySQL memakai `.cnf` mode aman. Verifikasi SQLite copy `PRAGMA integrity_check=ok` lulus. Eksekusi backup MySQL/restore produksi belum dilakukan karena kredensial/hosting produksi belum tersedia. |
| F6-05 | UAT dengan persona: Kontributor, Editor MPI, Admin Ortom, Publik | ⚠️ Browser smoke terverifikasi; alur persona terbatas | Playwright Chromium terpasang dan `scripts/uat-browser.mjs` lulus smoke desktop/mobile untuk beranda, agenda, peta, login, pustaka, data, aset, serta login Super Admin + form create. Tes fitur mencakup persona Kontributor/Editor/Admin Ortom/Super Admin, 403 lintas Ortom, dan publik. UAT rich editor/upload/keyboard/modal end-to-end manual masih terbuka. |

---

## Audit Tracker — 2026-12-15

- **P1 — Rich text belum round-trip (SELESAI 2026-12-15):** temuan audit sebelumnya bahwa `strip_tags()` membuang format telah diperbaiki dengan `RichTextSanitizer`, pemakaian `quill.getSemanticHTML()`, dan render sanitized HTML. Tes create/update serta render publik memastikan format bertahan dan payload script/tautan berbahaya dibuang. F2-04/F3-07 diperbarui menjadi terverifikasi otomatis.
- **P1 — Konversi media terhubung (2026-12-15):** thumbnail dan galeri create/update memakai `ImageService`, disk `public`, `MediaFile` committed, dan `PostMedia`. Penggantian serta purge/force-delete menyentuh file/record yang sama. GC orphan, tambah/hapus galeri, dan isolate role lintas Ortom diuji. Konversi pixel nyata lulus dengan PHP GD permanen aktif pada PHP 8.5. Paket PHP GD permanen belum terpasang karena environment tidak memiliki sudo.
- **P2 — Status/bukti lama dibersihkan:** cache aset beranda memakai `portal:home:assets:summary`; statistik detail memakai `portal:statistics:summary`; jumlah full suite sebelumnya diperbarui ke hasil audit terkini.
- **P2 — Backup credential:** contoh `mysqldump -pPASSWORD` direvisi agar memakai `--defaults-extra-file` di luar repository dengan mode file `0600`.
- **Bukti audit:** `php artisan route:list --except-vendor` menampilkan 89 routes; targeted `PostManagementTest` 23/112 dan `PublicHomeTest` 7/64 lulus, Pint/PHPStan lulus. Full suite terkini setelah temuan media: 76 tests/376 assertions, 1 skip fallback GD. GD permanen lulus konversi pixel 1600x800 → 1200x600 WebP pada PHP 8.5. Browser UAT dan production restore/load belum dilakukan.

## Seeder Data Demonstrasi

- `DatabaseSeeder` menjalankan seeder demo hanya di environment `local`/`testing`.
- Fixture AUM dan aset tidak terverifikasi; statistik berstatus `draft`; dokumen demo tidak dipublikasikan/berkasnya tidak disediakan; identitas kader memakai nama demo tanpa kontak pribadi.
- Verifikasi saat audit: `DatabaseSeederTest` lulus; full suite `composer run test` 76 tests/376 assertions, 1 skip fallback GD, Pint dan PHPStan lulus. Seeder demo hanya berjalan pada `local`/`testing`; data fixture tidak diverifikasi/publikasi otomatis.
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
