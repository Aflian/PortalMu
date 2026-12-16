# Log Perubahan Proyek

Log ini mencatat keputusan penting, perubahan struktur, dan milestone pengerjaan Portal Berita Muhammadiyah Bangkinang Kota.

Aturan penulisan:

1. Tambahkan entri baru di bagian paling atas.
2. Gunakan format tanggal: `YYYY-MM-DD`.
3. Satu entri menggambarkan satu perubahan logis atau satu sesi kerja.
4. Sertakan: judul singkat, konteks, perubahan utama, file/dokumen terdampak, dan langkah verifikasi bila ada.
5. Jangan simpan rahasia (API key, token, password, kredensial produksi).

## 2026-12-15 — Loading overlay & progress bar untuk transisi halaman

**Konteks:** Perpindahan halaman, submit form (termasuk masuk/keluar), dan pengalihan setelah aksi tidak memberi umpan balik apa pun, sehingga pengguna tidak tahu permintaan sedang diproses.

**Perubahan utama:**
- Komponen baru `resources/views/components/page-loader.blade.php`: progress bar 3 px di tepi atas (muncul seketika saat klik tautan/submit) plus overlay kartu berisi logo, spinner, dan label status setelah 200 ms — hanya tampil bila navigasi memang lambat, jadi tidak ada kedipan pada halaman yang cepat.
- Perilaku: mengabaikan tautan `target=_blank`, `download`, `mailto:`/`tel:`, anchor halaman yang sama, klik dengan modifier (Ctrl/Cmd/Shift/Alt), dan elemen `data-no-loader`; reset otomatis saat `pageshow` dari bfcache dan pengaman 15 detik agar overlay tidak macet bila navigasi batal.
- Animasi 160–200 ms dengan fallback `prefers-reduced-motion`; label menyesuaikan konteks (`Memuat halaman…` / `Memproses permintaan…`); `aria-busy` diset selama memuat.
- Dipasang di semua layout dan halaman mandiri: `layouts/manage`, `layouts/auth`, `welcome`, `posts/archive`, `posts/show`, `channels/show`, `public/{agenda,assets,documents,map,statistics}`, `manage/taxonomies/index`.

**Verifikasi:** Uji browser Playwright pada 390 px dan 1280 px: 32/32 lulus — progress bar tampil saat klik tautan (`{lebar:1280, tinggi:3, top:0}`), overlay penuh tampil saat submit login (label `Memproses permintaan…`, logo 447 px termuat), overlay bersih di halaman tujuan, anchor halaman sama tidak memicu apa pun, tanpa error JavaScript, dan tanpa scroll horizontal di `/login`, `/`, `/posts`, `/agenda`, `/manage`, `/manage/posts`. Pint PASS (133 file); PHPStan no errors; `php artisan test` 75 passed / 385 assertions (2 risky, 1 skip GD — sama dengan baseline).

## 2026-12-15 — Jumlah pembaca realtime via SSE

**Konteks:** Angka pembaca berita hanya berubah saat halaman dimuat ulang; hitungan dari pembaca lain tidak tampil secara live. Job `FlushPostViewCounters` tetap jalan tiap 5 menit untuk sinkronisasi `views_count`.

**Perubahan utama:**
- Tambah endpoint SSE `GET /posts/{post}/views/stream` (`routes/web.php`, `app/Http/Controllers/PostViewController.php::stream`): event ber-version (`type: post.views`, `v: 1`), snapshot total, ping antar-tick, retry 3 detik, stream maksimum 25 detik agar aman terhadap `max_execution_time`; EventSource di sisi klien menyambung ulang otomatis dan menerima snapshot terbaru.
- Hitungan tampil = `posts.views_count` + buffer `post_view_counters` (metode sama dengan `PublicPostController`), jadi tidak ada angka yang tertinggal sebelum flush.
- Halaman artikel (`resources/views/posts/show.blade.php`) memakai `EventSource` pada `[data-view-count]` dan merender total terbaru tanpa muat ulang.
- Akses stream tetap melewati throttle 30/menit dan hanya untuk berita published.

**Verifikasi:** Uji dua klien pada server multi-worker: klien A membuka stream (total 1), klien B POST views (`counted:true`), klien A menerima event `views` dengan `total: 2` dalam ±5 detik; ping antar-tick terkirim; guard anti-spam per IP berfungsi (`counted:false` pada baca kedua dalam 15 menit). Pint PASS (133 file); PHPStan no errors; `php artisan test` 73 passed / 376 assertions (sama dengan baseline). Catatan: `php artisan serve` bawaan satu worker — koneksi SSE menahan worker 25 detik; untuk dev dengan banyak tab, jalankan `PHP_CLI_SERVER_WORKERS=4 php artisan serve` (produksi php-fpm tidak terdampak).


## 2026-12-15 — Logo asli & tombol keluar konsisten

**Konteks:** Logo sebelumnya SVG sementara; tombol keluar hanya ada di sidebar desktop dengan gaya token lama (emerald).

