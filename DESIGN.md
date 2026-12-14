# DESIGN.md — Spesifikasi Desain UI/UX & Sistem Desain

## Pembaruan Template Stitch — 14 Desember 2026

Versi UI standar proyek menggunakan template Stitch `stitch_muhammadiyah_bangkinang_news_portal.zip` sebagai rujukan visual utama. Template ini mengadopsi gaya *editorial broadsheet* yang menggabungkan identitas Muhammadiyah, hierarki berita yang tegas, dan navigasi panel redaksi yang ringkas.

Ketentuan prioritas:
1. Struktur dan komponen template Stitch menjadi acuan untuk portal publik dan panel internal.
2. Token lama pada dokumen ini tetap dipertahankan sebagai nama semantik/alias agar tidak mengganggu implementasi yang sudah ada.
3. Gunakan warna Stitch sebagai source of truth baru bila berbeda dengan warna lama.
4. Jangan menggunakan bayangan berat, emoji sebagai ikon, atau rasio sudut besar pada panel redaksi.

### 1A. Design System Stitch

**Arah visual:** *Editorial broadsheet* dengan background sage newsprint, hierarki tajam, border hairline 1px, dan aksen hijau Muhammadiyah.

| Kelas/Token | Nilai Stitch | Penggunaan |
|---|---:|---|
| `muhammadiyah-green` / `primary` | `#006B3F` | CTA primer, navigasi aktif, footer, logo emblem |
| `on-muhammadiyah-green` | `#FFFFFF` | Teks di atas hijau primer |
| `sorotan-gold` | `#F59E0B` | Badge Sorotan Utama dan indikator antrian |
| `ticker-red` | `#B91C1C` | Warta cabang/ticker berita penting |
| `pemuda-blue` | `#0B5FA5` | Badge kanal Pemuda Muhammadiyah |
| `aisyiyah-emerald` | `#047857` | Badge kanal 'Aisyiyah |
| `ipm-amber` | `#D97706` | Badge PC IPM |
| `revision-orange` | `#C2410C` | Status revisi |
| `sidebar-slate` | `#0F172A` | Sidebar panel redaksi |
| `light-background` / `light-surface` | `#F6FBF4` | Kanvas utama |
| `light-surface-bright` / `surface-lowest` | `#FFFFFF` | Kartu, header, panel |
| `light-surface-container-low` | `#F1F5EE` | Surface lembut/ticker |
| `light-surface-container` | `#EBEFE9` | Surface sekunder |
| `light-on-background` / `light-on-surface` | `#181D19` | Teks utama |
| `light-on-surface-variant` | `#3F4941` | Teks sekunder |
| `light-outline-variant` | `#BEC9BF` | Border hairline kartu dan divider |

### 1B. Tipografi Template Stitch

- **Display/berita hero:** `Playfair Display`, 28px mobile / 40px desktop, 700, letter spacing -0.25px/-0.5px.
- **Judul artikel:** `Plus Jakarta Sans` atau `Instrument Sans` bergantung layar; template memakai `Instrument Sans` untuk UI dan metadata.
- **UI/body:** `Instrument Sans`, 400/500/600/700.
- **Mono/timestamp/NBM/metrik:** `Source Code Pro`, 500/600/700, dengan `tabular-nums`.
- **Teks Arab:** `Amiri`, 24px, line-height 44px, direction RTL.

Rujukan Google Fonts template:
`Instrument Sans`, `Playfair Display`, `Source Code Pro`, `Amiri`.

### 1C. Geometri dan Elevasi Stitch

- Container maksimum: `1280px` (`max-w-7xl`).
- Margin halaman: 24px desktop, 16px mobile.
- Grid editorial: 12 kolom.
- Radius: 6px kontrol, 8px kartu, 12px panel/hero, 9999px badge/pill.
- Elevasi: tidak ada shadow berat; gunakan 1px `light-outline-variant` dan tonal surface.
- Hover: transisi 120ms `ease-out`; panel enter 220ms.

### 1D. Komponen Kunci

