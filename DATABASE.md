# DATABASE.md — Portal Berita Muhammadiyah Bangkinang Kota

> Dokumen arsitektur database. Sumber: *Daftar Fitur & Optimalisasi Sistem – Portal Berita Muhammadiyah Bangkinang Kota*.
> Pasangan dokumen: [PRD.md](./PRD.md).

---

## 1. Ringkasan

| Item | Nilai |
|---|---|
| DBMS | MySQL 8.0+ / MariaDB 10.6+ (InnoDB) |
| Charset / Collation | `utf8mb4` / `utf8mb4_unicode_ci` (mendukung teks Arab beserta harakat dan emoji) |
| Timezone penyimpanan | UTC; ditampilkan `Asia/Jakarta` di aplikasi |
| Primary key | `BIGINT UNSIGNED AUTO_INCREMENT` |
| Soft delete | Kolom `deleted_at` pada tabel konten dan master |
| Jumlah tabel inti | 18 (+ tabel pendukung framework) |

> **Asumsi:** aplikasi dibangun dengan PHP (PHP-FPM) + MySQL sesuai daftar fitur. DDL di bawah ditulis untuk MySQL; jika memakai Laravel, DDL ini dapat diterjemahkan langsung ke migration.

---

## 2. Daftar Tabel

| # | Tabel | Modul | Fitur terkait (No. di daftar fitur) |
|---|---|---|---|
| 1 | `roles` | Tata kelola | 2 |
| 2 | `permissions` | Tata kelola | 2 |
| 3 | `role_permissions` | Tata kelola | 2 |
| 4 | `ortoms` | Tata kelola | 3, 9, 10 |
| 5 | `users` | Tata kelola | 1, 2 |
| 6 | `categories` | Redaksi | 6 |
| 7 | `tags` | Redaksi | 6 |
| 8 | `posts` | Redaksi / Portal | 4, 5, 7, 8, 9, 10, 19 |
| 9 | `post_tags` | Redaksi | 6 |
| 10 | `post_review_logs` | Redaksi | 5 |
| 11 | `post_media` | Redaksi | 7 |
| 12 | `media_files` | Redaksi | 7 |
| 13 | `aum_locations` | GIS | 11, 12, 16, 17 |
| 14 | `member_statistics` | Data Kampar | 13, 14 |
| 15 | `cadre_members` | Data Kampar | 14 |
| 16 | `assets` | Aset & Wakaf | 15, 16 |
| 17 | `events` | Layanan dakwah | 17 |
| 18 | `documents` | Layanan dakwah | 18 |