**Perubahan utama:**
- Ganti SVG logo sementara dengan `public/images/template/logo.png` di `resources/views/layouts/manage.blade.php` (sidebar), `resources/views/components/public-header.blade.php` (header publik), dan `resources/views/auth/login.blade.php`.
- Tombol keluar dikonsistenkan: label + ikon sama di semua tempat, target sentuh `min-h-11`, fokus keyboard aksen `#0F62FE`, hover merah sebagai tanda aksi destruktif.
- Tambah tombol Keluar di bar mobile `manage.blade.php` (sebelumnya logout tidak tersedia di layar kecil) beserta logo dan label "Panel Redaksi".

**Verifikasi:** Pint PASS (133 file); `php artisan test` 73 passed / 376 assertions (2 risky, 1 skip, sama seperti baseline); browser check 390px dan 1440px — login → dasbor → Keluar → kembali ke halaman masuk, tanpa overflow horizontal.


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

### 2026-12-15 — Restyle panel redaksi "Presisi Ruang Kerja"
- **Konteks:** Arah desain terpilih untuk area panel (dasbor + redaksi berita): hierarki tugas jelas, status terbaca sekilas, animasi halus tidak mengganggu kerja.
- **Perubahan:** Token workspace baru di `layouts/manage.blade.php` (latar `#F4F6F8`, tinta `#1B2733`, aksen `#0F62FE`, border `#E2E8EE`, fokus `outline` biru, nav aktif biru); animasi masuk bertahap `anim-enter*` 200ms dengan fallback `prefers-reduced-motion`; halaman `manage/posts/index` ditata ulang (header editorial, kartu antrean moderasi dengan pill draft–pending–published, tombol target sentuh min-h-11, tabel desktop yang menyusut menjadi daftar kartu di layar kecil); dasbor (`manage/dashboard`) diperbarui ke token yang sama dengan pita statistik, tabel berita terbaru, dan panel alur berita.
- **Terdampak:** `resources/views/layouts/manage.blade.php`, `resources/views/manage/posts/index.blade.php`, `resources/views/manage/dashboard.blade.php`.
- **Verifikasi:** Browser check 360px dan 1280px (tanpa overflow/overlap, assertion teks lulus pada `/manage` dan `/manage/posts`); `composer run lint` PASS 133 file, PHPStan tanpa error, `php artisan test` 73 passed (2 risky, 1 skip — sama seperti baseline).

### 2026-12-15 — Verifikasi menyeluruh Fase 2 (Redaksi & CMS)
- **Konteks:** Status F2 di task tracker masih "terverifikasi otomatis"; perlu bukti alur nyata.
- **Perubahan:** Tidak ada perubahan kode. Status F2-03 s/d F2-08 di `task/TASK_TRACKER.md` dinaikkan menjadi "Terverifikasi (otomatis + manual)" berdasarkan uji HTTP end-to-end pada server terpisah dengan SQLite sementara (data dev tidak tersentuh): create draft + tag, sanitasi rich text (`<script>`/`onerror`/`javascript:` dibuang), isolasi Ortom 403, moderasi kontributor→editor dengan log status, publish dan artikel publik 200, konversi WebP 1200px, soft delete/restore tempat sampah, force delete 409 sesuai guard 14 hari.
- **Terdampak:** `task/TASK_TRACKER.md`.
- **Verifikasi:** `PostManagementTest` 22 tests/112 assertions lulus; Pint PASS 133 file; PHPStan no errors. Artefak uji dan server 8099 dibersihkan. Catatan setup: `php artisan storage:link` wajib agar media tersaji. UAT browser Quill tetap terbuka.

### 2026-12-15 — Agenda kalender, Cache-Control PDF, dan UAT browser
- **Konteks:** Agenda hanya menampilkan daftar dan pustaka belum memiliki header cache PDF; UAT Playwright belum tersedia.
- **Perubahan:** Agenda publik kini memiliki grid kalender bulanan, navigasi bulan, filter status dan Ortom. Unduhan PDF menambahkan Cache-Control publik 24 jam serta no-sniff. Playwright Chromium dan script smoke desktop/mobile ditambahkan; npm scripts `uat:install` dan `uat:browser` tersedia. Script backup dan verify SQLite juga ditambahkan.
- **Verifikasi:** `PhaseFourPublicTest` 3 tests/21 assertions lulus. UAT Playwright desktop/mobile lulus; login Super Admin dan form create berita terverifikasi. Full suite 76 tests/376 assertions; Pint/PHPStan lulus. Restore backup MySQL nyata dan UAT interaksi manual penuh masih terbuka.

### 2026-12-15 — Konversi gambar GD WebP diuji dan dipasang permanen
- **Konteks:** Sistem belum memiliki PHP GD terpasang, tetapi konversi WebP perlu dibuktikan.
- **Perubahan:** Menambahkan helper `scripts/run-with-local-gd.sh` dan tes GD nyata pada `PostManagementTest`; modul/dependensi GD diekstrak lokal untuk pengujian tanpa sudo. Tes membuktikan resize 1600x800 menjadi WebP 1200x600.
- **Terverifikasi:** Paket `php8.5-gd` terpasang. Tes real GD 1 test/4 assertions lulus; full suite 76 tests/376 assertions, 1 skip fallback GD. Pint dan PHPStan lulus.