- **Topbar publik:** header sticky putih, emblem matahari Muhammadiyah, tautan hanya ke section yang tersedia, CTA Masuk Kader.
- **Breaking ticker:** bar netral dengan badge merah `WARTA CABANG` yang menampilkan berita terbit nyata.
- **Hero berita:** grid 3:2, gambar utama berlebar besar, sorotan kanan, badge emas. Berita tanpa thumbnail memakai placeholder yang jelas, bukan foto ilustrasi yang seolah-olah foto kegiatan.
- **Sidebar internal:** `#0F172A`, kartu pengguna, navigasi ringkas, badge role, logout.
- **Tabel internal:** header surface tinggi, border tegas, status pill, aksi minimal.
- **Ikon UI:** gunakan Heroicons outline dalam SVG inline, ukuran 20px dengan stroke 1.5px; ikon bersifat dekoratif memakai `aria-hidden="true"`. Emblem matahari Muhammadiyah tetap memakai SVG identitas tersendiri.
- **Login:** card terpusat di atas latar portal; tab Masuk/Ajukan Akun tetap konsisten.
- **Data publik:** berita hanya ditampilkan setelah status `published` dan waktu tayang telah tercapai. Statistik, agenda, peta, dan unduhan tidak ditampilkan sebelum sumber data/fitur tersedia.

### 1E. Design Read & Dials

> Portal berita publik untuk jamaah dan warga persyarikatan, memakai bahasa visual editorial broadsheet Stitch, dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

- **ENERGY 2:** identitas hijau Muhammadiyah dan aksen emas dipakai untuk navigasi aktif/sorotan, tidak disebar sebagai dekorasi.
- **RHYTHM 2:** sorotan editorial asimetris memberi prioritas pada berita utama; kanal dan daftar berita memakai susunan lebih tenang untuk memudahkan pemindaian.
- **MOTION 1:** transisi singkat hanya untuk state hover/focus; tidak ada auto-scroll, animasi berulang, atau gerakan yang mengganggu baca.

## Spesifikasi Lama yang Tetap Berlaku
## Portal Berita Muhammadiyah Bangkinang Kota (PCM Bangkinang Kota — Kab. Kampar)

| Atribut | Keterangan |
| :--- | :--- |
| **Nama Produk** | Portal Berita Muhammadiyah Bangkinang Kota |
| **Versi Dokumen** | 1.0 (Selaras dengan Prototipe v1.0) |
| **Tanggal** | 12 Desember 2026 |
| **Dokumen Pendamping** | `PRD.md`, `DATABASE.md`, `FLOWWORK.md` |
| **Pendekatan Desain** | *Mobile-First*, *Editorial Bento-Grid*, *Role-Aware Workspace* |

---

## 1. Filosofi & Prinsip Desain

Desain antarmuka Portal Berita Muhammadiyah Bangkinang Kota dirancang untuk menjembatani **kewibawaan institusi persyarikatan**, **kemudahan baca bagi jamaah lintas usia**, serta **ketertiban tata kelola redaksi dan data antar-Ortom**.

1. **Identitas Islam Berkemajuan yang Modern & Bersih:** Menggabungkan warna khas persyarikatan (Hijau Muhammadiyah dan Emas Surya) dengan tata letak editorial modern berbasis *card* dan *whitespace* yang lega.
2. **Hierarki Informasi Berbasis *Bento-Grid*:** Menyajikan sorotan utama cabang berdampingan dengan warta pilihan lintas Ortom tanpa membebani layar dengan teks padat.
3. **Keterbacaan Lintas Aksara (Latin & Arab RTL):** Mendukung penulisan dalil Al-Qur'an, Hadis, dan istilah keislaman berharakat penuh melalui tipografi khusus Arab (*Right-to-Left*) yang menyatu secara visual.
4. **Kejelasan Batas Akses (*Role-Aware UI*):** Pada panel internal, antarmuka secara eksplisit menampilkan identitas peran, warna lencana (*badge*) Ortom, serta status penguncian cakupan data agar pengurus unit tidak bingung terhadap batas wewenangnya.
5. **Transparansi Performa & Privasi:** Memberikan umpan balik visual yang jelas terkait status *cache* halaman publik serta pemisahan tegas antara data agregat publik dan data sensitif internal (UU PDP No. 27/2022).

