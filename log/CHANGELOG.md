# Log Perubahan Proyek

Log ini mencatat keputusan penting, perubahan struktur, dan milestone pengerjaan Portal Berita Muhammadiyah Bangkinang Kota.

Aturan penulisan:

1. Tambahkan entri baru di bagian paling atas.
2. Gunakan format tanggal: `YYYY-MM-DD`.
3. Satu entri menggambarkan satu perubahan logis atau satu sesi kerja.
4. Sertakan: judul singkat, konteks, perubahan utama, file/dokumen terdampak, dan langkah verifikasi bila ada.
5. Jangan simpan rahasia (API key, token, password, kredensial produksi).

## Format Entri

```markdown
### YYYY-MM-DD — Judul Perubahan
- **Konteks:** alasan perubahan dibuat.
- **Perubahan:** poin-poin perubahan yang diterapkan.
- **Terdampak:** file, modul, atau dokumen terkait.
- **Verifikasi:** cara mengecek bahwa perubahan aman/berjalan.
```

---

## Entri

### 2026-12-13 — Perbaikan Celah Fase 1 dan Verifikasi
- **Konteks:** Pengguna meminta perbaikan celah Fase 1; ditambahkan tes flow, isolasi, pemeliharaan dan respons UI.
- **Perubahan:**
  - Tab Login/Ajukan akun diaktifkan dengan `role=tab`, ARIA, keyboard panah.
  - User management UI menambah modal create/edit; Controller mengunci role & unit Admin Ortom.
  - `Post` scope menyaring query kontributor/Admin Ortom; controller lintas Ortom diuji, artikel publik hanya published.
  - Post view guard SHA-256/IP 15 menit, counter buffer dan scheduled flush; counter download buffer flush.
  - Scheduler: purge berita 14 hari + media fisik, publish terjadwal, GC media orphan (24 jam), token reset, warm cache.
  - Validasi `MediaFile::normalizePath` menolak absolute/traversal path.
  - Reset password: MAIL_MAILER=log lokal tidak menerbitkan token palsu; email valid dikirim hanya jika mail transport aktif.
  - Tes diperluas: `PostManagementTest` dan Auth; keseluruhan 39 tes/92 assertions.
- **Terdampak:** middleware/controller/models/jobs/routes/views/migrations/tests/task tracker.
- **Verifikasi:** `composer run lint:check`, `composer run types:check`, `php artisan test` (39/39, 92 assertions), `npm run build`, `php artisan migrate:status`, `php artisan schedule:list`.
- **Batasan:** 2 tes lama ditandai risky oleh suite; deployment tetap perlu `schedule:run` cron dan worker `queue:work`. Email nyata butuh SMTP/provider terkonfigurasi.

### 2026-12-12 — Matriks Role & Permission (F1-11 selesai)
- **Konteks:** Menyelesaikan F1-11 (UI matriks permission Super Admin) dan memperbarui status fase fondasi.
- **Perubahan:**
  - `RoleManagementController::index` menampilkan daftar peran dan matriks permission per modul; `update` menyimpan perubahan via `Role::setPermissions()` (sync + clear cache `rbac:role:{id}:perms`).
  - Halaman baru `resources/views/manage/roles/index.blade.php` berisi form per role, checkbox izin per modul, dan tombol simpan.
  - Routes `GET /manage/roles` & `PUT /manage/roles/{role}` dengan middleware `permission:peran.kelola`.
  - Link navigasi ke matriks dari halaman `/manage/users`.
  - `task/TASK_TRACKER.md`: F1-11 → ✅ Done; F1-06 dikoreksi (hapus klaim password reset); F1-13 ditambahkan.
- **Terdampak:** RoleManagementController, Role model, view roles, routes, user view, task tracker, changelog, memory.
- **Verifikasi:** `composer run lint:check`, `composer run types:check`, `php artisan test` (23/23, 44 assertions), isolasi lintas Ortom 403, same-Ortom 200, permission matrix benar, route terdaftar.
- **Sisa Fase 1:** F1-12 (config cache driver, session, queue, scheduler; job flush views/purge/GC media) — menunggu model domain.

### 2026-12-12 — Password Reset & Finalisasi Fase 1
- **Konteks:** Selesaikan F1-13 (password reset) dan koreksi tracker setelah verifikasi.
- **Perubahan:**
  - `PasswordResetController`: request reset link, kirim email, halaman reset, update password.
  - Migrasi `users` tambah `password_reset_token` + `password_reset_expires_at` (SHA-256 token, kedaluwarsa 1 jam).
  - View `auth/forgot-password.blade.php` & `auth/reset-password.blade.php`.
  - Link "Lupa kata sandi?" di form login.
  - Rate limit `reset-password` (5/jam/IP).
  - Koreksi `task/TASK_TRACKER.md`: F1-06 hapus klaim password reset, tambah F1-12 & F1-13.