### 2026-12-15 — Galeri berita dan lifecycle media dilengkapi
- **Konteks:** Audit menemukan thumbnail tidak terhubung ke `ImageService`/`media_files`, dan galeri belum tersedia di create/edit.
- **Perubahan:** Thumbnail dan galeri sekarang memakai `ImageService` + disk `public`; file diproses ke WebP maksimum 1200px, dicatat sebagai `MediaFile`/`PostMedia`, serta dibersihkan saat ganti, hapus galeri, force-delete, dan purge. Form create/edit mendukung multi-upload galeri.
- **Terdampak:** `PostManagementController`, `ImageService`, `MediaFile`, `PostMedia`, job purge/GC, form berita, dan tes PostManagement.
- **Verifikasi:** Full suite 76 tests/366 assertions lulus dengan 1 skip fallback GD; Pint, PHPStan, dan `git diff --check` lulus. `PostManagementTest` 23 tests/111 assertions. Konversi pixel nyata lulus dengan modul GD lokal 1600x800 → WebP 1200x600; paket permanen server masih wajib dipasang oleh admin.

### 2026-12-15 — Thumbnail berita terhubung ke media lifecycle
- **Konteks:** Audit menemukan upload thumbnail menyimpan file mentah langsung dan tidak membuat record `media_files`.
- **Perubahan:** Thumbnail create/update kini memakai `ImageService` (WebP, lebar maksimum 1200px), disk `public`, dan record `MediaFile` committed. Penggantian menghapus file/record lama; force-delete dan purge post membersihkan thumbnail serta galeri; GC orphan memakai disk `public`.
- **Terdampak:** `PostManagementController`, `ImageService`, `MediaFile`, `PostMedia`, `GarbageCollectOrphanMedia`, `PurgeSoftDeletedPosts`, dan tes PostManagement.
- **Verifikasi:** `PostManagementTest` 23 tests/111 assertions lulus dengan GD lokal; 1 tes fallback diskip saat GD tersedia. Pint dan PHPStan lulus. Konversi pixel nyata lulus 1600x800 → WebP 1200x600.

### 2026-12-15 — Perbaikan rich text berita agar format aman tersimpan
- **Konteks:** Audit menemukan HTML Quill dihapus `strip_tags()` saat create/update sehingga format berita hilang.
- **Perubahan:** Menambah `RichTextSanitizer` allowlist untuk format teks/daftar/heading/tautan; script, style, elemen berbahaya, atribut event, dan skema link non-aman dibuang. Sanitasi dilakukan saat simpan/update dan sebelum render artikel publik. Quill mengirim semantic HTML.
- **Terdampak:** `PostManagementController`, `PublicPostController`, `RichTextSanitizer`, form create/edit, view artikel, dan tes `PostManagementTest`/`PublicHomeTest`.
- **Verifikasi:** `PostManagementTest` 18 tests/96 assertions dan `PublicHomeTest` 7 tests/64 assertions lulus; full `composer run test` 71 tests/351 assertions; Pint dan PHPStan lulus. CDN Quill menyediakan `getSemanticHTML`. UAT browser belum dilakukan.

### 2026-12-15 — Audit tracker implementasi terhadap kode dan tes
- **Konteks:** Audit diminta untuk menjadikan `task/TASK_TRACKER.md` sebagai acuan status yang akurat.
- **Perubahan:** Status F2-03/F2-04/F2-08 direvisi setelah ditemukan editor Quill diformat menjadi plaintext oleh `strip_tags()`, `ImageService` tidak terhubung ke upload, `media_files` tidak dibuat oleh alur thumbnail, dan disk delete tidak konsisten dengan upload public. Cache key F3/F5, bukti tes terkini, dan contoh backup credential juga dikoreksi. Temuan diberi prioritas serta tindak lanjut di tracker.
- **Verifikasi:** `composer run test` 71 tests/343 assertions; Pint dan PHPStan lulus. Targeted: PostManagement 18/90, PublicHome 7/62, peta 4/29, statistik/aset 7/53, hardening + analytics 6/49; `route:list --except-vendor` 89 routes. `git diff --check` lulus.
- **Batasan:** Audit ini tidak mengubah alur aplikasi; browser UAT, backup/restore produksi, dan benchmark hosting belum dilakukan.

### 2026-12-15 — Fase 6 dimulai: hardening, backup, beban, dan UAT otomatis
- **Konteks:** Fase 6 telah belum memiliki bukti verifikasi beban, keamanan menyeluruh, backup/restore, dan UAT persona.
- **Perubahan:** Ditambahkan security headers global, tes PhaseSix untuk privacy/isolasi/persona, runbook backup/restore MySQL dan storage, serta benchmark ApacheBench lokal. Benchmark belum dianggap hasil produksi.
- **Verifikasi:** `composer run test` lulus 71 tests/343 assertions; PHPStan dan Pint lulus. Restore SQLite copy lulus `PRAGMA integrity_check=ok`; ApacheBench lokal 100 request pada `/` dan `/data-kampar` tercatat. Browser UAT, restore MySQL produksi, dan beban hosting belum tersedia.

