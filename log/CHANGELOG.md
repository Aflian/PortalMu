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
