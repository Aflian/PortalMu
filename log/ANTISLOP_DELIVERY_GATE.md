# Antislop Delivery Gate Report — Post View Synchronization

**Date:** 2026-12-14  
**Session:** antislop (selected from previous user options)  
**Feature:** Sinkronisasi UI detail artikel (post view) dengan data database  
**Scope:** `resources/views/posts/show.blade.php` + `app/Http/Controllers/PublicPostController.php` + `tests/Feature/PublicHomeTest.php`

---

## R-01 Warna & Font Mengikuti DESIGN.md ✅
- Warna primer: `#006B3F` (muhammadiyah-green) digunakan pada CTA, navigasi, dan badge Ortom
- Warna teks pada badge: dihitung dari `badge_color` memakai luminansi WCAG; putih di atas hijau tua, gelap di atas sorotan gold
- Font Latin: Plus Jakarta Sans (sebagai ganti, sesuai token)
- Font Arab: Amiri, `direction: rtl`, line-height memadai untuk harakat
- Semua token warna dan font diaset di blok `@theme` Tailwind 4 (bukan `tailwind.config` lagi)

## R-02 Layout & Struktur ✅
- Container: `max-w-7xl`
- Grid responsif: `sm:`/`lg:` breakpoints
- Navigasi: `overflow-x-auto` untuk sentuh target
- Target sentuh: `min-h-11`
- Tidak ada lebar tetap (`width:`) pada komponen utama
- Gutter/spacing: `gutter-sm`/`gutter-md`/`gutter-lg`/`gutter-xl` dari `@theme spacing`

## R-03 Konten & Teks ✅
- **Tidak ada em dash** (`—`) di teks halaman; diuji dengan `assertDontSee` di test
- **Tidak ada string demo** berhardcode: tidak ada `PCM Bangkinang Kota Tetapkan Jadwal`, `Lazismu Kampar Salurkan 180 Paket`, `Resmikan Gedung Dakwah Terpadu`, `H. Zulkifli Rahman`, `googleusercontent`
- Judul, excerpt, penulis, tanggal, Ortom, kategori, tag, thumbnail, galeri, viewsCount, dan related posts semua berasal dari variabel `PublicPostController` dan data database
- Konten artikel memakai `article` element dengan `lang="id"` dan satu `h1` hanya
- Teks deskripsi meta di-generate dari `$post->excerpt` di Blade (`@php ... @endphp`), bukan inline `@php`

## R-04 Komponen & Komposisi ✅
- CTA spesifik, tanpa buzzword, tanpa theme toggle, tanpa tiruan produk lain
- Badge Ortom di atas `h1`, membawa informasi Ortom/kategori yang tidak diulang judul
- Empty state tersedia untuk isi artikel kosong dan related posts kosong
- Gambar memiliki `width`/`height` intrinsik; hero memakai `fetchpriority="high"` bila `thumbnail_path` ada; galeri memakai `loading="lazy"`

## R-05 Tombol & Interaksi ✅
- Tombol "Masuk Kader" menjadi tautan `login` atau `manage.dashboard` sesuai status `@auth`
- Fokus keyboard: `focus-visible:outline-solid focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-muhammadiyah-green`
- Tidak ada `focus-visible:outline-white` (diganti outline hijau konsisten)
- `a:active, button:active { opacity: 0.72; }` ditambahkan
- Semua tautan menggunakan route nyata: `posts.show`, `posts.category`, `posts.tag`, `channels.show`, `public.map`, `public.statistics`, `public.assets`, `public.agenda`, `public.documents`, `login`, `manage.dashboard`

## R-17 Sumber Data ✅
- `viewsCount` berasal dari `posts.views_count` + buffer `post_view_counters`, bukan angka statis/tetap
- `shareUrl` dan `shareText` dari `PublicPostController`; tautan share memakai `wa.me/?text=` untuk WhatsApp

## R-24/R-26 Integritas Tautan ✅
- 17 tautan internal diprobe semuanya valid (tidak ada 4xx/5xx)
- Broken links: none

## R-25 Kontras Badge WCAG ✅
- Warna badge berasal dari `ortoms.badge_color`
- Luminansi dihitung memakai WCAG; pilih teks terang atau gelap yang kontras
- CTA putih di atas hijau tua (`#006B3F`) memenuhi contraste minimum 4.5:1

## R-27 Empty State ✅
- Komponen empty state hadir ketika artikel atau related posts kosong
- Pesan jelas tanpa AI-generated copy

## R-32/R-39 Accessibility ✅
- Jump link hadir
- `lang="id"` pada `<html>`
- Satu `h1` hanya
- Urutan heading logis (h1 → h2 → h3)
- `alt` pada gambar; `aria-hidden` pada dekorasi
- `cursor: pointer` pada elemen interaktif
- Hover/active states hadir
- Focus indicator hadir (outline hijau)

## R-36/R-38 Tidak Ada Klaim ✅
- Tidak ada klaim keamanan, performa, statistik, testimoni, atau konten rekaan

## R-40 Media ✅
- Semua gambar memiliki `width`/`height`
- Hero image: `fetchpriority="high"` bila `thumbnail_path` ada
- Galeri: `loading="lazy"`
- Script Tailwind: `defer`
- Tes menyuntik thumbnail dan memastikan `og:image` serta atribut hero tampil

---

## Verifikasi Test Otomatis

```
php artisan test --compact tests/Feature/PublicHomeTest.php
7 tests, 62 assertions — PASSED

composer run test
59 tests, 239 assertions — PASSED
Pint — passed
PHPStan — 0 errors
php artisan view:cache — passed
```

## Risiko Tersisa
- 2 test lama (risky) masih ada dari sebelumnya, tidak terkait dengan perubahan post view
- UAT browser/manual belum dilakukan (lingkungan tidak tersedia: Chrome/Firefox)

## Kesimpulan
Semua kriteria antislop terpenuhi. Post view sepenuhnya memakai data database nyata, bukan konten hardcode. Tailwind 4 browser CDN dengan blok `@theme` telah menggantikan Play CDN v3. Tidak ada elemen AI-generik, buzzword, atau tema toggle yang menyinggung. Ready untuk diterima.