Tabel pendukung framework (bukan domain): `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `failed_jobs`.

---

## 3. Entity Relationship Diagram

```mermaid
erDiagram
    roles ||--o{ users : "memiliki"
    roles ||--o{ role_permissions : ""
    permissions ||--o{ role_permissions : ""
    ortoms ||--o{ ortoms : "parent_id"
    ortoms ||--o{ users : "afiliasi"
    ortoms ||--o{ posts : "afiliasi berita"
    ortoms ||--o{ aum_locations : "mengelola"
    ortoms ||--o{ member_statistics : "dilaporkan"
    ortoms ||--o{ cadre_members : "anggota"
    ortoms ||--o{ assets : "memiliki"
    ortoms ||--o{ events : "menyelenggarakan"
    ortoms ||--o{ documents : "menerbitkan"
    users ||--o{ posts : "menulis"
    users ||--o{ post_review_logs : "meninjau"
    categories ||--o{ posts : "mengelompokkan"
    posts ||--o{ post_tags : ""
    tags ||--o{ post_tags : ""
    posts ||--o{ post_review_logs : "riwayat"
    posts ||--o{ post_media : "galeri"
    posts ||--o{ media_files : "foto sisipan"
    aum_locations ||--o{ assets : "lokasi aset"
    aum_locations ||--o{ events : "lokasi agenda"
```

---

## 4. Definisi Tabel (DDL)

> Urutan pembuatan mengikuti dependensi foreign key. Kolom `created_at`/`updated_at` bertipe `TIMESTAMP NULL`.

### 4.1 `roles`

```sql
CREATE TABLE roles (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(50)  NOT NULL,             -- slug: super_admin, editor_mpi, admin_ortom, kontributor
  label       VARCHAR(100) NOT NULL,
  description VARCHAR(255) NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.2 `permissions`

```sql
CREATE TABLE permissions (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,             -- contoh: post.create, post.publish, aum.verify
  module      VARCHAR(50)  NOT NULL,             -- post, aum, asset, stat, event, document, user, ortom
  description VARCHAR(255) NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_permissions_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.3 `role_permissions`

```sql
CREATE TABLE role_permissions (
  role_id       BIGINT UNSIGNED NOT NULL,
  permission_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  KEY idx_rp_permission (permission_id),
  CONSTRAINT fk_rp_role       FOREIGN KEY (role_id)       REFERENCES roles(id)       ON DELETE CASCADE,
  CONSTRAINT fk_rp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.4 `ortoms`

Master seluruh entitas organisasi dalam satu tabel hierarkis: PCM induk, Ortom, Ranting (PRM), dan AUM.

```sql
CREATE TABLE ortoms (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  parent_id   BIGINT UNSIGNED NULL,                       -- PCM → Ortom → Ranting/AUM
  type        ENUM('pcm','ortom','ranting','aum') NOT NULL,
  name        VARCHAR(150) NOT NULL,                      -- "Pemuda Muhammadiyah"
  short_name  VARCHAR(50)  NULL,                          -- "PM", "IPM", "IMM", "NA", "TS", "HW"
  slug        VARCHAR(160) NOT NULL,
  description TEXT NULL,
  logo_path   VARCHAR(255) NULL,
  badge_color CHAR(7) NOT NULL DEFAULT '#0B5FA5',         -- hex, mis. #0B5FA5
  kecamatan   VARCHAR(100) NULL,
  kelurahan   VARCHAR(100) NULL,
  address     VARCHAR(255) NULL,
  phone       VARCHAR(30)  NULL,
  email       VARCHAR(150) NULL,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  sort_order  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  deleted_at  TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ortoms_slug (slug),
  KEY idx_ortoms_parent (parent_id),
  KEY idx_ortoms_type_active (type, is_active, deleted_at, sort_order),
  CONSTRAINT fk_ortoms_parent FOREIGN KEY (parent_id) REFERENCES ortoms(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.5 `users`

Login dengan **email atau NBM** (keduanya `UNIQUE`).

```sql
CREATE TABLE users (
  id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id           BIGINT UNSIGNED NOT NULL,
  ortom_id          BIGINT UNSIGNED NULL,                  -- NULL untuk Super Admin / Editor MPI
  name              VARCHAR(150) NOT NULL,
  email             VARCHAR(150) NOT NULL,
  nbm               VARCHAR(25)  NULL,                     -- Nomor Baku Muhammadiyah
  password          VARCHAR(255) NOT NULL,                 -- bcrypt/argon2
  phone             VARCHAR(30)  NULL,
  avatar_path       VARCHAR(255) NULL,
  bio               TEXT NULL,                             -- profil penulis
  is_active         TINYINT(1) NOT NULL DEFAULT 1,
  email_verified_at TIMESTAMP NULL,
  last_login_at     TIMESTAMP NULL,
  remember_token    VARCHAR(100) NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  deleted_at        TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_nbm (nbm),
  KEY idx_users_role (role_id),
  KEY idx_users_ortom (ortom_id, is_active),
  CONSTRAINT fk_users_role  FOREIGN KEY (role_id)  REFERENCES roles(id),
  CONSTRAINT fk_users_ortom FOREIGN KEY (ortom_id) REFERENCES ortoms(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.6 `categories`

```sql
CREATE TABLE categories (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,                -- Dakwah, Pendidikan, Sosial/Lazismu, Rilis Cabang, Opini
  slug        VARCHAR(120) NOT NULL,
  description VARCHAR(255) NULL,
  sort_order  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.7 `tags`

```sql
CREATE TABLE tags (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name       VARCHAR(80) NOT NULL,                  -- "MusycabBangkinang"
  slug       VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tags_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.8 `posts`

Tabel inti. Kolom `content` (LONGTEXT) **tidak** dimuat pada query daftar.

```sql
CREATE TABLE posts (
  id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id          BIGINT UNSIGNED NOT NULL,             -- afiliasi, otomatis dari akun penulis
  author_id         BIGINT UNSIGNED NOT NULL,
  category_id       BIGINT UNSIGNED NOT NULL,
  title             VARCHAR(255) NOT NULL,
  slug              VARCHAR(280) NOT NULL,
  excerpt           VARCHAR(500) NULL,
  content           LONGTEXT NOT NULL,                    -- HTML rich-text (sanitized)
  thumbnail_path    VARCHAR(255) NULL,                    -- foto utama (WebP)
  thumbnail_caption VARCHAR(255) NULL,
  status            ENUM('draft','pending','revision','published','rejected') NOT NULL DEFAULT 'draft',
  is_headline       TINYINT(1) NOT NULL DEFAULT 0,
  views_count       INT UNSIGNED NOT NULL DEFAULT 0,
  meta_title        VARCHAR(160) NULL,
  meta_description  VARCHAR(255) NULL,
  published_at      TIMESTAMP NULL,                       -- boleh di masa depan = terjadwal
  submitted_at      TIMESTAMP NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  deleted_at        TIMESTAMP NULL,                       -- soft delete, purge setelah 14 hari
  PRIMARY KEY (id),
  UNIQUE KEY uq_posts_slug (slug),

  -- Beranda & daftar terbaru
  KEY idx_posts_feed        (status, deleted_at, published_at DESC),
  -- Kanal Ortom / Ranting / AUM
  KEY idx_posts_ortom_feed  (ortom_id, status, deleted_at, published_at DESC),
  -- Kategori
  KEY idx_posts_cat_feed    (category_id, status, deleted_at, published_at DESC),
  -- Dasbor penulis / antrean redaksi
  KEY idx_posts_author      (author_id, status, deleted_at),
  KEY idx_posts_queue       (status, submitted_at),
  -- Purge & headline
  KEY idx_posts_deleted     (deleted_at),
  KEY idx_posts_headline    (is_headline, status, deleted_at, published_at DESC),
  -- Pencarian kata kunci
  FULLTEXT KEY ft_posts_search (title, excerpt, content),

  CONSTRAINT fk_posts_ortom    FOREIGN KEY (ortom_id)    REFERENCES ortoms(id),
  CONSTRAINT fk_posts_author   FOREIGN KEY (author_id)   REFERENCES users(id),
  CONSTRAINT fk_posts_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Aturan data**
- Berita publik ⇔ `status = 'published' AND deleted_at IS NULL AND published_at <= NOW()`.
- Pagination arsip memakai cursor `(published_at, id)`; lihat §6.
- `views_count` diperbarui **batch** dari cache, bukan per kunjungan.

### 4.9 `post_tags`

```sql
CREATE TABLE post_tags (
  post_id BIGINT UNSIGNED NOT NULL,
  tag_id  BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (post_id, tag_id),
  KEY idx_pt_tag (tag_id, post_id),
  CONSTRAINT fk_pt_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
  CONSTRAINT fk_pt_tag  FOREIGN KEY (tag_id)  REFERENCES tags(id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.10 `post_review_logs`

```sql
CREATE TABLE post_review_logs (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  post_id     BIGINT UNSIGNED NOT NULL,
  reviewer_id BIGINT UNSIGNED NOT NULL,                  -- pelaku perubahan status
  from_status ENUM('draft','pending','revision','published','rejected') NULL,
  to_status   ENUM('draft','pending','revision','published','rejected') NOT NULL,
  note        TEXT NULL,                                 -- catatan revisi Editor MPI
  created_at  TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_prl_post (post_id, created_at),
  KEY idx_prl_reviewer (reviewer_id),
  CONSTRAINT fk_prl_post     FOREIGN KEY (post_id)     REFERENCES posts(id) ON DELETE CASCADE,
  CONSTRAINT fk_prl_reviewer FOREIGN KEY (reviewer_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.11 `post_media` (galeri multi-foto)

```sql
CREATE TABLE post_media (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  post_id    BIGINT UNSIGNED NOT NULL,
  file_path  VARCHAR(255) NOT NULL,
  caption    VARCHAR(255) NULL,
  width      SMALLINT UNSIGNED NULL,
  height     SMALLINT UNSIGNED NULL,
  file_size  INT UNSIGNED NULL,                          -- byte, setelah kompresi
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_pm_post (post_id, sort_order),
  CONSTRAINT fk_pm_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.12 `media_files` (foto sisipan editor teks)

```sql
CREATE TABLE media_files (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  post_id      BIGINT UNSIGNED NULL,                     -- NULL selama naskah belum disimpan
  uploaded_by  BIGINT UNSIGNED NOT NULL,
  file_path    VARCHAR(255) NOT NULL,
  alt_text     VARCHAR(255) NULL,
  caption      VARCHAR(255) NULL,
  file_size    INT UNSIGNED NULL,
  is_committed TINYINT(1) NOT NULL DEFAULT 0,            -- true setelah dipakai pada konten tersimpan
  created_at   TIMESTAMP NULL,
  updated_at   TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_mf_post (post_id),
  KEY idx_mf_gc (is_committed, created_at),              -- garbage collector
  CONSTRAINT fk_mf_post FOREIGN KEY (post_id)     REFERENCES posts(id) ON DELETE SET NULL,
  CONSTRAINT fk_mf_user FOREIGN KEY (uploaded_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.13 `aum_locations`

```sql
CREATE TABLE aum_locations (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id     BIGINT UNSIGNED NOT NULL,                 -- pengelola/pemilik (entitas AUM di ortoms)
  name         VARCHAR(180) NOT NULL,                    -- "Masjid Taqwa Muhammadiyah"
  slug         VARCHAR(200) NOT NULL,
  aum_category ENUM('masjid','sekolah','klinik','panti','sekretariat','lainnya') NOT NULL,
  kecamatan    VARCHAR(100) NULL,
  kelurahan    VARCHAR(100) NULL,
  address      VARCHAR(255) NULL,
  latitude     DECIMAL(10,8) NOT NULL,
  longitude    DECIMAL(11,8) NOT NULL,
  description  TEXT NULL,
  photo_path   VARCHAR(255) NULL,
  phone        VARCHAR(30) NULL,
  is_verified  TINYINT(1) NOT NULL DEFAULT 0,
  verified_by  BIGINT UNSIGNED NULL,
  verified_at  TIMESTAMP NULL,
  created_by   BIGINT UNSIGNED NOT NULL,
  created_at   TIMESTAMP NULL,
  updated_at   TIMESTAMP NULL,
  deleted_at   TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_aum_slug (slug),
  KEY idx_aum_map (is_verified, deleted_at, aum_category, kelurahan),
  KEY idx_aum_ortom (ortom_id),
  CONSTRAINT fk_aum_ortom    FOREIGN KEY (ortom_id)    REFERENCES ortoms(id),
  CONSTRAINT fk_aum_verifier FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_aum_creator  FOREIGN KEY (created_by)  REFERENCES users(id),
  CONSTRAINT ck_aum_lat CHECK (latitude  BETWEEN -90  AND 90),
  CONSTRAINT ck_aum_lng CHECK (longitude BETWEEN -180 AND 180)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> "Daftar berita terkait" pada popup peta diambil dari `posts.ortom_id = aum_locations.ortom_id`.

### 4.14 `member_statistics` (rekap agregat semesteran)

```sql
CREATE TABLE member_statistics (
  id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id          BIGINT UNSIGNED NOT NULL,             -- cabang/ranting/ortom pelapor
  period_year       SMALLINT UNSIGNED NOT NULL,
  period_semester   TINYINT UNSIGNED NOT NULL,            -- 1 atau 2
  warga_male        INT UNSIGNED NOT NULL DEFAULT 0,      -- warga/simpatisan
  warga_female      INT UNSIGNED NOT NULL DEFAULT 0,
  kader_male        INT UNSIGNED NOT NULL DEFAULT 0,      -- kader ber-NBM
  kader_female      INT UNSIGNED NOT NULL DEFAULT 0,
  status            ENUM('draft','submitted','verified','rejected') NOT NULL DEFAULT 'draft',
  note              VARCHAR(255) NULL,
  submitted_by      BIGINT UNSIGNED NOT NULL,
  verified_by       BIGINT UNSIGNED NULL,
  verified_at       TIMESTAMP NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ms_period (ortom_id, period_year, period_semester),
  KEY idx_ms_public (status, period_year, period_semester),
  CONSTRAINT fk_ms_ortom     FOREIGN KEY (ortom_id)     REFERENCES ortoms(id),
  CONSTRAINT fk_ms_submitter FOREIGN KEY (submitted_by) REFERENCES users(id),
  CONSTRAINT fk_ms_verifier  FOREIGN KEY (verified_by)  REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT ck_ms_sem CHECK (period_semester IN (1,2))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Hanya baris `status = 'verified'` yang dihitung pada statistik publik.

### 4.15 `cadre_members` (data internal — **tidak pernah publik**)

```sql
CREATE TABLE cadre_members (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id    BIGINT UNSIGNED NOT NULL,
  user_id     BIGINT UNSIGNED NULL,                       -- tautan ke akun jika kader punya login
  nbm         VARCHAR(25) NULL,
  full_name   VARCHAR(150) NOT NULL,
  gender      ENUM('L','P') NOT NULL,
  birth_date  DATE NULL,
  phone       VARCHAR(30) NULL,
  address     VARCHAR(255) NULL,
  position    VARCHAR(100) NULL,                          -- jabatan
  join_year   SMALLINT UNSIGNED NULL,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  created_by  BIGINT UNSIGNED NOT NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  deleted_at  TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cadre_nbm (nbm),
  KEY idx_cadre_ortom (ortom_id, is_active, deleted_at),
  KEY idx_cadre_user (user_id),
  CONSTRAINT fk_cadre_ortom FOREIGN KEY (ortom_id)   REFERENCES ortoms(id),
  CONSTRAINT fk_cadre_user  FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_cadre_by    FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.16 `assets`

```sql
CREATE TABLE assets (
  id                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id           BIGINT UNSIGNED NOT NULL,            -- pemilik/pengelola
  aum_location_id    BIGINT UNSIGNED NULL,                -- tautan ke titik peta (aset tidak bergerak)
  asset_type         ENUM('tanah','gedung','kendaraan','lainnya') NOT NULL,
  name               VARCHAR(180) NOT NULL,
  description        TEXT NULL,
  area_m2            DECIMAL(14,2) NULL,                  -- luas (tanah/gedung)
  vehicle_kind       VARCHAR(60) NULL,                    -- ambulans, mobil operasional, dll.
  wakaf_status       ENUM('bersertifikat','proses','belum') NOT NULL DEFAULT 'belum',
  certificate_number VARCHAR(100) NULL,                   -- SENSITIF: sertifikat wakaf / BPKB
  estimated_value    DECIMAL(16,2) NULL,                  -- SENSITIF
  acquired_year      SMALLINT UNSIGNED NULL,
  is_verified        TINYINT(1) NOT NULL DEFAULT 0,
  verified_by        BIGINT UNSIGNED NULL,
  verified_at        TIMESTAMP NULL,
  created_by         BIGINT UNSIGNED NOT NULL,
  created_at         TIMESTAMP NULL,
  updated_at         TIMESTAMP NULL,
  deleted_at         TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_assets_public (is_verified, deleted_at, asset_type),
  KEY idx_assets_ortom (ortom_id),
  KEY idx_assets_location (aum_location_id),
  CONSTRAINT fk_assets_ortom    FOREIGN KEY (ortom_id)        REFERENCES ortoms(id),
  CONSTRAINT fk_assets_location FOREIGN KEY (aum_location_id) REFERENCES aum_locations(id) ON DELETE SET NULL,
  CONSTRAINT fk_assets_verifier FOREIGN KEY (verified_by)     REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_assets_creator  FOREIGN KEY (created_by)      REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.17 `events`

```sql
CREATE TABLE events (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id        BIGINT UNSIGNED NOT NULL,
  aum_location_id BIGINT UNSIGNED NULL,                  -- mewarisi koordinat dari aum_locations
  title           VARCHAR(200) NOT NULL,
  slug            VARCHAR(220) NOT NULL,
  description     TEXT NULL,
  event_type      ENUM('pengajian','musyawarah','kegiatan','lainnya') NOT NULL DEFAULT 'pengajian',
  location_name   VARCHAR(180) NULL,                     -- dipakai jika tanpa aum_location_id
  start_time      DATETIME NOT NULL,
  end_time        DATETIME NULL,
  recurrence      ENUM('none','weekly','monthly') NOT NULL DEFAULT 'none',
  recurrence_until DATE NULL,
  is_published    TINYINT(1) NOT NULL DEFAULT 1,
  created_by      BIGINT UNSIGNED NOT NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  deleted_at      TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_events_slug (slug),
  KEY idx_events_upcoming (is_published, deleted_at, start_time),
  KEY idx_events_ortom (ortom_id, start_time),
  KEY idx_events_location (aum_location_id),
  CONSTRAINT fk_events_ortom    FOREIGN KEY (ortom_id)        REFERENCES ortoms(id),
  CONSTRAINT fk_events_location FOREIGN KEY (aum_location_id) REFERENCES aum_locations(id) ON DELETE SET NULL,
  CONSTRAINT fk_events_creator  FOREIGN KEY (created_by)      REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.18 `documents`

```sql
CREATE TABLE documents (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ortom_id       BIGINT UNSIGNED NOT NULL,
  uploaded_by    BIGINT UNSIGNED NOT NULL,
  title          VARCHAR(200) NOT NULL,
  slug           VARCHAR(220) NOT NULL,
  doc_category   ENUM('khutbah','imsakiyah','buletin','surat_edaran','lainnya') NOT NULL,
  description    VARCHAR(500) NULL,
  file_path      VARCHAR(255) NOT NULL,                  -- PDF
  file_size      INT UNSIGNED NULL,
  download_count INT UNSIGNED NOT NULL DEFAULT 0,        -- diperbarui batch
  is_published   TINYINT(1) NOT NULL DEFAULT 1,
  published_at   TIMESTAMP NULL,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  deleted_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_documents_slug (slug),
  KEY idx_documents_list (is_published, deleted_at, doc_category, published_at DESC),
  KEY idx_documents_ortom (ortom_id),
  CONSTRAINT fk_documents_ortom FOREIGN KEY (ortom_id)    REFERENCES ortoms(id),
  CONSTRAINT fk_documents_user  FOREIGN KEY (uploaded_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 5. Seed Data Awal

**Roles**

| name | label |
|---|---|
| `super_admin` | Super Admin |
| `editor_mpi` | Editor MPI |
| `admin_ortom` | Admin Ortom |
| `kontributor` | Kontributor |

**Matriks permission (ringkas)**

| Permission | Super Admin | Editor MPI | Admin Ortom | Kontributor |
|---|:-:|:-:|:-:|:-:|
| `post.create` / `post.update.own` | ✔ | ✔ | ✔ | ✔ |
| `post.update.ortom` (milik Ortom sendiri) | ✔ | ✔ | ✔ | — |
| `post.review` / `post.publish` | ✔ | ✔ | — | — |
| `post.delete` | ✔ | ✔ | ✔ (Ortom sendiri) | — |
| `media.manage` | ✔ | ✔ | ✔ | ✔ |
| `ortom.manage` | ✔ | — | — | — |
| `user.manage` | ✔ | — | ✔ (Ortom sendiri) | — |
| `aum.manage` | ✔ | ✔ | ✔ (Ortom sendiri) | — |
| `aum.verify` | ✔ | ✔ | — | — |
| `stat.submit` | ✔ | — | ✔ | — |
| `stat.verify` | ✔ | ✔ | — | — |
| `cadre.manage` | ✔ | — | ✔ (Ortom sendiri) | — |
| `asset.manage` | ✔ | — | ✔ (Ortom sendiri) | — |
| `asset.verify` | ✔ | — | — | — |
| `event.manage` | ✔ | ✔ | ✔ (Ortom sendiri) | — |
| `document.manage` | ✔ | ✔ | ✔ (Ortom sendiri) | — |
| `analytics.view` | ✔ | ✔ | ✔ (Ortom sendiri) | — |

> Validator aset (`asset.verify`) mengikuti peran **Majelis Wakaf**; jika dibutuhkan peran terpisah, tambahkan role `majelis_wakaf` tanpa mengubah skema.

**Kategori awal:** Dakwah, Pendidikan, Sosial/Lazismu, Rilis Cabang, Opini.
**Ortom awal:** PCM Bangkinang Kota; PM, 'Aisyiyah, IPM, IMM, NA, Tapak Suci, HW; Ranting (PRM) dan AUM sesuai data lapangan.

---

## 6. Strategi Query & Indeks

| Kebutuhan | Query / Pola | Indeks |
|---|---|---|
| Beranda (terbaru lintas Ortom) | `WHERE status='published' AND deleted_at IS NULL AND published_at<=NOW() ORDER BY published_at DESC LIMIT n` | `idx_posts_feed` |
| Kanal Ortom/Ranting/AUM | tambah `ortom_id = ?` | `idx_posts_ortom_feed` |
| Kategori | tambah `category_id = ?` | `idx_posts_cat_feed` |
| Pencarian + filter ganda | `MATCH(title,excerpt,content) AGAINST(? IN BOOLEAN MODE)` + `ortom_id` + `category_id` | `ft_posts_search` + indeks filter |
| Arsip lama (cursor) | `WHERE published_at < :last_seen_at OR (published_at = :last_seen_at AND id < :last_id) ORDER BY published_at DESC, id DESC` | `idx_posts_feed` |
| Daftar tanpa isi | `SELECT id,title,slug,excerpt,thumbnail_path,ortom_id,published_at,views_count` (tanpa `content`) | — |
| Peta AUM | `WHERE is_verified=1 AND deleted_at IS NULL [AND aum_category=? AND kelurahan=?]` | `idx_aum_map` |
| Rekap aset | `SELECT asset_type, COUNT(*), SUM(area_m2) … WHERE is_verified=1 AND deleted_at IS NULL GROUP BY asset_type` | `idx_assets_public` |
| Agenda mendatang | `WHERE is_published=1 AND deleted_at IS NULL AND start_time>=NOW() ORDER BY start_time` | `idx_events_upcoming` |
| Rekap keaktifan Ortom | `GROUP BY ortom_id, YEAR/MONTH(published_at)` pada `posts` terbit | `idx_posts_ortom_feed` |

Eager loading wajib untuk relasi `ortom`, `category`, `tags`, `author` pada setiap daftar (mencegah N+1).

---

## 7. Strategi Cache

| Key (contoh) | Isi | TTL | Invalidasi |
|---|---|---|---|
| `rbac:role:{id}:perms` | daftar permission per peran | panjang | saat `role_permissions` berubah |
| `portal:ortoms:nav` | master Ortom & badge | panjang | event saat `ortoms` diubah |
| `portal:home` | beranda (headline + terbaru) | 15 menit | event: post → published / soft-deleted |
| `portal:post:{slug}` | halaman artikel | 1 jam | event: post diubah/dihapus |
| `portal:channel:{ortom_id}:p{n}` | arsip per kanal | 30 menit | event: post berubah pada Ortom terkait |
| `portal:categories`, `portal:tags:popular` | daftar kategori/tag | panjang | saat diubah |
| `portal:map:geojson` | GeoJSON AUM terverifikasi | 12 jam | saat `is_verified` berubah / koordinat diverifikasi |
| `portal:kampar:summary` | agregat `member_statistics` | 24 jam | saat laporan menjadi `verified` |
| `portal:assets:summary` | COUNT & SUM aset | 24 jam | saat aset divalidasi |
| `portal:events:upcoming` | agenda mendatang | pendek | saat event berubah |
| `views:post:{id}` | penghitung buffer views | s.d. flush | di-flush oleh scheduler |
| `views:guard:{post_id}:{ip_hash}` | anti-spam views | 15 menit | kedaluwarsa otomatis |
| `dl:doc:{id}` | buffer unduhan | s.d. flush | di-flush oleh scheduler |

---

## 8. Scheduled Jobs & Retensi Data

| Job | Frekuensi | Aksi |
|---|---|---|
| `flush-view-counters` | tiap 5–10 menit | batch `UPDATE posts SET views_count = views_count + :n` dari cache |
| `flush-download-counters` | tiap 10 menit | batch update `documents.download_count` |
| `purge-soft-deleted-posts` | harian | force delete `posts` dengan `deleted_at < NOW() - INTERVAL 14 DAY` + hapus file thumbnail, `post_media`, `media_files` |
| `gc-orphan-media` | tiap jam | hapus `media_files` dengan `is_committed = 0 AND created_at < NOW() - INTERVAL 24 HOUR` beserta file fisik |
| `publish-scheduled-posts` | tiap menit | membersihkan cache saat `published_at` terlewati |
| `warm-public-caches` | opsional, harian | memanaskan cache beranda, peta, statistik |

**Penanganan file media**
- Unggahan gambar dikonversi ke **WebP**, lebar maks **1200 px** (target hemat ± 85% ruang).
- File fisik dihapus otomatis ketika foto diganti atau berita dihapus permanen.
- Seluruh `file_path` menyimpan path relatif terhadap disk storage.

---

## 9. Keamanan & Privasi Data

1. **Pemisahan user DB**: `app_user` (SELECT/INSERT/UPDATE/DELETE) dan `migrator_user` (DDL) dipisah.
2. **Data sensitif tidak publik**: `cadre_members` tidak memiliki endpoint publik; kolom `assets.certificate_number` & `assets.estimated_value` tidak pernah masuk `SELECT` query publik (gunakan *column whitelist*/resource khusus).
3. **Isolasi Ortom**: setiap query modul admin untuk peran `admin_ortom`/`kontributor` wajib diberi scope `ortom_id = user.ortom_id` (global scope pada model).
4. **Password** di-hash (bcrypt/argon2); token reset kedaluwarsa singkat.
5. **Konten HTML** pada `posts.content` disanitasi sebelum disimpan (cegah XSS).
6. **Kebijakan data pribadi kader**: simpan seperlunya, akses dibatasi, dan dilindungi sesuai UU PDP No. 27/2022.

---

## 10. Konfigurasi Koneksi & Server

```ini
# Koneksi aplikasi
charset            = utf8mb4
collation          = utf8mb4_unicode_ci
connect_timeout    = 3-5        ; detik
persistent         = false      ; hindari persistent connection berlebih di PHP-FPM
socket             = /var/run/mysqld/mysqld.sock   ; Unix Domain Socket bila DB satu host

# MySQL server
wait_timeout             = 60
interactive_timeout      = 60
innodb_buffer_pool_size  = ~60-70% RAM khusus DB
ft_min_token_size / innodb_ft_min_token_size = 2   ; pencarian kata pendek
```

- Siapkan konfigurasi **read/write splitting** (koneksi `read` & `write` terpisah) meski awalnya menunjuk host yang sama.
- Aset statis (WebP, PDF) disajikan via **Cloudflare CDN**, dengan `Cache-Control` jangka panjang dan kompresi Brotli/Gzip.

---

## 11. Catatan Asumsi

- Ranting (PRM) dan AUM disimpan di `ortoms` (kolom `type`) agar berita dapat berafiliasi ke entitas mana pun; `aum_locations` menyimpan detail geografis AUM.
- Satu pengguna memiliki **satu peran** (`users.role_id`). Jika perlu multi-peran, ganti dengan tabel pivot `role_user`.
- Rekap `member_statistics` bersifat per-**semester** sesuai fitur "pelaporan semesteran".
- Nama kolom yang tidak disebut eksplisit di daftar fitur (mis. `meta_title`, `recurrence`, `wakaf_status`) adalah usulan dan dapat disesuaikan.
