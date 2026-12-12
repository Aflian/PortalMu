# PRD — Portal Berita Muhammadiyah Bangkinang Kota

| | |
|---|---|
| **Nama produk** | Portal Berita Muhammadiyah Bangkinang Kota |
| **Versi dokumen** | 1.0 (Draft) |
| **Tanggal** | 11 Desember 2026 |
| **Dokumen pendamping** | [DATABASE.md](./DATABASE.md) |
| **Sumber** | Daftar Fitur & Optimalisasi Sistem (20 fitur, 8 domain) |

---

## 1. Ringkasan Produk

Portal Berita Muhammadiyah Bangkinang Kota adalah platform web terpadu milik Pimpinan Cabang Muhammadiyah (PCM) Bangkinang Kota yang menyatukan **publikasi berita lintas Ortom**, **pemetaan lokasi Amal Usaha Muhammadiyah (AUM)**, **data statistik warga/kader Kampar**, **rekapitulasi aset & wakaf**, serta **layanan dakwah** (kalender agenda dan pustaka dokumen).

Produk dirancang berperforma tinggi — tetap cepat saat terjadi lonjakan pembaca (rilis resmi cabang, pengumuman hari besar) — dengan strategi indeks database, cache berlapis, kompresi media, dan CDN.

## 2. Latar Belakang & Masalah

| Masalah | Dampak |
|---|---|
| Berita Ortom/Ranting tersebar di media sosial, tanpa arsip terpusat | Dokumentasi mudah hilang, sulit dicari |
| Tidak ada alur kurasi redaksi yang baku | Kualitas dan konsistensi naskah beragam |
| Lokasi AUM tidak terpetakan | Masyarakat sulit menemukan masjid, sekolah, klinik, panti |
| Data warga/kader dan aset wakaf terdata manual | Sulit direkap, rawan tidak akurat; data sensitif kurang terlindungi |
| Materi khutbah, imsakiyah, edaran dibagikan lewat chat | Tidak ada repositori tunggal |
| Tidak ada ukuran keaktifan publikasi Ortom | Pimpinan sulit melakukan evaluasi |

## 3. Tujuan & Indikator Keberhasilan

| Tujuan | Indikator (target awal, dapat disesuaikan) |
|---|---|
| Pusat publikasi resmi seluruh Ortom | Seluruh Ortom aktif memiliki kanal & minimal 1 penulis |
| Redaksi tertib | 100% berita publik melewati status `pending → published` |
| Performa publik | Halaman beranda & artikel termuat < 2 detik pada koneksi seluler umum (cache hit) |
| Pemetaan AUM lengkap | Seluruh AUM Bangkinang Kota terverifikasi tampil di peta |
| Data terpusat & aman | Laporan semesteran seluruh PRM/PCM terkumpul; 0 kebocoran data sensitif ke API publik |
| Evaluasi berbasis data | Dasbor keaktifan Ortom dipakai dalam rapat pimpinan rutin |

## 4. Ruang Lingkup

**Dalam lingkup (v1.0):** 20 fitur pada §7, meliputi portal publik, panel pengelolaan (CMS & data), RBAC, optimasi infrastruktur.

**Di luar lingkup (v1.0):** kolom komentar publik, pembayaran/donasi online, aplikasi mobile native, notifikasi push, multi-bahasa antarmuka, integrasi sistem keanggotaan nasional.

## 5. Pengguna & Peran

| Peran | Deskripsi | Cakupan akses |
|---|---|---|
| **Pengunjung Publik** | Masyarakat/jamaah | Baca berita, peta AUM, statistik, agenda, unduh dokumen |
| **Kontributor** | Kader penulis dari suatu Ortom | Tulis & ajukan berita milik Ortom sendiri |
| **Admin Ortom** | Pengurus Ortom/PRM/PCM | Kelola berita, AUM, aset, agenda, dokumen, laporan statistik, kader **hanya untuk unitnya** |
| **Editor MPI** | Majelis Pustaka & Informasi | Moderasi seluruh naskah, verifikasi lokasi AUM & laporan statistik, kelola kategori/tag |
| **Super Admin** | Pengelola sistem | Akses penuh, master Ortom, pengguna, peran & permission |