---

## 2. Sistem Desain (Design Tokens)

### 2.1 Palet Warna Utama (Brand & Semantik)

| Token Warna | Kode Hex | Penggunaan Utama |
| :--- | :---: | :--- |
| **Muhammadiyah Emerald** (`muh-emerald`) | `#006837` | Warna utama merek, tombol aksi primer, indikator aktif, judul sorotan *hover*, ikon lokasi masjid. |
| **Deep Forest Dark** (`muh-dark`) | `#064E3B` | *Topbar* informasi tanggal Hijriah/Masehi, gradien kartu statistik Kampar, status *hover* tombol primer. |
| **Surya Gold** (`muh-gold`) | `#D4AF37` | Lencana *Sorotan Utama*, pita *Warta Cabang*, sorotan angka kader ber-NBM, aksen matahari Muhammadiyah. |
| **Persyarikatan Blue** (`muh-blue`) | `#0B5FA5` | Aksen sekunder, kode *permission key* pada matriks RBAC, filter kategori aktif, lencana Pemuda Muhammadiyah. |
| **Canvas Slate** | `#F8FAFC` | Latar belakang kanvas halaman utama (`bg-slate-50`) untuk menjaga kontras kartu putih. |
| **Surface White** | `#FFFFFF` | Latar belakang kartu artikel, panel redaksi, modal autentikasi, dan tabel data. |
| **Ink Primary / Secondary** | `#0F172A` / `#475569` | Teks judul utama (`slate-900`) dan teks ringkasan/isi artikel (`slate-600`). |

### 2.2 Warna Identitas Unit Persyarikatan (`ortoms.badge_color`)

Setiap entitas pada tabel `ortoms` memiliki kode warna heksadesimal khusus yang tampil konsisten pada lencana kartu berita, strip navigasi kanal, dan grafik keaktifan:

| Entitas Persyarikatan | Singkatan | Tipe | Kode Warna |
| :--- | :--- | :--- | :---: |
| PCM Bangkinang Kota | `PCM` | Cabang Induk | `#006837` |
| Pemuda Muhammadiyah | `PM` | Ortom | `#0B5FA5` |
| 'Aisyiyah Bangkinang Kota | `'Aisyiyah` | Ortom | `#064E3B` |
| Ikatan Pelajar Muhammadiyah | `PC IPM` | Ortom | `#D4AF37` |
| Ikatan Mahasiswa Muhammadiyah | `PC IMM` | Ortom | `#B91C1C` |
| Nasyiatul 'Aisyiyah | `NA` | Ortom | `#0D9488` |
| Tapak Suci Putera Muhammadiyah | `Tapak Suci` | Ortom | `#991B1B` |
| Hizbul Wathan | `HW` | Ortom | `#15803D` |
| Pimpinan Ranting Pulau Lawas | `PRM Pulau Lawas` | Ranting | `#1D4ED8` |
| Amal Usaha Muhammadiyah | `AUM` | Amal Usaha | `#4338CA` |

### 2.3 Tipografi

* **Font Utama (Antarmuka & Artikel Latin):** `Plus Jakarta Sans` (Bobot: `400 Regular`, `500 Medium`, `600 SemiBold`, `700 Bold`, `800 ExtraBold`).
  * *Judul Hero / Artikel Utama:* `1.5rem – 1.875rem` (`24px – 30px`), `ExtraBold (800)`, *line-height* `1.25`.
  * *Judul Kartu Berita:* `1rem` (`16px`), `ExtraBold (800)`, maksimal 2 baris (`line-clamp-2`).
  * *Isi Artikel:* `0.9375rem – 1rem` (`15px – 16px`), `Regular (400)`, *line-height* `1.75` untuk kenyamanan baca panjang.
