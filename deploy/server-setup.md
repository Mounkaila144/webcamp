# Setup serveur initial — WebCamp 2026

> Procédure pas à pas pour provisionner le VPS Hetzner depuis zéro.
> Cible : Ubuntu 24.04 LTS, 4 GB RAM, 80 GB SSD.

## 0. Pré-requis

- VPS fraîchement provisionné, accès root par SSH.
- DNS `webcamp.ptrniger.com` pointant sur l'IP du VPS (Cloudflare proxy).
- Clé SSH personnelle ajoutée au VPS.

## 1. Mise à jour + paquets de base

```bash
ssh root@<VPS_IP>
apt update && apt -y upgrade
```

## 2. Exécuter le script de setup

```bash
git clone https://github.com/<org>/webcamp.git /tmp/webcamp
cd /tmp/webcamp
sudo bash deploy/server-setup.sh
```

Le script installe : Nginx, MySQL 8, PHP 8.3 (fpm + extensions), Composer, Node 20, Supervisor, certbot, ufw, fail2ban.

## 3. MySQL — utilisateur applicatif

```bash
sudo mysql_secure_installation
sudo mysql
```

```sql
CREATE USER 'webcamp_app'@'localhost' IDENTIFIED BY '<STRONG_PASSWORD>';
GRANT ALL PRIVILEGES ON webcamp.* TO 'webcamp_app'@'localhost';
FLUSH PRIVILEGES;
```

Stocker `<STRONG_PASSWORD>` dans `~webcamp/.env` et `~webcamp/.my.cnf` (utilisé par les scripts de backup) :

```ini
# /home/webcamp/.my.cnf
[client]
user = webcamp_app
password = <STRONG_PASSWORD>
```

```bash
chmod 600 /home/webcamp/.my.cnf
chown webcamp:webcamp /home/webcamp/.my.cnf
```

## 4. Cloner l'app

```bash
sudo -u webcamp -i
git clone https://github.com/<org>/webcamp.git /var/www/webcamp
cd /var/www/webcamp
cp .env.example .env
nano .env   # configurer DB + WHATSAPP_* + APP_KEY
```

## 5. Premier déploiement

```bash
cd /var/www/webcamp
./deploy/deploy.sh --no-down   # premier deploy : pas besoin de maintenance
```

## 6. Nginx + SSL

```bash
sudo install -m 644 deploy/nginx-webcamp.conf.example /etc/nginx/sites-available/webcamp.conf
sudo ln -sf /etc/nginx/sites-available/webcamp.conf /etc/nginx/sites-enabled/webcamp.conf
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx

sudo certbot --nginx -d webcamp.ptrniger.com --redirect -m ops@ptrniger.com --agree-tos
```

## 7. PHP-FPM pool dédié

```bash
sudo install -m 644 deploy/php-fpm-webcamp.conf.example /etc/php/8.3/fpm/pool.d/webcamp.conf
sudo systemctl reload php8.3-fpm
```

## 8. Supervisor + cron

```bash
sudo install -m 644 deploy/supervisor-webcamp-worker.conf /etc/supervisor/conf.d/webcamp-worker.conf
sudo install -m 644 deploy/cron-webcamp /etc/cron.d/webcamp
sudo install -m 755 deploy/webcamp-backup.sh /usr/local/bin/webcamp-backup.sh
sudo install -m 755 deploy/webcamp-backup-sync.sh /usr/local/bin/webcamp-backup-sync.sh

sudo supervisorctl reread && sudo supervisorctl update
sudo supervisorctl status
```

## 9. Cloudflare

- Mode proxy : ON (orange cloud).
- SSL : Full (Strict).
- Always Use HTTPS : ON.
- Auto Minify : OFF (Vite gère déjà).
- WAF : règle de challenge sur `/p/*/vote` si trafic anormal.

## 10. Smoke

```bash
./deploy/smoke.sh
```

## 11. Seed admins (une seule fois)

```bash
sudo -u webcamp -i
cd /var/www/webcamp
php artisan db:seed --class=AdminUsersSeeder   # affiche les mots de passe générés — noter !
php artisan db:seed --class=SettingsSeeder
```
