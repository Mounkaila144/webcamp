---
stepsCompleted:
  - step-01-init
  - step-02-discovery
  - step-02b-vision
  - step-02c-executive-summary
  - step-03-success
  - step-04-journeys
  - step-05-domain
  - step-06-innovation
  - step-07-project-type
  - step-08-scoping
  - step-09-functional
  - step-10-nonfunctional
  - step-11-polish
  - step-12-complete
releaseMode: phased
inputDocuments:
  - _bmad-output/planning-artifacts/product-brief-webcamp.md
documentCounts:
  briefs: 1
  research: 0
  brainstorming: 0
  projectDocs: 0
projectType: greenfield
workflowType: prd
classification:
  projectType: web_app
  domain: general
  domainNote: "Coloration edtech (cible étudiante, prix = bons de formation), sans contraintes réglementaires lourdes"
  complexity: low
  projectContext: greenfield
techStack:
  framework: Laravel 13
  frontend: Vite 8 + Tailwind 4 (Blade-based)
  database: MySQL
  testDb: SQLite :memory: (phpunit.xml — inchangé)
  php: "8.3+"
---

# Product Requirements Document — WebCamp 2026

**Auteur :** Mounkaila
**Date :** 2026-04-30
**Commanditaire :** PTR Niger (Pro Technologie & Révolution)
**Événement cible :** Concours de codage WebCamp — 9-10 mai 2026, Niamey

---

## Table des matières