* **Font Teks Arab (Kutipan Ayat/Hadis RTL):** `Amiri` (Bobot: `400`, `700`), ukuran `1.5rem – 1.875rem`, arah `direction: rtl`, *line-height* `2.3` agar harakat fathah, kasrah, dammah, dan tasydid tidak terpotong.
* **Font Monospace (Kode Sistem):** `ui-monospace` untuk menampilkan NBM, koordinat GIS `DECIMAL(10,8)`, kunci *cache* (`portal:home`), dan *permission key* (`berita.terbitkan`).

### 2.4 Elevasi, Radius & Spasi

* **Border Radius:**
  * Kartu kontainer utama & modal: `rounded-3xl` (`24px`).
  * Kartu berita, widget samping & kotak peringatan: `rounded-2xl` (`16px`).
  * Tombol aksi, *input field*, dan filter *pill*: `rounded-xl` (`12px`).
  * Lencana (*badge*) Ortom dan status moderasi: `rounded-full`.
* **Border & Bayangan:** Mengutamakan garis tepi halus `1px solid #E2E8F0` (`border-slate-200`) dengan bayangan ringan `shadow-xs` dan elevasi `shadow-md` saat kartu disentuh kursor (*hover*).

---

## 3. Arsitektur Informasi & Struktur Navigasi

Portal dibagi menjadi dua ruang kerja utama dengan peralihan cepat pada *Header* atas:

```
┌─────────────────────────────────────────────────────────────────────────┐
│ TOPBAR: Tanggal Masehi & Hijriah │ Monitor Edge CDN │ Masuk / Daftar    │
├─────────────────────────────────────────────────────────────────────────┤
│ HEADER STICKY: Logo PCM Bangkinang │ Menu Utama (7 Kanal) │ Tombol CTA  │
├─────────────────────────────────────────────────────────────────────────┤
│ BREAKING NEWS TICKER (Khusus Portal Publik): Pengumuman / Warta Cabang  │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│   MODE 1: PORTAL PUBLIK                     MODE 2: PANEL INTERNAL      │
│   ├── Beranda (Bento Hero + Feed)           ├── Dasbor & Analitik       │
│   ├── Detail Berita (Artikel + RTL + WA)    ├── Berita & Moderasi       │
│   ├── Kanal Ortom, Ranting & AUM            ├── Modul Pengguna & Akun   │
│   ├── Peta Interaktif GIS AUM               ├── Matriks Hak Akses RBAC  │
│   ├── Data Warga & Kader Kampar             └── Master Ortom & GIS Pin  │
│   ├── Rekapitulasi Aset & Wakaf                                         │
│   ├── Kalender Dakwah & Kajian                                        │
│   └── Pustaka Digital PDF                                               │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## 4. Rancangan Layar Utama — Portal Publik

### 4.1 Beranda (`/` — *Editorial Bento-Grid*)
1. **Hero Bento-Grid (12 Kolom):**
   * **Kolom Kiri (7 Kolom):** Kartu *Sorotan Utama* berlatar foto penuh dengan *gradient overlay* gelap, menampilkan lencana emas `SOROTAN UTAMA`, lencana warna Ortom, kategori topik, judul besar, ringkasan, nama penulis beserta NBM, estimasi waktu baca, dan jumlah pembaca.
   * **Kolom Kanan (5 Kolom):** 3 kartu horizontal *Sorotan Pilihan Lintas Ortom* dengan gambar *thumbnail* persegi (`96px × 96px`), lencana unit, tanggal terbit, dan judul 2 baris.
2. **Strip Akses Cepat 10 Unit Persyarikatan:** Baris tombol gulir horizontal berisi 10 unit (PCM, PM, 'Aisyiyah, PC IPM, PC IMM, NA, Tapak Suci, HW, PRM Pulau Lawas, dan AUM) dengan titik indikator warna masing-masing unit.
3. **Area Utama & Bilah Samping (8 Kolom : 4 Kolom):**
   * **Kolom Kiri (8 Kolom):** Kotak kontrol pencarian *real-time*, *dropdown* filter Ortom, *pill* filter kategori topik, kisi kartu berita 2 kolom, serta tombol *Cursor Pagination* (`Muat Berita Lebih Lama`).
   * **Kolom Kanan (4 Kolom):**
     * *Widget 1:* Jadwal Kajian Terdekat (dilengkapi tombol pintasan langsung ke titik koordinat masjid di Peta GIS).
     * *Widget 2:* Kartu Ringkasan Data Persyarikatan Kampar (Total Warga, Kader Ber-NBM, dan Luas Tanah Wakaf).
     * *Widget 3:* Unduhan Cepat PDF (Khutbah Jumat, Imsakiyah, Buletin Dakwah).

### 4.2 Halaman Baca Berita (`/berita/{slug}`)
* *Breadcrumb* kembali ke beranda, lencana unit Ortom yang dapat diklik menuju kanal unit tersebut, dan lencana kategori.
* Bilah metadata penulis (inisial avatar, nama lengkap, NBM, unit asal), penghitung pembaca dengan keterangan *anti-spam 15 menit*, serta tombol **Bagikan ke WhatsApp** berwarna hijau `#25D366` yang menyalin format pesan siap kirim.
* Kontainer kutipan ayat Al-Qur'an / Hadis berlatar `bg-emerald-50/80` dengan teks Arab rata kanan (`Amiri`) dan terjemahan bahasa Indonesia di bawahnya.
* Galeri multi-foto kegiatan dan daftar *tag* interaktif.

