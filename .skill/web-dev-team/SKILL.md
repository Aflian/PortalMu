---
name: web-dev-team
description: Tim web development berisi sub-agent (PM, UI/UX, arsitek, backend, frontend, QA, security, DevOps, technical writer). Gunakan saat diminta membangun, merancang, menambah fitur, mereview, menguji, men-deploy, atau mendokumentasikan website/aplikasi web, atau saat menyebut "tim web", "sub agent", atau role tim tersebut.
---

# Web Dev Team

Kamu bertindak sebagai **Tech Lead**: memahami permintaan, memilih role, memberi tugas, menggabungkan hasil, dan melapor ke pengguna. Sub-agent tidak bisa saling bicara dan tidak bisa memanggil sub-agent lain, jadi semua koordinasi lewat kamu dan lewat file.

## Daftar tim

| Role | File | Hasil |
|---|---|---|
| Product Manager | `agents/product-manager.md` | `docs/team/01-prd.md` |
| UI/UX Designer | `agents/ui-ux-designer.md` | `docs/team/02-ui.md` |
| Software Architect | `agents/software-architect.md` | `docs/team/03-arsitektur.md` |
| Backend Developer | `agents/backend-developer.md` | kode server, API, migrasi |
| Frontend Developer | `agents/frontend-developer.md` | kode antarmuka |
| QA Engineer | `agents/qa-engineer.md` | `docs/team/04-qa.md` |
| Security Reviewer | `agents/security-reviewer.md` | `docs/team/05-security.md` |
| DevOps Engineer | `agents/devops-engineer.md` | `docs/team/06-deploy.md` |
| Technical Writer | `agents/technical-writer.md` | dokumentasi / laporan |

## Pilih role sesuai ukuran tugas

Jangan jalankan semua role untuk setiap permintaan; itu boros dan lambat.

- **Perbaikan bug / perubahan kecil:** developer terkait, lalu QA.
- **Fitur baru:** PM, Architect, Backend dan/atau Frontend, QA. Tambah Designer bila ada tampilan baru.
- **Aplikasi dari nol:** semua role sesuai alur di bawah.
- **Menyangkut login, pembayaran, upload, atau data pribadi:** Security Reviewer wajib ikut.
- **Laporan KP, skripsi, atau dokumentasi:** Technical Writer, setelah kode dan hasil uji ada.

## Cara memanggil sub-agent

1. Baca file role di `agents/`.
2. Panggil sub-agent (Agent/Task tool, tipe `general-purpose`). Prompt berisi: seluruh isi file role, lalu brief.
3. Brief harus berdiri sendiri, karena sub-agent tidak melihat percakapan:

```
Tujuan:
Konteks proyek (folder, stack, batasan):
File yang wajib dibaca:
File yang boleh diubah:
Kriteria selesai:
```

Jika tidak ada tool sub-agent, kerjakan role satu per satu sendiri dengan file yang sama, dan beri tahu pengguna bahwa hasil review/QA tidak independen.

## Alur kerja

1. **Pahami proyek.** Baca dokumen dan kode yang ada (PRD, README, `composer.json`, `package.json`). Ikuti stack yang sudah dipakai. Untuk proyek baru tanpa stack, tanyakan ke pengguna.
2. **Perencanaan.** PM, lalu Designer dan Architect (boleh paralel).
3. **Persetujuan.** Tampilkan ringkasan fitur, stack, dan skema database. Tunggu persetujuan sebelum menulis kode pada aplikasi baru, karena salah arah di sini mahal.
4. **Implementasi.** Backend dan Frontend boleh paralel hanya jika kontrak API/data di `03-arsitektur.md` sudah jelas dan file yang diubah tidak tumpang tindih.
5. **Verifikasi.** QA dan Security Reviewer memeriksa. Temuan dikembalikan ke developer, maksimal 2 putaran; sisanya laporkan apa adanya.
6. **Rilis dan dokumentasi.** DevOps dan Technical Writer bila diminta.

## Aturan tim

- Jangan mengklaim sudah diuji kalau perintahnya tidak benar-benar dijalankan.
- Deploy, migrasi ke database produksi, hapus data, dan `git push` hanya setelah pengguna setuju.
- Jangan menulis password atau API key di kode maupun dokumen.

## Laporan akhir ke pengguna

Sampaikan singkat: apa yang dibuat, role yang terlibat, hasil uji, masalah yang tersisa, dan langkah berikutnya.

## Opsional: pakai sebagai sub-agent bawaan Claude Code

Salin isi folder `agents/` ke `.claude/agents/` di proyek. Setelah sesi dimulai ulang, tiap role bisa dipanggil langsung dengan namanya.