### 2026-12-15 — Rich text isi berita diganti dengan Quill
- **Konteks:** Field Isi berita berbasis TipTap CDN tidak menerima input pada browser karena namespace/library CDN tidak konsisten.
- **Perubahan:** Create/edit berita kini memakai Quill 2.0.3 via CDN yang stabil, dengan toolbar tebal, miring, garis bawah, coret, heading, daftar, tautan, dan hapus format. HTML editor disinkronkan ke textarea saat submit.
- **Verifikasi:** CDN Quill CSS/JS merespons HTTP 200; Blade cache, Pint, dan `PostManagementTest` lulus.

### 2026-12-15 — Tag dapat dipilih atau dibuat saat menulis berita
- **Konteks:** Form create/edit hanya menyediakan pilihan tag yang sudah ada.
- **Perubahan:** Form berita kini menyediakan pilihan tag existing dan input Tag baru dipisah koma. Submit/edit membuat tag baru otomatis, duplikat nama tidak menggandakan tag, dan slug tag dibuat unik.
- **Terdampak:** `PostManagementController`, form create/edit berita, dan tes PostManagement.
- **Verifikasi:** `PostManagementTest` 18 tests/90 assertions lulus; Pint dan Blade cache lulus.

### 2026-12-15 — Super Admin dan Editor MPI dapat membuat berita lintas Ortom
- **Konteks:** Route `/manage/posts/create` mengembalikan 403 untuk Super Admin dan Editor MPI karena controller mewajibkan akun memiliki `ortom_id` sendiri.
- **Perubahan:** Role lintas Ortom kini dapat memilih Ortom pada form create. Controller memvalidasi Ortom aktif pada store dan mencegah role unit memilih Ortom lain.
- **Terdampak:** `PostManagementController`, `resources/views/manage/posts/create.blade.php`, dan tes PostManagement.
- **Verifikasi:** Curl login dan GET `/manage/posts/create` untuk Super Admin serta Editor MPI menghasilkan HTTP 200; PostManagementTest 17 tests/85 assertions lulus.

### 2026-12-15 — CRUD berita dilengkapi pada workspace redaksi
- **Konteks:** Backend berita sudah mendukung create, edit, moderasi, soft-delete, restore, dan force-delete, tetapi daftar redaksi belum menampilkan aksi CRUD secara konsisten.
- **Perubahan:** Tabel naskah sekarang menampilkan Edit untuk draft/revisi, Lihat untuk berita terbit, serta Hapus sesuai permission. Ditambahkan section Tempat sampah dengan Pulihkan dan Hapus permanen sesuai role, dan controller menyediakan data naskah terhapus dengan scope Ortom.
- **Terdampak:** `PostManagementController`, `resources/views/manage/posts/index.blade.php`, dan tes PostManagement.
- **Verifikasi:** `PostManagementTest` 16 tests/75 assertions lulus, Pint, Blade cache, dan `git diff --check` lulus.

### 2026-12-15 — Admin dapat mengubah kata sandi pengguna
- **Konteks:** Pengelola pengguna membutuhkan kemampuan reset kata sandi dari panel internal tanpa membuat akun baru.
- **Perubahan:** Modal edit pengguna kini menerima kata sandi baru dan konfirmasi; controller memvalidasi panjang minimum 8 karakter serta kesamaan konfirmasi; field kosong tidak mengubah password lama.
- **Terdampak:** `UserManagementController`, `resources/views/manage/users/index.blade.php`, dan tes PostManagement.
- **Verifikasi:** `PostManagementTest` 15 tests/64 assertions lulus, Pint dan Blade cache lulus.

### 2026-12-15 — Perbaikan Error Halaman Aset Wakaf
- **Konteks:** `/aset-wakaf` mengembalikan HTTP 500 dengan `Undefined array key "rows"`.
- **Akar masalah:** `PublicHomeController` dan `PublicAssetController` memakai cache key `portal:assets:summary` untuk dua struktur data berbeda; ringkasan beranda tidak memiliki key `rows` yang diwajibkan view aset.
- **Perbaikan:** Ringkasan beranda memakai key `portal:home:assets:summary`; `Asset` menginvalidasi kedua cache; controller aset mendeteksi dan membangun ulang cache lama yang belum berisi `rows`.
- **Verifikasi:** HTTP `GET /aset-wakaf` kembali 200 dan memuat rekap. Test regresi cache ditambahkan; `composer run test` lulus (62 tests/266 assertions), Pint dan PHPStan lulus. Dua risky test lama.