### 4.3 Peta Interaktif GIS AUM (`/peta-aum`)
* **Tata Letak Split-View (4 Kolom : 8 Kolom):**
  * Filter ganda di bagian atas berdasarkan **Jenis AUM** (Masjid, Sekolah, Klinik, Panti Asuhan, Sekretariat) dan **Kelurahan** (Bangkinang, Langgini, Ridan Permai).
  * Daftar lokasi AUM terverifikasi di sisi kiri yang tersinkronisasi dengan peta **Leaflet + OpenStreetMap** di sisi kanan (berpusat di Bangkinang Kota `0.3385, 101.0252`).
  * Kartu detail di bawah peta menampilkan foto lokasi, deskripsi, koordinat presisi, dan tombol **Rute Google Maps**.

### 4.4 Data Kampar & Rekapitulasi Aset Wakaf (`/data-kampar` & `/aset-wakaf`)
* **Banner Kepatuhan Privasi:** Kotak informasi yang menegaskan bahwa data individu kader (`cadre_members`) serta nomor sertifikat/nilai aset (`certificate_number`, `estimated_value`) tidak diekspos ke publik.
* **Kartu KPI & Grafik Batang Proporsional:** Menampilkan perbandingan jumlah warga/simpatisan dan kader ber-NBM per cabang/Ortom, proporsi gender Laki-laki/Perempuan, serta tabel rekapitulasi tanah wakaf, gedung AUM, dan armada ambulans.

---

## 5. Rancangan Autentikasi & Panel Manajemen Internal

### 5.1 Modal Autentikasi Kader (2 Tab Terpadu)
* **Tab 1 — Masuk Akun Kader:**
  * Input tunggal yang menerima **Email atau Nomor Baku Muhammadiyah (NBM)** serta kata sandi.
  * Panel **Simulasi Masuk Cepat (4 Peran RBAC)** untuk menguji isolasi data secara instan (`Super Admin`, `Editor MPI`, `Admin Ortom - PM`, dan `Kontributor - PC IPM`).
* **Tab 2 — Ajukan Akun Kader:**
  * Formulir pendaftaran mandiri kader baru (Nama Lengkap & Gelar, NBM, Email, Nomor WhatsApp, Pilihan Unit Ortom/Ranting/AUM, Peran yang Diajukan, dan Kata Sandi).
  * Akun yang diajukan otomatis tersimpan dengan status **Nonaktif / Menunggu Persetujuan Admin** (`is_active = false`) agar tidak dapat langsung menerbitkan konten sebelum diverifikasi.