> Validasi aset ditangani **Majelis Wakaf** (dapat diberi hak `asset.verify`; lihat DATABASE.md §5).

### Persona singkat

- **Kontributor (Ustaz/Kader PM):** ingin menulis laporan kegiatan dari ponsel, mengunggah foto tanpa repot ukuran, dan melihat catatan revisi.
- **Editor MPI:** ingin antrean naskah yang jelas, memberi catatan revisi, menerbitkan cepat.
- **Jamaah umum:** ingin membaca berita, mencari lokasi masjid terdekat, melihat jadwal Kajian Ahad Pagi, mengunduh materi khutbah.
- **Pimpinan PCM:** ingin melihat statistik kader, total aset wakaf, dan keaktifan publikasi tiap Ortom.

## 6. Arsitektur Tingkat Tinggi

```
Pengunjung ─► Cloudflare CDN (Brotli/Gzip, cache statis)
                   │
              Web Server ─► PHP-FPM (aplikasi web)
                                 │
                 ┌───────────────┼────────────────┐
              Cache layer     MySQL (InnoDB)    Storage file
          (in-memory/Redis)   utf8mb4, indeks   (WebP, PDF)
                              komposit
              Scheduler/Queue: flush views, purge, GC media
```

**Asumsi stack:** PHP (PHP-FPM) + MySQL, cache in-memory (Redis/Memcached atau driver cache framework), Cloudflare CDN. Pilihan framework final diputuskan pada tahap desain teknis.

## 7. Kebutuhan Fungsional

Setiap fitur memiliki ID `FR-xx` sesuai nomor pada daftar fitur. Tabel terkait dirinci di [DATABASE.md](./DATABASE.md).

### Domain A — Tata Kelola & Keamanan

#### FR-01 Autentikasi & Login Kader (Email / NBM)
- **Deskripsi:** Login dengan **Email atau Nomor Baku Muhammadiyah (NBM)**, pemulihan kata sandi, manajemen profil penulis.
- **Kriteria penerimaan:**
  - Satu kolom identitas menerima email atau NBM; sistem mendeteksi jenisnya.
  - Pemulihan kata sandi melalui tautan email berbatas waktu.
  - Profil penulis (nama, foto, bio, kontak) dapat diedit sendiri.
  - Pembatasan percobaan login (rate limiting).
  - Akun nonaktif tidak dapat masuk.
- **Optimasi:** koneksi `utf8mb4`, `connect_timeout` 3–5 dtk, user DB aplikasi terpisah dari user migrasi.

#### FR-02 RBAC & Isolasi Data
- **Deskripsi:** Hak akses berdasarkan peran (Super Admin, Editor MPI, Admin Ortom, Kontributor); tiap Ortom hanya menyunting data unitnya.
- **Kriteria penerimaan:**
  - Pengguna Ortom A tidak dapat melihat/mengubah/menghapus data Ortom B (diuji pada URL langsung & API).
  - Permission per peran dapat dikelola Super Admin.
  - Pelanggaran akses menghasilkan respons 403 dan tercatat.
- **Optimasi:** cache daftar permission per peran (tanpa join berulang tiap request).

