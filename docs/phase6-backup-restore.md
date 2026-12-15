# Fase 6 — Backup dan Restore

## Ruang Lingkup

- Database: backup harian MySQL dan arsip lokal terenkripsi bila hosting menyediakan volume.
- File: backup mingguan direktori `storage/app/public` dan database dump.
- Rahasia: jangan menaruh kredensial backup dalam repository, log, task tracker, atau nama file.

## Backup Database MySQL

Simpan konfigurasi MySQL pada file terpisah di server, misalnya `/etc/portalmu/backup.cnf`, dengan pemilik `root` dan mode `0600`:

```ini
[client]
host=DB_HOST
user=DB_USER
password=ISI_DI_SERVER_SAJA
```

Jangan commit file ini. Contoh cron harian:

```bash
0 02 * * * /usr/bin/mysqldump --defaults-extra-file=/etc/portalmu/backup.cnf --single-transaction --routines --triggers --events DB_NAME | /usr/bin/gzip -c > /backup/portalmu-$(date +\%F).sql.gz
```

Ganti `DB_HOST`, `DB_USER`, `DB_NAME`, dan password hanya pada server. Jangan memasukkan password langsung ke argumen command.

## Backup File

```bash
0 03 * * 0 tar -czf /backup/portalmu-storage-$(date +\%F).tar.gz -C storage app/public
```

## Restore Database

1. Hentikan traffic ke aplikasi atau aktifkan maintenance mode.
2. Buat snapshot sebelum restore.
3. Import dump ke database kosong atau database pemulihan:

```bash
gunzip -c /backup/portalmu-YYYY-MM-DD.sql.gz | mysql --defaults-extra-file=/etc/portalmu/backup.cnf DB_NAME
```

4. Jalankan `php artisan migrate --force` untuk memastikan skema sesuai.
5. Restore `storage/app/public`.
6. Jalankan `php artisan optimize:clear` dan `php artisan view:cache`.
7. Uji login, beranda, artikel, peta, agenda, unduhan, dan satu alur CRUD.

## Verifikasi Restore Wajib

- Jumlah tabel sama dengan baseline.
- Hitung data kunci: Ortom, pengguna aktif, berita published, agenda mendatang, aset terverifikasi.
- Tidak ada secret atau credential yang tercetak di output terminal/log.
- Rollback ke snapshot lama tersedia jika hasil restore tidak cocok.

## Jadwal Operasional

- Cron Laravel: `* * * * * php artisan schedule:run >> /dev/null 2>&1`
- Backup database: harian.
- Backup file: mingguan.
- Tes restore: paling sedikit satu kali per rilis dan satu kali setelah perubahan skema.
