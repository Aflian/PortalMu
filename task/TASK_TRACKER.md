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
| F1-07 | Middleware `EnsureOrtomIsolation` — cek Ortom dari route/param/input, bypass super-admin & editor-mpi | ✅ Done | Tes isolasi lintas Ortom lolos (403), same-Ortom OK, super-admin bypass |
| F1-08 | Policy/Permission: 21 key bahasa Indonesia, cache `rbac:role:{id}:perms` (TTL 1 menit) | ✅ Done | `PermissionSeeder` 21 izin, matriks peran, `Role::hasPermission`, `User::hasPermission`, cache 1 menit |
| F1-09 | UI Login modal 2 tab (Masuk / Ajukan Akun) per `DESIGN.md` §5.1 | ✅ Done | `resources/views/auth/login.blade.php` modal 2 tab, form pendaftaran dengan validasi Ortom aktif |
| F1-10 | Admin Ortom: antrean persetujuan akun, CRUD user terbatas unit sendiri | ✅ Done | `UserManagementController` index/store/update/processApplication, isolasi Ortom, permission `pengguna.kelola` |
| F1-11 | Super Admin: manajemen role & permission matrix UI | ✅ Done | Halaman `/manage/roles` tampil untuk permission `peran.kelola`; PUT menyimpan role_permissions & menghapus cache; tes route/izin/CSRF terverifikasi |
| F1-12 | Config cache driver, session, queue, scheduler; job flush views/purge/GC media | ⏳ Belum | `routes/console.php` disiapkan placeholder, job ditangguhkan hingga model relasi lengkap |
| F1-13 | Password reset (tautan email berbatas waktu, FR-01) | ✅ Done | `PasswordResetController`, migrasi token/expires, view forgot/reset, route, Mail raw, rate limit reset-password |

---

## Fase 2 — Redaksi & CMS

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F2-01 | Migrasi `posts` dengan status, `published_at`, `ortom_id`, `user_id`, soft delete | ⏳ Belum | |
| F2-02 | Migrasi `categories`, `tags`, pivot `post_tag` | ⏳ Belum | |
| F2-03 | Migrasi `media` (WebP, max 1200px, `is_committed`, `commit_expires_at`) | ⏳ Belum | |
| F2-04 | Livewire `CreatePost`, `EditPost`: rich text, slug, afiliasi otomatis, schedule | ⏳ Belum | |
| F2-05 | Alur moderasi: `draft → pending → revision → published/rejected`, log status | ⏳ Belum | |
| F2-06 | Tempat sampah 14 hari: restore / force delete, scheduled purge job | ⏳ Belum | |
| F2-07 | Kategori & tag management (Editor MPI) | ⏳ Belum | |
| F2-08 | Media library: upload, konversi WebP, cleanup uncommitted > 24 jam | ⏳ Belum | |

---

## Fase 3 — Portal Publik

| ID | Tugas | Status | Verifikasi |
|---|---|---|---|
| F3-01 | Beranda: Bento grid hero + feed, cache 15 menit, invalidate event-driven | ⏳ Belum | |
| F3-02 | Detail artikel: meta SEO/OG, related posts, views counter buffered, share WA | ⏳ Belum | |
| F3-03 | Kanal Ortom: URL `/kanal/{ortom}`, arsip 30 menit cache, eager load | ⏳ Belum | |
| F3-04 | Pencarian & filter ganda (Ortom × Kategori), cursor pagination | ⏳ Belum | |
| F3-05 | Kategori & Tag arsip pages | ⏳ Belum | |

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