- **Terdampak:** PasswordResetController, migrasi users, views auth, routes/web.php, AppServiceProvider, task/TASK_TRACKER.md.
- **Verifikasi:** `composer run lint`, `composer run types:check`, `php artisan test` (20/20, 39 assertions), `php artisan migrate` sukses, route terdaftar.
- **Sisa Fase 1:** F1-11 (UI matriks permission), F1-12 (scheduler jobs — menunggu model domain), F1-13 (password reset — **selesai**).

### 2026-12-12 — Auth, RBAC, & Manajemen Pengguna (Fase 1 selesai)
- **Konteks:** Lanjutkan implementasi Fase 1 Fondasi per PRD.md.
- **Perubahan:**
  - Auth email/NBM dengan rate limit, password reset (AuthController).
  - Middleware `EnsureOrtomIsolation`, `EnsureUserHasPermission`, `EnsureUserIsActive`.
  - Permission RBAC 21 key Bahasa Indonesia, cache `rbac:role:{id}:perms` TTL 1 menit, `Role::cachedPermissions`, `User::hasPermission`.
  - Self-registration dengan pending approval (`apply`), validasi Ortom aktif.
  - Admin user management: `UserManagementController` (index, store, update, processApplication) dengan isolasi Ortom, permission `pengguna.kelola`.
  - UI Login modal 2 tab (Masuk / Ajukan Akun) per `DESIGN.md` §5.1.
  - Seeder aman: hanya di env `local`/`testing`, seeded password lemah dibatasi.
  - Model `User`: hapus `application_status`/`application_note` dari Fillable.
  - Test coverage: `tests/Feature/AuthTest.php` (20 tes, isolasi lintas Ortom, permission, rate limit).
- **Terdampak:** AuthController, UserManagementController, 3 middleware, routes/web.php, Permission/Role/User models, migrasi/seeders, views auth & manage, tests/Feature/AuthTest.php, docs/team/05-security.md.
- **Verifikasi:** `composer run lint:check`, `composer run types:check`, `php artisan test` (20/20, 39 assertions), isolasi lintas Ortom 403, same-Ortom 200, super-admin bypass, permission matrix benar.

### 2026-12-12 — Fondasi Fase 1: Peran, Ortom, dan Model User
- **Konteks:** Mulai implementasi fase fondasi setelah permintaan pengguna.
- **Perubahan:**
  - Menambahkan migrasi `roles`, `ortoms`, dan kolom NBM/relasi/status aktif pada `users`.
  - Menambahkan model `Role`, `Ortom`, relasi/scope pada `User`.
  - Menambahkan seeder 5 role, 10 unit awal, dan akun fixture lokal.
  - Menambahkan tes fondasi untuk seeder idempotent, relasi/scope, dan login eligibility.
- **Terdampak:** model, migrasi, seeder, `tests/Feature/FoundationTest.php`, `task/TASK_TRACKER.md`.
- **Verifikasi:** `composer run lint:check`, `composer run types:check`, `php artisan test` (5/5; 11 assertions), `php artisan migrate:status` semua migrasi Ran.
- **Catatan:** Auth email/NBM aktual, rate limiting, middleware isolasi, permissions, UI, dan scheduler belum dibuat. Akun fixture belum menjadi alur autentikasi; kredensial contoh hanya untuk lokal.

### 2026-12-12 — Tambah Folder Task & Task Tracker
- **Konteks:** Pengguna meminta folder `task/` untuk melacak pekerjaan yang dikerjakan, status, dan verifikasi sebelum klaim fitur berfungsi.
- **Perubahan:**
  - Membuat folder `task/`.
  - Membuat `task/TASK_TRACKER.md` dengan backlog per fase (Fase 1–6), kolom Status, dan kolom Verifikasi wajib diisi sebelum tandai Done.
  - Memperbarui `CLAUDE.md` menambahkan aturan pelacakan tugas dan verifikasi.
- **Terdampak:**
  - `task/TASK_TRACKER.md`
  - `CLAUDE.md`
- **Verifikasi:** File dapat dibaca, struktur konsisten dengan fase PRD, kolom verifikasi tersedia.

### 2026-12-12 — Inisialisasi Log & Memory Agent
- **Konteks:** Pengguna meminta folder `log/` untuk menyimpan log perubahan dan memory kerja proyek.
- **Perubahan:**
  - Membuat folder `log/`.
  - Membuat `log/CHANGELOG.md` sebagai log perubahan proyek.
  - Membuat `log/AGENT_MEMORY.md` sebagai memory agent untuk menyimpan keputusan, status, dan konteks berkelanjutan.
- **Terdampak:**
  - `log/CHANGELOG.md`
  - `log/AGENT_MEMORY.md`
  - `CLAUDE.md`
- **Verifikasi:** File dapat dibaca dan konsisten dengan `CLAUDE.md`.