### 2026-12-15 — Tampilan Peta AUM Mengikuti Ritme Template Editorial
- **Konteks:** Pengguna menilai UI peta terlalu kaku dan meminta tampilan mengikuti template editorial yang diberikan.
- **Perubahan:** Header memakai emblem surya dan navigasi portal, pengantar peta diberi hierarki judul serta jumlah lokasi dinamis, filter kategori menjadi pill horizontal dengan state aktif, daftar 4:8 diberi ikon kategori di tiap baris, dan footer hijau dirapikan. Hanya kerangka visual yang diadaptasi; AUM, jumlah, dan detail tetap dari GeoJSON, konten agenda/pustaka contoh tidak ditambahkan.
- **Verifikasi:** `PublicMapTest` + `PhaseFourPublicTest` lulus (4 tests/29 assertions); `composer run test` lulus (61 tests/261 assertions, 2 risky lama), Pint dan PHPStan lulus, Blade cache, JS syntax, serta `git diff --check` lulus. UAT browser belum tersedia.

### 2026-12-15 — Perbaikan Leaflet Tidak Termuat pada Peta AUM
- **Konteks:** Pengguna melaporkan peta tidak muncul.
- **Akar masalah:** Nilai SRI `integrity` pada `leaflet.js` tidak cocok dengan file CDN, sehingga browser memblokir script Leaflet.
- **Perbaikan:** Hash SRI dikoreksi dan assertion regresi ditambahkan ke `PublicMapTest`. URL GeoJSON diubah menjadi path relatif agar request tetap satu origin meski host halaman berbeda dari `APP_URL`.
- **Verifikasi:** `composer run test` lulus (61 tests/259 assertions), Pint dan PHPStan lulus, `view:cache` serta `git diff --check` lulus. Hash cocok dengan asset CDN; HTTP `/peta-aum/geojson` mengembalikan 200 dan 3 fitur; HTML memakai URL relatif `/peta-aum/geojson`. Pengujian browser/click-through belum tersedia.

### 2026-12-15 — Peta AUM Menggunakan Data Terverifikasi dan Dialog Detail
- **Konteks:** Pengguna meminta peta AUM disesuaikan dengan database, ikon marker berbeda per kategori, dan modal informasi saat marker dipilih.
- **Perubahan:** `resources/views/public/map.blade.php` mengganti daftar/peta/agenda/pustaka contoh dengan split-view daftar AUM terverifikasi dan Leaflet. Filter kategori/kelurahan memanggil GeoJSON; kategori memakai bentuk SVG marker berbeda. Pemilihan marker atau baris daftar membuka dialog native berisi data lokasi, foto/kontak bila tersedia, deskripsi, dan rute; Escape, tombol tutup, dan klik backdrop menutup dialog. Ada status loading, kosong, dan gagal dengan aksi coba lagi. Tailwind 4 CDN dan token `@theme` digunakan.
- **Verifikasi:** `tests/Feature/PublicMapTest.php` dan `PhaseFourPublicTest.php` lulus (4 tests/27 assertions); `composer run test` lulus (61 tests/259 assertions, 2 risky lama), Pint lulus, PHPStan 0 error, `view:cache`, `git diff --check`, pemeriksaan sintaks JavaScript, dan pemeriksaan kontras marker lulus. UAT browser tidak tersedia.

### 2026-12-14 — Seeder Data Demonstrasi Domain Portal
- **Konteks:** Permintaan pengguna untuk menambahkan data seeder bagi AUM, agenda, dokumen, statistik, kader, dan aset.
- **Perubahan:** Menambahkan seeder idempoten untuk keenam domain dan mendaftarkannya di `DatabaseSeeder`. Fixture hanya berjalan di `local`/`testing`; baris AUM/statistik/aset tidak diverifikasi, dokumen tidak dipublikasikan, dan identitas kader diberi label demo tanpa kontak pribadi. Memperbaiki seeder pengguna agar dibuat setelah role/Ortom tersedia.
- **Verifikasi:** `php artisan migrate` menyelesaikan migrasi tertunda tanpa menghapus tabel; `php artisan db:seed` dua kali sukses dan jumlah fixture stabil (AUM 3, agenda 3, statistik 1, kader 2, aset 3). `tests/Feature/DatabaseSeederTest.php` lulus; `composer run test` lulus 60 tests/244 assertions, Pint lulus, PHPStan 0 error (2 risky lama).
- **Catatan database:** Sebelumnya sempat dijalankan `migrate:fresh`, yang menghapus isi database lokal; data lama tidak dapat dipulihkan dari seeder. Perlu restore backup bila data sebelumnya dibutuhkan.

