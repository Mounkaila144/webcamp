# WebCamp 2026 — Runbook opérationnel

> Document destiné à l'opérateur d'astreinte pendant la fenêtre critique
> (1ᵉʳ — 12 mai 2026). Mis à jour en continu pendant le sprint.

## Contacts d'astreinte

- **Mounkaila** (tech lead) — +227 70 21 21 12 / WhatsApp
- **PTR Niger** (sponsor) — +227 70 21 21 12
- **Dev1 / Dev2** (à compléter avant Jour 7)

## Connexions

```bash
ssh webcamp@<VPS_IP>          # utilisateur applicatif
sudo -i                       # tout ce qui touche système
cd /var/www/webcamp           # racine app
php artisan tinker            # console interactive
```

## Vérification santé rapide

```bash
curl -I https://webcamp.ptrniger.com/up                # 200 attendu
sudo systemctl status nginx php8.3-fpm mysql           # active (running)
sudo supervisorctl status webcamp-queue:*              # RUNNING attendu
df -h                                                  # disk space
free -h                                                # mémoire
```

## Démarrage / arrêt services

```bash
sudo systemctl start|stop|restart nginx
sudo systemctl reload php8.3-fpm
sudo supervisorctl start|stop|restart 'webcamp-queue:*'
```

## Mode maintenance

```bash
# Activer maintenance avec accès secret
php artisan down --refresh=15 --secret="bypass-secret-token"
# accès admin pendant maintenance : https://webcamp.ptrniger.com?secret=bypass-secret-token

# Désactiver
php artisan up
```

## Bloquer une IP suspecte

```php
# tinker
\App\Models\BlockedIp::create([
    'ip_hash'    => hash_hmac('sha256', '203.0.113.42', config('app.key')),
    'reason'     => 'fraud manuel — Mounkaila',
    'expires_at' => now()->addDay(),
]);
```

Et côté Cloudflare WAF, créer une règle « Block » pour cette IP / pays si
nécessaire.

## Restaurer un vote supprimé par erreur

```php
$vote = \App\Models\Vote::find(123);
$vote->forceFill([
    'status' => \App\Models\Vote::STATUS_VALID,
    'removal_reason' => null,
    'removed_by_admin_id' => null,
    'removed_at' => null,
])->save();
$vote->candidate->increment('votes_count');
\Illuminate\Support\Facades\Cache::forget('leaderboard:top:50');
```

## Restaurer un backup DB

```bash
# Lister les backups
ls -1t /var/backups/webcamp/webcamp-db-*.sql.gz

# Restaurer
zcat /var/backups/webcamp/webcamp-db-20260507-180000.sql.gz | mysql webcamp

# Forcer migrations si schéma a changé
php artisan migrate --force
```

## Tail des logs critiques

```bash
sudo tail -f /var/log/nginx/webcamp-access.log /var/log/nginx/webcamp-error.log
sudo tail -f /var/log/webcamp/queue-worker.log
sudo tail -f /var/www/webcamp/storage/logs/laravel.log
sudo tail -f /var/www/webcamp/storage/logs/whatsapp-$(date +%Y-%m-%d).log
sudo tail -f /var/www/webcamp/storage/logs/audit-$(date +%Y-%m-%d).log
```

## Métriques à surveiller (toutes les 30 min)

```sql
-- Inscriptions / heure
SELECT COUNT(*) FROM candidates WHERE created_at > NOW() - INTERVAL 1 HOUR;

-- Votes / minute
SELECT COUNT(*) FROM votes WHERE status='valid' AND created_at > NOW() - INTERVAL 1 MINUTE;

-- Failed jobs
SELECT COUNT(*) FROM failed_jobs;

-- Taux de duplicate
SELECT status, COUNT(*) FROM votes WHERE created_at > NOW() - INTERVAL 1 HOUR GROUP BY status;
```

## Plan B WhatsApp indisponible

1. Vérifier l'état :
   ```bash
   php artisan tinker
   >>> app(\App\Services\Settings\SettingsRepository::class)->get('whatsapp.status')
   ```
2. Si `down` :
   - Vérifier l'API WhatsApp PTR Niger (`curl -I $WHATSAPP_ENDPOINT`).
   - Si serveur HS, activer **kill switch** : `WHATSAPP_KILL_SWITCH=true` dans `.env` puis `php artisan config:clear`.
   - Les jobs en `failed_jobs` seront rejouables après retour service :
     ```bash
     php artisan queue:retry all
     ```

## Retirer un candidat publiquement signalé en urgence

```bash
php artisan tinker
>>> $c = \App\Models\Candidate::where('slug', 'prenom-nom')->first();
>>> $c->update(['status' => 'rejected', 'rejected_reason' => 'Signalement urgence']);
>>> Cache::forget('leaderboard:top:50');
```

## Et si tout va mal ?

1. Activer maintenance avec un message rassurant.
2. Notifier PTR Niger (Mounkaila + sponsor).
3. Diagnostiquer avec les logs ci-dessus.
4. Si la DB est compromise : restaurer le dernier backup (perte max 6h).
5. Si le VPS est inaccessible : Hetzner console + reboot. Cloudflare reroute vers une page « concours suspendu temporairement, suivez @ptrniger ».
6. Imprimer ce runbook en PDF avant l'événement (sauvegarde papier).

## Tests de bascule maintenance — checklist

- [ ] `php artisan down --secret=test` → site retourne 503
- [ ] Page maintenance lisible (logo + texte)
- [ ] `?secret=test` permet l'accès admin
- [ ] `php artisan up` → site rétabli en < 5s
