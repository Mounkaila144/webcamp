#!/usr/bin/env bash
# /usr/local/bin/webcamp-backup-sync.sh
# Pushes local backups to a remote host once a day.
# Set REMOTE_HOST and REMOTE_USER as env vars or in /etc/default/webcamp.

set -euo pipefail

REMOTE_USER="${REMOTE_USER:-backup}"
REMOTE_HOST="${REMOTE_HOST:-backup.ptrniger.example}"
REMOTE_PATH="${REMOTE_PATH:-/srv/backups/webcamp}"
LOCAL_DIR="/var/backups/webcamp"

if [[ -z "$REMOTE_HOST" ]]; then
    echo "REMOTE_HOST not set — skipping sync" >&2
    exit 0
fi

rsync -avz --delete \
    -e "ssh -o StrictHostKeyChecking=accept-new" \
    "$LOCAL_DIR/" \
    "${REMOTE_USER}@${REMOTE_HOST}:${REMOTE_PATH}/"

echo "$(date -Iseconds) remote sync OK → $REMOTE_HOST"