### 5.2 Modul Pengguna & Manajemen Akun (Panel Internal)
Tersedia bagi **Super Admin** (lintas semua unit) dan **Admin Ortom** (terkunci khusus pada unit Ortom miliknya):
1. **Antrean Persetujuan Pengajuan Akun Kader:** Kartu peringatan kuning di bagian atas yang menampilkan daftar pengajuan akun baru lengkap dengan NBM, nomor WhatsApp, dan tombol **Setujui & Aktifkan** atau **Tolak**.
2. **Formulir Daftarkan Pengguna Baru (*Admin-Provisioned*):**
   * Bagi **Admin Ortom**, *dropdown* unit Ortom dan peran otomatis terkunci pada unitnya sendiri dengan peran `Kontributor`.
   * Bagi **Super Admin**, seluruh unit dan keempat peran tersedia untuk dipilih.
3. **Tabel Manajemen Pengguna:** Dilengkapi pencarian nama/email/NBM, filter peran dan unit, tombol *toggle* **Aktif / Nonaktif** langsung di tabel, tombol **Ubah Peran/Unit**, **Reset Kata Sandi**, dan **Hapus Pengguna**.

### 5.3 Matriks Hak Akses (RBAC — Bahasa Indonesia)
* Menyajikan seluruh **21 *Permission Key* berbahasa Indonesia** (`berita.buat`, `berita.terbitkan`, `pengguna.kelola`, `peran.kelola`, `aum.verifikasi`, `statistik.verifikasi`, `aset.verifikasi`, dll.) yang dikelompokkan ke dalam 7 modul fungsional.
* **Super Admin** dapat mencentang atau menghapus centang izin pada masing-masing peran dan menekan **Simpan Perubahan RBAC**, yang seketika memicu *event-driven cache invalidation* pada kunci `rbac:role:{id}:perms`.

### 5.4 Redaksi Berita & Tempat Sampah (*Soft Delete* 14 Hari)
* **Formulir Penulisan:** Afiliasi Ortom terisi otomatis, simulasi unggah foto dengan konversi otomatis ke format **WebP** (maks. lebar `1200px`), serta tombol aksi bertingkat sesuai peran (`Simpan Draft`, `Ajukan ke Redaksi`, dan `Setujui & Terbitkan Langsung`).
* **Alur Moderasi & Tempat Sampah:** Tab filter status (`Semua`, `Draft`, `Pending`, `Revisi`, `Published`, `Ditolak`, dan `Tempat Sampah 14 Hari`). Berita yang dihapus masuk ke Tempat Sampah dengan opsi **Pulihkan (*Restore*)** atau **Hapus Permanen (*Force Delete*)**.

---

## 6. Spesifikasi Responsif & Aksesibilitas

| Breakpoint | Ukuran Layar | Perilaku Tata Letak |
| :--- | :--- | :--- |
| **Mobile** | `< 640px` (`sm`) | Navigasi utama diringkas ke dalam *Mobile Drawer*; *Bento Hero* bertumpuk vertikal; strip 10 unit digulir secara horizontal; tabel data dibungkus `overflow-x-auto`. |
| **Tablet** | `640px – 1023px` (`md`) | Kisi kartu berita menjadi 2 kolom; kartu metrik statistik 2–3 kolom; modal autentikasi menyesuaikan tinggi layar dengan gulir internal. |
| **Desktop** | `≥ 1024px` (`lg`) | Navigasi penuh 7 kanal tampil di *sticky header*; tata letak asimetris 12 kolom (7:5 untuk *Bento Hero*, 8:4 untuk beranda, 5:7 untuk panel redaksi). |

* **Kontras Warna:** Seluruh teks utama pada latar putih maupun warna merek `#006837` memenuhi rasio kontras minimum **WCAG AA (≥ 4.5:1)**.
* **Umpan Balik Interaksi:** Setiap aksi krusial (login, pengajuan akun, persetujuan kader, moderasi berita, validasi GIS, dan pembersihan *cache*) memberikan notifikasi *Toast* non-intrusif di sudut kanan bawah selama 5 detik.