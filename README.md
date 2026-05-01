# WebCamp 2026

Application Laravel 13 pour le concours étudiant **WebCamp 2026** (PTR Niger).
Inscription des candidats, vote public anti-fraude, classement temps quasi-réel,
notifications WhatsApp et back-office d'administration.

## Stack

- **Backend** : Laravel 13 / PHP 8.3+
- **Base de données** : MySQL 8 (SQLite `:memory:` pour les tests)
- **Frontend** : Vite 8 + Tailwind CSS 4 (config CSS-only — pas de `tailwind.config.js`)
- **File d'attente** : `database` (Job + retry)
- **Notifications** : WhatsApp HTTP API
- **Timezone** : `Africa/Niamey` · **Locale** : `fr`

## Démarrage local (Laragon / Windows)

```bash
# 1. Dépendances
composer install
npm install

# 2. Environnement
cp .env.example .env
php artisan key:generate

# 3. Base de données (MySQL local — Laragon par défaut : root / sans mot de passe)
mysql -u root -e "CREATE DATABASE webcamp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan db:seed --class=AdminUsersSeeder   # une seule fois — affiche les mots de passe générés
php artisan db:seed --class=SettingsSeeder

# 4. Lien symbolique pour les uploads publics (photos candidats)
php artisan storage:link

# 5. Démarrage (server + queue + logs + vite en parallèle)
composer dev
```

L'application répond sur `http://localhost:8000` ; Vite sur `http://localhost:5173`.

## Tests

```bash
php artisan test                                 # toute la suite (PHPUnit 12)
php artisan test --filter=ExampleTest            # une classe
php artisan test --testsuite=Unit                # une suite
vendor/bin/pint                                  # format
vendor/bin/pint --test                           # format check
```

`phpunit.xml` force `DB_CONNECTION=sqlite` et `DB_DATABASE=:memory:` — les tests
ne touchent jamais MySQL.

## Structure BMad

- `_bmad-output/planning-artifacts/` — PRD, architecture, epics, stories
- `_bmad-output/implementation-artifacts/` — sorties d'implémentation
- `docs/` — documentation projet
- `_bmad/` — config et scripts BMad (installer-managed)

## Déploiement

Voir `_bmad-output/planning-artifacts/architecture.md` et stories de l'**Epic 7**
(`7.1` → `7.5`) pour la procédure VPS Hetzner / Nginx / PHP-FPM / MySQL /
Supervisor / cron.
