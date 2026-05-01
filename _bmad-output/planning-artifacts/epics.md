---
stepsCompleted:
  - yolo-epics-stories-complete
inputDocuments:
  - _bmad-output/planning-artifacts/product-brief-webcamp.md
  - _bmad-output/planning-artifacts/prd.md
  - _bmad-output/planning-artifacts/architecture.md
workflowType: epics-and-stories
projectName: WebCamp 2026
mode: yolo
totalEpics: 7
totalStories: 43
---

# Epics & Stories — WebCamp 2026

**Auteur :** Mary (Business Analyst BMad), pour Mounkaila / PTR Niger
**Date :** 2026-04-30
**Mode :** YOLO — découpage complet, prêt pour implémentation
**Délai :** V1 en production avant le 8 mai 2026 (9 jours dont 30 avril)

---

## Comment lire ce document

- Chaque **epic** regroupe des stories liées par valeur métier ou par couche technique de proximité.
- Chaque **story** suit le format BMad : titre, statut, contexte, critères d'acceptation testables, notes techniques, FR liés du PRD.
- Les fichiers détaillés des stories sont dans `stories/` (un fichier `.md` par story, nom : `{epic-num}.{story-num}-{slug}.md`).
- L'**ordre des epics** est l'ordre conseillé de livraison ; les stories à l'intérieur d'un epic peuvent souvent être parallélisées.
- **Estimations** en demi-journées dev (`0.5j` = 4h, `1j` = 8h, `2j` = 16h).

---

## Vue d'ensemble — 7 Epics, 43 Stories

| # | Epic | Stories | Estimation totale | FR couverts |
|---|------|---------|-------------------|-------------|
| 1 | Fondations & Setup | 5 | 2,5 j | — |
| 2 | Inscription & Profil Candidat | 8 | 4 j | FR1-FR20, FR31-FR33 |
| 3 | Vote, Anti-fraude & Classement | 7 | 4 j | FR21-FR30 |
| 4 | Notifications WhatsApp | 4 | 1,5 j | (transverse) |
| 5 | Administration & Modération | 8 | 4 j | FR38-FR48 |
| 6 | Pages Institutionnelles & Conformité | 6 | 2,5 j | FR34-FR37 + NFR-S/A |
| 7 | Déploiement & Ops | 5 | 2 j | (transverse) |
|   | **Total** | **43** | **20,5 j (1 dev)** | **50 FR** |

> Avec 2 développeurs en parallèle sur Epic 2 + 3 + 5, la livraison V1 en 9 jours calendaires reste tendue mais faisable.

---

## Epic 1 — Fondations & Setup

**Objectif :** Mettre en place le squelette technique du projet (config, base de données, layouts, auth admin) sur lequel toutes les autres epics vont s'appuyer.

**Dépendances :** aucune.
**À livrer en premier (Jour 1).**
**FR couverts :** prérequis pour tous les FR.

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 1.1 | Bootstrap projet Laravel & configuration MySQL | 0,5 j | ✅ DONE |
| 1.2 | Layouts publics et admin (Blade + Tailwind) | 0,5 j | ✅ DONE |
| 1.3 | Migrations DB initiales (toutes tables métier) | 0,5 j | ✅ DONE |
| 1.4 | Seeders : 5 admins + settings par défaut | 0,5 j | ✅ DONE |
| 1.5 | Configuration auth admin guard | 0,5 j | ✅ DONE |

---

## Epic 2 — Inscription & Profil Candidat

**Objectif :** Permettre à un étudiant de s'inscrire, recevoir son profil partageable, et le partager. Couvre le parcours #1 et #2 du PRD (succès + cas limite récupération).