#### FR-03 Manajemen Master Ortom, Ranting & AUM
- **Deskripsi:** Kelola profil PCM, Ortom (PM, 'Aisyiyah, IPM, IMM, NA, Tapak Suci, HW), Ranting (PRM), dan AUM, termasuk hierarki (`parent_id`), kecamatan/kelurahan, dan badge warna.
- **Kriteria penerimaan:** CRUD master (Super Admin); hierarki PCM → Ortom → Ranting/AUM; badge warna tampil konsisten pada kartu berita.
- **Optimasi:** cache jangka panjang navigasi/master; invalidasi otomatis saat data/badge berubah.

### Domain B — Redaksi & CMS

#### FR-04 Penulisan Berita Terafiliasi Ortom
- **Deskripsi:** Editor rich-text, ringkasan, slug SEO, afiliasi Ortom otomatis dari akun penulis, penjadwalan tayang (`published_at`).
- **Kriteria penerimaan:**
  - Slug unik dibuat otomatis dari judul, dapat diedit.
  - Afiliasi Ortom terisi otomatis dan tidak dapat diubah Kontributor.
  - Berita dengan `published_at` di masa depan tayang otomatis pada waktunya.
  - Hapus bersifat **soft delete**; dapat dipulihkan dalam **14 hari**, lalu dihapus permanen otomatis.
  - Konten HTML disanitasi.

#### FR-05 Alur Moderasi & Kurasi Redaksi
- **Deskripsi:** Siklus `draft → pending → revision → published / rejected` dengan log catatan revisi Editor MPI.

```
draft ──ajukan──► pending ──setujui──► published
                     │  └──tolak────► rejected
                     └──minta revisi─► revision ──ajukan ulang──► pending
```

- **Kriteria penerimaan:**
  - Hanya Editor MPI/Super Admin yang dapat memindahkan ke `published`/`rejected`/`revision`.
  - Setiap perubahan status tercatat (siapa, kapan, dari-ke, catatan).
  - Penulis melihat catatan revisi pada naskahnya.
- **Optimasi:** event-driven invalidasi cache beranda & kanal Ortom saat status menjadi `published` atau di-soft delete.

#### FR-06 Kategori & Tag Lintas Ortom
- **Deskripsi:** Kategori topik (Dakwah, Pendidikan, Sosial/Lazismu, Rilis Cabang, Opini) dan tag momentum bersama (mis. #MusycabBangkinang).
- **Kriteria penerimaan:** kelola kategori/tag oleh Editor MPI; halaman arsip per kategori & tag; tag populer tampil di portal.
- **Optimasi:** indeks komposit `(category_id, status, deleted_at, published_at DESC)`; cache daftar kategori & tag populer.

#### FR-07 Pustaka Media, Kompresi WebP & Pembersihan Otomatis
- **Deskripsi:** Foto utama (thumbnail), galeri multi-foto, foto sisipan teks, keterangan gambar.
- **Kriteria penerimaan:**
  - Semua gambar dikonversi otomatis ke **WebP**, lebar maksimum **1200 px**.
  - Foto diganti/berita dihapus permanen → file fisik ikut terhapus.
  - Unggahan yang tidak dipakai (`is_committed = false` > 24 jam) dibersihkan otomatis.
  - Validasi tipe & ukuran file unggahan.

### Domain C — Portal Publik

#### FR-08 Beranda Sorotan & Halaman Baca Berita
- **Deskripsi:** Headline, berita terbaru lintas Ortom, penghitung pembaca, berita terkait, tombol bagikan WhatsApp.
- **Kriteria penerimaan:**
  - Hanya berita `published`, tidak terhapus, dan sudah waktunya tayang yang tampil.
  - Tombol bagikan WhatsApp menyertakan judul & tautan.
  - Berita terkait berdasarkan kategori/tag/Ortom.
  - Meta SEO & Open Graph terisi (judul, deskripsi, gambar).
- **Optimasi:** indeks komposit `(status, deleted_at, published_at DESC)`; kolom `content` hanya dimuat di halaman detail; cache **15 menit** (beranda) / **1 jam** (artikel); **buffered views counter** (akumulasi di cache, anti-spam 15 menit per pengunjung, batch update ke DB).

#### FR-09 Kanal Profil Ortom, Ranting & AUM
- **Deskripsi:** Halaman profil tiap entitas dengan daftar berita kegiatannya otomatis.
- **Kriteria penerimaan:** URL kanal per Ortom/Ranting/AUM; berita tampil terurut terbaru; badge warna sesuai master.
- **Optimasi:** indeks `(ortom_id, status, deleted_at, published_at DESC)`; eager loading (tanpa N+1); cache arsip kanal **30 menit**.

#### FR-10 Pencarian & Filter Ganda (Ortom × Kategori)
- **Deskripsi:** Pencarian kata kunci judul/isi yang dapat dikombinasikan dengan filter Ortom dan kategori sekaligus.
- **Kriteria penerimaan:** hasil relevan untuk kata kunci Indonesia; filter dapat dikombinasikan; pesan ramah saat hasil kosong.
- **Optimasi:** **cursor pagination** (`published_at < last_seen`) untuk arsip lama.

### Domain D — Pemetaan AUM (GIS)

#### FR-11 Peta Interaktif Sebaran Lokasi AUM
- **Deskripsi:** Titik lokasi masjid, sekolah, klinik, panti, sekretariat se-Bangkinang Kota; filter jenis/kelurahan; popup info; berita terkait; tautan rute Google Maps.
- **Kriteria penerimaan:** hanya AUM terverifikasi tampil; popup memuat nama, jenis, alamat, foto, berita terbaru, tombol "Rute"; peta responsif di ponsel.
- **Optimasi:** endpoint **GeoJSON** ringan, cache **12 jam**; indeks `(is_verified, deleted_at, aum_category, kelurahan)`.

#### FR-12 Input Pin-Picker & Verifikasi Lokasi AUM
- **Deskripsi:** Admin AUM menggeser pin di peta untuk mengisi latitude/longitude presisi; Editor MPI memverifikasi.
- **Kriteria penerimaan:** koordinat tervalidasi (rentang lat/lng) & presisi `DECIMAL(10,8)`; lokasi baru berstatus belum terverifikasi hingga disetujui; verifikasi memicu invalidasi cache GeoJSON.

### Domain E — Data Kampar

#### FR-13 Statistik Publik Total Warga & Kader Kampar
- **Deskripsi:** Counter dan grafik agregat total warga/simpatisan dan kader ber-NBM se-Kabupaten Kampar per cabang/Ortom dan gender.
- **Kriteria penerimaan:** hanya laporan `verified` yang dihitung; tampil sebagai counter & grafik; tidak ada data individu.
- **Optimasi:** tabel rekap `member_statistics`; cache **24 jam** (`portal:kampar:summary`).

#### FR-14 Sensus & Pelaporan Semesteran Warga/Kader
- **Deskripsi:** Form laporan berkala oleh Admin Ortom/PRM/PCM; pengelolaan basis data kader ber-NBM untuk keperluan internal.
- **Kriteria penerimaan:**
  - Satu laporan per unit per semester (tidak duplikat).
  - Alur `draft → submitted → verified/rejected`.
  - Data `cadre_members` **tidak pernah** muncul di endpoint publik.
  - Verifikasi laporan menyegarkan cache statistik.

### Domain F — Data Aset & Wakaf

#### FR-15 Rekapitulasi Publik Total Aset Persyarikatan
- **Deskripsi:** Ringkasan total bidang tanah, total luas (m²/hektar), jumlah gedung AUM, armada operasional, status sertifikasi wakaf.
- **Kriteria penerimaan:** hanya aset tervalidasi dihitung; hanya angka agregat yang tampil publik.
- **Optimasi:** indeks `(is_verified, deleted_at, asset_type)`; hasil COUNT/SUM di-cache **24 jam**.

#### FR-16 Inventarisasi & Validasi Aset Internal
- **Deskripsi:** Catat aset bergerak/tidak bergerak (terhubung ke titik peta AUM), nomor sertifikat wakaf/BPKB, nilai aset; validasi Majelis Wakaf.
- **Kriteria penerimaan:** `certificate_number` dan `estimated_value` hanya tampil bagi peran berwenang; validasi menyegarkan cache statistik aset.

### Domain G — Layanan Dakwah

#### FR-17 Kalender Dakwah & Agenda Cabang
- **Deskripsi:** Jadwal pengajian rutin (mis. Kajian Ahad Pagi Masjid Taqwa), musyawarah ranting, agenda Ortom; lokasi mewarisi koordinat dari `aum_locations`.
- **Kriteria penerimaan:** tampilan daftar & kalender; agenda berulang (mingguan/bulanan); agenda lewat tidak tampil di "mendatang"; tautan peta bila punya lokasi AUM.
- **Optimasi:** indeks rentang `start_time`; cache agenda mendatang.

#### FR-18 Pustaka Digital & Unduhan Dokumen
- **Deskripsi:** Repositori PDF: materi khutbah Jumat seragam, imsakiyah Bangkinang Kota, buletin mingguan, surat edaran PCM.
- **Kriteria penerimaan:** filter per kategori; jumlah unduhan tampil; hanya PDF yang diizinkan.
- **Optimasi:** `Cache-Control` jangka panjang via Cloudflare CDN; `download_count` buffered.

### Domain H — Evaluasi & Analitik

#### FR-19 Dasbor Laporan Keaktifan Publikasi Ortom
- **Deskripsi:** Grafik jumlah publikasi dan keterbacaan tiap Ortom per bulan/tahun.
- **Kriteria penerimaan:** filter periode; Admin Ortom hanya melihat unitnya, Editor MPI/Super Admin melihat semua; ekspor tabel (CSV) opsional.
- **Optimasi:** memakai indeks komposit `posts` dan `views_count` hasil sinkronisasi berkala (tanpa membebani halaman publik).

### Domain I — Infrastruktur & Database

#### FR-20 Manajemen Koneksi & Edge Delivery
- **Deskripsi:** Menjaga stabilitas saat lonjakan trafik.
- **Kriteria penerimaan:** portal tetap responsif pada uji beban; halaman publik dilayani dari cache/CDN saat lonjakan.
- **Optimasi:** connection pooling / Unix Domain Socket, tanpa persistent connection berlebih di PHP-FPM, `wait_timeout` 60 dtk, kesiapan read/write splitting, Cloudflare CDN, kompresi Brotli/Gzip.

## 8. Matriks Peran × Fitur

| Fitur | Publik | Kontributor | Admin Ortom | Editor MPI | Super Admin |
|---|:-:|:-:|:-:|:-:|:-:|
| Baca berita, peta, statistik, agenda, dokumen (FR-08–13, 15, 17, 18) | ✔ | ✔ | ✔ | ✔ | ✔ |
| Tulis & ajukan berita (FR-04) | — | ✔ (sendiri) | ✔ (Ortom) | ✔ | ✔ |
| Moderasi & publikasi (FR-05) | — | — | — | ✔ | ✔ |
| Kategori & tag (FR-06) | — | — | — | ✔ | ✔ |
| Master Ortom/Ranting/AUM (FR-03) | — | — | — | — | ✔ |
| Pengguna & RBAC (FR-01–02) | — | — | ✔ (pengguna Ortom) | — | ✔ |
| Input & verifikasi lokasi AUM (FR-12) | — | — | ✔ input | ✔ verifikasi | ✔ |
| Laporan semesteran & kader (FR-14) | — | — | ✔ | ✔ verifikasi | ✔ |
| Inventaris & validasi aset (FR-16) | — | — | ✔ input | — | ✔ (+ Majelis Wakaf) |
| Agenda & dokumen (FR-17–18) | — | — | ✔ | ✔ | ✔ |
| Dasbor keaktifan (FR-19) | — | — | ✔ (unit) | ✔ | ✔ |

## 9. Peta Halaman

**Publik:** `/` Beranda · `/berita/{slug}` · `/kanal/{ortom}` · `/kategori/{slug}` · `/tag/{slug}` · `/cari` · `/peta-aum` · `/data-kampar` · `/aset-wakaf` · `/agenda` · `/pustaka` · `/tentang`

**Panel (login):** Dasbor · Berita Saya / Antrean Redaksi · Media · Kategori & Tag · Ortom/Ranting/AUM · Lokasi AUM · Laporan Semesteran · Data Kader · Aset · Agenda · Dokumen · Analitik · Pengguna & Peran · Profil

## 10. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
|---|---|
| **Performa** | Beranda/artikel < 2 dtk (cache hit); query daftar tanpa kolom `content`; tanpa N+1; cursor pagination untuk arsip |
| **Skalabilitas** | Lonjakan trafik ditangani cache berlapis + CDN; siap read/write splitting |
| **Keamanan** | Hash password kuat, rate limiting, proteksi CSRF/XSS/SQL injection, sanitasi HTML, HTTPS, pemisahan user DB, isolasi data per Ortom, endpoint publik hanya memuat kolom whitelist |
| **Privasi** | Data kader & nilai/nomor sertifikat aset tidak pernah publik; kepatuhan prinsip UU PDP No. 27/2022 |
| **Ketersediaan** | Target ≥ 99% uptime bulanan; backup database harian + backup file mingguan; uji restore berkala |
| **Aksesibilitas & UX** | Mobile-first; kontras warna memadai; teks alternatif gambar; dukungan teks Arab (RTL inline, harakat) |
| **SEO** | Slug bersih, meta & Open Graph, sitemap XML, data terstruktur `NewsArticle` |
| **Media** | WebP maks 1200 px; pembersihan file otomatis |
| **Maintainability** | Migration & seeder terversi; log aktivitas untuk perubahan status penting |
| **Kompatibilitas** | Browser modern (Chrome, Edge, Safari, Firefox) 2 versi terakhir |

## 11. Strategi Cache (Ringkasan)

| Objek | TTL / Pemicu |
|---|---|
| Permission per peran | Panjang; invalidasi saat diubah |
| Master Ortom & navigasi | Panjang; event-driven |
| Beranda | 15 menit + invalidasi saat publish/soft delete |
| Artikel | 1 jam |
| Arsip kanal Ortom | 30 menit |
| GeoJSON peta AUM | 12 jam + invalidasi saat verifikasi |
| Statistik Kampar & rekap aset | 24 jam + invalidasi saat verifikasi |
| Counter views/unduhan | Buffer cache, flush batch berkala |

Rincian key dan job terjadwal ada di [DATABASE.md](./DATABASE.md) §7–8.

## 12. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Kebocoran data sensitif (kader, sertifikat aset) | Kolom whitelist di query publik, tes otomatis endpoint publik, pemisahan resource |
| Cache usang menampilkan berita lama | Event-driven invalidation + TTL pendek untuk beranda |
| Lonjakan trafik saat berita viral | Cache berlapis, CDN, compression, tanpa query `content` di daftar |
| Kontributor kurang familiar teknologi | Editor sederhana, panduan singkat, kompresi gambar otomatis |
| Data AUM/aset tidak lengkap | Alur verifikasi bertahap; tampilkan hanya yang terverifikasi |
| Penyalahgunaan hak akses antar Ortom | RBAC + global scope per Ortom + pengujian akses |
| Ruang penyimpanan membengkak | WebP, GC unggahan batal, purge soft delete 14 hari |

## 13. Rencana Rilis (Usulan)

| Fase | Cakupan | Fitur |
|---|---|---|
| **1 – Fondasi** | Infrastruktur, auth, RBAC, master Ortom | FR-01, 02, 03, 20 |
| **2 – Redaksi** | CMS, moderasi, kategori/tag, media | FR-04, 05, 06, 07 |
| **3 – Portal Publik** | Beranda, kanal, pencarian | FR-08, 09, 10 |
| **4 – GIS & Dakwah** | Peta AUM, agenda, pustaka | FR-11, 12, 17, 18 |
| **5 – Data Persyarikatan** | Statistik Kampar, aset & wakaf | FR-13, 14, 15, 16 |
| **6 – Evaluasi & Hardening** | Dasbor keaktifan, uji beban, keamanan, UAT | FR-19 + optimasi |

## 14. Kriteria Penerimaan Rilis

1. Seluruh FR-01 s.d. FR-20 lulus uji penerimaan.
2. Uji akses lintas Ortom membuktikan isolasi data.
3. Endpoint publik tidak mengandung `cadre_members`, `certificate_number`, maupun `estimated_value`.
4. Scheduled job (flush views, purge, GC media) berjalan dan terpantau.
5. Uji beban dasar lulus pada target performa §3.
6. Backup & prosedur restore diuji.

## 15. Asumsi & Pertanyaan Terbuka

1. **Stack final** (framework PHP, cache driver, hosting) belum ditetapkan — dokumen mengasumsikan PHP-FPM + MySQL.
2. Apakah perlu peran terpisah **Majelis Wakaf** untuk validasi aset (usulan: ya, sebagai hak tambahan)?
3. Apakah pengguna dapat memiliki **lebih dari satu peran**? (usulan v1: satu peran)
4. Sumber data awal warga/kader/aset: impor dari Excel atau input ulang?
5. Kebijakan retensi data kader & persetujuan data pribadi perlu disepakati dengan pimpinan.
6. Domain, branding (logo, palet warna), dan dukungan Cloudflare perlu dikonfirmasi.
