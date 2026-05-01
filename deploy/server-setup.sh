#!/usr/bin/env bash
# WebCamp 2026 — initial server setup (Ubuntu 24.04 LTS)
# Idempotent. Run as root on a freshly provisioned VPS.
#
# Usage: sudo bash server-setup.sh

set -euo pipefail

DOMAIN="${WEBCAMP_DOMAIN:-webcamp.ptrniger.com}"
APP_USER="webcamp"
APP_DIR="/var/www/webcamp"
PHP_VERSION="8.3"

log() { echo -e "\033[1;33m==> $*\033[0m"; }

require_root() {
    if [[ $EUID -ne 0 ]]; then
        echo "This script must be run as root" >&2
        exit 1
    fi
}

apt_update() {
    log "apt update / upgrade"
    apt-get update -y
    apt-get upgrade -y
}

install_packages() {
    log "Installing system packages"

    apt-get install -y \
        nginx \
        mysql-server \
        php${PHP_VERSION} \
        php${PHP_VERSION}-cli \
        php${PHP_VERSION}-fpm \
        php${PHP_VERSION}-mysql \
        php${PHP_VERSION}-mbstring \
        php${PHP_VERSION}-xml \
        php${PHP_VERSION}-curl \
        php${PHP_VERSION}-zip \
        php${PHP_VERSION}-gd \
        php${PHP_VERSION}-intl \
        php${PHP_VERSION}-bcmath \
        php${PHP_VERSION}-redis \
        composer \
        supervisor \
        certbot python3-certbot-nginx \
        unzip git curl rsync \
        ufw fail2ban

    log "Installing Node.js 20"
    if ! command -v node &>/dev/null || [[ $(node -v) != v20* ]]; then
        curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
        apt-get install -y nodejs
    fi
}

create_app_user() {
    if ! id "$APP_USER" &>/dev/null; then
        log "Creating user $APP_USER"
        adduser --disabled-password --gecos "" "$APP_USER"
    else
        log "User $APP_USER already exists, skipping"
    fi
}

prepare_dirs() {
    log "Preparing /var/www/webcamp and /var/log/webcamp"
    mkdir -p "$APP_DIR" /var/log/webcamp /var/backups/webcamp/photos
    chown -R "$APP_USER:$APP_USER" "$APP_DIR" /var/log/webcamp /var/backups/webcamp
}

configure_firewall() {
    log "Configuring UFW (allow OpenSSH + HTTP/HTTPS)"
    ufw --force enable
    ufw default deny incoming
    ufw default allow outgoing
    ufw allow OpenSSH
    ufw allow 80/tcp
    ufw allow 443/tcp
}

configure_mysql() {
    log "MySQL: secure install + create webcamp DB/user"
    cat <<'SQL' | mysql --batch
CREATE DATABASE IF NOT EXISTS webcamp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SQL
    echo "==> Set MySQL user password manually:"
    echo "    mysql> CREATE USER 'webcamp_app'@'localhost' IDENTIFIED BY '<STRONG_PASSWORD>';"
    echo "    mysql> GRANT ALL ON webcamp.* TO 'webcamp_app'@'localhost';"
    echo "    mysql> FLUSH PRIVILEGES;"
}

install_nginx_config() {
    log "Installing Nginx site config (review before enabling SSL)"
    install -m 644 -o root -g root deploy/nginx-webcamp.conf.example /etc/nginx/sites-available/webcamp.conf

    if [[ ! -L /etc/nginx/sites-enabled/webcamp.conf ]]; then
        ln -s /etc/nginx/sites-available/webcamp.conf /etc/nginx/sites-enabled/webcamp.conf
    fi

    rm -f /etc/nginx/sites-enabled/default
    nginx -t
    systemctl reload nginx
}

setup_ssl() {
    log "Requesting Let's Encrypt certificate for $DOMAIN"
    if [[ ! -d /etc/letsencrypt/live/$DOMAIN ]]; then
        certbot --nginx --non-interactive --agree-tos -m "ops@${DOMAIN}" -d "$DOMAIN" --redirect
    else
        log "Certificate already exists for $DOMAIN, skipping"
    fi
}

setup_supervisor() {
    log "Installing supervisor queue worker config"
    install -m 644 -o root -g root deploy/supervisor-webcamp-worker.conf /etc/supervisor/conf.d/webcamp-worker.conf
    supervisorctl reread
    supervisorctl update
}

setup_cron() {
    log "Installing /etc/cron.d/webcamp"
    install -m 644 -o root -g root deploy/cron-webcamp /etc/cron.d/webcamp
    crontab -u "$APP_USER" -l 2>/dev/null || true
}

main() {
    require_root
    apt_update
    install_packages
    create_app_user
    prepare_dirs
    configure_firewall
    configure_mysql
    log "Done. Next steps:"
    echo "  1. Clone repo into $APP_DIR (as $APP_USER) and run deploy/deploy.sh"
    echo "  2. Run install_nginx_config (after deploy.sh has populated public/)"
    echo "  3. Run setup_ssl"
    echo "  4. Run setup_supervisor and setup_cron"
}

main "$@"