**Dépendances :** Epic 1 (DB, layouts).
**À livrer en parallèle d'Epic 3 (Jours 2-4).**
**FR couverts :** FR1-FR20, FR31-FR33.

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 2.1 | Landing page mobile-first | 1 j | ✅ DONE |
| 2.2 | Formulaire d'inscription (form Blade + validation) | 0,5 j | ✅ DONE |
| 2.3 | RegistrationService + idempotence email/téléphone | 0,5 j | ✅ DONE |
| 2.4 | Upload photo + Job redimensionnement async | 0,5 j | ✅ DONE |
| 2.5 | Page de confirmation post-inscription | 0,5 j | ✅ DONE |
| 2.6 | Page profil candidat publique | 0,5 j | ✅ DONE |
| 2.7 | Boutons de partage WhatsApp/Facebook/X/copier | 0,25 j | ✅ DONE |
| 2.8 | Page récupération profil (lookup email/téléphone) | 0,25 j | ✅ DONE |

---

## Epic 3 — Vote, Anti-fraude & Classement

**Objectif :** Mécanique de vote sécurisée + classement public temps quasi-réel. Cœur viral du produit.

**Dépendances :** Epic 1, Epic 2 (profils existent).
**À livrer en parallèle d'Epic 2 (Jours 2-5).**
**FR couverts :** FR21-FR30.

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 3.1 | Endpoint POST vote + VotingService | 0,5 j | ✅ DONE |
| 3.2 | AntiFraudService — algorithme 7 étapes | 1 j | ✅ DONE |
| 3.3 | Intégration Cloudflare Turnstile (captcha conditionnel) | 0,5 j | ✅ DONE |
| 3.4 | Animation compteur vote + polling temps quasi-réel | 0,5 j | ✅ DONE |
| 3.5 | Page classement public (top 50 + pagination) | 0,5 j | ✅ DONE |
| 3.6 | RankingService + cache 30s | 0,5 j | ✅ DONE |
| 3.7 | Mise en avant position du candidat dans le classement | 0,5 j | ✅ DONE |

---

## Epic 4 — Notifications WhatsApp

**Objectif :** Infrastructure de notifications via WhatsApp (canal unique). À câbler tôt car dépendance critique avec service externe.

**Dépendances :** Epic 1.
**À livrer en parallèle d'Epic 2 dès que possible (Jours 2-3).**
**FR couverts :** transverse (notifications déclenchées par FR8, FR40).

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 4.1 | Interface Notifier + WhatsAppNotifier (HTTP API) | 0,5 j | ✅ DONE |
| 4.2 | Job SendWhatsAppNotification + retry + failed_jobs | 0,25 j | ✅ DONE |
| 4.3 | Templates des 5 messages (registered, validated, rejected, photoRequested, reminderD1) | 0,5 j | ✅ DONE |
| 4.4 | Plan B WhatsApp indisponible + smoke check + alerte admin | 0,25 j | ✅ DONE |

---

## Epic 5 — Administration & Modération

**Objectif :** Donner aux 5 admins PTR Niger les outils pour modérer et opérer. Couvre le parcours #4 (admin) et #5 (ops technique).

**Dépendances :** Epic 1 (auth admin), Epic 2 (candidats existent), Epic 3 (votes existent).
**À livrer Jours 3-6.**
**FR couverts :** FR38-FR48.

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 5.1 | Login/logout admin + middleware AdminAuth | 0,5 j | ✅ DONE |
| 5.2 | Dashboard admin (KPIs : inscrits, votes, failed jobs) | 0,5 j | ✅ DONE |
| 5.3 | Liste candidats avec filtres (status, université) + détail | 0,5 j | ✅ DONE |
| 5.4 | Actions modération unitaires (valider, rejeter, redemander photo) | 0,5 j | ✅ DONE |
| 5.5 | Modération en lot (validation par lot) | 0,25 j | ✅ DONE |
| 5.6 | Audit votes + suppression motivée + restauration | 0,5 j | ✅ DONE |
| 5.7 | Export CSV inscrits validés | 0,25 j | ✅ DONE |
| 5.8 | Audit log applicatif + AuditLogger service | 1 j | ✅ DONE |

---

## Epic 6 — Pages Institutionnelles & Conformité

**Objectif :** Pages obligatoires (Formations, Conditions, Politique, Mentions) + tout ce qui touche à la conformité, SEO, headers de sécurité.