### 2026-12-14 — Detail Artikel Diselaraskan dengan Data Database
- **Konteks:** Halaman `resources/views/posts/show.blade.php` masih memakai judul berita, penulis, tanggal, gambar, dan tautan contoh setelah Fase 3. Permintaan pengguna: perbarui dan sesuaikan tampilan post view dengan data yang ada di database tanpa mengubah skema.
- **Perubahan:**
   - Detail artikel sepenuhnya memakai variabel dari `PublicPostController`: `post`, `relatedPosts`, `viewsCount`, `shareUrl`, dan `shareText`.
   - Judul, ringkasan, penulis, tanggal terbit, Ortom, kategori, tag, thumbnail, galeri, jumlah pembaca, dan berita terkait berasal dari database; tautan kanal/kategori/tag/arsip mengarah ke route nyata.
   - Konten demo, ticker hardcoded, tombol tanpa aksi, dan gambar Google dihapus. Tombol masuk kader menjadi tautan `login` atau `manage.dashboard` sesuai status auth.
   - Kontras teks badge Ortom dihitung dari `badge_color` memakai luminansi WCAG; fokus keyboard memakai outline hijau konsisten; gambar diberi dimensi intrinsik, hero `fetchpriority="high"`, galeri `loading="lazy"`.
   - Tes `PublicHomeTest` diperluas untuk memeriksa metadata DB, jumlah pembaca, galeri, thumbnail, share WhatsApp, dan tidak adanya string demo.
   - Sesuai permintaan berikutnya, CDN Tailwind diselaraskan ke `https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4` (Tailwind 4 browser CDN). Token `DESIGN.md` dipindahkan dari `tailwind.config` ke blok `@theme`, termasuk `gutter-sm` yang sebelumnya tidak terdefinisi.
- **Terdampak:** `resources/views/posts/show.blade.php`, `tests/Feature/PublicHomeTest.php`, `log/CHANGELOG.md`, `log/AGENT_MEMORY.md`, `task/TASK_TRACKER.md`.
- **Verifikasi:** `php artisan test --compact tests/Feature/PublicHomeTest.php` lulus 7 tests/62 assertions; `composer run test` lulus 59 tests/239 assertions (2 risky lama); Pint, PHPStan, dan `php artisan view:cache` lulus. Smoke request `/posts/{slug}` via kernel Laravel: status 200, judul/Ortom dari database, 17 tautan internal semua valid, tidak ada string demo, CDN `@tailwindcss/browser@4` dan blok `@theme` tampil, Play CDN v3 tidak ada. Belum UAT browser/perangkat untuk mobile, keyboard, dan kontras visual aktual.

### 2026-12-14 — Beranda Diselaraskan dengan Data Database
- **Konteks:** Pengguna mengubah tampilan `resources/views/welcome.blade.php`. Konten contoh (judul, tanggal, views, angka statistik, dan rekap aset) perlu diganti dengan data nyata agar tidak menyesatkan.
- **Perubahan:**
  - `PublicHomeController` kini mengirim ringkasan statistik dan aset terverifikasi ke beranda memakai cache `portal:kampar:summary` dan `portal:assets:summary`, plus jumlah berita terbit.
  - Beranda memakai berita `published` dari database untuk hero, tiga sorotan pendamping, ticker, dan feed; tautan mengarah ke artikel, kanal Ortom, dan halaman publik nyata.
  - Filter pencarian memakai `GET` dengan `name`/`ortom`/`category` sesuai validasi controller; empty state membedakan “tidak ada berita terbit” dan “tidak ada hasil filter”.
  - Menghapus kontrol filter JavaScript lama, kartu statis, angka demo, dan tautan anchor mati; mempertahankan bahasa visual yang dibuat pengguna.
- **Terdampak:** `app/Http/Controllers/PublicHomeController.php`, `resources/views/welcome.blade.php`, `tests/Feature/PublicHomeTest.php`, `task/TASK_TRACKER.md`.
- **Verifikasi:** `php artisan test --compact tests/Feature/PublicHomeTest.php` lulus 7 tests/49 assertions; `composer run test` lulus 59 tests/226 assertions (2 risky lama); Pint, PHPStan, dan `php artisan view:cache` lulus. Smoke request HTTP `/` via kernel Laravel menghasilkan 200 dengan judul berita, label hasil, dan tautan `/data-kampar`, `/aset-wakaf`, `/kanal/{code}` dari database. UAT browser/perangkat belum dilakukan.

### 2026-12-14 — Fase 3: Portal Publik (Beranda, Artikel, Kanal, Arsip)
- **Konteks:** Menyelesaikan Fase 3 sesuai `PRD.md`/`DESIGN.md`: beranda, detail artikel, kanal Ortom, pencarian/filter, arsip kategori/tag.
- **Perubahan:**
  - Beranda memakai cache `portal:home` 15 menit berisi ID berita (bukan objek Eloquent), filter `q` × `ortom` × `category`, cursor pagination, empty state, dan dukungan FULLTEXT MySQL `ft_posts_search` (fallback `LIKE` di SQLite).
  - Detail artikel: meta OG/Twitter/`article:published_time`, related posts (kategori/Ortom/tag), galeri, tag, share WhatsApp, dan counter views buffered + guard anti-spam.
  - Kanal Ortom `/kanal/{code}` (cache 30 menit) serta arsip `/kategori/{slug}` dan `/tag/{slug}` dengan cursor pagination.
  - Cache publik dipusatkan di `app/Services/PublicCache.php` dan hanya menyimpan ID/array. Ini memperbaiki HTTP 500 "incomplete object" karena `config/cache.php` memakai `serializable_classes => false` (default Laravel 13); `WarmPublicCaches` kini memakai service yang sama.
  - Migration `2026_12_14_120000_add_fulltext_index_to_posts_table.php` menambah indeks FULLTEXT hanya di MySQL.
