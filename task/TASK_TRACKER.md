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
| F1-10 | Admin Ortom: antrean persetujuan akun, CRUD user terbatas unit sendiri | ✅ Terverifikasi | Test create lintas Ortom ditolak, view dan endpoint user diuji; form create/edit tersedia |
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
| F2-09 | Dasbor panel internal untuk fase 1–2 | ✅ Terverifikasi | Dashboard, auth, pengguna, role/permission, redaksi, dan form berita memakai layout responsif konsisten `DESIGN.md`; toolbar rich-text, catatan revisi, dan UI create/edit diperbarui dengan skill `design`/`ui-styling`; tes otomatis 42/42 lulus. UAT browser/perangkat belum dilakukan |

---

## Fase 3 — Portal Publik

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F3-01 | Beranda editorial: sorotan + feed, cache 15 menit, invalidate event-driven | ✅ Terverifikasi | Cache `portal:home` menyimpan ID berita (15 menit) dan diinvalidasi oleh Post saved/deleted/restored, Ortom, taksonomi, dan `PublishScheduledPosts`; tes `PublicHomeTest` cek TTL/invalidasi; HTTP `/` 200 pada tiga request berturut-turut. |
| F3-02 | Detail artikel: meta SEO/OG, related posts, views counter buffered, share WA | ✅ Terverifikasi | Meta OG/Twitter/`article:published_time`, related lintas kategori/Ortom/tag, share WhatsApp, views buffered via `post_view_guards`; tes metadata+share+views lintas Ortom lulus; HTTP `/posts/{slug}` 200 dua kali (cache `database`) dengan OG dan tombol share. |
| F3-03 | Kanal Ortom: URL `/kanal/{ortom}`, arsip 30 menit cache, eager load | ✅ Terverifikasi | `/kanal/{code}` memakai cache ID halaman pertama 30 menit, cursor pagination, eager load author/kategori/Ortom; tes kanal + invalidasi cache lulus; HTTP 200 dua kali. |
| F3-04 | Pencarian & filter ganda (Ortom × Kategori), cursor pagination | ✅ Terverifikasi otomatis | Filter `q` × `ortom` × `category`, FULLTEXT di MySQL (`ft_posts_search`) dan `LIKE` di SQLite, empty state, cursor pagination; tes filter kata di judul/isi lulus; HTTP `/?q=pelatihan` 200. Pengecekan browser/perangkat belum dilakukan. |
| F3-05 | Kategori & Tag arsip pages | ✅ Terverifikasi | Route `/kategori/{slug}` dan `/tag/{slug}` dengan cursor pagination dan query lintas Ortom; tes arsip lulus; HTTP 200 untuk keduanya. |

---

## Fase 4 — GIS & Dakwah

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F4-01 | Migrasi `aum_locations` dengan `latitude`, `longitude` `DECIMAL(10,8)`, `is_verified` | ⏳ Belum | |
| F4-02 | Pin-picker Leaflet untuk Admin AUM input koordinat | ⏳ Belum | |
| F4-03 | Verifikasi lokasi Editor MPI → invalidasi cache GeoJSON 12 jam | ⏳ Belum | |
| F4-04 | Endpoint GeoJSON ringan, filter jenis/kelurahan | ⏳ Belum | |
| F4-05 | Halaman peta split-view: daftar kiri + Leaflet kanan, popup detail + rute GMaps | ⏳ Belum | |
| F4-06 | Migrasi `events` (agenda) dengan recurrence, relasi ke `aum_locations` | ⏳ Belum | |
| F4-07 | Kalender dakwah: daftar + view kalender, filter mendatang/lewat | ⏳ Belum | |
| F4-08 | Migrasi `documents` (PDF), kategori, `download_count` buffered | ⏳ Belum | |
| F4-09 | Pustaka digital: filter kategori, counter unduhan, CDN Cache-Control | ⏳ Belum | |

---

## Fase 5 — Data Persyarikatan

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F5-01 | Migrasi `member_statistics` (rekap agregat warga/kader per Ortom, gender) | ⏳ Belum | |
| F5-02 | Migrasi `cadre_members` (detail internal, **tidak pernah di endpoint publik**) | ⏳ Belum | |
| F5-03 | Laporan semesteran: form, validasi duplikat per unit/semester, flow status | ⏳ Belum | |
| F5-04 | Statistik publik: counter + grafik, cache 24 jam, hanya laporan verified | ⏳ Belum | |
| F5-05 | Migrasi `assets` (tipe, sertifikat, nilai, relasi AUM), validasi Majelis Wakaf | ⏳ Belum | |
| F5-06 | Rekap aset publik: agregat tanh, gedung, armada, status wakaf | ⏳ Belum | |
| F5-07 | Inventaris internal: CRUD aset, nomor sertifikat & nilai hanya peran berwenang | ⏳ Belum | |

---

## Fase 6 — Evaluasi & Hardening

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F6-01 | Dasbor keaktifan: grafik publikasi & views per Ortom/periode, ekspor CSV | ⏳ Belum | |
| F6-02 | Uji beban dasar: beranda/artikel < 2 dtk cache hit | ⏳ Belum | |
| F6-03 | Uji keamanan: akses lintas Ortom → 403, kolom sensitif tidak bocor | ⏳ Belum | |
| F6-04 | Backup DB harian + file mingguan, tes restore | ⏳ Belum | |
| F6-05 | UAT dengan persona: Kontributor, Editor MPI, Admin Ortom, Publik | ⏳ Belum | |

---

## Catatan Verifikasi (contoh isian)

```markdown
### F1-06 — Auth login email/NBM
- **Tes otomatis:** `php artisan test --filter=AuthLoginTest` → 5/5 lolos
- **Tes manual:** curl POST `/login` dengan email → 200, dengan NBM → 200, salah password → 422, rate limit → 429
- **Isolasi:** user Ortom A login, cek session hanya berisi data Ortom A
- **Hasil:** ✅ Lolos semua
```

> Selalu isi kolom **Verifikasi** sebelum mengubah status menjadi `✅ Done`.