**Dépendances :** Epic 1, contenu fourni par PTR Niger (hypothèse #8 de l'archi).
**À livrer en parallèle Jours 3-6.**
**FR couverts :** FR34-FR37 + NFR-S, NFR-A, SEO.

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 6.1 | Page Formations PTR Niger (catalogue) | 0,5 j | ✅ DONE |
| 6.2 | Page Conditions de participation (règlement) | 0,5 j | ✅ DONE |
| 6.3 | Page Politique de confidentialité | 0,25 j | ✅ DONE |
| 6.4 | Page Mentions légales | 0,25 j | ✅ DONE |
| 6.5 | SEO meta + Open Graph + Twitter Card + sitemap.xml | 0,5 j | ✅ DONE |
| 6.6 | Headers sécurité (CSP, HSTS, etc.) + middleware | 0,5 j | ✅ DONE |

---

## Epic 7 — Déploiement & Opérations

**Objectif :** Mettre en production sur le VPS PTR Niger et garantir l'opérabilité pendant la fenêtre critique.

**Dépendances :** toutes les autres epics au moins partiellement.
**À livrer continuellement (Jours 1-9), finalisation Jours 7-8.**
**FR couverts :** transverse (NFR-D, NFR-M).

| Story | Titre | Estimation | Statut |
|-------|-------|------------|--------|
| 7.1 | Script setup serveur initial + Nginx + PHP-FPM + MySQL | 0,5 j | ✅ DONE |
| 7.2 | Script deploy.sh + smoke.sh | 0,5 j | ✅ DONE |
| 7.3 | Backups DB + photos + sync remote (cron) | 0,25 j | ✅ DONE |
| 7.4 | Supervisor queue worker + cron Laravel schedule | 0,25 j | ✅ DONE |
| 7.5 | Runbook opérationnel + tests de bascule maintenance | 0,5 j | ✅ DONE |

---

## Sprint plan — 9 jours (du 30 avril au 8 mai 2026)

Hypothèse : **2 développeurs full-stack Laravel** + **Mounkaila** sur la coordination + **1 designer** à temps partiel sur Epic 2 et Epic 6.

### Jour 1 — Mercredi 30 avril (aujourd'hui)
- ✅ PRD, Architecture, Epics validés
- ⏳ **Dev1+Dev2** : Epic 1 complet (1.1 → 1.5)
- ⏳ **Dev1** termine sur 4.1 (WhatsAppNotifier — pour débloquer)
- ⏳ Setup serveur Hetzner + DNS Cloudflare en parallèle (Mounkaila)

### Jour 2 — Jeudi 1ᵉʳ mai
- **Dev1** : Epic 2 (2.1 landing, 2.2 form, 2.3 service)
- **Dev2** : Epic 3 (3.1 vote endpoint, 3.2 AntiFraudService — gros morceau)
- **Designer** : maquettes finales landing + profil
- **Mounkaila** : confirmer hypothèses ouvertes (formations PTR, règlement, API WhatsApp)

### Jour 3 — Vendredi 2 mai
- **Dev1** : Epic 2 suite (2.4 upload photo, 2.5 confirmation, 2.6 profil public)
- **Dev2** : Epic 3 suite (3.3 Turnstile, 3.4 polling, 3.5 page classement)
- **Dev1** : Epic 4 (4.2 Job, 4.3 templates) en fin de journée

### Jour 4 — Samedi 3 mai
- **Dev1** : Epic 2 fin (2.7 partage, 2.8 récupération) + Epic 6 (6.5 SEO)
- **Dev2** : Epic 3 fin (3.6 cache, 3.7 mise en avant) + Epic 5 démarre (5.1 login admin, 5.2 dashboard)
- **Designer** : assets finaux, photos illustratives, OG image

### Jour 5 — Dimanche 4 mai
- **Dev1** : Epic 5 (5.3 liste candidats, 5.4 modération, 5.5 lot)
- **Dev2** : Epic 5 (5.6 audit votes, 5.7 export CSV, 5.8 audit log)
- **Mounkaila** : début pré-prod (premier déploiement test sur VPS)
- **Communication** : démarrer la pose des affiches universités

### Jour 6 — Lundi 5 mai
- **Dev1** : Epic 6 (6.1 formations, 6.2 conditions, 6.3 politique, 6.4 mentions, 6.6 headers)
- **Dev2** : Epic 4 fin (4.4 plan B) + Epic 7 (7.1 setup, 7.2 deploy.sh, 7.3 backups)
- **Tests utilisateurs** : 5-10 étudiants testent l'inscription

### Jour 7 — Mardi 6 mai
- **Tous devs** : bug fixes, ajustements UX, optimisation Lighthouse
- **Dev2** : Epic 7 fin (7.4 supervisor, 7.5 runbook)
- **Tests de charge** : 500 visiteurs simulés, 1000 votes/min
- 🛑 **Code freeze 18h** — pas de feature nouvelle après cette heure

### Jour 8 — Mercredi 7 mai
- **Mounkaila** : déploiement final en prod, smoke tests, vérifications WhatsApp
- **Dev1+Dev2** : disponibles pour hotfix uniquement
- **Communication** : annonce officielle ouverture inscriptions
- 📢 **Mise en ligne publique 12h00**

### Jour 9 — Jeudi 8 mai
- **Tous** : monitoring temps réel
- Préparation logistique J-1
- Rappel J-1 envoyé via Job `ContestReminderD1`

### J — Vendredi 9 mai → Samedi 10 mai (concours)
- **1 dev d'astreinte** chacun jour
- **Mounkaila** : modération en flux + communication

---

## Statuts des stories

Légende : `⏳ TODO` • `🚧 IN_PROGRESS` • `✅ DONE` • `🚫 BLOCKED`

> Chaque dev met à jour le statut dans le fichier story correspondant et coche la case dans `epics.md` au moment du PR merge.

---

## Convention de fichiers stories

```
stories/
  1.1-bootstrap-laravel-mysql.md
  1.2-layouts-publics-admin.md
  1.3-migrations-db-initiales.md
  ...
  7.5-runbook-operationnel.md
```

Chaque fichier contient :

```markdown
---
status: TODO|IN_PROGRESS|DONE|BLOCKED
epic: <num>
storyId: <epic.story>
estimation: <demi-journée(s)>
relatedFR: [FRX, FRY]
dependencies: [<other story ids>]
---

# Story X.Y — <Titre>

## Contexte

## Critères d'acceptation
- [ ] AC1: ...
- [ ] AC2: ...

## Notes techniques

## Tests requis

## Definition of Done
```

---

## Hypothèses & risques au niveau du découpage

1. **API WhatsApp PTR Niger** doit être documentée Jour 1 — bloque Epic 4 sinon (mock acceptable temporairement).
2. **Contenus Formations / Conditions / Politique / Mentions** : si PTR Niger ne fournit pas les textes, l'Epic 6 est bloquée. Brouillons générés par l'équipe en attendant validation juridique.
3. **5 admins PTR Niger** : noms + emails + téléphones requis pour le seeder (Story 1.4).
4. **Charte graphique** : si pas de logo officiel, on utilise une typo + couleurs basées sur le matériel d'affiches existant.
5. **Tests de charge** au Jour 7 dépendent de la disponibilité d'un service de test (k6, Artillery) — préparer dès Jour 5.

---

## Prochaines étapes

1. **Validation immédiate** par Mounkaila du sprint plan + acceptation hypothèses.
2. **Lancement Story 1.1** dès cet après-midi (30 avril).
3. **Stand-up quotidien 8h** avec checklist : qu'est-ce qui a été fait, qu'est-ce qui bloque, ajustement du sprint si retard.
4. **Démo intermédiaire Jour 4-5** : version « squelette navigable » montrée à PTR Niger pour validation visuelle avant rush final.

🎯 **Tous les artefacts de planning sont prêts. Les devs peuvent attaquer.**