1. [Résumé exécutif](#résumé-exécutif)
2. [Classification du projet](#classification-du-projet)
3. [Critères de succès](#critères-de-succès)
4. [Périmètre produit](#périmètre-produit)
5. [Parcours utilisateurs](#parcours-utilisateurs)
6. [Exigences spécifiques au domaine](#exigences-spécifiques-au-domaine)
7. [Innovation & schémas novateurs](#innovation--schémas-novateurs)
8. [Exigences spécifiques au type de projet (web_app)](#exigences-spécifiques-au-type-de-projet-web_app)
9. [Cadrage du projet & développement par phases](#cadrage-du-projet--développement-par-phases)
10. [Exigences fonctionnelles](#exigences-fonctionnelles)
11. [Exigences non-fonctionnelles](#exigences-non-fonctionnelles)
12. [Glossaire & conventions](#glossaire--conventions)
13. [Synthèse & prochaines étapes](#synthèse--prochaines-étapes)

---

## Résumé exécutif

WebCamp est une plateforme web événementielle saisonnière, opérée par PTR Niger (Pro Technologie & Révolution), dédiée à un concours de codage de 48 heures organisé à Niamey les 9 et 10 mai 2026. Cible primaire : étudiants en informatique des universités nigériennes (18-25 ans), accédant majoritairement via WhatsApp sur smartphone. Le produit résout un double problème : côté étudiant, l'absence de moments de reconnaissance et de pratique projet hors cadre académique ; côté PTR Niger, l'absence d'un canal d'acquisition annuel mesurable pour son cœur de métier — la formation tech.

La plateforme articule trois fonctions : (1) une landing de conversion poussée par une campagne d'affichage offline dans les universités ; (2) un système d'inscription générant un profil candidat public partageable, avec compteur de votes et classement public en temps réel — chaque inscrit devient un relais viral via WhatsApp ; (3) des pages institutionnelles (formations PTR Niger, conditions de participation, politique, mentions légales) qui clarifient la nature des prix et l'usage des données personnelles. La V1 doit être en production avant le 8 mai 2026.

### Ce qui rend WebCamp spécial

Trois différenciateurs structurent l'avantage concurrentiel :

1. **Boucle commerciale fermée et assumée.** Les prix (1ᵉʳ : 600 000 FCFA + ordinateur portable ; 2ᵉ : 400 000 FCFA + smartphone ; 3ᵉ : 200 000 FCFA) sont des bons de formation utilisables exclusivement chez PTR Niger, **et ce point est affiché dès la landing**. Le prix EST le produit : chaque gagnant devient mécaniquement un apprenant, sans rupture de tunnel entre acquisition et activation. La transparence inverse l'objection habituelle.

2. **Viralité native par profil partageable.** Chaque inscription génère un lien public unique vers le profil du candidat (photo + informations + compteur de votes). Le partage WhatsApp/Facebook fait monter le candidat dans un classement public temps réel, créant un événement avant l'événement. La mécanique transforme chaque candidat en ambassadeur sans effort supplémentaire de la marque.

3. **Ancrage local irréductible.** Concours physique à Niamey, prix matériels locaux, contact téléphonique nigérien, communication offline universitaire. Les concours pan-africains en ligne ne peuvent pas répliquer ce dispositif de terrain — c'est l'avantage défensif central.

**Insight stratégique central :** au Niger, le canal le plus efficace pour acquérir des apprenants en formation tech n'est pas la publicité — c'est de créer un événement où les étudiants viennent eux-mêmes pour la reconnaissance et les prix, et où la mécanique du prix les transforme automatiquement en clients PTR Niger.

## Classification du projet

- **Type de projet :** application web (web_app) — site responsive mobile-first, MPA Blade
- **Domaine :** générique avec coloration edtech (cible étudiante, prix sous forme de formation), sans contraintes réglementaires lourdes (pas de FERPA/COPPA, RGPD allégé adapté au contexte nigérien)
- **Complexité :** faible — pas de paiement en ligne, pas d'authentification candidat, fonctionnalités centrales standards (formulaire + upload + leaderboard + partage). Le risque dominant est calendaire (9 jours), pas technique.
- **Contexte :** greenfield — repo Laravel 13 vierge, aucun code métier WebCamp existant, démarrage à plat sur la stack convenue (Laravel 13 + Vite 8 + Tailwind 4 + MySQL, PHP 8.3+).

## Critères de succès

### Succès utilisateur

L'étudiant a vécu WebCamp comme un succès si :

- Il a pu **finaliser son inscription en moins de 90 secondes** sur smartphone (depuis le clic sur l'affiche QR / lien WhatsApp jusqu'à la confirmation), sans abandon.
- Il reçoit **immédiatement après inscription** son lien de profil personnel et au moins **un bouton de partage WhatsApp** prêt à l'emploi avec un message pré-rédigé.
- Il peut suivre **en temps réel** le nombre de votes reçus et sa position au classement, depuis son téléphone, sans avoir à se reconnecter.
- Il identifie **dès la landing** que le prix est un bon de formation chez PTR Niger — pas de surprise désagréable s'il gagne ou s'il candidate dans cette intention.
- Le « moment magique » : recevoir une notification WhatsApp d'un ami qui vient de voter et constater sa progression au leaderboard.

### Succès business (PTR Niger)

WebCamp 2026 est un succès commercial si :

- **Volume d'inscriptions** : ≥ 200 candidats inscrits valides (objectif minimal V1 ; 500 = succès franc).
- **Coefficient viral** : moyenne ≥ 8 votes par candidat actif (signe que la mécanique de partage tient).
- **Taux de conversion landing → inscription** : ≥ 15 % des visiteurs uniques.
- **Présence physique le jour J** : ≥ 60 % des inscrits valides présents sur les 9-10 mai 2026.
- **KPI structurant à T+90 jours** : 3/3 lauréats activent leur bon de formation chez PTR Niger, et ≥ 5 % des inscrits non-lauréats convertissent en apprenants payants PTR Niger.
- **Coût d'acquisition par apprenant** mesurable et inférieur aux canaux historiques (publicité, bouche-à-oreille).

### Succès technique

La plateforme remplit son contrat technique si :

- **Disponibilité** : ≥ 99 % d'uptime sur la période 1ᵉʳ-12 mai 2026 (la fenêtre critique).
- **Performance mobile** : Time-to-Interactive ≤ 3s sur 3G simulé (Lighthouse), Largest Contentful Paint ≤ 2,5s sur la landing.
- **Capacité** : la landing supporte un pic de 500 visiteurs simultanés sans dégradation (campagne d'affichage = pic concentré).
- **Intégrité du classement** : zéro perte de votes confirmés, anti-fraude basique fonctionnel (1 vote par adresse IP par candidat sur fenêtre glissante).
- **Sécurité** : aucun vol de données personnelles (photos + infos étudiant) ; conformité aux pratiques RGPD-friendly même en l'absence de cadre légal nigérien strict.
- **Maintenabilité post-événement** : la base candidats reste exportable proprement (CSV) pour alimenter le CRM PTR Niger.

### Indicateurs mesurables (synthèse)

| Indicateur | Cible V1 | Échéance |
|-----------|----------|----------|
| Inscriptions valides | ≥ 200 | 8 mai 2026, 23h59 |
| Votes totaux agrégés | ≥ 1 600 (200 × 8) | 8 mai 2026 |
| Conversion landing → inscription | ≥ 15 % | Suivi continu |
| Taux de présence J+1 | ≥ 60 % | 9 mai 2026 |
| Bons de formation activés | 3/3 lauréats | 8 août 2026 (T+90) |
| Conversion non-lauréats → apprenants | ≥ 5 % | T+90 |
| Uptime plateforme | ≥ 99 % | 1ᵉʳ-12 mai 2026 |

## Périmètre produit

### MVP — Minimum Viable Product (livraison ≤ 8 mai 2026)

Le MVP est tout ce qui doit fonctionner pour que la campagne soit opérable. Tout est essentiel ; tout autre élément est négociable.

- **Landing page** mobile-first : titre, dates, lieu, prix (avec mention bons de formation), CTA inscription, contact, lien réseaux sociaux PTR Niger.
- **Formulaire d'inscription** : prénom, nom, email, téléphone (format Niger validé), université / école, niveau d'étude, photo de profil (upload, redimensionnement automatique côté serveur, formats JPG/PNG ≤ 5 Mo), case à cocher acceptation conditions + politique.
- **Génération automatique du profil candidat public** : URL unique slug-friendly (ex. `/p/abdoul-ousmane`), affiche photo + nom + université + niveau + compteur de votes.
- **Boutons de partage** sur le profil : WhatsApp (priorité), Facebook, lien copiable, X/Twitter.
- **Système de vote anonyme** : bouton « Voter pour ce candidat » sur chaque profil ; 1 vote par couple (IP, slug-candidat) sur fenêtre glissante de 24h ; captcha basique si trafic anormal.
- **Classement public** (`/classement`) : top 50 affiché, pagination ensuite, mise à jour temps réel (ou polling 30s acceptable).
- **Page « Formations »** : présentation du catalogue PTR Niger (6-10 formations clés) — explique ce que les bons de formation peuvent acheter.
- **Page « Conditions de participation »** : règlement complet du concours, mention explicite « les prix sont des bons de formation, pas du cash », critères d'éligibilité, droit à l'image.
- **Page « Politique de confidentialité »** : usage des données, photos, conservation, droits utilisateur.
- **Page « Mentions légales »** : éditeur (PTR Niger), hébergeur, contact, clause prix-en-bons.
- **Page admin minimale** (auth simple) : liste des inscrits, validation manuelle, export CSV, suppression de votes/profils suspects.

### Croissance (post-événement, édition 2026 ou 2027)

Fonctionnalités utiles pour amplifier l'impact mais non bloquantes pour la V1 :

- **Espace candidat** authentifié (login email + magic link) avec édition limitée du profil (changement photo, ajout bio courte).
- **Galerie projets** : après les 9-10 mai, affichage des projets soumis par les candidats avec captures et code public.
- **Newsletter post-événement** envoyée à toute la base inscrite avec un code promo formation PTR Niger.
- **Système de parrainage** : un candidat invite un ami à s'inscrire, les deux gagnent des votes bonus.
- **Statistiques publiques** : visualisation des inscriptions par université, par jour, par ville.
- **Anti-fraude renforcé** : empreinte navigateur, détection de patterns de votes en bot.

### Vision (édition 2027 et au-delà)

Trajectoire à 2-3 ans si WebCamp 2026 valide le format :

- **Multi-villes** : extensions Maradi, Zinder, Tahoua avec finales locales puis grande finale Niamey.
- **Catégories thématiques** : web, mobile, IA, fintech — chaque catégorie son podium.
- **Espace sponsors** : marque blanche pour partenaires tech locaux et régionaux.
- **Plateforme régionale** : Burkina Faso, Mali, Tchad — PTR Niger devient la référence sahélienne du concours étudiant.
- **CRM intégré** : la base candidats accumulée année après année devient un asset de prospection long-terme pour PTR Niger.
- **Mode année blanche** : entre deux éditions, le site reste live en mode « hall of fame » avec les anciens lauréats et leurs parcours post-WebCamp.

## Parcours utilisateurs

### Personas

**🎓 Abdoul (22 ans) — l'étudiant ambitieux**
Étudiant en 2ᵉ année de licence informatique à l'Université Abdou Moumouni de Niamey. Sait coder en PHP/JavaScript à un niveau intermédiaire. Smartphone Android d'entrée de gamme (4G, écran 5,5 pouces, batterie capricieuse). Connecté quotidiennement sur WhatsApp et Facebook, peu sur Twitter/X. Veut se faire connaître localement, étoffer son CV, gagner un ordinateur portable correct (le sien rame). Problème : aucune scène locale pour montrer ce qu'il sait faire en dehors des examens.

**👩‍💻 Aïcha (25 ans) — l'admin PTR Niger**
Coordinatrice événementielle chez PTR Niger. À l'aise avec un dashboard simple, pas développeuse. Doit valider les inscriptions chaque jour, modérer les profils douteux (photos inappropriées, faux noms), répondre aux questions par téléphone, exporter la liste finale pour le jour J. Ne veut PAS apprendre un outil compliqué — elle a déjà 12 autres dossiers en parallèle.

**📱 Salma (20 ans) — l'amie qui vote**
Étudiante en marketing, pas en informatique. N'est pas inscrite au concours. Reçoit le lien de son ami Abdoul sur WhatsApp avec un message « clique pour voter pour moi ! ». Ne va pas créer de compte, ne va pas lire les conditions. Si elle peut voter en 2 clics depuis son téléphone, elle vote. Sinon elle abandonne et ne reviendra pas.

**🛠️ Issa (28 ans) — le développeur PTR Niger / opérations techniques**
Développeur en interne PTR Niger qui maintient la plateforme pendant la fenêtre critique (1ᵉʳ-12 mai). Doit pouvoir consulter les logs, débloquer un compte, supprimer un vote frauduleux, basculer en maintenance si nécessaire. Profil technique : à l'aise SSH, connaît Laravel.

---

### Parcours 1 — Abdoul s'inscrit et fait campagne (chemin de succès)

**Scène d'ouverture.** Mardi 1ᵉʳ mai, 14h. Abdoul sort de son TD à la fac. Sur le mur du bâtiment info, une affiche grand format : *« CODEZ • INNOVEZ • GAGNEZ — 600 000 FCFA + ordinateur portable au gagnant. WebCamp.ptrniger.com. 9-10 mai. »* Un QR code en bas. Il dégaine son smartphone et scanne.

**Action montante.** La landing s'affiche en moins de 3 secondes. Photo héroïque, slogan, prix bien visibles, bouton CTA « Je m'inscris » en orange chaud. Il scrolle, voit la mention « les prix sont des bons de formation chez PTR Niger » — ça l'arrête une seconde, mais 600 000 FCFA de formation chez PTR Niger ça reste sérieux pour son CV. Il tape sur le bouton. Le formulaire est court : prénom, nom, email, téléphone, université, niveau, photo. Il prend un selfie en sortant de l'amphi, l'upload prend 4 secondes. Il coche les conditions et valide.

**Climax.** Page de confirmation : *« Bienvenue Abdoul ! Voici ton lien personnel : webcamp.ptrniger.com/p/abdoul-issoufou. Partage-le, fais voter tes amis, monte au classement. »* Trois gros boutons : WhatsApp, Facebook, Copier. Il appuie sur WhatsApp. Le message est pré-rédigé : *« Salam ! Je suis inscrit à WebCamp 2026, le concours de codage de PTR Niger. Aide-moi à monter au top, vote pour moi ici 👉 [lien]. »* Il l'envoie sur 3 groupes WhatsApp : sa promo, sa famille, ses potes du quartier.

**Résolution.** Le lendemain, son profil affiche 47 votes. Il est 12ᵉ au classement public. Le site lui montre clairement qui le devance et de combien. Il reposte sur Facebook avec une nouvelle phrase. Le 8 mai au soir, veille du concours, il est 4ᵉ avec 312 votes. La présence locale et la fierté familiale ont fait leur œuvre. Il dort mal — il a hâte d'être à demain.

**Capacités révélées :** landing rapide • formulaire mobile-first court avec upload photo • slug URL lisible • boutons partage avec messages pré-rédigés • leaderboard public mis à jour rapidement • affichage du rang et du gap avec les voisins de classement.

---

### Parcours 2 — Abdoul perd son lien (cas limite)

**Scène d'ouverture.** Trois jours après son inscription, Abdoul change de téléphone. Il a perdu l'historique WhatsApp. Il ne sait plus quelle est l'URL exacte de son profil — il sait juste « webcamp.ptrniger.com slash quelque chose ».

**Action montante.** Il retape l'URL racine du site. Sur la landing, il cherche un bouton « Mon profil ». Il en trouve un en haut à droite : « J'ai déjà un profil ». Il clique. Une mini-page lui demande son email ou téléphone d'inscription. Il saisit son numéro. Le système lui envoie un SMS (ou affiche directement) avec le lien de son profil.

**Climax.** Il retrouve son profil intact. Ses votes sont là, son rang est là. Soulagement.

**Résolution.** Il copie le lien dans son nouveau téléphone et reprend la campagne. Il poste sur Facebook avec un message en deux langues, français + haoussa, pour toucher les générations plus âgées de sa famille.

**Capacités révélées :** récupération de profil par email/téléphone (sans authentification compte/mot de passe) • envoi SMS ou affichage direct sécurisé • idempotence des inscriptions (pas de doublons s'il retape ses infos).

---

### Parcours 3 — Salma vote depuis WhatsApp (chemin viral)

**Scène d'ouverture.** Lundi 2 mai, 21h. Salma est dans le taxi, elle scrolle WhatsApp. Message d'Abdoul : *« Vote pour moi ! 👉 [lien] »*. Elle clique sans réfléchir.

**Action montante.** Le profil d'Abdoul s'affiche : sa photo, son université, son niveau, son compteur de votes (47), son rang (12ᵉ). Un gros bouton vert *« VOTER POUR ABDOUL »*. Pas de formulaire, pas de compte. Elle tape.

**Climax.** Une animation : le compteur passe de 47 à 48, un petit cœur s'envole, un message *« Merci pour ton vote ! Reviens demain pour soutenir Abdoul à nouveau. »*

**Résolution.** Elle ferme l'onglet. Total temps : 6 secondes. Elle ne se souviendra pas du nom du site, mais Abdoul aura gagné un vote.

**Capacités révélées :** profil candidat rapide à charger • bouton de vote frictionless • feedback immédiat post-vote • indication de la fréquence (revote autorisé après 24h) • protection IP de base sans CAPTCHA gênant en chemin nominal.

---

### Parcours 4 — Aïcha valide les inscriptions (admin)

**Scène d'ouverture.** Mercredi 3 mai, 9h. Aïcha ouvre son ordinateur. Le site admin lui montre 47 nouvelles inscriptions depuis hier soir. Elle doit traiter ça rapidement avant sa réunion de 10h.

**Action montante.** Le dashboard liste les 47 nouveaux profils sous forme de cards avec photo, nom, infos. Trois actions par card : « Valider », « Rejeter », « Demander photo correcte ». Elle scrolle. 42 sont parfaitement OK — clic groupé « tout valider » sur les coches. 3 ont des photos floues — elle clique « demander photo correcte » qui envoie un SMS automatique. 2 ont des photos clairement non-conformes (capture d'écran d'un autre site, photo collective) — « Rejeter » avec motif.

**Climax.** En 8 minutes, c'est traité. Elle exporte la liste actualisée au format CSV pour la partager avec le reste de l'équipe sur WhatsApp.

**Résolution.** Elle reçoit un appel d'un étudiant qui se plaint d'un vote qu'il a perdu. Elle ouvre la fiche profil de l'étudiant, voit les logs de votes (IP, timestamp), comprend que c'était un doublon retiré automatiquement, lui explique au téléphone. Tout est tracé.

**Capacités révélées :** auth admin simple (email/password) • dashboard cards avec photo + actions • validation par lot • notifications automatiques par SMS/email • export CSV en un clic • vue détaillée par profil avec historique de votes • logs auditable sur les votes.

---

### Parcours 5 — Issa gère un incident (opérations techniques)

**Scène d'ouverture.** 8 mai, 15h. Issa reçoit un message d'Aïcha : *« Le site rame, et un étudiant dit qu'il a 0 vote alors qu'il en avait 80. »*

**Action montante.** Issa SSH sur le serveur. Il regarde les logs Laravel via `tail -f storage/logs/laravel.log`. Il voit un pattern : un script bot a généré 4 000 requêtes de vote depuis 12 IPs en 3 minutes pour un profil concurrent. La protection IP a fonctionné : tous les votes en doublon ont été rejetés. Mais l'étudiant qui parle a été pris dans une suppression admin la veille.

**Climax.** Il accède au panneau admin spécial (URL non publique, auth séparée), restaure les 80 votes manuellement avec une note d'audit. Il ajuste le rate limiting NGINX pour bloquer plus agressivement les bots.

**Résolution.** Le site redémarre proprement. Aïcha reçoit l'info, prévient l'étudiant. Le tableau anti-fraude lui montre maintenant la liste des IPs blacklistées avec leur volume de tentatives.

**Capacités révélées :** logs structurés • rate limiting niveau infrastructure • panel admin avancé avec restauration • audit log immutable sur chaque vote • blacklist IP/empreinte • dashboard santé technique (uptime, RPS, DB latency).

---

### Synthèse des capacités révélées par les parcours

Les 5 parcours imposent au minimum les **groupes de capacités** suivants :

| Groupe | Capacités | Parcours qui l'imposent |
|--------|-----------|-------------------------|
| **Acquisition & landing** | Landing rapide, mobile-first, CTA fort, prix transparents | 1 |
| **Inscription candidat** | Formulaire court, upload photo redimensionné, validation téléphone Niger | 1 |
| **Profil partageable** | Slug lisible, page profil publique, boutons partage avec messages pré-rédigés | 1, 3 |
| **Récupération profil** | Sans authentification compte, par email/SMS | 2 |
| **Mécanique de vote** | Vote anonyme, anti-doublon IP, fenêtre 24h, feedback animé | 1, 3 |
| **Classement public** | Top 50 + pagination, mise à jour fréquente, position relative | 1 |
| **Admin candidats** | Liste, validation par lot, modération photos, notifications, export CSV | 4 |
| **Admin votes** | Vue par profil, logs, suppression motivée | 4, 5 |
| **Anti-fraude & opérations** | Rate limiting, blacklist IP, restauration de votes, audit log | 5 |
| **Conformité & contenu institutionnel** | Pages Conditions / Politique / Mentions / Formations PTR | Tous |

## Exigences spécifiques au domaine

Le domaine est classé en complexité **faible** : pas de régulation lourde type FERPA/COPPA/HIPAA, pas de paiement à traiter. Les exigences ci-dessous sont néanmoins à respecter pour limiter le risque réputationnel et juridique au Niger comme à l'international (notamment si la base est exploitée plus tard pour des inscrits hors Niger).

### Conformité & légal

- **Information explicite sur la nature des prix.** La phrase « Les prix sont des bons de formation utilisables exclusivement chez PTR Niger ; ils ne sont en aucun cas convertibles en cash » doit apparaître : (a) sur la landing à proximité du visuel des prix, (b) dans les conditions de participation, (c) dans les mentions légales, (d) dans les communications post-événement aux lauréats.
- **Consentement à la captation et au droit à l'image.** Au formulaire d'inscription, case à cocher obligatoire couvrant : (a) l'usage de la photo de profil sur le site, le classement public et les communications PTR Niger, (b) la captation photo/vidéo sur place les 9-10 mai, (c) la cession non-exclusive des droits d'image dans le cadre de la promotion de WebCamp et PTR Niger.
- **Mineurs.** Si un participant a moins de 18 ans, autorisation parentale écrite requise (à scanner et joindre — fonctionnalité V1.5 si nécessaire ; en V1, exiger 18+ minimum dans les conditions).
- **Vie privée RGPD-friendly.** Même hors juridiction UE, appliquer les bonnes pratiques : finalité explicite, droit d'accès, droit de suppression sur demande à un email PTR Niger, durée de conservation max 24 mois après l'événement (sauf consentement marketing prolongé).

### Contraintes techniques

- **Sécurité des données personnelles.** Photos stockées sur disque local serveur ou bucket privé (pas d'URL publique imprévisible mais accessibles via slug profil). HTTPS obligatoire (Let's Encrypt). Mots de passe admin hashés (bcrypt — défaut Laravel). Pas de stockage de mots de passe candidats (pas d'auth candidat en V1).
- **Protection contre les abus.** Rate limiting au niveau application (Laravel `throttle` middleware) et idéalement infrastructure (NGINX limit_req). Captcha invisible (hCaptcha ou Turnstile Cloudflare) déclenché si pattern anormal détecté.
- **Disponibilité fenêtre critique.** Sauvegarde DB toutes les 6 heures du 1ᵉʳ au 12 mai. Plan de bascule vers un serveur de secours documenté.
- **Audit log immutable** sur les événements sensibles : créations de profil, suppressions admin, modifications de votes, accès admin.

### Intégrations

- **WhatsApp** : pas d'API officielle nécessaire en V1 — un lien `wa.me/?text=...` suffit pour le partage. Si vraiment besoin d'envoyer des SMS de notification (rappel concours, confirmation inscription), passer par un agrégateur SMS local au Niger (Atlantique Telecom, Orange Niger API si disponible) — à confirmer.
- **Stockage photos** : stockage local serveur en V1 (avec backup cron). En croissance, S3-compatible (Bunny Storage, Wasabi, Scaleway).
- **Analytics** : Plausible ou Umami auto-hébergé (privacy-friendly), ou Google Analytics 4 si la simplicité prime.
- **Export CSV** vers le CRM PTR Niger : génération à la demande dans le panel admin.

### Risques spécifiques & atténuations

| Risque | Probabilité | Impact | Atténuation |
|--------|------------|--------|-------------|
| Fraude massive de votes (bots) | Élevée | Élevé | Rate limiting IP + empreinte navigateur + captcha conditionnel + vote unique par 24h |
| Abus modération photos (nudité, propos haineux) | Faible | Élevé | Validation manuelle admin avant publication ; signalement public possible |
| Pic de trafic qui casse le site (jour de l'affichage massif) | Moyenne | Élevé | Cache HTTP agressif sur landing/leaderboard, CDN si possible, preload |
| Perte de données pendant la fenêtre critique | Faible | Critique | Sauvegardes 6h + WAL MySQL + bascule serveur secours documentée |
| Litige sur les prix (« je voulais du cash ») | Faible | Moyen | Mention prix-en-bons à 4 endroits + acceptation conditions horodatée |
| Vol de photos personnelles | Faible | Moyen | URL profil par slug peu prédictible, pas d'index public exposant emails/téléphones |
| Indisponibilité du jour J (lieu, internet) | Moyenne | Élevé | Plan B logistique géré côté événementiel — hors scope plateforme |

## Innovation & schémas novateurs

WebCamp **n'innove pas** au sens technique strict — c'est un site Laravel/Tailwind classique. L'innovation est dans le **modèle d'affaires** et la **mécanique d'engagement** appliqués au contexte local nigérien.

### Zones d'innovation détectées

1. **Boucle d'acquisition fermée par les prix.** Transformer les prix d'un concours en bons de formation chez l'organisateur n'est pas une nouveauté absolue (les bourses-études existent depuis longtemps), mais l'**afficher en transparence dès la landing** — comme un atout, pas un astérisque — est un repositionnement marketing fort. Le pari : l'honnêteté brute génère plus de confiance qu'un cash promis qui pourrait soulever des questions fiscales ou logistiques.

2. **Inscription gamifiée par votes amis.** Les concours classiques séparent inscription (administrative) et compétition (technique). WebCamp fusionne les deux : la phase d'inscription **est déjà** une compétition publique, où la popularité sociale crée de la traction avant même que le concours technique ne commence. C'est une importation des mécaniques de social proof type Product Hunt / Indie Hackers, appliquée à un événement étudiant local.

3. **Mobilisation de WhatsApp comme canal viral natif.** Au lieu d'investir dans des publicités payantes Facebook ou Google, WebCamp parie sur le **réseau WhatsApp organique** — chaque inscrit étant un nœud actif de redistribution. Pour le contexte Niger où WhatsApp est de facto le réseau social dominant, c'est un alignement plus fort que les approches classiques copiées de l'Europe ou des États-Unis.

### Contexte concurrentiel

- **Concours pan-africains en ligne** (type Africa Code Week, Andela challenges) : présence forte mais distance — le candidat nigérien est un participant parmi des milliers, peu de visibilité locale.
- **Hackathons universitaires** : ponctuels, peu médiatisés, sans dimension prix substantielle, sans mécanique virale.
- **Bootcamps tech locaux** (Niger, Burkina) : recrutent par bouche-à-oreille et publicité directe — pas de format événementiel d'acquisition à fort effet de levier.

WebCamp se positionne dans un **espace blanc** : événement physique local + mécanique virale digitale + boucle commerciale assumée. Aucun concurrent identifié n'occupe les trois axes simultanément au Niger.

### Approche de validation

- **V1 = expérience contrôlée.** L'édition 2026 sert de validation grandeur nature avec des indicateurs définis (≥ 200 inscrits, ≥ 8 votes/candidat moyen, 3/3 lauréats activés). Si ces seuils tombent, le modèle est validé.
- **Boucle d'apprentissage rapide.** Mesurer chaque jour entre le 1ᵉʳ et le 8 mai les conversions par canal, les patterns de partage, les dropouts du formulaire. Ajuster la copy de la landing si nécessaire.
- **Post-mortem structuré au 31 mai 2026** sur l'ensemble de la mécanique : ce qui a marché, ce qui a sous-performé, ce qu'il faut industrialiser pour 2027.

### Plan de repli

- **Si la viralité ne prend pas** (≤ 3 votes/candidat moyen) : la mécanique « profil partageable » sera repositionnée en 2027 sans le leaderboard public, juste comme outil de fierté individuelle. La campagne s'appuiera plus fortement sur les affiches universitaires.
- **Si les bons de formation rebutent les candidats** (faible taux d'inscription) : édition 2027 ajoute une part cash (par ex. 30 % cash + 70 % bons) tout en gardant la transparence.
- **Si le modèle ne s'auto-finance pas** (peu de conversions post-événement) : passage à un modèle sponsorisé pour les éditions suivantes.

## Exigences spécifiques au type de projet (web_app)

### Vue d'ensemble — architecture web

WebCamp est une **application web Laravel multi-pages (MPA) server-rendered avec Blade**, enrichie d'**Alpine.js** pour les interactions légères (compteur de votes en temps réel, animations). Pas de SPA : la complexité d'un framework JS lourd (Vue/React) n'est pas justifiée par les fonctionnalités V1, et alourdirait inutilement le bundle pour des étudiants sur 4G capricieuse. Vite assure le bundling CSS/JS et le HMR en dev.

### Architecture côté serveur

- **Routes** : `routes/web.php` uniquement. Pas d'API publique en V1 (l'admin et le candidat passent par des routes web protégées).
- **Couches** : Controllers fins → Services pour la logique métier (inscription, vote, classement) → Eloquent Models pour la persistence.
- **Sessions** : sessions Laravel database-backed (table `sessions`), pas de Redis nécessaire à cette échelle.
- **Queue** : Laravel queue avec driver `database` pour les tâches asynchrones non bloquantes (envoi SMS/email, redimensionnement photo, génération exports CSV). Pas besoin de Redis V1.
- **Cache** : driver `database` ou `file` ; mise en cache du leaderboard (TTL 30s) pour éviter la surcharge DB sur les pics.

### SPA ou MPA — décision

**MPA Blade choisi.** Justification :
- Le site n'a que 7-8 pages distinctes, peu d'interactions inter-page complexes.
- Le SEO sur la page d'accueil et la page Formations est utile (Google Niger, partage Facebook avec Open Graph).
- Le coût de hot-reload SPA dépasse le bénéfice utilisateur ici.
- Les zones interactives (vote, classement) sont localisées et traitables avec Alpine.js + un endpoint JSON dédié pour le polling du compteur.

### Matrice de support navigateurs

| Navigateur | Versions supportées | Justification |
|-----------|---------------------|---------------|
| Chrome (Android, desktop) | 100+ (≈ 2 ans) | Majoritaire chez les étudiants nigériens |
| Safari iOS | 15+ | Couvre iPhone 8 et plus |
| Samsung Internet | 18+ | Très utilisé en Afrique |
| Firefox | 100+ | Minoritaire mais à supporter |
| Edge | Chromium 100+ | Marginal mais inclus |
| Internet Explorer | **Non supporté** | Bannière de mise à jour si détecté |
| Opera Mini | Best-effort | Présent en Afrique mode économie ; le site doit rester lisible mais peut perdre les animations |

### Design responsive — mobile-first

- **Breakpoints Tailwind 4** : par défaut (320px+), `sm:` (640px+), `md:` (768px+), `lg:` (1024px+), `xl:` (1280px+).
- **Conception mobile-first OBLIGATOIRE** : ≥ 80 % du trafic attendu sur smartphone via WhatsApp.
- **Cibles d'écran** : Android entrée de gamme 360x640, iPhone SE 375x667, jusqu'à desktop 1440px.
- **Photo upload** : input `accept="image/*" capture="user"` pour ouvrir directement la caméra/galerie sur mobile.
- **CTA mobile** : boutons d'action ≥ 48px de hauteur (taille tap recommandée).
- **Pas de hover-only** : toute interaction doit avoir un équivalent tap.

### Cibles de performance

- **Lighthouse mobile** : Performance ≥ 85, Accessibility ≥ 90, Best Practices ≥ 90.
- **Web Vitals** : LCP ≤ 2,5s, FID/INP ≤ 200ms, CLS ≤ 0,1 sur connexion 3G simulée.
- **Bundle JS initial** ≤ 50 KB gzip (Alpine.js ≈ 15 KB + custom).
- **Bundle CSS initial** ≤ 30 KB gzip (Tailwind 4 purgé).
- **Photo de profil** : redimensionnée serveur à 400x400 max, format WebP avec fallback JPG, ≤ 80 KB par photo.
- **Leaderboard polling** : toutes les 30 secondes via `fetch` JSON ; backoff exponentiel si erreur.
- **Time-to-First-Byte** ≤ 600ms en moyenne sur le serveur prod.

### Stratégie SEO

- **Périmètre limité** : SEO important sur la landing (`/`) et la page Formations (`/formations`) uniquement. Les profils candidats et le classement n'ont pas besoin d'être indexés.
- **Meta tags par défaut** :
  - Title : « WebCamp 2026 — Concours de codage PTR Niger | 9-10 mai, Niamey »
  - Description : ≤ 160 caractères, focus prix + dates + appel à inscription.
  - Canonical URL pour chaque page.
- **Open Graph + Twitter Card** : critique pour les partages WhatsApp/Facebook (preview riche avec image et titre). Image OG dédiée 1200x630.
- **Sitemap.xml** généré : landing, formations, conditions, politique, mentions.
- **robots.txt** : autoriser landing/formations/conditions/politique/mentions ; bloquer `/admin`, `/p/*` (profils), `/classement` (option), `/api/*`.
- **Données structurées** : schéma `Event` JSON-LD sur la landing (date, lieu, organisateur PTR Niger).

### Accessibilité

- **Cible WCAG 2.1 niveau AA** pour la landing et les pages institutionnelles. Niveau A acceptable pour les pages dynamiques (admin, profils) en V1.
- **Contraste** : ratio ≥ 4,5:1 sur le texte normal, ≥ 3:1 sur le texte large.
- **Navigation clavier** : tous les éléments interactifs accessibles via Tab, Enter, Espace.
- **Alt text** : photos de profil = nom du candidat, images héroïques = description sémantique.
- **Formulaire** : labels associés à chaque input (`<label for="...">`), messages d'erreur liés via `aria-describedby`, focus management après soumission.
- **Langue** : `<html lang="fr">` partout. Skip-link en haut de page.

### Considérations d'implémentation

- **Mise en cache HTTP agressive sur la landing** : `Cache-Control: public, max-age=300` pour absorber les pics ; révalidation rapide via ETag.
- **Compression** : Brotli si serveur le supporte, sinon Gzip.
- **CDN** : pas indispensable V1 (audience Niger localisée), mais Cloudflare gratuit recommandé pour le rate limiting et l'absorption des pics.
- **Images responsive** : balises `<picture>` + `srcset` pour servir WebP en priorité, JPG en fallback, et adapter la taille au device.
- **CSRF** : protection Laravel par défaut sur tous les formulaires sauf l'endpoint de vote anonyme (qui se protège autrement : rate limit + captcha conditionnel).
- **Erreurs 404 / 500** : pages personnalisées avec retour à la landing et message de réassurance.

## Cadrage du projet & développement par phases

> **Note** : Le périmètre détaillé MVP / Croissance / Vision a été établi dans la section « Périmètre produit » (plus haut). Cette section synthétise les **décisions stratégiques** de cadrage et la trajectoire opérationnelle, sans dupliquer les listes de fonctionnalités.

### Stratégie MVP & philosophie

**Approche MVP retenue : « Experience MVP » avec dimension validation marché.**

Le MVP n'est pas le minimum technique livrable — c'est **le minimum qui permet à la mécanique virale de fonctionner réellement le 1ᵉʳ mai 2026**. Sans landing convaincante, sans inscription fluide, sans profil partageable et sans leaderboard public, la campagne échoue. C'est une expérience utilisateur complète, pas une fonctionnalité technique isolée.

**Principes directeurs :**
- **Tout est négociable sauf le 8 mai 2026.** La date est fixe, le périmètre s'ajuste.
- **Mobile-first non négociable.** Le bureau est un nice-to-have de seconde priorité.
- **Manuel > automatique en V1.** L'admin valide les inscriptions à la main, génère les exports CSV à la main, gère les incidents au téléphone. Ne pas perdre de temps à automatiser ce qui sera fait 200 fois en 8 jours.
- **Pas de feature qui n'a pas été testée à la main avant le code.** Si un parcours est ambigu, on l'incarne sur papier d'abord.

**Ressources visées :**
- 1-2 développeurs Laravel (full-stack avec maîtrise Blade + Tailwind + Alpine.js).
- 1 designer UX-UI (à temps partiel) sur 4-5 jours pour la landing et les écrans candidat / vote / classement.
- 1 PM/coordinateur (Mounkaila) pour le pilotage et la priorisation au quotidien.
- Côté PTR Niger : 1 admin opérationnel (Aïcha-type) pour la modération et la communication candidate.

### Périmètre Phase 1 (MVP — livraison ≤ 8 mai 2026)

**Parcours utilisateurs supportés en MVP :**
- ✅ Parcours 1 — Étudiant s'inscrit et fait campagne (chemin de succès).
- ✅ Parcours 3 — Ami vote depuis WhatsApp (chemin viral).
- ✅ Parcours 4 — Admin valide les inscriptions (essentiel pour la modération).
- ⚠️ Parcours 2 — Récupération de profil : version dégradée acceptable (saisie email → affichage direct du lien sans SMS) en première itération ; SMS si temps disponible.
- ⚠️ Parcours 5 — Opérations techniques : panel admin restreint en V1 (logs accessibles via SSH, pas d'UI dédiée).

**Capacités obligatoires en MVP** (déjà détaillées en « Périmètre produit › MVP ») :
landing • formulaire inscription • profil partageable • boutons partage • vote anti-doublon IP • classement public • pages institutionnelles • admin minimal validation + export CSV.

### Périmètre Phase 2 — Croissance (post-événement, juin-décembre 2026)

Cette phase est **conditionnée par le succès** de la Phase 1 (≥ 200 inscrits, mécanique validée).

**Capacités planifiées :** espace candidat authentifié • galerie projets soumis • newsletter post-événement avec code promo formation • système de parrainage • statistiques publiques • anti-fraude renforcé (empreinte navigateur).

**Objectif business :** convertir la base candidats accumulée en pipeline d'apprenants PTR Niger sur 6 mois.

### Périmètre Phase 3 — Vision (édition 2027 et suivantes)

**Capacités planifiées :** multi-villes (Maradi, Zinder, Tahoua) • catégories thématiques (web, mobile, IA, fintech) • espace sponsors • plateforme régionale (Burkina, Mali, Tchad) • CRM intégré • mode hall of fame inter-éditions.

**Pré-requis :** validation du modèle économique de la Phase 1, capacité à mobiliser sponsors et partenaires institutionnels, équipe technique consolidée.

### Cadrage par les risques

| Catégorie | Risque principal | Stratégie |
|-----------|------------------|-----------|
| **Technique** | Délai serré (9 jours) versus périmètre MVP complet | Découper en stories de 2-4h, livrer par incréments quotidiens, prévoir 1 jour de buffer le 7-8 mai pour debug et ajustements |
| **Technique** | Pic de trafic le jour de la pose des affiches | Cache HTTP agressif + Cloudflare gratuit + load test rapide avant mise en prod |
| **Marché** | Faible inscription si l'offre n'est pas comprise | Tester la copy de la landing avec 5-10 étudiants avant le lancement officiel ; ajuster si besoin |
| **Marché** | Faible viralité (votes ≤ 3/candidat) | Pré-amorcer la mécanique avec les premiers inscrits (réseau direct PTR Niger), créer un effet boule de neige au démarrage |
| **Ressources** | Indisponibilité dev sur le sprint final | Documenter chaque feature dès sa livraison ; préparer un runbook minimal d'opérations pour qu'Aïcha puisse opérer seule pendant la fenêtre critique |
| **Ressources** | Overhead admin sous-estimé | Limiter le scope admin V1 aux 3 actions critiques (valider, rejeter, exporter) ; les fonctions avancées arrivent en post-événement |

### Décision de release

- **Mode de livraison : par phases (`phased`)**, conformément au brief produit qui définit explicitement MVP, Croissance et Vision.
- **Engagement V1** : tous les éléments listés en « MVP » du brief restent dans le périmètre Phase 1 — aucun n'a été déclassé silencieusement.
- **Hypothèses validables hebdomadairement** : volume d'inscriptions, coefficient viral, taux de conversion landing → inscription. Ces métriques sont suivies en temps réel et alimentent les décisions d'ajustement de la copy ou du parcours.

## Exigences fonctionnelles

> **Contrat de capacités.** Cette section liste **exhaustivement** les capacités du produit V1. Toute fonctionnalité absente de cette liste n'existera pas dans la livraison finale, sauf ajout explicite ultérieur. Les designers, architectes et développeurs s'appuient sur ce contrat pour cadrer leur travail. Les FR sont **agnostiques d'implémentation** (ils décrivent QUOI, pas COMMENT).

### Acquisition & découverte (landing)

- **FR1** : Un visiteur peut accéder à la landing page publique du concours sans authentification.
- **FR2** : Un visiteur voit, dès le pli au-dessus de la ligne de flottaison sur mobile, le slogan, les dates (9-10 mai 2026), le lieu (Niamey, Niger), et le visuel des prix.
- **FR3** : Un visiteur voit clairement, sur la landing, la mention « Les prix sont des bons de formation chez PTR Niger » à proximité du visuel des prix.
- **FR4** : Un visiteur peut déclencher l'inscription depuis la landing via un appel à l'action mis en évidence (CTA principal).
- **FR5** : Un visiteur peut consulter le compte à rebours jusqu'au lancement du concours depuis la landing.
- **FR6** : Un visiteur peut accéder depuis la landing aux pages Formations, Conditions, Politique, Mentions, et au lien de contact PTR Niger.
- **FR7** : Un visiteur partageant un lien vers la landing sur WhatsApp ou Facebook voit un aperçu riche (image, titre, description) grâce aux balises Open Graph et Twitter Card.

### Inscription candidat

- **FR8** : Un étudiant peut soumettre une candidature en fournissant : prénom, nom, email, téléphone (format Niger), université ou école, niveau d'étude, photo de profil.
- **FR9** : Un étudiant doit accepter explicitement les conditions de participation et la politique de confidentialité avant de pouvoir soumettre sa candidature (cases à cocher non pré-cochées).
- **FR10** : Un étudiant ne peut soumettre qu'une seule candidature par couple (email, téléphone) ; toute tentative de doublon est détectée et l'utilisateur est redirigé vers son profil existant.
- **FR11** : Un étudiant reçoit, immédiatement après inscription, son lien de profil personnel public et un message de confirmation explicite.
- **FR12** : Le système redimensionne automatiquement la photo de profil uploadée (cible 400×400, format optimisé), rejetant les fichiers non-image ou supérieurs à 5 Mo avec un message d'erreur clair.
- **FR13** : Le système valide le format du numéro de téléphone (préfixe Niger, longueur correcte) et signale les erreurs avant soumission.
- **FR14** : Un étudiant peut soumettre son inscription depuis un smartphone, en utilisant la caméra ou la galerie pour la photo, sans installation d'application.

### Profil public candidat

- **FR15** : Chaque candidat dispose d'une URL publique unique et lisible (slug basé sur son nom, ex. `/p/abdoul-issoufou`).
- **FR16** : Un visiteur consultant un profil candidat voit : photo, nom complet, université ou école, niveau d'étude, compteur de votes, rang au classement.
- **FR17** : Un visiteur peut voter pour le candidat directement depuis sa page profil, sans création de compte.
- **FR18** : Un visiteur peut partager le profil d'un candidat via WhatsApp, Facebook, X/Twitter, ou en copiant le lien, depuis des boutons dédiés sur la page profil.
- **FR19** : Le candidat lui-même retrouve sur sa page profil des boutons de partage avec un message pré-rédigé adapté à chaque canal.
- **FR20** : Le profil candidat affiche le statut de validation (en attente / validé / rejeté) — uniquement aux candidats non encore validés (pas en public).

### Mécanique de vote

- **FR21** : Un visiteur peut voter une fois par profil candidat dans une fenêtre glissante de 24 heures, identifié par son adresse IP et empreinte minimale.
- **FR22** : Le système empêche les votes en doublon dans la fenêtre de 24h et affiche un message indiquant quand le prochain vote sera possible.
- **FR23** : Le système déclenche un défi captcha (invisible ou visible selon le risque détecté) lorsqu'un pattern de votes anormal est observé sur une IP ou un profil.
- **FR24** : Le compteur de votes du profil candidat est mis à jour visuellement en temps quasi réel après un vote (animation + nouvelle valeur).
- **FR25** : Le système conserve un journal d'audit immutable de chaque tentative de vote (réussie, rejetée, suspectée), incluant timestamp, IP et empreinte navigateur.

### Classement public

- **FR26** : Tout visiteur peut consulter un classement public listant les candidats validés, classés par nombre de votes décroissant.
- **FR27** : Le classement affiche par défaut les 50 premiers candidats avec photo, nom, université, votes, rang.
- **FR28** : Un visiteur peut paginer ou rechercher au-delà du top 50 dans le classement.
- **FR29** : Le classement est mis à jour au plus tard 30 secondes après chaque vote validé (cache à TTL court ou polling).
- **FR30** : Un candidat consultant le classement voit sa propre position mise en avant visuellement, ainsi que les candidats immédiatement au-dessus et au-dessous de lui.

### Récupération de profil

- **FR31** : Un candidat ayant perdu le lien de son profil peut le retrouver en saisissant son email ou téléphone d'inscription depuis une page de récupération.
- **FR32** : Le système confirme la récupération soit en affichant directement le lien (premier niveau V1), soit en envoyant un SMS/email avec le lien (V1.5 si capacité).
- **FR33** : La récupération de profil ne nécessite jamais la création d'un compte ou la définition d'un mot de passe par le candidat (en V1).

### Pages institutionnelles & légales

- **FR34** : Tout visiteur peut consulter une page « Formations » présentant le catalogue PTR Niger (formations clés, durée, format, valeur indicative en FCFA).
- **FR35** : Tout visiteur peut consulter une page « Conditions de participation » contenant le règlement complet du concours, incluant la mention explicite de la nature des prix (bons de formation), les critères d'éligibilité, le droit à l'image et l'âge minimum requis.
- **FR36** : Tout visiteur peut consulter une page « Politique de confidentialité » détaillant l'usage des données personnelles, des photos, la durée de conservation et les droits utilisateurs.
- **FR37** : Tout visiteur peut consulter une page « Mentions légales » contenant l'éditeur (PTR Niger), l'hébergeur, les contacts, et la clause prix-en-bons-de-formation.

### Administration & modération

- **FR38** : Un administrateur PTR Niger peut s'authentifier sur un panneau admin protégé par identifiant et mot de passe.
- **FR39** : Un administrateur peut consulter la liste des inscriptions en attente de validation, triée par date.
- **FR40** : Un administrateur peut valider, rejeter, ou demander une nouvelle photo pour chaque inscription (action unitaire et action groupée).
- **FR41** : Un administrateur peut consulter le détail d'un profil candidat (informations, photo, historique des votes).
- **FR42** : Un administrateur peut supprimer un vote frauduleux ou un profil non-conforme avec saisie d'un motif obligatoire conservé en audit log.
- **FR43** : Un administrateur peut exporter au format CSV la liste complète des inscrits validés (avec leurs informations et compteurs de votes) à tout moment.
- **FR44** : Un administrateur peut consulter la liste des votes rejetés ou suspectés, avec leurs motifs et IP source.

### Opérations & audit

- **FR45** : Le système conserve un journal d'audit immutable des actions admin sensibles (validations, rejets, suppressions), incluant identifiant admin, action, cible, timestamp.
- **FR46** : Un opérateur technique peut consulter via SSH les logs applicatifs Laravel pour diagnostiquer les incidents.
- **FR47** : Le système expose un endpoint de santé (`/up`) confirmant la disponibilité de la base de données et de l'application.
- **FR48** : Le système enregistre les métriques basiques de trafic et conversion (visiteurs, inscriptions, votes) accessibles à l'administrateur.

### Communication & notifications (V1.5 si capacité)

- **FR49** *(croissance)* : Le système peut envoyer un SMS ou email automatique au candidat lors de la validation, du rejet, ou de la demande de nouvelle photo.
- **FR50** *(croissance)* : Le système peut envoyer un email de rappel J-1 du concours à tous les inscrits validés.

> Les FR marqués *(croissance)* relèvent de la Phase 2 et ne sont pas attendus dans le MVP livré le 8 mai 2026.

## Exigences non-fonctionnelles

> Cette section ne couvre que les catégories qui ont un impact réel sur WebCamp. Les NFR sont exprimés en critères mesurables et testables.

### Performance

- **NFR-P1** : La landing page atteint un Largest Contentful Paint ≤ 2,5 secondes sur connexion 3G simulée (Lighthouse mobile, percentile 75).
- **NFR-P2** : La landing page atteint un Time-to-Interactive ≤ 3 secondes sur 3G simulée.
- **NFR-P3** : La page profil candidat se charge en moins de 1,5 seconde côté serveur (TTFB), incluant l'affichage de la photo redimensionnée.
- **NFR-P4** : Le compteur de votes du profil et le classement public se rafraîchissent au plus tard 30 secondes après chaque vote validé.
- **NFR-P5** : Le bundle JavaScript initial est ≤ 50 KB gzip ; le bundle CSS initial est ≤ 30 KB gzip.
- **NFR-P6** : Le score Lighthouse mobile est ≥ 85 en Performance, ≥ 90 en Accessibility, ≥ 90 en Best Practices, ≥ 90 en SEO sur la landing.
- **NFR-P7** : L'upload + redimensionnement d'une photo de profil de 5 Mo aboutit en ≤ 8 secondes sur connexion 4G.
- **NFR-P8** : Le formulaire d'inscription complet (de la première saisie à la confirmation) doit pouvoir être complété en ≤ 90 secondes sur smartphone par un utilisateur médian.

### Sécurité

- **NFR-S1** : L'ensemble du trafic est servi en HTTPS exclusivement (HTTP redirige vers HTTPS), avec certificat Let's Encrypt et HSTS activé (`max-age` ≥ 31536000).
- **NFR-S2** : Les mots de passe administrateurs sont hashés via bcrypt (coût ≥ 12) ; aucun mot de passe n'est stocké en clair.
- **NFR-S3** : Les sessions admin expirent après 60 minutes d'inactivité ; une nouvelle authentification est requise.
- **NFR-S4** : Tous les formulaires authentifiés sont protégés par un token CSRF Laravel ; le formulaire d'inscription publique est protégé par un mécanisme équivalent (token signé ou token captcha).
- **NFR-S5** : Les uploads d'images sont validés côté serveur (type MIME réel, dimensions, taille ≤ 5 Mo) ; les fichiers exécutables ou non-images sont rejetés.
- **NFR-S6** : Les photos de profil et données personnelles ne sont accessibles que via les URLs autorisées (slug profil public, panel admin auth) ; aucun listing public de répertoire.
- **NFR-S7** : Le journal d'audit (votes, actions admin) est conservé en append-only (impossible à modifier ou effacer hors administration de la base par un opérateur authentifié).
- **NFR-S8** : Toute donnée personnelle peut être supprimée sur demande à un email de contact PTR Niger, conformément à la politique de confidentialité, dans un délai ≤ 30 jours.
- **NFR-S9** : Les en-têtes de sécurité standards sont activés : `Content-Security-Policy` restrictive, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`.
- **NFR-S10** : Aucun secret applicatif (clé API, mot de passe BD, `APP_KEY`) n'est versionné dans Git ; tous sont dans `.env` ignoré.

### Scalabilité & disponibilité

- **NFR-D1** : Le site supporte un pic de 500 visiteurs simultanés sur la landing sans dégradation perceptible (P95 < 2× P50 baseline).
- **NFR-D2** : Le site supporte 1 000 votes par minute en pic sans perte de votes ni timeout côté utilisateur.
- **NFR-D3** : La disponibilité ciblée est ≥ 99 % sur la fenêtre 1ᵉʳ-12 mai 2026 (≤ 7 minutes d'indisponibilité par jour en moyenne).
- **NFR-D4** : Une sauvegarde complète de la base de données est réalisée toutes les 6 heures pendant la fenêtre critique, avec au moins 7 jours de rétention.
- **NFR-D5** : Le système est capable de redémarrer (full reboot serveur) en ≤ 5 minutes, en restaurant la dernière sauvegarde si nécessaire.
- **NFR-D6** : Le système gère une croissance jusqu'à 5 000 candidats inscrits et 100 000 votes au total sans modification d'architecture (capacité Phase 1).

### Accessibilité

- **NFR-A1** : Les pages publiques (landing, formations, conditions, politique, mentions, profil candidat, classement) atteignent le niveau WCAG 2.1 AA.
- **NFR-A2** : Les pages dynamiques admin atteignent au minimum le niveau WCAG 2.1 A.
- **NFR-A3** : Le ratio de contraste texte-fond est ≥ 4,5:1 sur le texte normal et ≥ 3:1 sur le texte large (≥ 18px ou 14px gras).
- **NFR-A4** : Tous les éléments interactifs (boutons, liens, formulaires) sont accessibles via la navigation clavier et focusables avec un indicateur visuel clair.
- **NFR-A5** : Les images significatives ont un attribut `alt` descriptif ; les images décoratives ont `alt=""`.
- **NFR-A6** : Tous les champs de formulaire ont un `<label>` associé ; les messages d'erreur sont liés aux champs via `aria-describedby`.
- **NFR-A7** : La langue du document est déclarée via `<html lang="fr">` ; les textes en langues autres (haoussa, anglais ponctuel) sont marqués avec `lang="..."`.

### Compatibilité & support navigateurs

- **NFR-C1** : Le site fonctionne pleinement sur Chrome 100+, Safari 15+, Firefox 100+, Samsung Internet 18+, Edge Chromium 100+.
- **NFR-C2** : Le site reste lisible et fonctionnel (sans animations) sur Opera Mini en mode économie de données.
- **NFR-C3** : Internet Explorer n'est pas supporté ; une bannière invite à mettre à jour le navigateur si détecté.
- **NFR-C4** : Le site est utilisable sur des écrans de 320px de largeur (iPhone SE 1ʳᵉ génération) à 1920px (desktop full-HD).

### Intégration

- **NFR-I1** : Le partage WhatsApp utilise `https://wa.me/?text=` avec message URL-encodé pré-rempli ; aucune dépendance à une API officielle WhatsApp.
- **NFR-I2** : Le partage Facebook utilise les meta tags Open Graph (`og:title`, `og:description`, `og:image`) pour générer un aperçu riche.
- **NFR-I3** : Le partage X/Twitter utilise les Twitter Cards (`twitter:card`, `twitter:title`, `twitter:image`).
- **NFR-I4** *(croissance)* : L'envoi de SMS de notification, si activé, passe par un fournisseur SMS opérant au Niger (Atlantique Telecom, Orange, ou agrégateur Twilio à confirmer) ; échec d'envoi loggé sans bloquer l'inscription.
- **NFR-I5** : L'export CSV admin est compatible Excel et Google Sheets (encodage UTF-8 BOM, séparateur `,`, échappement standard).

### Maintenabilité & opérations

- **NFR-M1** : Le code source suit les standards Laravel Pint (formatage automatique).
- **NFR-M2** : Les migrations de base sont versionnées et idempotentes ; toute migration de prod est réversible (`down`).
- **NFR-M3** : Un runbook documenté est livré avec le MVP, couvrant : démarrage, arrêt, sauvegarde manuelle, restauration, blacklist IP, restauration de votes supprimés.
- **NFR-M4** : Les logs applicatifs Laravel sont rotés quotidiennement, conservés 14 jours minimum, et ne contiennent aucune donnée personnelle sensible (téléphone, email) en clair.
- **NFR-M5** : La couverture de tests automatisés (PHPUnit) cible les flux critiques : inscription, vote, anti-doublon, modération admin (couverture ≥ 60 % sur le code métier — pas un objectif global).

## Glossaire & conventions

### Acronymes

| Acronyme | Signification |
|----------|---------------|
| **PTR** | Pro Technologie & Révolution (entreprise commanditaire) |
| **MVP** | Minimum Viable Product — périmètre minimum livrable utile |
| **MPA** | Multi-Page Application — site web multi-pages server-rendered |
| **SPA** | Single Page Application — application web monopage |
| **FCFA** | Franc CFA (devise du Niger et de la zone UEMOA) |
| **CTA** | Call To Action — appel à action (bouton, lien) |
| **TTI** | Time-to-Interactive — temps avant interactivité |
| **LCP** | Largest Contentful Paint — temps de rendu du plus grand contenu visible |
| **TTFB** | Time-to-First-Byte — temps avant premier octet serveur |
| **WCAG** | Web Content Accessibility Guidelines |
| **OG** | Open Graph (méta-tags pour aperçus sociaux) |
| **RGPD** | Règlement Général sur la Protection des Données |
| **HMR** | Hot Module Replacement (rechargement à chaud Vite) |

### Conventions de notation

- **FR1, FR2, …** : Exigences fonctionnelles numérotées séquentiellement (capability contract).
- **NFR-P1, NFR-S1, …** : Exigences non-fonctionnelles préfixées par catégorie (P = Performance, S = Sécurité, D = Disponibilité/Scalabilité, A = Accessibilité, C = Compatibilité, I = Intégration, M = Maintenabilité).
- **⚠ Hypothèse** : Élément à valider explicitement avec le commanditaire.
- ***(croissance)*** : Élément planifié pour la Phase 2, hors MVP.

### Acteurs canoniques

- **Étudiant / Candidat** : utilisateur primaire qui s'inscrit au concours.
- **Visiteur** : toute personne accédant au site sans être inscrit (incluant les votants).
- **Votant** : visiteur qui exprime un vote sur un profil candidat.
- **Administrateur PTR Niger** : utilisateur authentifié avec accès au panel admin (modération, exports).
- **Opérateur technique** : développeur PTR Niger en charge du maintien de la plateforme (accès SSH, logs, restauration).

## Synthèse & prochaines étapes

### Ce que ce PRD garantit

Ce PRD constitue le **contrat de capacités** de WebCamp V1. Il documente :

- **La vision et le différenciateur** (boucle d'acquisition fermée par les bons de formation, viralité par profil partageable, ancrage local irréductible).
- **Les critères de succès SMART** sur trois horizons : campagne (avant 8 mai), événement (9-10 mai), business (T+90 jours).
- **Les 5 parcours utilisateurs** narratifs couvrant Étudiant (succès et cas limite), Votant viral, Admin, Opérations techniques.
- **50 exigences fonctionnelles** organisées en 9 domaines de capacité, agnostiques d'implémentation.
- **Les exigences non-fonctionnelles mesurables** sur Performance, Sécurité, Disponibilité, Accessibilité, Compatibilité, Intégration, Maintenabilité.
- **La roadmap par phases** MVP / Croissance / Vision avec décisions de cadrage explicites.
- **Les 10 décisions opérationnelles ouvertes** identifiées dans le brief produit (équipes ou solo, jury, capacité, etc.) — à trancher avant le démarrage du dev.

### Hypothèses critiques à valider cette semaine

Avant tout démarrage de design ou d'architecture, les points suivants doivent être confirmés avec PTR Niger :

1. **Format du concours** : solo ou équipes ? Le formulaire d'inscription en dépend.
2. **Capacité maximale** d'inscrits — y a-t-il un plafond logistique ?
3. **Date d'ouverture des inscriptions** : 1ᵉʳ mai ou avant ?
4. **Jury et critères de notation** : annoncés à l'avance ou révélés sur place ?
5. **Stratégie anti-fraude votes** : vote unique global ou par candidat (la V1 fait l'hypothèse 1 par candidat / 24h glissantes).
6. **Logistique du lieu physique** (Wi-Fi, capacité salle, restauration).
7. **Texte du règlement** (Conditions de participation) : à rédiger formellement par PTR Niger.
8. **Fournisseur SMS** si on active les notifications V1.5 (Atlantique, Orange, agrégateur).
9. **Stratégie de communication** post-événement vers les non-lauréats (offre commerciale).
10. **Hébergement et infrastructure** de production (VPS, dédié, cloud — décision Step Architecture).

### Workflows BMad recommandés en aval

Ce PRD alimente directement quatre workflows BMad à enchaîner sur les 9 jours qui restent :

| Ordre | Workflow | Objectif | Priorité | Délai conseillé |
|-------|----------|----------|----------|-----------------|
| 1 | `bmad-create-ux-design` | Maquettes / wireframes : landing, inscription, profil, classement, admin | Critique | 1-2 mai |
| 2 | `bmad-create-architecture` | Architecture Laravel : modèles, controllers, services, DB schema MySQL, déploiement | Critique | 1-2 mai (parallèle UX) |
| 3 | `bmad-create-epics-and-stories` | Découpage en epics et user stories prêtes pour les devs | Critique | 2-3 mai |
| 4 | `bmad-dev-story` | Implémentation story par story | Critique | 3-7 mai |
| — | `bmad-check-implementation-readiness` | Validation finale avant le rush dev | Recommandé | 2 mai au plus tard |

### Risque calendaire global

Avec 9 jours avant l'événement et un MVP livré ≤ 8 mai 2026, le **risque dominant est calendaire**, pas technique. Recommandations opérationnelles :

- Geler la copy de la landing (textes définitifs) au plus tard le 3 mai pour avoir 5 jours de campagne avant l'événement.
- Mettre en prod une **version « squelette navigable »** dès le 4 mai (toutes les pages accessibles, vraies données ou mock crédible) pour pouvoir commencer la campagne d'affichage.
- Réserver le 7 mai aux corrections d'urgence et au load test ; **pas de feature nouvelle** après le 6 mai au soir.
- Aligner avec le service impression des affiches : délai habituel 48-72h, donc lancer le « bon à tirer » au plus tard le 4 mai.

---

🎉 **PRD WebCamp 2026 complet.** Prêt pour le passage en design UX, architecture et découpage en stories.
