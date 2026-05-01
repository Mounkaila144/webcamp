#!/usr/bin/env bash
# WebCamp 2026 — production deploy script
# Run as user `webcamp` from /var/www/webcamp
#
# Usage: ./deploy/deploy.sh [--no-down]

set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/webcamp}"
DEPLOY_SECRET="${DEPLOY_SECRET:-deploy-$(date +%s)}"
SKIP_DOWN=0

for arg in "$@"; do
    case "$arg" in
        --no-down) SKIP_DOWN=1 ;;
    esac
done

log()  { echo -e "\033[1;33m==> $*\033[0m"; }
fail() { echo -e "\033[1;31m✗ $*\033[0m" >&2; exit 1; }

cd "$APP_DIR" || fail "App dir $APP_DIR missing"

if [[ $SKIP_DOWN -eq 0 ]]; then
    log "Maintenance mode ON (refresh=15, secret=$DEPLOY_SECRET)"
    php artisan down --refresh=15 --secret="$DEPLOY_SECRET" || true
fi

log "Pulling latest main"
git fetch --quiet origin
git reset --hard origin/main

log "Composer install (no-dev, optimized)"
composer install --no-dev --optimize-autoloader --no-interaction

log "Building frontend"
npm ci --silent
npm run build

log "Running migrations"
php artisan migrate --force

log "Caching config / routes / views / events"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

log "Restarting workers"
sudo /usr/bin/supervisorctl restart 'webcamp-queue:*'

log "Reloading PHP-FPM"
sudo /bin/systemctl reload php8.3-fpm

log "Maintenance mode OFF"
php artisan up

log "Smoke tests"
"$APP_DIR/deploy/smoke.sh" || fail "Smoke tests FAILED — investigate immediately"

log "Deploy complete ✓"
