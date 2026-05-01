# Deploy artifacts

| Fichier | Rôle |
|---|---|
| `server-setup.md` | Procédure manuelle de provisioning VPS |
| `server-setup.sh` | Script idempotent de bootstrap système |
| `nginx-webcamp.conf.example` | Vhost Nginx (HTTPS + caching) |
| `php-fpm-webcamp.conf.example` | Pool PHP-FPM dédié |
| `mysql-webcamp.cnf.example` | Tuning MySQL |
| `supervisor-webcamp-worker.conf` | Workers de queue |
| `cron-webcamp` | Schedule Laravel + backups + certbot |
| `deploy.sh` | Script de déploiement (à exécuter en tant que `webcamp`) |
| `smoke.sh` | Tests post-déploiement |
| `webcamp-backup.sh` | Backup DB + photos toutes les 6h |
| `webcamp-backup-sync.sh` | Sync backups vers serveur distant |
| `runbook.md` | Procédures opérationnelles (à imprimer) |

## Premier déploiement

1. `server-setup.md` étape par étape
2. `deploy.sh --no-down` (premier run, pas besoin de maintenance)

## Déploiements suivants

```bash
ssh webcamp@<VPS>
cd /var/www/webcamp
./deploy/deploy.sh
```
