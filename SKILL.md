---
name: git-workflow
description: Gunakan saat diminta commit, push, pull, branch, merge, rebase, pull request, konflik, .gitignore, atau membatalkan perubahan di Git.
---

# Git Workflow

Balas pengguna dalam bahasa Indonesia. Jika perintah tidak bisa dijalankan langsung, berikan perintah siap salin beserta penjelasan singkat.

## 1. Selalu cek kondisi dulu

```bash
git status
git branch --show-current
git diff
git diff --staged
git log --oneline -10
```

Jika belum ada repo, tawarkan `git init` dan buat `.gitignore` sebelum commit pertama.

## 2. Commit

1. Baca diff sebelum menulis pesan. Jangan menebak isi perubahan.
2. Satu commit berisi satu perubahan logis. Jika tercampur, usulkan dipecah.
3. Stage file secara spesifik (`git add <file>` atau `git add -p`). Hindari `git add .` sebelum daftar file diperiksa.
4. Periksa rahasia dan file sampah: `.env`, API key, token, password, private key, `node_modules/`, `vendor/`, `venv/`, `__pycache__/`, dataset atau model berukuran besar. Jika ada, berhenti dan beri tahu pengguna.
5. Tampilkan pesan commit, lalu jalankan.
6. Verifikasi dengan `git log -1 --stat`.

### Format pesan

Ikuti gaya riwayat repo. Jika belum ada gaya, pakai Conventional Commits:

```
<type>(<scope>): <ringkasan, maks. 72 karakter>

<opsional: alasan perubahan>
```

| Type | Untuk |
|---|---|
| feat | fitur baru |
| fix | perbaikan bug |
| docs | dokumentasi |
| style | format tanpa ubah logika |
| refactor | rapikan kode |
| test | pengujian |
| chore | konfigurasi, dependensi |

Contoh: `feat(auth): tambah validasi login admin`

Hindari pesan kabur seperti `update` atau `fix bug`.

## 3. Branch dan sinkronisasi

- Branch baru: `git switch -c feat/nama-fitur`
- Sebelum push (jika branch sudah punya upstream): `git pull --rebase`
- Push pertama: `git push -u origin <branch>`
- Push ke `main` hanya jika pengguna memintanya atau itu memang alur repo.

## 4. Pull request

Periksa `git log main..HEAD --oneline` dan `git diff main...HEAD` (sesuaikan nama branch utama). Tulis judul singkat dan deskripsi berisi: apa yang diubah, alasannya, dan cara mengujinya. Jangan mengaku sudah diuji jika belum.

## 5. Konflik

1. `git status` untuk melihat file yang konflik.
2. Pahami maksud kedua sisi. Tanyakan jika ambigu.
3. Hapus penanda `<<<<<<<`, `=======`, `>>>>>>>`, lalu uji kode.
4. `git add <file>`, lalu `git rebase --continue` (saat rebase) atau `git commit` (saat merge).
5. Batalkan bila perlu: `git merge --abort` atau `git rebase --abort`.

## 6. Membatalkan perubahan

| Kebutuhan | Perintah |
|---|---|
| Keluarkan dari staging | `git restore --staged <file>` |
| Ubah commit terakhir (belum di-push) | `git commit --amend` |
| Batalkan commit terakhir (belum di-push), perubahan tetap ada | `git reset --soft HEAD~1` |
| Batalkan commit yang sudah di-push | `git revert <hash>` |
| Cari commit yang hilang | `git reflog` |

## 7. Aturan keamanan

Minta konfirmasi dan jelaskan dampaknya sebelum menjalankan `git reset --hard`, `git clean -fd`, `git restore <file>`, `git branch -D`, rebase pada commit yang sudah dibagikan, atau force push. Jika force push memang diperlukan, pakai `--force-with-lease`.

Jika rahasia sudah terlanjur di-push, sarankan segera mengganti (rotate) kunci tersebut. Menghapus file di commit baru tidak menghapusnya dari riwayat.
