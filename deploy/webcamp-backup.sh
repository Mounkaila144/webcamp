#!/usr/bin/env bash
# /usr/local/bin/webcamp-backup.sh
# Backs up WebCamp DB + photos. Keeps 7 days locally.

set -euo pipefail

BACKUP_DIR="/var/backups/webcamp"
PHOTOS_DIR="/var/www/webcamp/storage/app/public/profiles"
RETENTION_DAYS=7
DB_NAME="webcamp"
TIMESTAMP=$(date +%Y%m%d-%H%M%S)
DUMP="$BACKUP_DIR/webcamp-db-$TIMESTAMP.sql.gz"

mkdir -p "$BACKUP_DIR" "$BACKUP_DIR/photos"

# DB credentials read from ~/.my.cnf — never inline in script
mysqldump --single-transaction --quick --lock-tables=false "$DB_NAME" \
    | gzip > "$DUMP"

# Photos sync (incremental)
rsync -a --delete "$PHOTOS_DIR/" "$BACKUP_DIR/photos/"

# Rotate old DB dumps
find "$BACKUP_DIR" -maxdepth 1 -name 'webcamp-db-*.sql.gz' -mtime +$RETENTION_DAYS -delete

echo "$(date -Iseconds) backup OK → $DUMP"
