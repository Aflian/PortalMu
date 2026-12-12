# FLOWWORK.md — Alur Kerja Sistem Portal Berita Muhammadiyah Bangkinang Kota

> Dokumen alur kerja (workflow) sistem. Pendamping: [PRD.md](./PRD.md) dan [DATABASE.md](./DATABASE.md).
> Diagram memakai sintaks **Mermaid** (tampil otomatis di GitHub, GitLab, VS Code, Obsidian, dsb.).

---

## Daftar Isi

1. [Gambaran Alur Besar](#1-gambaran-alur-besar)
2. [Autentikasi & Pemulihan Kata Sandi (FR-01)](#2-autentikasi--pemulihan-kata-sandi-fr-01)
3. [Otorisasi RBAC & Isolasi Ortom (FR-02)](#3-otorisasi-rbac--isolasi-ortom-fr-02)
4. [Master Ortom, Ranting & AUM (FR-03)](#4-master-ortom-ranting--aum-fr-03)
5. [Penulisan Berita (FR-04)](#5-penulisan-berita-fr-04)
6. [Moderasi Redaksi (FR-05)](#6-moderasi-redaksi-fr-05)
7. [Pustaka Media & Siklus Hidup File (FR-07)](#7-pustaka-media--siklus-hidup-file-fr-07)
8. [Publikasi & Invalidasi Cache (FR-05, FR-08)](#8-publikasi--invalidasi-cache-fr-05-fr-08)
9. [Membaca Berita & Penghitung Views (FR-08)](#9-membaca-berita--penghitung-views-fr-08)
10. [Kanal Ortom, Pencarian & Cursor Pagination (FR-09, FR-10)](#10-kanal-ortom-pencarian--cursor-pagination-fr-09-fr-10)
11. [Peta AUM & Verifikasi Lokasi (FR-11, FR-12)](#11-peta-aum--verifikasi-lokasi-fr-11-fr-12)
12. [Statistik & Pelaporan Semesteran (FR-13, FR-14)](#12-statistik--pelaporan-semesteran-fr-13-fr-14)
13. [Aset & Wakaf (FR-15, FR-16)](#13-aset--wakaf-fr-15-fr-16)
14. [Kalender Dakwah & Pustaka Dokumen (FR-17, FR-18)](#14-kalender-dakwah--pustaka-dokumen-fr-17-fr-18)
15. [Dasbor Keaktifan Publikasi (FR-19)](#15-dasbor-keaktifan-publikasi-fr-19)
16. [Scheduled Jobs (Latar Belakang)](#16-scheduled-jobs-latar-belakang)
17. [Penanganan Lonjakan Trafik (FR-20)](#17-penanganan-lonjakan-trafik-fr-20)
18. [Ringkasan Event → Cache yang Dibersihkan](#18-ringkasan-event--cache-yang-dibersihkan)

---

## 1. Gambaran Alur Besar

```mermaid
flowchart LR
    subgraph Input["Pengisi Konten"]
        K["Kontributor"]
        AO["Admin Ortom"]
    end
    subgraph Kurasi["Verifikasi"]
        E["Editor MPI"]
        MW["Majelis Wakaf / Super Admin"]
    end
    subgraph Sistem["Sistem"]
        DB[("MySQL")]
        C[("Cache")]
        S[("Storage WebP/PDF")]
        J["Scheduler"]
    end
    subgraph Publik["Portal Publik"]
        P["Pengunjung"]
    end

    K -->|"naskah berita"| E
    AO -->|"berita, AUM, laporan, aset, agenda, dokumen"| E
    AO -->|"aset"| MW
    E -->|"publish / verifikasi"| DB
    MW -->|"validasi aset"| DB
    DB -->|"event invalidasi"| C
    DB --> S
    J -->|"flush, purge, GC"| DB
    C --> P
    DB --> P
```

**Prinsip utama:** konten masuk lewat panel → diverifikasi → baru tampil publik; setiap perubahan yang memengaruhi tampilan publik memicu **invalidasi cache otomatis**.

---

## 2. Autentikasi & Pemulihan Kata Sandi (FR-01)

### 2.1 Login (Email atau NBM)

```mermaid
flowchart TD
    A["Buka halaman login"] --> B["Isi identitas: Email atau NBM + kata sandi"]
    B --> C{"Rate limit terlampaui?"}
    C -- Ya --> C1["Tolak sementara + pesan tunggu"]
    C -- Tidak --> D{"Format identitas"}
    D -- "Mengandung @" --> E1["Cari users.email"]
    D -- "Angka/NBM" --> E2["Cari users.nbm"]
    E1 --> F{"Akun ditemukan?"}
    E2 --> F
    F -- Tidak --> X["Pesan umum: identitas atau kata sandi salah"]
    F -- Ya --> G{"Akun aktif dan tidak terhapus?"}
    G -- Tidak --> X2["Tolak: akun nonaktif"]
    G -- Ya --> H{"Kata sandi cocok?"}
    H -- Tidak --> X
    H -- Ya --> I["Buat sesi + catat last_login_at"]
    I --> J["Muat permission peran dari cache"]
    J --> K["Arahkan ke dasbor sesuai peran"]
```

### 2.2 Pemulihan kata sandi

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant A as Aplikasi
    participant DB as Database
    participant M as Email

    U->>A: Klik "Lupa kata sandi", isi email
    A->>DB: Cek email terdaftar
    A-->>U: Pesan netral "Jika terdaftar, tautan dikirim"
    A->>DB: Simpan token (kedaluwarsa singkat)
    A->>M: Kirim tautan reset
    U->>A: Buka tautan + kata sandi baru
    A->>DB: Validasi token, simpan hash baru, hapus token
    A-->>U: Berhasil, silakan login
```

### 2.3 Profil penulis
Pengguna masuk → menu **Profil** → ubah nama, foto, bio, kontak, kata sandi → simpan. Email/NBM hanya dapat diubah oleh Super Admin.

---

## 3. Otorisasi RBAC & Isolasi Ortom (FR-02)

```mermaid
flowchart TD
    R["Request ke panel"] --> A{"Sudah login?"}
    A -- Tidak --> L["Redirect ke login"]
    A -- Ya --> P["Ambil permission peran dari cache"]
    P --> Q{"Peran punya permission untuk aksi ini?"}
    Q -- Tidak --> F["403 Forbidden + catat log"]
    Q -- Ya --> S{"Peran dibatasi per Ortom?"}
    S -- "Tidak: Super Admin / Editor MPI" --> OK["Lanjut proses"]
    S -- "Ya: Admin Ortom / Kontributor" --> O{"ortom_id data = ortom_id pengguna?"}
    O -- Tidak --> F
    O -- Ya --> OK
```

**Pengelolaan permission (Super Admin):** pilih peran → centang permission → simpan → cache `rbac:role:{id}:perms` dibersihkan → berlaku di request berikutnya.

---

## 4. Master Ortom, Ranting & AUM (FR-03)

```mermaid
flowchart TD
    A["Super Admin: menu Master Ortom"] --> B{"Aksi"}
    B -- Tambah --> C["Isi tipe, nama, singkatan, slug, parent, wilayah, badge warna, logo"]
    B -- Ubah --> C
    B -- Nonaktifkan --> N["is_active = 0 atau soft delete"]
    C --> V{"Validasi: slug unik, parent valid, warna hex"}
    V -- Gagal --> C
    V -- Lolos --> S["Simpan ke ortoms"]
    N --> S
    S --> I["Event: bersihkan portal:ortoms:nav + cache kanal terkait"]
    I --> D["Navigasi publik & badge warna terbarui"]
```

Hierarki: **PCM → Ortom → Ranting / AUM** (`parent_id`).

---

## 5. Penulisan Berita (FR-04)

```mermaid
flowchart TD
    A["Kontributor / Admin Ortom: Berita Baru"] --> B["Afiliasi Ortom terisi otomatis dari akun"]
    B --> C["Isi judul, kategori, tag, ringkasan, isi (rich-text)"]
    C --> D["Unggah foto utama / galeri / foto sisipan"]
    D --> E["Slug SEO otomatis, dapat diedit"]
    E --> F{"Aksi"}
    F -- "Simpan draft" --> G["status = draft"]
    F -- "Ajukan ke redaksi" --> H["Validasi kelengkapan"]
    H -- Kurang --> C
    H -- Lengkap --> I["status = pending, submitted_at = now"]
    I --> J["Catat post_review_logs"]
    J --> K["Notifikasi antrean ke Editor MPI"]
    G --> C
```

**Hapus & pulihkan (soft delete):**

```mermaid
flowchart LR
    A["Hapus berita"] --> B["deleted_at = now"]
    B --> C["Hilang dari publik + cache dibersihkan"]
    C --> D{"Dipulihkan dalam 14 hari?"}
    D -- Ya --> E["deleted_at = NULL"]
    D -- Tidak --> F["Job harian: force delete + hapus file fisik"]
```

---

## 6. Moderasi Redaksi (FR-05)

### 6.1 Diagram status

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> pending: ajukan
    pending --> published: Editor MPI setujui
    pending --> revision: Editor MPI minta revisi + catatan
    pending --> rejected: Editor MPI tolak + alasan
    revision --> pending: penulis perbaiki dan ajukan ulang
    rejected --> draft: penulis buka kembali
    published --> draft: ditarik dari tayang
    published --> [*]
```

### 6.2 Alur peninjauan

```mermaid
sequenceDiagram
    actor P as Penulis
    actor E as Editor MPI
    participant S as Sistem
    participant L as post_review_logs
    participant C as Cache

    P->>S: Ajukan naskah (draft → pending)
    S->>L: Catat perubahan status
    S-->>E: Muncul di antrean redaksi
    E->>S: Buka naskah, baca, sunting bila perlu
    alt Layak tayang
        E->>S: Setujui (atur published_at)
        S->>L: Catat pending → published
        S->>C: Invalidasi beranda, kanal Ortom, kategori
        S-->>P: Notifikasi: berita terbit
    else Perlu perbaikan
        E->>S: Minta revisi + catatan
        S->>L: Catat pending → revision + note
        S-->>P: Notifikasi + catatan revisi terlihat
        P->>S: Perbaiki dan ajukan ulang
    else Ditolak
        E->>S: Tolak + alasan
        S->>L: Catat pending → rejected + note
        S-->>P: Notifikasi penolakan
    end
```

**Aturan:** hanya Editor MPI/Super Admin yang dapat mengubah status ke `published`, `revision`, atau `rejected`. Setiap transisi **wajib tercatat** (siapa, kapan, dari-ke, catatan).

---

## 7. Pustaka Media & Siklus Hidup File (FR-07)

### 7.1 Unggah dan kompresi

```mermaid
flowchart TD
    A["Pilih gambar"] --> B{"Tipe dan ukuran valid?"}
    B -- Tidak --> X["Tolak + pesan kesalahan"]
    B -- Ya --> C["Ubah ukuran: lebar maks 1200 px"]
    C --> D["Konversi ke WebP"]
    D --> E["Simpan ke storage"]
    E --> F{"Jenis unggahan"}
    F -- "Foto utama" --> G["posts.thumbnail_path"]
    F -- "Galeri" --> H["Baris post_media + caption + urutan"]
    F -- "Foto sisipan teks" --> I["Baris media_files, is_committed = 0"]
    I --> J{"Naskah disimpan memakai gambar ini?"}
    J -- Ya --> K["is_committed = 1"]
    J -- "Tidak, lewat 24 jam" --> L["GC: hapus baris + file fisik"]
```

### 7.2 Penggantian & penghapusan

```mermaid
flowchart LR
    A["Foto diganti"] --> B["Simpan file baru"] --> C["Hapus file lama dari storage"]
    D["Berita dihapus permanen"] --> E["Hapus thumbnail + semua post_media + media_files"]
```

---

## 8. Publikasi & Invalidasi Cache (FR-05, FR-08)

```mermaid
flowchart TD
    A{"Pemicu"} --> A1["Status menjadi published"]
    A --> A2["Berita di-soft delete / dipulihkan"]
    A --> A3["Berita yang sudah terbit diedit"]
    A --> A4["Jadwal published_at tercapai"]
    A1 --> B["Event PostChanged"]
    A2 --> B
    A3 --> B
    A4 --> B
    B --> C["Hapus cache beranda: portal:home"]
    B --> D["Hapus cache artikel: portal:post:slug"]
    B --> E["Hapus cache kanal Ortom terkait"]
    B --> F["Hapus cache kategori / tag terkait"]
    C --> G["Request berikutnya membangun ulang cache dari DB"]
    D --> G
    E --> G
    F --> G
```

---

## 9. Membaca Berita & Penghitung Views (FR-08)

### 9.1 Beranda dan halaman artikel

```mermaid
flowchart TD
    A["Pengunjung buka beranda"] --> B{"Cache portal:home ada?"}
    B -- Ya --> R["Tampilkan"]
    B -- Tidak --> C["Query headline + terbaru tanpa kolom content"]
    C --> D["Eager load ortom, kategori, penulis"]
    D --> E["Simpan cache 15 menit"] --> R
    R --> F["Klik berita"]
    F --> G{"Cache artikel ada?"}
    G -- Ya --> H["Tampilkan artikel"]
    G -- Tidak --> I["Query detail termasuk content + berita terkait"]
    I --> J["Simpan cache 1 jam"] --> H
    H --> K["Tombol bagikan WhatsApp"]
```

### 9.2 Buffered views counter

```mermaid
sequenceDiagram
    actor V as Pengunjung
    participant A as Aplikasi
    participant C as Cache
    participant J as Scheduler
    participant DB as Database

    V->>A: Buka artikel
    A->>C: Cek views:guard:{post}:{ip_hash}
    alt Belum dihitung dalam 15 menit
        A->>C: INCR views:post:{id}
        A->>C: Set guard 15 menit
    else Sudah dihitung
        A->>A: Abaikan (anti-spam)
    end
    A-->>V: Tampilkan artikel
    loop Tiap 5-10 menit
        J->>C: Ambil dan reset semua views:post:*
        J->>DB: Batch UPDATE posts.views_count
    end
```

---

## 10. Kanal Ortom, Pencarian & Cursor Pagination (FR-09, FR-10)

### 10.1 Kanal profil Ortom / Ranting / AUM

```mermaid
flowchart TD
    A["Klik nama Ortom / badge"] --> B["/kanal/ortom"]
    B --> C{"Cache kanal 30 menit?"}
    C -- Ya --> R["Tampilkan profil + daftar berita"]
    C -- Tidak --> D["Muat profil dari ortoms"]
    D --> E["Query berita ortom_id, published, terbaru, eager loading"]
    E --> F["Simpan cache"] --> R
```

### 10.2 Pencarian + filter ganda

```mermaid
flowchart TD
    A["Isi kata kunci"] --> B["Pilih filter Ortom dan/atau Kategori"]
    B --> C["Kirim pencarian"]
    C --> D["Query FULLTEXT judul/ringkasan/isi + filter ortom_id + category_id + published"]
    D --> E{"Ada hasil?"}
    E -- Tidak --> F["Pesan ramah + saran kata kunci lain"]
    E -- Ya --> G["Tampilkan N hasil + tombol Muat lebih banyak"]
    G --> H["Kirim cursor: published_at dan id terakhir"]
    H --> I["Query lanjutan: published_at lebih lama dari cursor"]
    I --> G
```

Cursor pagination menjaga beban query konstan pada arsip lama (tanpa offset scan).

---

## 11. Peta AUM & Verifikasi Lokasi (FR-11, FR-12)

### 11.1 Input dan verifikasi

```mermaid
flowchart TD
    A["Admin AUM: Tambah Lokasi"] --> B["Isi nama, jenis, kelurahan, alamat, foto"]
    B --> C["Buka peta pin-picker"]
    C --> D["Geser pin ke titik tepat"]
    D --> E["Latitude dan longitude terisi presisi"]
    E --> F{"Koordinat valid?"}
    F -- Tidak --> D
    F -- Ya --> G["Simpan: is_verified = 0"]
    G --> H["Muncul di antrean verifikasi Editor MPI"]
    H --> I{"Editor MPI periksa"}
    I -- "Setujui" --> J["is_verified = 1, verified_by, verified_at"]
    I -- "Tolak / minta koreksi" --> K["Kembali ke Admin AUM + catatan"]
    K --> D
    J --> L["Event: hapus cache portal:map:geojson"]
```

### 11.2 Pengunjung membuka peta

```mermaid
sequenceDiagram
    actor V as Pengunjung
    participant B as Browser (peta)
    participant A as Aplikasi
    participant C as Cache
    participant DB as Database

    V->>B: Buka /peta-aum
    B->>A: GET geojson
    A->>C: Ambil portal:map:geojson
    alt Cache kosong
        A->>DB: AUM is_verified = 1 dan belum terhapus
        A->>C: Simpan 12 jam
    end
    A-->>B: GeoJSON ringan
    V->>B: Filter jenis / kelurahan
    V->>B: Klik titik
    B->>A: Ambil berita terkait AUM
    A-->>B: Popup: info, foto, berita, tombol "Rute Google Maps"
```

---

## 12. Statistik & Pelaporan Semesteran (FR-13, FR-14)

```mermaid
flowchart TD
    A["Admin Ortom / PRM / PCM: Laporan Semesteran"] --> B["Pilih tahun + semester"]
    B --> C{"Laporan unit ini untuk periode ini sudah ada?"}
    C -- Ya --> C1["Buka untuk diedit bila masih draft / ditolak"]
    C -- Tidak --> D["Isi jumlah warga L/P dan kader ber-NBM L/P"]
    C1 --> D
    D --> E["Simpan draft"]
    E --> F["Kirim: status = submitted"]
    F --> G["Antrean verifikasi Editor MPI"]
    G --> H{"Hasil verifikasi"}
    H -- "Setujui" --> I["status = verified"]
    H -- "Tolak + catatan" --> J["status = rejected, kembali ke pelapor"]
    J --> D
    I --> K["Event: hapus cache portal:kampar:summary"]
    K --> L["Halaman Data Kampar menampilkan angka terbaru"]
```

**Data kader internal (`cadre_members`):** dikelola Admin Ortom/Super Admin di panel; **tidak pernah** dikirim ke endpoint publik. Publik hanya melihat angka agregat dari `member_statistics`.

**Alur tampilan publik:** buka `/data-kampar` → ambil `portal:kampar:summary` dari cache (24 jam) → jika kosong, agregasi baris `verified` → tampilkan counter dan grafik per cabang/Ortom/gender.

---

## 13. Aset & Wakaf (FR-15, FR-16)

```mermaid
flowchart TD
    A["Admin Ortom: Tambah Aset"] --> B["Pilih jenis: tanah / gedung / kendaraan / lainnya"]
    B --> C["Isi nama, luas, status wakaf, no. sertifikat/BPKB, nilai"]
    C --> D{"Aset tidak bergerak?"}
    D -- Ya --> E["Tautkan ke titik AUM di peta"]
    D -- Tidak --> F["Lengkapi data kendaraan"]
    E --> G["Simpan: is_verified = 0"]
    F --> G
    G --> H["Antrean validasi Majelis Wakaf / Super Admin"]
    H --> I{"Validasi dokumen"}
    I -- Sah --> J["is_verified = 1"]
    I -- "Tidak sah" --> K["Kembali ke pengisi + catatan"]
    K --> C
    J --> L["Event: hapus cache portal:assets:summary"]
    L --> M["Rekap publik terbarui"]
```

**Pemisahan data:**

| Tampil publik (agregat) | Hanya internal (peran berwenang) |
|---|---|
| Jumlah bidang tanah, total luas, jumlah gedung, armada, status sertifikasi | `certificate_number`, `estimated_value`, detail per aset |

---

## 14. Kalender Dakwah & Pustaka Dokumen (FR-17, FR-18)

### 14.1 Agenda

```mermaid
flowchart TD
    A["Admin Ortom: Tambah Agenda"] --> B["Judul, jenis, waktu mulai/selesai, pengulangan"]
    B --> C{"Lokasi di AUM terdaftar?"}
    C -- Ya --> D["Pilih aum_locations, koordinat diwarisi"]
    C -- Tidak --> E["Isi nama lokasi manual"]
    D --> F["Terbitkan"]
    E --> F
    F --> G["Hapus cache portal:events:upcoming"]
    G --> H["Jamaah melihat agenda mendatang terurut waktu"]
    H --> I["Klik agenda: detail + tombol peta"]
```

### 14.2 Dokumen & unduhan

```mermaid
sequenceDiagram
    actor A as Admin
    actor V as Pengunjung
    participant S as Sistem
    participant CDN as Cloudflare CDN
    participant C as Cache

    A->>S: Unggah PDF + judul + kategori
    S->>S: Validasi tipe PDF dan ukuran
    S-->>A: Dokumen terbit
    V->>S: Buka /pustaka, filter kategori
    V->>CDN: Unduh PDF
    CDN-->>V: Berkas (Cache-Control jangka panjang)
    S->>C: INCR dl:doc:{id} (buffered)
    Note over S,C: Scheduler mem-flush ke documents.download_count
```

---

## 15. Dasbor Keaktifan Publikasi (FR-19)

```mermaid
flowchart TD
    A["Pimpinan / Admin Ortom buka Analitik"] --> B["Pilih periode bulan / tahun"]
    B --> C{"Peran"}
    C -- "Admin Ortom" --> D["Data dibatasi ke ortom_id sendiri"]
    C -- "Editor MPI / Super Admin" --> E["Data semua Ortom"]
    D --> F["Agregasi: jumlah berita terbit + total views per Ortom per bulan"]
    E --> F
    F --> G["Tampilkan grafik + tabel peringkat"]
    G --> H["Opsional: ekspor CSV"]
```

Agregasi memakai indeks komposit `posts` dan `views_count` yang telah disinkronkan scheduler, sehingga tidak membebani halaman publik.

---

## 16. Scheduled Jobs (Latar Belakang)

```mermaid
flowchart LR
    subgraph Tiap_menit["Tiap menit"]
        J1["publish-scheduled-posts: invalidasi cache saat published_at tercapai"]
    end
    subgraph Tiap_5_10_menit["Tiap 5-10 menit"]
        J2["flush-view-counters"]
        J3["flush-download-counters"]
    end
    subgraph Tiap_jam["Tiap jam"]
        J4["gc-orphan-media: is_committed = 0 dan lebih dari 24 jam"]
    end
    subgraph Harian["Harian"]
        J5["purge-soft-deleted-posts: deleted_at lebih dari 14 hari"]
        J6["warm-public-caches (opsional)"]
        J7["backup database"]
    end
```

| Job | Sumber | Aksi |
|---|---|---|
| `publish-scheduled-posts` | `posts.published_at` | Bersihkan cache beranda saat jadwal tiba |
| `flush-view-counters` | cache `views:post:*` | `UPDATE posts.views_count` batch |
| `flush-download-counters` | cache `dl:doc:*` | `UPDATE documents.download_count` batch |
| `gc-orphan-media` | `media_files` | Hapus baris + file fisik |
| `purge-soft-deleted-posts` | `posts.deleted_at` | Force delete + hapus file terkait |
| `warm-public-caches` | — | Memanaskan beranda, peta, statistik |

---

## 17. Penanganan Lonjakan Trafik (FR-20)

```mermaid
flowchart TD
    A["Lonjakan pembaca: rilis resmi / hari besar"] --> B["Cloudflare CDN"]
    B --> C{"Aset statis ada di edge?"}
    C -- Ya --> D["Layani dari CDN, kompresi Brotli/Gzip"]
    C -- Tidak --> E["Teruskan ke web server"]
    E --> F{"Halaman ada di cache aplikasi?"}
    F -- Ya --> G["Layani dari cache, tanpa query DB"]
    F -- Tidak --> H["PHP-FPM → koneksi DB singkat atau via Unix socket"]
    H --> I["Query ringan memakai indeks komposit, tanpa kolom content di daftar"]
    I --> J["Simpan ke cache"]
    J --> G
    H -.-> K["wait_timeout 60 dtk, tanpa persistent connection berlebih"]
    H -.-> L["Siap read/write splitting bila beban naik"]
```

---

## 18. Ringkasan Event → Cache yang Dibersihkan

| Event | Cache yang dibersihkan |
|---|---|
| Berita `published` / di-soft delete / diedit | `portal:home`, `portal:post:{slug}`, `portal:channel:{ortom_id}:*`, cache kategori/tag |
| Master Ortom berubah | `portal:ortoms:nav`, cache kanal terkait |
| Role/permission berubah | `rbac:role:{id}:perms` |
| Lokasi AUM diverifikasi / koordinat berubah | `portal:map:geojson` |
| Laporan semesteran `verified` | `portal:kampar:summary` |
| Aset divalidasi | `portal:assets:summary` |
| Agenda berubah | `portal:events:upcoming` |
| Kategori/tag berubah | `portal:categories`, `portal:tags:popular` |

---

## Lampiran — Daftar Notifikasi Sistem (Usulan)

| Pemicu | Penerima | Isi |
|---|---|---|
| Naskah diajukan | Editor MPI | "Naskah baru menunggu tinjauan" |
| Revisi diminta / ditolak | Penulis | Catatan Editor MPI |
| Berita terbit | Penulis | Tautan berita |
| Lokasi AUM menunggu verifikasi | Editor MPI | Nama AUM |
| Laporan semesteran dikirim | Editor MPI | Unit + periode |
| Aset menunggu validasi | Majelis Wakaf / Super Admin | Nama aset |
| Laporan/aset/lokasi ditolak | Pengisi | Catatan penolakan |

> Notifikasi bersifat usulan (in-app dan/atau email) dan tidak termasuk 20 fitur di daftar awal; dapat dijadikan fase lanjutan.