- **Terdampak:** `app/Services/PublicCache.php`, `app/Http/Controllers/PublicHomeController.php`, `PublicPostController.php`, `PublicChannelController.php`, `TaxonomyManagementController.php`, `app/Jobs/WarmPublicCaches.php`, `app/Models/Post.php`, `app/Models/Ortom.php`, `resources/views/welcome.blade.php`, `resources/views/posts/show.blade.php`, `resources/views/posts/archive.blade.php`, `resources/views/channels/show.blade.php`, `routes/web.php`, `tests/Feature/PublicHomeTest.php`, `task/TASK_TRACKER.md`.
- **Verifikasi:** `php artisan test` 49 tests/163 assertions lulus (2 risky lama); Pint, PHPStan, dan Blade cache lulus; `php artisan migrate` menerapkan indeks FULLTEXT di MySQL lokal. HTTP nyata: `/`, `/?q=pelatihan`, `/kanal/PM`, `/kategori/dakwah`, `/tag/lazismu` 200 pada tiga request berturut-turut (database cache); `/posts/{slug}` 200 dua kali dengan OG/share (data uji sementara sudah dihapus). Cache `database` diuji lewat tes regresi `reads cached public pages back from a serializing cache store`.

### 2026-12-14 — Penyamaan Ikon UI ke Heroicons
- **Konteks:** Pengguna menetapkan Heroicons sebagai sistem ikon UI.
- **Perubahan:** Mengganti Material Symbols pada navigasi panel dan placeholder gambar berita dengan SVG outline bergaya Heroicons; menghapus font CDN Material Symbols. Emblem Muhammadiyah tetap menggunakan SVG identitas.
- **Terdampak:** `resources/views/layouts/manage.blade.php`, `resources/views/welcome.blade.php`, `DESIGN.md`.
- **Verifikasi:** Blade cache, test suite, Pint, dan PHPStan dijalankan setelah perubahan.

### 2026-12-14 — Beranda Publik Dinamis dan Penyelarasan UI Stitch
- **Konteks:** Audit UI menemukan konten demo yang menyerupai berita/statistik nyata, tautan ke section yang belum tersedia, serta pemulihan akun yang masih bergaya lama.
- **Perubahan:**
  - Menghubungkan beranda dengan query berita `published`, filter keyword × Ortom × kategori, kanal aktif dari master Ortom, dan empty state.
  - Menghapus statistik, views, tanggal, agenda, dan tautan contoh yang tidak punya sumber data/halaman nyata.
  - Mempertahankan bahasa visual Stitch sesuai `DESIGN.md`: newsprint, hijau Muhammadiyah, Playfair Display, Instrument Sans, border hairline, serta interaksi ringan.
  - Menyelaraskan dashboard, shell panel, login, dan halaman lupa/reset kata sandi; menambah focus state dan reduced-motion.
  - Memperbarui design read/dials dan menandai F3-01 masih berjalan karena cache beranda 15 menit/invalidation belum diterapkan; pencarian serta cursor pagination sudah tersedia.
- **Terdampak:** `PublicHomeController`, route `/`, `welcome.blade.php`, dashboard/auth/layouts, `DESIGN.md`, `PublicHomeTest`, task tracker.
- **Verifikasi:** `php artisan test` 45/45 lulus, 130 assertions; `composer run lint:check`, `composer run types:check`, dan `php artisan view:cache` lulus; HTTP homepage, filter GET, dan login merespons 200.
- **Batasan:** Pemeriksaan visual/browser dan perangkat nyata belum dilakukan; cache beranda 15 menit belum diterapkan. Halaman peta, agenda, statistik/aset, dan pustaka belum tersedia, karena itu tidak ditautkan dari beranda.

### 2026-12-14 — Verifikasi dan Perbaikan UI Fase 1–2
- **Konteks:** Audit Fase 2 menemukan pencatatan transisi moderasi yang belum konsisten dan editor rich-text belum memiliki toolbar/akses catatan revisi yang jelas.
- **Perubahan:**
  - Memperbaiki log workflow agar perubahan status tercatat dari status lama ke status baru dengan catatan revisi.
  - Memastikan pengajuan berita mencatat transisi `draft -> pending` dan keputusan moderasi mencatat `pending -> published/revision/rejected`.
  - Menambahkan banner catatan revisi pada edit berita, toolbar rich-text mobile-friendly, serta indikator konten aman pada halaman create/edit.
  - Menggunakan skill `design` dan `ui-styling` untuk penyesuaian token serta pola UI Fase 1–2.
- **Terdampak:** app/Models/Post.php, app/Http/Controllers/PostManagementController.php, views manage posts create/edit, tests/Feature/PostManagementTest.php.
- **Verifikasi:** `php artisan migrate:fresh --seed` lulus; `php artisan test tests/Feature/PostManagementTest.php` lulus 14/14, 59 assertions; `php artisan test` lulus 42/42, 114 assertions; `composer run lint:check` dan `composer run types:check` lulus.
- **Batasan:** Verifikasi browser/perangkat nyata belum dilakukan; 2 tes lama tetap ditandai risky oleh Pest.

