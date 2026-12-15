#!/usr/bin/env bash
set -euo pipefail

BACKUP_DIR="${BACKUP_DIR:-/backup/portalmu}"
MYSQL_CNF="${MYSQL_CNF:-/etc/portalmu/backup.cnf}"
MYSQL_DATABASE="${MYSQL_DATABASE:-DB_NAME}"
DATE="$(date +%F)"

mkdir -p "$BACKUP_DIR"

if [[ -f "$MYSQL_CNF" ]]; then
  mysqldump --defaults-extra-file="$MYSQL_CNF" --single-transaction --routines --triggers --events "$MYSQL_DATABASE" \
    | gzip -c > "$BACKUP_DIR/portalmu-$DATE.sql.gz"
  echo "Database backup: $BACKUP_DIR/portalmu-$DATE.sql.gz"
else
  echo "Konfigurasi MySQL tidak ditemukan: $MYSQL_CNF" >&2
  exit 2
fi

tar -czf "$BACKUP_DIR/portalmu-storage-$DATE.tar.gz" -C storage app/public
echo "Storage backup: $BACKUP_DIR/portalmu-storage-$DATE.tar.gz"
