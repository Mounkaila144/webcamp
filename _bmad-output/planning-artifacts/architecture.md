---
stepsCompleted:
  - yolo-architecture-complete
inputDocuments:
  - _bmad-output/planning-artifacts/product-brief-webcamp.md
  - _bmad-output/planning-artifacts/prd.md
workflowType: architecture
projectName: WebCamp 2026
mode: yolo
---

# Architecture Technique — WebCamp 2026

**Auteur :** Mary (Business Analyst BMad), pour Mounkaila / PTR Niger
**Date :** 2026-04-30
**Mode :** YOLO — décisions tranchées, hypothèses documentées
**Statut :** V1 — prêt pour le découpage en epics/stories

---

## Table des matières

1. [Vue d'ensemble système](#vue-densemble-système)
2. [Stack technique justifiée](#stack-technique-justifiée)
3. [Architecture serveur](#architecture-serveur)
4. [Structure du code Laravel](#structure-du-code-laravel)
5. [Schéma de base de données](#schéma-de-base-de-données)
6. [Routes & middlewares](#routes--middlewares)
7. [Services métier](#services-métier)
8. [Stratégie de cache](#stratégie-de-cache)
9. [Stratégie de queue](#stratégie-de-queue)
10. [Sécurité](#sécurité)
11. [Anti-fraude votes — algorithme détaillé](#anti-fraude-votes--algorithme-détaillé)
12. [Configuration serveur (Nginx, PHP-FPM, MySQL)](#configuration-serveur-nginx-php-fpm-mysql)
13. [Variables d'environnement (.env.production)](#variables-denvironnement-envproduction)
14. [Stratégie de logs](#stratégie-de-logs)
15. [Stratégie de tests](#stratégie-de-tests)
16. [Procédure de déploiement](#procédure-de-déploiement)
17. [Backup & restauration](#backup--restauration)
18. [Runbook opérationnel](#runbook-opérationnel)
19. [Plan B WhatsApp indisponible](#plan-b-whatsapp-indisponible)
20. [Hypothèses ouvertes](#hypothèses-ouvertes)

---

## Vue d'ensemble système

```
                     ┌─────────────────────────────────────┐
                     │     Étudiants & Visiteurs           │
                     │  (smartphones via WhatsApp)         │
                     └────────────┬────────────────────────┘
                                  │ HTTPS
                                  ▼
                     ┌─────────────────────────────────────┐
                     │        Cloudflare (gratuit)         │
                     │  - DNS                              │
                     │  - Cache HTTP                       │
                     │  - DDoS / WAF basique               │
                     │  - Rate limiting edge               │
                     └────────────┬────────────────────────┘
                                  │ HTTPS (Origin Pull)
                                  ▼
        ┌────────────────────────────────────────────────────┐
        │          VPS Linux (Ubuntu 24.04 LTS)              │
        │                                                    │
        │   ┌──────────┐    ┌──────────────┐   ┌─────────┐   │
        │   │  Nginx   │───▶│  PHP-FPM 8.3 │──▶│ Laravel │   │
        │   │  :443    │    │  (workers)   │   │   13    │   │
        │   └──────────┘    └──────────────┘   └────┬────┘   │
        │        │                                  │        │
        │        ▼                                  ▼        │
        │   ┌──────────┐                  ┌──────────────┐   │
        │   │  Static  │                  │   MySQL 8.0  │   │
        │   │  files   │                  │  (local)     │   │
        │   └──────────┘                  └──────────────┘   │
        │                                                    │
        │   ┌──────────────────┐    ┌────────────────────┐   │
        │   │  Queue Worker    │    │   Cron (artisan    │   │
        │   │  (supervisor)    │    │   schedule:run)    │   │
        │   └────────┬─────────┘    └────────┬───────────┘   │
        │            │                       │               │
        │            ▼                       ▼               │
        │   ┌──────────────────────────────────────┐         │
        │   │  Storage local                       │         │
        │   │  /var/www/webcamp/storage/           │         │
        │   │   ├── app/public/profiles/  (photos) │         │
        │   │   ├── app/exports/   (CSV admin)     │         │
        │   │   └── logs/                          │         │
        │   └──────────────────────────────────────┘         │
        └────────────────────────────────────────────────────┘
                                  │
                                  │ HTTP API (Guzzle)
                                  ▼
                     ┌─────────────────────────────────────┐
                     │   Serveur WhatsApp PTR Niger        │
                     │   (existant, externe)               │
                     │   POST /send-message                │
                     └─────────────────────────────────────┘
```

**Flux utilisateurs principaux :**

- **Inscription** : visiteur → Cloudflare → Nginx → Laravel (`RegistrationController`) → MySQL (table `candidates`) → Job WhatsApp asynchrone → réponse de confirmation à l'utilisateur.
- **Vote** : visiteur → Cloudflare (rate limit edge) → Nginx → Laravel (`VoteController`) → `AntiFraudService` → MySQL (table `votes`) → mise à jour cache leaderboard.
- **Admin** : admin authentifié → Nginx → Laravel (panel `/admin/*`) → MySQL → audit log → notifications WhatsApp via job.

---

## Stack technique justifiée

| Couche | Technologie | Justification |
|--------|-------------|---------------|
| OS | Ubuntu 24.04 LTS | Standard, support sécurité jusqu'en 2034, écosystème Laravel mature |
| Serveur web | Nginx 1.24+ | Performance statique + reverse proxy vers PHP-FPM, configuration éprouvée |
| Runtime | PHP 8.3 + PHP-FPM | Aligné avec `composer.json` du repo, JIT activable, OPcache |
| Framework | Laravel 13 | Stack du repo existant, productivité maximale en 9 jours |
| Base de données | MySQL 8.0 | Décision commanditaire, performance suffisante pour la charge V1, JSON natif |
| Cache & sessions | Driver `database` | Pas de Redis V1 — moins d'ops, charge gérable sur MySQL local |
| Queue | Driver `database` | Pareil, simplicité ; Redis évalué en Phase 2 si croissance |
| Front bundling | Vite 8 + Tailwind 4 | Présent dans le repo, HMR rapide en dev, build optimisé en prod |
| JS interactif | Alpine.js 3 + `fetch` | Léger (~15 KB gzip), suffisant pour compteur, polling, animations |
| TLS | Let's Encrypt (certbot) | Gratuit, automatisé, renouvellement cron |
| CDN/WAF | Cloudflare gratuit | DNS + cache + protection basique sans coût |
| Observabilité | Laravel logs + Plausible | Plausible Cloud (~9 €/mois) ou GA4 gratuit — au choix opérationnel |
| Notifications | WhatsApp via HTTP API | Canal unique décidé par le commanditaire — `WhatsAppNotifier` service |

**Ce qu'on N'utilise PAS et pourquoi :**

- ❌ **Vue/React/Inertia** : surcharge inutile pour 7-8 pages MPA.
- ❌ **Redis** : un stack additionnel à opérer en 9 jours, MySQL suffit en V1.
- ❌ **S3** : photos < 80 KB × ~500 candidats = ~40 MB, le disque local gère sans problème.
- ❌ **Email transactionnel** : décision produit, WhatsApp couvre tous les usages.
- ❌ **Docker/Kubernetes** : overhead opérationnel injustifié pour une plateforme événementielle saisonnière.
- ❌ **Forge/Ploi** : déploiement manuel demandé par le commanditaire.

---

## Architecture serveur

### Composants installés sur le VPS

```
/var/www/webcamp/                ← code Laravel (utilisateur déploiement: webcamp)
/etc/nginx/sites-available/webcamp.ptrniger.com.conf
/etc/php/8.3/fpm/pool.d/webcamp.conf
/etc/mysql/                      ← MySQL 8.0 local
/etc/supervisor/conf.d/webcamp-worker.conf  ← supervise queue:work
/etc/cron.d/webcamp              ← schedule:run + backups
/etc/letsencrypt/live/webcamp.ptrniger.com/  ← certificats TLS
```

### Topologie processus

```
nginx (root → www-data)
  │
  └── PHP-FPM pool "webcamp" (user: webcamp)
       └── workers dynamiques (max=20, start=4, min=2, max_spare=8)

supervisord
  └── queue:work (user: webcamp, autorestart=true, 2 workers)

cron (root)
  ├── * * * * * php artisan schedule:run
  ├── 0 */6 * * * /usr/local/bin/webcamp-backup.sh
  └── 0 3 * * 0 certbot renew --quiet
```

### Dimensionnement minimum recommandé

| Ressource | Minimum | Recommandé | Pour 500 inscrits / 50K votes |
|-----------|---------|------------|-------------------------------|
| CPU | 2 vCPU | 4 vCPU | 4 vCPU largement suffisant |
| RAM | 4 Go | 8 Go | 8 Go avec marge pour MySQL InnoDB buffer |
| Disque | 40 Go SSD | 80 Go SSD | inclut OS + DB + photos + logs + backups locaux |
| Réseau | 1 Gbps | 1 Gbps | trafic concentré 8-10 mai |

VPS conseillé : **Hetzner CX22** (2 vCPU / 4 Go / 40 Go) à ~5 €/mois — passer à **CX32** (4 vCPU / 8 Go) si budget le permet.

---

## Structure du code Laravel

```
app/
├── Console/
│   └── Kernel.php                       (artisan schedule)
├── Http/
│   ├── Controllers/
│   │   ├── LandingController.php
│   │   ├── RegistrationController.php   (FR8-FR14)
│   │   ├── ProfileController.php        (FR15-FR20)
│   │   ├── VoteController.php           (FR21-FR25)
│   │   ├── RankingController.php        (FR26-FR30)
│   │   ├── ProfileRecoveryController.php (FR31-FR33)
│   │   ├── PageController.php           (FR34-FR37 — formations, conditions, politique, mentions)
│   │   └── Admin/
│   │       ├── AuthController.php       (FR38)
│   │       ├── DashboardController.php
│   │       ├── CandidateController.php  (FR39-FR41)
│   │       ├── ModerationController.php (FR40, FR42)
│   │       ├── ExportController.php     (FR43)
│   │       └── VoteAuditController.php  (FR44)
│   ├── Middleware/
│   │   ├── AdminAuth.php
│   │   ├── ConditionalCaptcha.php
│   │   └── EnforceHttps.php
│   ├── Requests/
│   │   ├── RegisterCandidateRequest.php
│   │   ├── VoteRequest.php
│   │   ├── AdminLoginRequest.php
│   │   └── RecoverProfileRequest.php
│   └── Resources/
│       └── LeaderboardResource.php      (JSON pour polling)
├── Models/
│   ├── Candidate.php
│   ├── Vote.php
│   ├── AdminUser.php
│   ├── AuditLog.php
│   ├── Setting.php
│   └── BlockedIp.php
├── Services/
│   ├── Registration/RegistrationService.php
│   ├── Voting/VotingService.php
│   ├── Voting/AntiFraudService.php
│   ├── Voting/RankingService.php
│   ├── Notifications/WhatsAppNotifier.php
│   ├── Notifications/Contracts/Notifier.php
│   ├── Photo/PhotoStorageService.php
│   └── Audit/AuditLogger.php
├── Jobs/
│   ├── SendWhatsAppNotification.php
│   ├── ResizeProfilePhoto.php
│   └── GenerateCsvExport.php
├── Notifications/
│   ├── CandidateRegistered.php
│   ├── CandidateValidated.php
│   ├── CandidateRejected.php
│   ├── PhotoRequestedAgain.php
│   └── ContestReminderD1.php
├── Policies/
│   └── AdminPolicy.php
├── Providers/
│   ├── AppServiceProvider.php
│   └── AuthServiceProvider.php
└── Support/
    ├── Slug.php                         (génération slug candidat unique)
    ├── PhoneNumberNiger.php             (validation +227 / 6/7/8/9 + 7 chiffres)
    └── Fingerprint.php                  (empreinte navigateur basique)

resources/
├── css/app.css
├── js/
│   ├── app.js                           (Alpine.js bootstrap)
│   ├── leaderboard-poller.js
│   └── share-buttons.js
└── views/
    ├── layouts/
    │   ├── public.blade.php
    │   └── admin.blade.php
    ├── landing.blade.php
    ├── registration/
    │   ├── form.blade.php
    │   └── confirmation.blade.php
    ├── profile/
    │   ├── show.blade.php
    │   └── recover.blade.php
    ├── ranking/
    │   └── index.blade.php
    ├── pages/
    │   ├── formations.blade.php
    │   ├── conditions.blade.php
    │   ├── politique.blade.php
    │   └── mentions.blade.php
    └── admin/
        ├── login.blade.php
        ├── dashboard.blade.php
        ├── candidates/
        ├── moderation/
        └── audit/

routes/
├── web.php                              (routes publiques + admin)
└── console.php                          (commandes custom artisan)

database/
├── migrations/
│   ├── 2026_05_01_000001_create_candidates_table.php
│   ├── 2026_05_01_000002_create_votes_table.php
│   ├── 2026_05_01_000003_create_admin_users_table.php
│   ├── 2026_05_01_000004_create_audit_logs_table.php
│   ├── 2026_05_01_000005_create_blocked_ips_table.php
│   ├── 2026_05_01_000006_create_settings_table.php
│   ├── 2026_05_01_000007_create_sessions_table.php
│   ├── 2026_05_01_000008_create_jobs_table.php
│   ├── 2026_05_01_000009_create_failed_jobs_table.php
│   └── 2026_05_01_000010_create_admin_password_resets_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── AdminUsersSeeder.php             (5 admins PTR Niger)
    └── SettingsSeeder.php

deploy/
├── deploy.sh                            (script versionné)
├── runbook.md                           (procédures opérationnelles)
└── nginx-webcamp.conf.example
```

---

## Schéma de base de données

Charset : `utf8mb4`, collation : `utf8mb4_unicode_ci`. Moteur : InnoDB.

### Table `candidates` (FR8-FR14)

| Colonne | Type | Contraintes | Index | Notes |
|---------|------|-------------|-------|-------|
| `id` | BIGINT UNSIGNED AI | PK | — | — |
| `slug` | VARCHAR(80) | NOT NULL UNIQUE | UNIQUE | URL profil `/p/{slug}`, généré depuis nom+suffixe si collision |
| `first_name` | VARCHAR(60) | NOT NULL | — | — |
| `last_name` | VARCHAR(60) | NOT NULL | — | — |
| `email` | VARCHAR(120) | NOT NULL UNIQUE | UNIQUE | format validé |
| `phone` | VARCHAR(20) | NOT NULL UNIQUE | UNIQUE | format Niger normalisé E.164 (`+22790xxxxxx`) |
| `university` | VARCHAR(120) | NOT NULL | INDEX | dropdown libre + saisie |
| `study_level` | VARCHAR(40) | NOT NULL | — | L1, L2, L3, M1, M2, autre |
| `photo_path` | VARCHAR(255) | NOT NULL | — | chemin relatif `profiles/{id}.webp` |
| `status` | ENUM('pending','validated','rejected') | DEFAULT 'pending' | INDEX | FR40 |
| `rejected_reason` | TEXT | NULL | — | motif si rejet |
| `votes_count` | INT UNSIGNED | DEFAULT 0 | INDEX | dénormalisé pour ranking, mis à jour par trigger ou service |
| `consent_terms` | BOOLEAN | NOT NULL | — | FR9 |
| `consent_image_rights` | BOOLEAN | NOT NULL | — | droit à l'image |
| `created_at` | TIMESTAMP | NOT NULL | INDEX | — |
| `updated_at` | TIMESTAMP | NOT NULL | — | — |

Index composé recommandé : `(status, votes_count DESC)` pour le leaderboard FR26-FR30.

### Table `votes` (FR21-FR25)

| Colonne | Type | Contraintes | Index | Notes |
|---------|------|-------------|-------|-------|
| `id` | BIGINT UNSIGNED AI | PK | — | — |
| `candidate_id` | BIGINT UNSIGNED | NOT NULL FK→candidates(id) ON DELETE CASCADE | INDEX | — |
| `voter_ip` | VARCHAR(45) | NOT NULL | — | IPv4/IPv6 hashée (SHA-256 + salt) pour réduire risque RGPD |
| `voter_fingerprint` | VARCHAR(64) | NULL | — | Hash empreinte navigateur basique |
| `user_agent_hash` | VARCHAR(64) | NULL | — | Pour détection bots |
| `status` | ENUM('valid','duplicate','rejected','removed') | DEFAULT 'valid' | INDEX | FR22, FR42 |
| `removal_reason` | VARCHAR(200) | NULL | — | si admin supprime |
| `removed_by_admin_id` | BIGINT UNSIGNED | NULL FK→admin_users(id) | — | traçabilité |
| `removed_at` | TIMESTAMP | NULL | — | — |
| `created_at` | TIMESTAMP | NOT NULL | INDEX | timestamp clé pour fenêtre 24h |

Index composé critique anti-fraude : `(candidate_id, voter_ip, created_at)` — utilisé par `AntiFraudService::canVote()`.
Index pour audit : `(status, created_at)`.

### Table `admin_users` (FR38, 5 admins)

| Colonne | Type | Contraintes | Index | Notes |
|---------|------|-------------|-------|-------|
| `id` | BIGINT UNSIGNED AI | PK | — | — |
| `name` | VARCHAR(80) | NOT NULL | — | — |
| `email` | VARCHAR(120) | NOT NULL UNIQUE | UNIQUE | login |
| `password` | VARCHAR(255) | NOT NULL | — | bcrypt cost 12 |
| `role` | ENUM('superadmin','admin','operator') | DEFAULT 'admin' | — | superadmin = peut gérer admins |
| `last_login_at` | TIMESTAMP | NULL | — | — |
| `last_login_ip` | VARCHAR(45) | NULL | — | — |
| `is_active` | BOOLEAN | DEFAULT TRUE | — | — |
| `remember_token` | VARCHAR(100) | NULL | — | Laravel default |
| `created_at` | TIMESTAMP | — | — | — |
| `updated_at` | TIMESTAMP | — | — | — |

Seeder initial : 5 admins (Aïcha + 4 autres) avec mots de passe générés et envoyés par WhatsApp via le superadmin.

### Table `audit_logs` (FR45)

| Colonne | Type | Contraintes | Index | Notes |
|---------|------|-------------|-------|-------|
| `id` | BIGINT UNSIGNED AI | PK | — | — |
| `admin_id` | BIGINT UNSIGNED | NULL FK→admin_users(id) | INDEX | NULL si action système |
| `action` | VARCHAR(80) | NOT NULL | INDEX | ex. `candidate.validated`, `vote.removed`, `candidate.rejected` |
| `subject_type` | VARCHAR(60) | NULL | — | `Candidate`, `Vote`, `AdminUser` |
| `subject_id` | BIGINT UNSIGNED | NULL | INDEX | id de la cible |
| `payload` | JSON | NULL | — | détail de l'action (avant/après) |
| `ip_address` | VARCHAR(45) | NULL | — | — |
| `created_at` | TIMESTAMP | NOT NULL | INDEX | jamais modifié |

**Append-only** : aucune route Laravel ne fait `update` ni `delete` sur cette table. Garantie applicative + commentaire SQL.

### Table `blocked_ips` (NFR-S, FR47)

| Colonne | Type | Contraintes | Index | Notes |
|---------|------|-------------|-------|-------|
| `id` | BIGINT UNSIGNED AI | PK | — | — |
| `ip_hash` | VARCHAR(64) | NOT NULL UNIQUE | UNIQUE | SHA-256 + salt |
| `reason` | VARCHAR(200) | NOT NULL | — | — |
| `blocked_by_admin_id` | BIGINT UNSIGNED | NULL FK→admin_users(id) | — | — |
| `expires_at` | TIMESTAMP | NULL | INDEX | NULL = permanent |
| `created_at` | TIMESTAMP | NOT NULL | — | — |

### Table `settings` (config dynamique)

Clé/valeur simple pour : date d'ouverture inscriptions, captcha actif, fenêtre votes, plafond inscriptions, message WhatsApp templates.

| Colonne | Type | Notes |
|---------|------|-------|
| `key` | VARCHAR(80) PK | ex. `registrations_open`, `captcha_threshold` |
| `value` | TEXT | JSON encodé |
| `updated_at` | TIMESTAMP | — |

### Tables Laravel standards

- `sessions` (driver database)
- `jobs` (queue database driver)
- `failed_jobs` (queue échecs)
- `admin_password_resets` (récupération mot de passe admin uniquement — pas pour candidats)
- `cache` (driver database)

---

## Routes & middlewares

### `routes/web.php`

```php
use App\Http\Controllers\{
    LandingController, RegistrationController, ProfileController,
    VoteController, RankingController, ProfileRecoveryController, PageController
};
use App\Http\Controllers\Admin;

// === Public (pas d'auth, throttle léger) ===
Route::middleware(['web', 'throttle:60,1'])->group(function () {
    Route::get('/', [LandingController::class, 'show'])->name('landing');

    // Inscription (FR8-FR14)
    Route::get('/inscription', [RegistrationController::class, 'create'])->name('registration.create');
    Route::post('/inscription', [RegistrationController::class, 'store'])
        ->middleware('throttle:5,10')        // 5 inscriptions / 10 min / IP
        ->name('registration.store');

    // Profil candidat public (FR15-FR20)
    Route::get('/p/{candidate:slug}', [ProfileController::class, 'show'])->name('profile.show');

    // Vote (FR21-FR25) — limité fortement
    Route::post('/p/{candidate:slug}/vote', [VoteController::class, 'store'])
        ->middleware(['throttle:30,1', 'conditional.captcha'])
        ->name('profile.vote');

    // Endpoint JSON pour polling compteur + leaderboard (cache 30s)
    Route::get('/api/profile/{candidate:slug}/count', [ProfileController::class, 'countJson'])
        ->name('profile.count');
    Route::get('/api/leaderboard', [RankingController::class, 'json'])
        ->name('ranking.json');

    // Classement (FR26-FR30)
    Route::get('/classement', [RankingController::class, 'index'])->name('ranking.index');

    // Récupération profil (FR31-FR33)
    Route::get('/recuperer', [ProfileRecoveryController::class, 'create'])->name('recovery.create');
    Route::post('/recuperer', [ProfileRecoveryController::class, 'store'])
        ->middleware('throttle:3,10')
        ->name('recovery.store');

    // Pages institutionnelles (FR34-FR37)
    Route::get('/formations', [PageController::class, 'formations'])->name('pages.formations');
    Route::get('/conditions', [PageController::class, 'conditions'])->name('pages.conditions');
    Route::get('/politique', [PageController::class, 'politique'])->name('pages.politique');
    Route::get('/mentions', [PageController::class, 'mentions'])->name('pages.mentions');

    // Health check
    Route::get('/up', fn() => response('OK', 200));
});

// === Admin (auth obligatoire) ===
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['web', 'guest:admin'])->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');
    });

    Route::middleware(['web', 'auth:admin', 'admin'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'destroy'])->name('logout');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/candidats', [Admin\CandidateController::class, 'index'])->name('candidates.index');
        Route::get('/candidats/{candidate}', [Admin\CandidateController::class, 'show'])->name('candidates.show');

        Route::post('/candidats/{candidate}/valider', [Admin\ModerationController::class, 'validate'])->name('moderation.validate');
        Route::post('/candidats/{candidate}/rejeter', [Admin\ModerationController::class, 'reject'])->name('moderation.reject');
        Route::post('/candidats/{candidate}/redemander-photo', [Admin\ModerationController::class, 'requestPhoto'])->name('moderation.request-photo');
        Route::post('/candidats/valider-en-lot', [Admin\ModerationController::class, 'bulkValidate'])->name('moderation.bulk');

        Route::get('/votes/audit', [Admin\VoteAuditController::class, 'index'])->name('votes.audit');
        Route::post('/votes/{vote}/supprimer', [Admin\VoteAuditController::class, 'remove'])->name('votes.remove');
        Route::post('/votes/{vote}/restaurer', [Admin\VoteAuditController::class, 'restore'])->name('votes.restore');

        Route::get('/export/csv', [Admin\ExportController::class, 'csv'])->name('export.csv');
        Route::post('/maintenance', [Admin\DashboardController::class, 'toggleMaintenance'])->name('maintenance.toggle');
    });
});
```

### Middlewares custom

- `EnforceHttps` : redirige HTTP→HTTPS (sauf `/up` pour healthcheck infra).
- `AdminAuth` : vérifie auth + statut `is_active`, log dernière connexion.
- `ConditionalCaptcha` : déclenche un captcha (Cloudflare Turnstile, ou hCaptcha) si `AntiFraudService` détecte un risque sur cette IP.

### Guard Laravel `admin`

Configurer dans `config/auth.php` :

```php
'guards' => [
    'web'   => ['driver' => 'session', 'provider' => 'candidates_disabled'], // non utilisé V1
    'admin' => ['driver' => 'session', 'provider' => 'admin_users'],
],
'providers' => [
    'admin_users' => [
        'driver' => 'eloquent',
        'model'  => App\Models\AdminUser::class,
    ],
],
```

---

## Services métier

### `RegistrationService` (FR8-FR14)

```php
class RegistrationService {
    public function __construct(
        private readonly PhotoStorageService $photos,
        private readonly Notifier $notifier,
        private readonly AuditLogger $audit,
    ) {}

    public function register(RegisterCandidateRequest $request): Candidate {
        return DB::transaction(function () use ($request) {
            $candidate = Candidate::create([
                'slug'                 => Slug::generateUnique($request->first_name, $request->last_name),
                'first_name'           => $request->first_name,
                'last_name'            => $request->last_name,
                'email'                => Str::lower($request->email),
                'phone'                => PhoneNumberNiger::normalize($request->phone),
                'university'           => $request->university,
                'study_level'          => $request->study_level,
                'photo_path'           => $this->photos->storeRaw($request->file('photo'), 'profiles'),
                'consent_terms'        => true,
                'consent_image_rights' => true,
            ]);

            // Asynchrone : redimensionnement photo + notification WhatsApp
            ResizeProfilePhoto::dispatch($candidate);
            SendWhatsAppNotification::dispatch(new CandidateRegistered($candidate));

            $this->audit->log('candidate.registered', $candidate);

            return $candidate;
        });
    }
}
```

### `VotingService` + `AntiFraudService` (FR21-FR25)

Voir section [Anti-fraude votes — algorithme détaillé](#anti-fraude-votes--algorithme-détaillé).

```php
class VotingService {
    public function __construct(
        private readonly AntiFraudService $antiFraud,
        private readonly AuditLogger $audit,
    ) {}

    public function vote(Candidate $candidate, Request $request): VoteResult {
        $ip = $request->ip();
        $fingerprint = Fingerprint::compute($request);

        $decision = $this->antiFraud->evaluate($candidate, $ip, $fingerprint, $request);

        $vote = Vote::create([
            'candidate_id'      => $candidate->id,
            'voter_ip'          => hash_hmac('sha256', $ip, config('app.key')),
            'voter_fingerprint' => $fingerprint,
            'user_agent_hash'   => hash('sha256', $request->userAgent() ?? ''),
            'status'            => $decision->status, // valid|duplicate|rejected
        ]);

        if ($decision->status === 'valid') {
            $candidate->increment('votes_count');
            Cache::tags(['leaderboard', "candidate:{$candidate->id}"])->flush();
        }

        $this->audit->log("vote.{$decision->status}", $candidate, ['vote_id' => $vote->id]);

        return new VoteResult($decision->status, $candidate->fresh()->votes_count, $decision->message);
    }
}
```

### `RankingService` (FR26-FR30)

```php
class RankingService {
    private const CACHE_KEY = 'leaderboard:top';
    private const CACHE_TTL = 30; // secondes

    public function topCandidates(int $limit = 50): Collection {
        return Cache::remember(self::CACHE_KEY . ":{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Candidate::query()
                ->where('status', 'validated')
                ->orderByDesc('votes_count')
                ->orderBy('created_at')
                ->take($limit)
                ->get(['id', 'slug', 'first_name', 'last_name', 'university', 'photo_path', 'votes_count']);
        });
    }

    public function aroundCandidate(Candidate $c, int $window = 3): Collection {
        $rank = $this->rankOf($c);
        return Candidate::query()
            ->where('status', 'validated')
            ->orderByDesc('votes_count')
            ->skip(max(0, $rank - $window - 1))
            ->take($window * 2 + 1)
            ->get();
    }
}
```

### `WhatsAppNotifier` — service abstrait

Contract `Notifier` permet de mocker en tests, et de basculer si nécessaire.

```php
interface Notifier {
    public function send(NotificationMessage $message): NotifierResult;
}

class WhatsAppNotifier implements Notifier {
    public function __construct(
        private readonly HttpClient $http,
        private readonly LoggerInterface $logger,
    ) {}

    public function send(NotificationMessage $message): NotifierResult {
        try {
            $response = $this->http->post(config('services.whatsapp.endpoint'), [
                'json' => [
                    'phone'   => PhoneNumberNiger::normalize($message->recipient),
                    'message' => $message->body,
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . config('services.whatsapp.token'),
                ],
                'timeout' => 8.0,
            ]);

            return NotifierResult::success($response->getStatusCode());
        } catch (\Throwable $e) {
            $this->logger->warning('WhatsApp delivery failed', [
                'recipient' => $message->recipient,
                'reason'    => $e->getMessage(),
            ]);
            throw $e; // déclenche retry du Job
        }
    }
}
```

Job `SendWhatsAppNotification` : 3 tentatives (backoff 30s, 2min, 10min) ; échec final → `failed_jobs` + alerte admin.

### `PhotoStorageService`

- Upload original sur disk `local` (hors public).
- Job `ResizeProfilePhoto` : redimensionne avec Intervention Image en 400×400 WebP, place sur `storage/app/public/profiles/{id}.webp`.
- Lien symbolique `public/storage` configuré (`php artisan storage:link`).
- Validation MIME réelle côté serveur (pas seulement extension).

### `AuditLogger`

```php
class AuditLogger {
    public function log(string $action, ?Model $subject = null, array $payload = []): AuditLog {
        return AuditLog::create([
            'admin_id'     => Auth::guard('admin')->id(),
            'action'       => $action,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'payload'      => $payload,
            'ip_address'   => request()->ip(),
        ]);
    }
}
```

---

## Stratégie de cache

| Élément | Driver | TTL | Invalidation | Sert |
|---------|--------|-----|--------------|------|
| Leaderboard top 50 | `database` | 30s | Lazy (TTL) | FR29, NFR-D2 |
| Profil candidat (HTML rendu) | HTTP `Cache-Control: public, max-age=10` | 10s | TTL | NFR-P3 |
| Landing page (HTML) | HTTP via Cloudflare `Cache-Control: public, max-age=300, s-maxage=600` | 5 min edge | Purge manuelle si modif | NFR-P1 |
| Pages institutionnelles | HTTP `max-age=3600` | 1h | TTL | — |
| Settings dynamiques | Laravel `cache` | 60s | Sur écriture admin | — |
| Compteur votes par candidat | Pas de cache séparé — colonne `votes_count` dénormalisée | — | Atomique sur vote | FR24 |

Cloudflare gère le cache edge pour la landing et les pages statiques. Origin envoie `Cache-Control: public, s-maxage=600, max-age=60` pour favoriser cache CDN sans bloquer mises à jour.

---

## Stratégie de queue

Driver : `database` (table `jobs`). Worker en supervisor : 2 workers concurrents.

### Jobs principaux

| Job | Type | Tries | Backoff | Use case |
|-----|------|-------|---------|----------|
| `SendWhatsAppNotification` | I/O | 3 | 30s, 2min, 10min | Toutes les notifs candidat |
| `ResizeProfilePhoto` | CPU | 2 | 30s, 2min | Post-upload inscription |
| `GenerateCsvExport` | CPU | 1 | — | Admin clique « Export CSV » |
| `PurgeOldFailedJobs` | maintenance | 1 | — | cron hebdo, supprime > 30j |

Configuration supervisor (`/etc/supervisor/conf.d/webcamp-worker.conf`) :

```ini
[program:webcamp-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/webcamp/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=webcamp
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/webcamp/queue-worker.log
stopwaitsecs=3600
```

---

## Sécurité

### Couche application (Laravel)

- **CSRF** : token sur tous formulaires authentifiés (admin) et inscription publique (token signé en HTML).
- **XSS** : Blade `{{ }}` échappe par défaut. Aucun `{!! !!}` sur contenu utilisateur.
- **SQL injection** : Eloquent + requêtes préparées exclusivement.
- **Mass assignment** : `$fillable` strict sur chaque modèle, jamais `$guarded = []`.
- **Validation** : Form Requests pour chaque endpoint avec règles strictes.
- **Upload de fichiers** :
  - Validation MIME réelle (`finfo`) côté serveur.
  - Extensions autorisées : `jpg, jpeg, png, webp` uniquement.
  - Taille max 5 Mo (configurable PHP + Laravel).
  - Renommage systématique (jamais le nom utilisateur).
  - Stockage hors `public/` initial, accès via slug seulement après redimensionnement.
- **Rate limiting Laravel** : middleware `throttle` configuré par route (cf. routes ci-dessus).
- **Headers HTTP** (middleware global) :
  ```php
  'Content-Security-Policy' => "default-src 'self'; img-src 'self' data: https:; script-src 'self' 'unsafe-inline' https://challenges.cloudflare.com; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'; frame-src https://challenges.cloudflare.com",
  'X-Frame-Options'         => 'DENY',
  'X-Content-Type-Options'  => 'nosniff',
  'Referrer-Policy'         => 'strict-origin-when-cross-origin',
  'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
  'Permissions-Policy'      => 'geolocation=(), microphone=(), camera=()',
  ```
- **Sessions admin** : `'lifetime' => 60` (minutes) dans `config/session.php`, `'secure' => true`, `'http_only' => true`, `'same_site' => 'lax'`.

### Couche infrastructure (Cloudflare)

- **Bot Fight Mode** activé.
- **Security Level** : Medium.
- **Rate Limiting Rules** :
  - `/inscription` POST : 5 / 10 min / IP.
  - `/p/*/vote` POST : 30 / minute / IP.
  - `/admin/*` : 100 / minute / IP.
- **WAF Managed Rules** : OWASP Core Ruleset activé.
- **SSL/TLS Mode** : Full (Strict) — certificat origin Let's Encrypt + Cloudflare proxy.

### Secrets

- `APP_KEY`, mots de passe DB, token API WhatsApp dans `.env` exclusivement, jamais commités.
- `chmod 600` sur `.env` en prod, propriétaire `webcamp:webcamp`.
- Permissions `chmod 755` sur `storage/` et `bootstrap/cache/` ; sous-dossiers en 775 si web user diffère.

---

## Anti-fraude votes — algorithme détaillé

Service `AntiFraudService::evaluate()` retourne un `VoteDecision` avec un statut parmi : `valid`, `duplicate`, `rejected`, `requires_captcha`.

### Étapes de l'évaluation (ordre)

```
1. IP blacklist check
   └── SI ip_hash ∈ blocked_ips ET (expires_at IS NULL OU > now())
       → REJECTED (raison: ip_blocked)

2. Fenêtre de 24h glissantes (anti-doublon principal)
   └── Compter votes WHERE candidate_id = X
                       AND voter_ip_hash = hash(ip)
                       AND created_at > now() - 24h
                       AND status = 'valid'
       SI count >= 1 → DUPLICATE
                       (message: "Vous avez déjà voté pour ce candidat. Revenez dans Xh.")

3. Rate limiting agressif global IP
   └── Compter TOUS les votes de cette IP sur 1 minute
       SI count > 30 → REJECTED (raison: rate_limit)
       SI count > 15 → REQUIRES_CAPTCHA (afficher Turnstile invisible)

4. Rate limiting agressif par candidat
   └── Compter votes du candidat sur 1 minute
       SI count > 200 → REQUIRES_CAPTCHA pour tous (déclenche bouclier)

5. Pattern bot détection (heuristiques)
   ├── User-Agent vide ou suspect (curl, python-requests, etc.) → REQUIRES_CAPTCHA
   ├── Empreinte navigateur identique sur N IPs différentes → REQUIRES_CAPTCHA
   └── Vote en < 2s après chargement page (timing) → REQUIRES_CAPTCHA

6. Validation captcha si requis
   └── Vérifier token Cloudflare Turnstile ou hCaptcha
       SI invalide → REJECTED (raison: captcha_failed)

7. Sinon → VALID
   └── Insertion vote, increment compteur, invalidation cache leaderboard.
```

### Pseudo-code

```php
public function evaluate(Candidate $c, string $ip, string $fingerprint, Request $req): VoteDecision {
    $ipHash = hash_hmac('sha256', $ip, config('app.key'));

    if ($this->isIpBlocked($ipHash)) {
        return VoteDecision::rejected('ip_blocked');
    }

    if ($this->hasVotedRecently($c->id, $ipHash)) {
        return VoteDecision::duplicate(
            'Vous avez déjà voté. Revenez dans ' . $this->hoursUntilNextVote($c->id, $ipHash) . 'h.'
        );
    }

    $globalRate = $this->countVotesByIp($ipHash, minutes: 1);
    if ($globalRate > 30) {
        $this->autoBlockIp($ipHash, '5min', 'rate_limit_burst');
        return VoteDecision::rejected('rate_limit');
    }
    if ($globalRate > 15 || $this->isSuspiciousAgent($req)) {
        if (!$this->verifyCaptcha($req)) {
            return VoteDecision::requiresCaptcha();
        }
    }

    if ($this->candidateUnderAttack($c->id)) {
        if (!$this->verifyCaptcha($req)) {
            return VoteDecision::requiresCaptcha();
        }
    }

    return VoteDecision::valid();
}
```

### Empreinte navigateur (Fingerprint)

Composée côté client (Alpine.js) à partir de signaux non-identifiants : timezone, langue navigateur, dimension écran, plateforme. Hashée SHA-256 + salt avant envoi. **Pas de canvas/font fingerprinting** (trop intrusif et RGPD-sensible).

```js
// resources/js/share-buttons.js (excerpt)
function fingerprint() {
    return [
        navigator.language,
        Intl.DateTimeFormat().resolvedOptions().timeZone,
        screen.width + 'x' + screen.height,
        navigator.platform,
    ].join('|');
}
```

---

## Configuration serveur (Nginx, PHP-FPM, MySQL)

### Nginx — `/etc/nginx/sites-available/webcamp.ptrniger.com.conf`

```nginx
upstream webcamp_php {
    server unix:/var/run/php/webcamp.sock;
}

server {
    listen 80;
    server_name webcamp.ptrniger.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name webcamp.ptrniger.com;

    root /var/www/webcamp/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/webcamp.ptrniger.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/webcamp.ptrniger.com/privkey.pem;
    ssl_protocols       TLSv1.2 TLSv1.3;
    ssl_ciphers         HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    client_max_body_size 6m;            # photos jusqu'à 5 Mo + marge

    # Compression
    gzip on;
    gzip_types text/plain text/css text/javascript application/javascript application/json image/svg+xml;
    gzip_min_length 256;

    # Cache statique
    location ~* \.(jpg|jpeg|png|webp|gif|ico|css|js|woff2|svg)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    # Healthcheck (sans HTTPS forcé pour Cloudflare/uptime monitor externe)
    location = /up {
        access_log off;
        try_files $uri /index.php?$query_string;
    }

    # Front controller
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass webcamp_php;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
        fastcgi_buffer_size 128k;
        fastcgi_buffers 4 256k;
        fastcgi_read_timeout 30s;
    }

    # Cacher dotfiles
    location ~ /\. { deny all; }

    # Logs
    access_log /var/log/nginx/webcamp.access.log;
    error_log  /var/log/nginx/webcamp.error.log warn;
}
```

### PHP-FPM — `/etc/php/8.3/fpm/pool.d/webcamp.conf`

```ini
[webcamp]
user = webcamp
group = webcamp
listen = /var/run/php/webcamp.sock
listen.owner = www-data
listen.group = www-data

pm = dynamic
pm.max_children = 20
pm.start_servers = 4
pm.min_spare_servers = 2
pm.max_spare_servers = 8
pm.max_requests = 500

request_terminate_timeout = 30s

php_admin_value[memory_limit] = 256M
php_admin_value[upload_max_filesize] = 6M
php_admin_value[post_max_size] = 8M
php_admin_value[max_execution_time] = 30
php_admin_flag[expose_php] = off

; OPcache
php_admin_value[opcache.enable] = 1
php_admin_value[opcache.memory_consumption] = 256
php_admin_value[opcache.max_accelerated_files] = 20000
php_admin_value[opcache.validate_timestamps] = 0   ; en prod : invalidé via deploy.sh
```

### MySQL — `/etc/mysql/mysql.conf.d/webcamp.cnf`

```ini
[mysqld]
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
default-storage-engine = InnoDB
max_connections = 150

# InnoDB
innodb_buffer_pool_size = 2G          # ajuster selon RAM (≈ 50% de la RAM dispo)
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 1    # durabilité full
innodb_flush_method = O_DIRECT
innodb_file_per_table = 1

# Performances générales
table_open_cache = 4000
tmp_table_size = 64M
max_heap_table_size = 64M

# Slow query log (utile pendant la fenêtre critique)
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 1
```

---

## Variables d'environnement (.env.production)

```dotenv
APP_NAME="WebCamp 2026"
APP_ENV=production
APP_KEY=base64:GENERATED_BY_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://webcamp.ptrniger.com
APP_TIMEZONE=Africa/Niamey
APP_LOCALE=fr

LOG_CHANNEL=daily
LOG_LEVEL=warning
LOG_DAILY_DAYS=14

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webcamp
DB_USERNAME=webcamp_app
DB_PASSWORD=GENERATED_PASSWORD

# Cache & sessions
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# Queue
QUEUE_CONNECTION=database

# Filesystem
FILESYSTEM_DISK=local

# Mail (désactivé V1)
MAIL_MAILER=log

# WhatsApp Service (PTR Niger)
WHATSAPP_ENDPOINT=https://wa.ptrniger.com/send-message
WHATSAPP_TOKEN=GENERATED_TOKEN
WHATSAPP_TIMEOUT=8

# Cloudflare Turnstile (captcha)
TURNSTILE_SITE_KEY=xxx
TURNSTILE_SECRET_KEY=xxx
CAPTCHA_THRESHOLD_VOTES_PER_MIN=15

# Voting rules
VOTE_WINDOW_HOURS=24
VOTE_MAX_PER_IP_PER_MIN=30
VOTE_MAX_PER_CANDIDATE_PER_MIN=200

# Security
APP_TRUSTED_PROXIES=*  # Cloudflare IPs — préciser en prod
SECURE_HEADERS_HSTS_MAX_AGE=31536000

# Analytics (optionnel)
PLAUSIBLE_DOMAIN=webcamp.ptrniger.com
```

---

## Stratégie de logs

### Canaux Laravel (`config/logging.php`)

```php
'channels' => [
    'stack' => [
        'driver'   => 'stack',
        'channels' => ['daily', 'audit'],
    ],
    'daily' => [
        'driver' => 'daily',
        'path'   => storage_path('logs/laravel.log'),
        'level'  => env('LOG_LEVEL', 'warning'),
        'days'   => 14,
    ],
    'audit' => [
        'driver'   => 'daily',
        'path'     => storage_path('logs/audit.log'),
        'level'    => 'info',
        'days'     => 90,
    ],
    'whatsapp' => [
        'driver' => 'daily',
        'path'   => storage_path('logs/whatsapp.log'),
        'level'  => 'info',
        'days'   => 30,
    ],
],
```

### Règles de log

- **Aucune donnée personnelle en clair** (téléphone, email) dans les logs applicatifs : remplacer par hash + `…masked…`.
- **Logs accès Nginx** : conservés 14j (rotation logrotate déjà configurée par défaut Ubuntu).
- **Logs MySQL slow query** : actifs pendant 1ᵉʳ-12 mai puis à archiver.
- **Logs queue** : `/var/log/webcamp/queue-worker.log` (supervisor).

### Rotation

`/etc/logrotate.d/webcamp` :

```
/var/log/webcamp/*.log {
    daily
    rotate 30
    compress
    delaycompress
    missingok
    notifempty
    copytruncate
}
```

---

## Stratégie de tests

### Couverture minimale (PHPUnit 12)

| Suite | Cible | Tests prioritaires |
|-------|-------|---------------------|
| **Feature** | flux critiques | Inscription valide / invalide • upload photo • idempotence email/téléphone • vote nominal • doublon vote 24h • captcha déclenché • admin login • validation candidat • export CSV |
| **Unit** | services métier | `AntiFraudService` cas par cas • `Slug::generateUnique` collisions • `PhoneNumberNiger::normalize` formats • `RankingService` cache TTL |
| **Mock** | externes | `WhatsAppNotifier` avec HTTP fake • Job `SendWhatsAppNotification` retry sur 500 |

`phpunit.xml` du repo force déjà `DB_CONNECTION=sqlite` `:memory:` — **garder cette config**, elle est rapide et n'affecte pas la prod MySQL. Marquer les tests qui dépendent de fonctionnalités MySQL spécifiques avec un skip explicite s'il y en a.

### Lancement

```bash
php artisan test                                # tout
php artisan test --filter=AntiFraudServiceTest  # un test
php artisan test --testsuite=Feature --parallel # avec parallélisation
```

### Smoke tests prod

Script `deploy/smoke.sh` qui après déploiement vérifie :
- `GET /up` → 200
- `GET /` → 200, contient « CODEZ • INNOVEZ • GAGNEZ »
- `GET /classement` → 200
- `GET /admin/login` → 200

---

## Procédure de déploiement

### Pré-requis serveur (one-shot)

Document `deploy/server-setup.md` (à fournir avec V1) :

```bash
# 1. Mise à jour
sudo apt update && sudo apt upgrade -y

# 2. Paquets
sudo apt install -y nginx mysql-server-8.0 \
    php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring \
    php8.3-xml php8.3-curl php8.3-gd php8.3-zip php8.3-bcmath \
    php8.3-intl supervisor certbot python3-certbot-nginx \
    git curl unzip rsync

# 3. Composer
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer

# 4. Node.js (pour build assets en prod si pas pré-build localement)
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo bash -
sudo apt install -y nodejs

# 5. Utilisateur applicatif
sudo adduser --system --group --shell /bin/bash --home /var/www/webcamp webcamp
sudo mkdir -p /var/log/webcamp && sudo chown webcamp:webcamp /var/log/webcamp

# 6. MySQL : créer base + user
sudo mysql -e "CREATE DATABASE webcamp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER 'webcamp_app'@'localhost' IDENTIFIED BY '<MOT_DE_PASSE_FORT>';"
sudo mysql -e "GRANT ALL ON webcamp.* TO 'webcamp_app'@'localhost'; FLUSH PRIVILEGES;"

# 7. SSL Let's Encrypt
sudo certbot --nginx -d webcamp.ptrniger.com --redirect --agree-tos -m admin@ptrniger.com

# 8. Cloner le repo
sudo -u webcamp git clone <repo-url> /var/www/webcamp
cd /var/www/webcamp
sudo -u webcamp cp .env.example .env
# Éditer .env avec les vraies valeurs
sudo -u webcamp php artisan key:generate
sudo -u webcamp composer install --no-dev --optimize-autoloader
sudo -u webcamp php artisan storage:link
sudo -u webcamp npm ci && sudo -u webcamp npm run build
sudo -u webcamp php artisan migrate --force
sudo -u webcamp php artisan db:seed --class=AdminUsersSeeder

# 9. Activer supervisor
sudo cp deploy/webcamp-worker.conf /etc/supervisor/conf.d/
sudo supervisorctl reread && sudo supervisorctl update

# 10. Cron
sudo cp deploy/webcamp.cron /etc/cron.d/webcamp
```

### Script `deploy/deploy.sh` (versionné, pour les déploiements suivants)

```bash
#!/usr/bin/env bash
set -euo pipefail

APP_DIR="/var/www/webcamp"
USER="webcamp"

cd "$APP_DIR"

echo "==> Mode maintenance"
sudo -u "$USER" php artisan down --refresh=15 --secret="deploy-$(date +%s)" || true

echo "==> Pull"
sudo -u "$USER" git fetch origin
sudo -u "$USER" git reset --hard origin/main

echo "==> Composer"
sudo -u "$USER" composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Build assets"
sudo -u "$USER" npm ci --silent
sudo -u "$USER" npm run build

echo "==> Migrations"
sudo -u "$USER" php artisan migrate --force

echo "==> Cache config / routes / views"
sudo -u "$USER" php artisan config:cache
sudo -u "$USER" php artisan route:cache
sudo -u "$USER" php artisan view:cache
sudo -u "$USER" php artisan event:cache

echo "==> Restart workers + reload PHP-FPM"
sudo supervisorctl restart webcamp-queue:*
sudo systemctl reload php8.3-fpm

echo "==> Sortie maintenance"
sudo -u "$USER" php artisan up

echo "==> Smoke tests"
bash deploy/smoke.sh

echo "Deploy OK ✅"
```

Permissions : `chmod +x deploy/deploy.sh`.

### Checklist manuelle de déploiement (pré-événement)

```
[ ] Vérifier branche main propre (git status)
[ ] Vérifier .env prod à jour (token WhatsApp, Turnstile, etc.)
[ ] Sauvegarde manuelle DB avant deploy (mysqldump)
[ ] Lancer deploy.sh
[ ] Vérifier /up → 200
[ ] Test inscription manuelle (1 candidat test)
[ ] Test vote
[ ] Test admin login
[ ] Vérifier reception WhatsApp confirmation
[ ] Vérifier logs (warnings/errors)
```

---

## Backup & restauration

### Cron `/etc/cron.d/webcamp`

```cron
# Schedule Laravel
* * * * * webcamp cd /var/www/webcamp && php artisan schedule:run >> /dev/null 2>&1

# Backup DB toutes les 6h
0 */6 * * * webcamp /usr/local/bin/webcamp-backup.sh >> /var/log/webcamp/backup.log 2>&1

# Renouvellement SSL
0 3 * * 0 root certbot renew --quiet --post-hook "systemctl reload nginx"
```

### Script `webcamp-backup.sh`

```bash
#!/usr/bin/env bash
set -euo pipefail

TS=$(date +%F-%H%M)
BACKUP_DIR=/var/backups/webcamp
REMOTE_HOST="backup-server.ptrniger.com"   # second VPS, SSH key déployée
REMOTE_PATH="/srv/backups/webcamp"

mkdir -p "$BACKUP_DIR"

# Dump DB
mysqldump --single-transaction --quick --lock-tables=false \
    -u webcamp_app -p"$DB_PASSWORD" webcamp \
    | gzip > "$BACKUP_DIR/webcamp-db-$TS.sql.gz"

# Photos (incrémental)
rsync -aq /var/www/webcamp/storage/app/public/profiles/ "$BACKUP_DIR/photos/"

# Rotation locale (garder 7j)
find "$BACKUP_DIR" -name "webcamp-db-*.sql.gz" -mtime +7 -delete

# Sync vers second serveur (quotidien à minuit seulement)
HOUR=$(date +%H)
if [[ "$HOUR" == "00" ]]; then
    rsync -az --delete "$BACKUP_DIR/" "backup@${REMOTE_HOST}:${REMOTE_PATH}/"
fi
```

### Procédure de restauration

Document `deploy/restore.md` :

```bash
# 1. Mettre le site en maintenance
sudo -u webcamp php artisan down

# 2. Restaurer DB depuis backup
gunzip < /var/backups/webcamp/webcamp-db-2026-05-08-1200.sql.gz \
    | mysql -u webcamp_app -p webcamp

# 3. Restaurer photos
rsync -aq /var/backups/webcamp/photos/ /var/www/webcamp/storage/app/public/profiles/

# 4. Vider caches
sudo -u webcamp php artisan cache:clear
sudo -u webcamp php artisan config:cache

# 5. Sortir de maintenance
sudo -u webcamp php artisan up

# 6. Vérifier intégrité (count candidates, votes)
mysql -u webcamp_app -p webcamp -e "SELECT COUNT(*) FROM candidates; SELECT COUNT(*) FROM votes;"
```

---

## Runbook opérationnel

`deploy/runbook.md` — destiné à l'opérateur technique (Issa-type), procédures à connaître par cœur pendant la fenêtre critique.

### Démarrage / arrêt

```bash
# Arrêt complet
sudo systemctl stop nginx php8.3-fpm
sudo supervisorctl stop webcamp-queue:*

# Démarrage
sudo systemctl start nginx php8.3-fpm
sudo supervisorctl start webcamp-queue:*
```

### Mode maintenance (page « Revenez bientôt »)

```bash
sudo -u webcamp php artisan down --refresh=15
# ... interventions ...
sudo -u webcamp php artisan up
```

### Bloquer une IP suspecte (manuellement)

```bash
sudo -u webcamp php artisan tinker
>>> use App\Models\BlockedIp;
>>> BlockedIp::create([
...   'ip_hash' => hash_hmac('sha256', '102.36.X.Y', config('app.key')),
...   'reason'  => 'Vote bot detected manually',
...   'expires_at' => now()->addDays(7),
... ]);
```

Niveau Cloudflare en complément : `Security › WAF › IP Access Rules`.

### Restaurer un vote frauduleusement supprimé

```bash
sudo -u webcamp php artisan tinker
>>> $vote = \App\Models\Vote::find(12345);
>>> $vote->update(['status' => 'valid', 'removal_reason' => null, 'removed_at' => null, 'removed_by_admin_id' => null]);
>>> $vote->candidate->increment('votes_count');
>>> \Cache::tags('leaderboard')->flush();
```

### Tail des logs critiques

```bash
sudo tail -f /var/log/nginx/webcamp.error.log
sudo tail -f /var/www/webcamp/storage/logs/laravel.log
sudo tail -f /var/www/webcamp/storage/logs/whatsapp.log
sudo tail -f /var/log/webcamp/queue-worker.log
```

### Vérification santé rapide

```bash
curl -sI https://webcamp.ptrniger.com/up         # doit être 200
sudo supervisorctl status                         # webcamp-queue: RUNNING
sudo systemctl status nginx php8.3-fpm mysql      # all active
mysql -u webcamp_app -p -e "SHOW PROCESSLIST" webcamp | head
```

### Métriques clé à surveiller

- Inscriptions/h (`SELECT COUNT(*) FROM candidates WHERE created_at > NOW() - INTERVAL 1 HOUR`)
- Votes/min (`SELECT COUNT(*) FROM votes WHERE created_at > NOW() - INTERVAL 1 MINUTE`)
- Failed jobs (`SELECT COUNT(*) FROM failed_jobs`)
- Slow queries (`tail /var/log/mysql/slow.log`)

---

## Plan B WhatsApp indisponible

**Scénario :** le serveur WhatsApp PTR Niger ne répond plus pendant la fenêtre critique. C'est le canal unique de notification (FR49 V1.5, confirmation V1) — l'indisponibilité dégrade l'expérience candidat.

### Mécanique en place

1. **Job `SendWhatsAppNotification` avec retry** : 3 tentatives (30s, 2min, 10min). Si toutes échouent, le job atterrit dans `failed_jobs` et un log `whatsapp.log` capture l'erreur.

2. **Découplage strict** : l'**inscription est validée en DB AVANT** le dispatch du job. Si WhatsApp est down, le candidat est inscrit, son profil existe, son lien est généré et **affiché immédiatement à l'écran** sur la page de confirmation. Aucune dépendance bloquante.

3. **Page de confirmation auto-suffisante** :

   ```blade
   <h1>Bienvenue, {{ $candidate->first_name }} !</h1>
   <p>Voici ton lien personnel :</p>
   <code>https://webcamp.ptrniger.com/p/{{ $candidate->slug }}</code>
   <button data-clipboard="{{ url('/p/' . $candidate->slug) }}">Copier</button>
   <a href="https://wa.me/?text={{ ... }}">Partager sur WhatsApp</a>
   <p class="text-sm text-gray-600">
       Une confirmation t'a été envoyée par WhatsApp.
       Si tu ne la reçois pas, ce n'est pas grave — tu peux déjà partager ton lien.
   </p>
   ```

4. **Alerte admin automatique** : un job hebdomadaire `MonitorWhatsAppHealth` envoie un ping de test ; si > 3 échecs en 5 minutes, log critique + insertion d'une alerte sur le dashboard admin (FR47).

### Procédure manuelle si l'incident dure

```
1. L'opérateur technique vérifie le serveur WhatsApp PTR Niger.
2. Si indisponibilité > 30min, l'admin diffuse un message sur les canaux PTR Niger
   (réseaux sociaux) : « Confirmations WhatsApp temporairement en pause,
   votre inscription est bien enregistrée. »
3. Une fois le serveur WhatsApp restauré : `php artisan queue:retry all`
   pour rejouer tous les jobs en échec.
```

### Bascule de canal (si WhatsApp inaccessible > 24h)

Le service `Notifier` est une interface — implémenter un `LogOnlyNotifier` ou un `SmsAfricasTalkingNotifier` peut se faire en V1.5 sans toucher au code applicatif. Le commanditaire active la bascule en éditant `.env` (`NOTIFIER_DRIVER=log` ou `=sms`) et un redéploiement de config.

---

## Hypothèses ouvertes

À valider avec PTR Niger / l'opérateur technique avant ou pendant le sprint dev :

| # | Sujet | Question | Impact si non-validé |
|---|-------|----------|----------------------|
| 1 | API WhatsApp PTR | Quel est le format exact de l'endpoint ? Schéma JSON attendu ? Mode auth (bearer / api-key / signature HMAC) ? | Adapter `WhatsAppNotifier::send()` |
| 2 | API WhatsApp PTR | Limite de débit (msg/min) ? File de retry côté serveur WhatsApp ? | Calibrer concurrence du queue worker |
| 3 | Backup distant | Le second serveur de backup existe-t-il ? Ou bucket S3 distant à provisionner ? | Plan B opérationnel |
| 4 | DNS Cloudflare | PTR Niger est-il OK pour mettre `webcamp.ptrniger.com` derrière Cloudflare (changement nameservers ou enregistrement par défaut) ? | Sinon retirer Cloudflare et durcir Nginx + fail2ban |
| 5 | Captcha | Cloudflare Turnstile (gratuit) ou hCaptcha ? Compte à créer | À choisir avant J-3 |
| 6 | OS VPS | Confirmer Ubuntu 24.04 LTS — sinon adapter les commandes apt | Quelques ajustements de doc |
| 7 | RAM VPS | Combien de RAM disponible ? Ajuster `innodb_buffer_pool_size` (≈ 50% RAM) | Performances DB |
| 8 | Page Formations | Liste exacte des formations PTR Niger à afficher (titre, durée, valeur FCFA) | Contenu blocant pour FR34 |
| 9 | Plafond candidats | Y a-t-il un plafond logistique ? (`MAX_REGISTRATIONS` à configurer) | Soft-cap si nécessaire |
| 10 | 5 admins | Liste des 5 admins (noms, emails, téléphones) pour le seeder initial | Pas de deploy sans ça |
| 11 | Texte conditions | PTR Niger fournira le règlement complet, ou je rédige un brouillon à valider ? | FR35 |
| 12 | Slow query OK | Activer le slow log MySQL est OK chez PTR Niger ? | Diagnostic perf |

---

## Synthèse

L'architecture WebCamp 2026 repose sur **un VPS Linux unique avec une stack Laravel/Nginx/MySQL classique**, sans dépendance externe lourde, et **un service externe** : le serveur WhatsApp PTR Niger pour les notifications. La conception est volontairement **conservatrice** : pas de Redis, pas de Docker, pas de SaaS payant non essentiel — chaque choix optimise la **vitesse de mise en production en 9 jours** et la **maintenabilité par un opérateur technique de PTR Niger** post-événement.

Les points d'attention pour la phase de dev :

- Le **service `WhatsAppNotifier`** est le point d'intégration le plus risqué (dépend d'un système externe) — à câbler en priorité avec un endpoint mock en local.
- L'**`AntiFraudService`** demande des tests unitaires solides avant la mise en prod (les bots vont arriver).
- Le **leaderboard cache 30s + colonne `votes_count` dénormalisée** est le compromis perf/cohérence — surveiller en charge réelle.
- Le **mode maintenance + cache de config Laravel** doivent être testés ensemble pour éviter le piège classique du `php artisan down` → `config:cache` qui sert l'ancienne config.

🎉 **Architecture WebCamp 2026 prête.** Prochaine étape recommandée : `bmad-create-epics-and-stories` pour découper le PRD + cette archi en stories implémentables.