### 2026-12-14 — Penyeragaman UI Fase 1–2
- **Konteks:** UI fase 1–2 masih memakai layout parsial yang berbeda antar halaman.
- **Perubahan:**
  - Menambahkan layout bersama `layouts/manage.blade.php` dan `layouts/auth.blade.php`.
  - Menyeragamkan dashboard, login, lupa/reset password, pengguna, role/permission, daftar berita, dan form create/edit dengan token `DESIGN.md`.
  - Memperbarui sidebar responsif, kartu, tabel, tombol, status, dialog pengguna, serta breakpoint mobile/tablet/desktop.
  - Menyesuaikan Tiptap create/edit agar tetap berada dalam layout panel internal.
- **Terdampak:** resources/views/layouts, auth, dan manage; test UI fase Auth/PostManagement.
- **Verifikasi:** Auth + PostManagement 36/36 lulus, 101 assertions; `composer run lint:check`, `composer run types:check`, dan suite penuh 42/42 lulus, 114 assertions.

### 2026-12-14 — UI Dasbor Internal Fase 1–2
- **Konteks:** Dashboard `/manage` sebelumnya hanya mengembalikan JSON, sehingga UI belum mencerminkan workspace fase 1–2.
- **Perubahan:**
  - Menambahkan `DashboardController` untuk ringkasan akun aktif, pengajuan akun, status berita, antrean moderasi, dan berita terbaru.
  - Menambahkan tampilan dashboard responsif beracuan `DESIGN.md` dengan sidebar topbar, kartu KPI, tabel berita, status alur, dan informasi cakupan peran.
  - Menghubungkan navigasi dashboard ke pengguna, role/permission, dan pengelolaan berita berdasarkan hak akses.
  - Menambahkan tes render dashboard untuk Super Admin dan Kontributor.
- **Terdampak:** routes, DashboardController, Blade dashboard, PostManagementTest, task tracker.
- **Verifikasi:** Dashboard test 1/1 lulus; `composer run lint:check`, `composer run types:check`, dan `php artisan test` (42/42, 114 assertions).

### 2026-12-14 — Penyelesaian Gap Redaksi Fase 2
- **Konteks:** Menyelesaikan F2-04 dan F2-05 yang masih belum selesai/parsial pada task tracker.
- **Perubahan:**
  - Menambahkan route serta view create/edit berita; field `content` Tiptap kini dikirim ke form.
  - Menambahkan tautan "Tulis berita" pada panel redaksi dan memperbaiki validasi `published_at` saat kosong.
  - Memastikan pengajuan berita membuat log `draft -> pending`; catatan keputusan moderasi disimpan pada `PostWorkflowLog`.
  - Menambahkan migrasi tabel `notifications` untuk notifikasi database redaksi.
  - Menambahkan test create/edit/submission dan penyimpanan catatan moderasi.
- **Terdampak:** routes, PostManagementController, Post model, views posts, PostModerated notification, notifications migration, PostManagementTest, task tracker.
- **Verifikasi:** `php artisan test tests/Feature/PostManagementTest.php` (13/13, 52 assertions); `composer run lint:check`, `composer run types:check`, dan `php artisan test` (41/41, 107 assertions); `/up` 200; route `/manage/posts/create` redirect 302 ke login saat belum autentikasi.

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

## 2026-12-15 — Tombol Keluar dipindah ke pojok kanan atas
- `resources/views/layouts/manage.blade.php`: baris atas kolom utama kini memuat chip nama pengguna + tombol Keluar di pojok kanan atas (desktop), bar mobile sticky tetap punya Keluar, tautan "Portal publik" dipertahankan.
- Verifikasi: browser 1280px & 390px (login → Keluar → halaman masuk, tanpa overflow), Pint PASS 133 file, Pest 73 passed / 376 assertions.

## 2026-12-15 — Restyle halaman login (split layout editorial)
- `resources/views/layouts/auth.blade.php`: layout split-screen baru (panel identitas hijau `#064E3B` + kartu form), animasi masuk 220ms dengan fallback reduced-motion, aksesibilitas tab (roving tabindex), footer copyright.
- `resources/views/auth/login.blade.php`: kartu login dirapikan (header editorial, tab Masuk/Ajukan Akun, input 44px+, focus ring `#006B3F`), tanpa perubahan perilaku form.
- Verifikasi: Pint PASS (133 file), `php artisan test` 73 passed / 376 assertions (2 risky, 1 skip, sama dengan baseline), browser check login→dasbor→logout lulus di 390/768/1280. Flag `horizontalOverflow` di lebar kecil adalah artifak environment check internal (CDN Tailwind diblokir egress); probe DOM menunjukkan pelanggar terakhir sudah diperbaiki (gambar hero dipindah ke wrapper `absolute inset-0`).
