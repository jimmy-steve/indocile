# INDOCILE
### Le Web hors des rangs.

**Pas de permission. Pas de frontières. Juste du Web libre.**

INDOCILE est un projet de plateforme culturelle indépendante consacré à la découverte, à la création et au partage de contenus alternatifs.

Musique underground, culture indépendante, artistes émergents, fanzines, publications DIY et initiatives libres : INDOCILE veut donner de la visibilité à celles et ceux qui créent en dehors des circuits traditionnels.

Ce projet repose sur une idée simple :

> Le Web devrait appartenir aux gens qui le font vivre, pas uniquement aux plateformes qui le contrôlent.

---

## SOMMAIRE

- [Le projet](#-le-projet)
- [Notre vision](#-notre-vision)
- [Les univers INDOCILE](#-les-univers-indocile)
- [Fonctionnalités](#-fonctionnalités)
- [Technologies](#-technologies)
- [Identité visuelle](#-identité-visuelle)
- [Installation locale](#-installation-locale)
- [Configuration](#-configuration)
- [Commandes utiles](#-commandes-utiles)
- [Structure du projet](#-structure-du-projet)
- [Développement et contribution](#-développement-et-contribution)
- [Feuille de route](#-feuille-de-route)
- [Philosophie](#-philosophie)
- [Licence](#-licence)

---

## 🔥 LE PROJET

INDOCILE est une plateforme indépendante qui rassemble différents univers de la culture alternative.

Ce n'est pas un réseau social traditionnel.

Ce n'est pas un média formaté pour plaire aux algorithmes.

Ce n'est pas une vitrine publicitaire de plus.

C'est un espace numérique conçu pour faire découvrir des idées, des créations, des artistes et des publications qui méritent d'être vus et entendus.

Le projet est développé avec Laravel et évolue progressivement vers une plateforme communautaire et éditoriale complète.

### Objectifs

- Faire découvrir la culture indépendante.
- Donner de la visibilité aux artistes et créateurs.
- Mettre en valeur les fanzines et les publications DIY.
- Réunir des ressources et initiatives indépendantes.
- Favoriser les échanges entre membres.
- Construire un espace numérique avec une identité forte.
- Développer une plateforme qui ne dépend pas d'une logique de contenu uniformisé.

---

## ✊ NOTRE VISION

INDOCILE défend une culture accessible, libre et indépendante.

Nous croyons :

- À la création sans permission.
- À la liberté d'expression.
- À la diversité culturelle.
- Aux projets indépendants.
- À la découverte plutôt qu'à la consommation passive.
- À la communauté plutôt qu'à la course aux abonnés.
- Aux idées plutôt qu'aux tendances imposées.

**Faire du bruit. Créer. Partager. Exister.**

---

## 🎸 LES UNIVERS INDOCILE

La plateforme est organisée autour de plusieurs sections complémentaires.

### 01 — Culture

Un espace consacré à la culture indépendante, aux mouvements alternatifs, aux idées et aux expressions qui sortent des sentiers battus.

### 02 — Musique

Un espace de découverte musicale consacré notamment aux scènes :

- Punk.
- Rock alternatif.
- Underground.
- Indie.
- DIY.
- Musique indépendante.

### 03 — Artistes

Une vitrine destinée aux artistes, illustrateurs, photographes, créateurs et autres esprits indépendants.

L'objectif est de mettre en valeur leur travail et de faciliter leur découverte.

### 04 — Fanzines

Un univers central du projet.

Les fanzines représentent une forme de création libre, artisanale et indépendante.

Cette section est destinée à accueillir :

- Fanzines.
- Publications indépendantes.
- Magazines DIY.
- Illustrations.
- Articles.
- Écrits personnels.
- Projets éditoriaux.

### 05 — Répertoire

Un espace de découverte regroupant des ressources, des projets, des initiatives et des références indépendantes.

### 06 — Communauté

Un espace de rencontre et d'échange destiné aux membres INDOCILE.

L'objectif est de créer un environnement où les idées peuvent circuler librement.

### 07 — Recherche

Un point d'entrée pour explorer les différents univers de la plateforme.

La première version propose une recherche dans les sections publiques. L'indexation des futurs contenus éditoriaux et des profils pourra être ajoutée progressivement.

---

## ⚙️ FONCTIONNALITÉS

Le projet évolue progressivement. Voici les principaux éléments de son architecture.

### Site public

- Page d'accueil.
- Navigation principale.
- Pages Culture, Musique et Artistes.
- Section Fanzines.
- Répertoire indépendant.
- Communauté.
- Interface de recherche.
- Identité visuelle responsive.

### Comptes et authentification

Le projet utilise Laravel Breeze pour les fonctionnalités d'authentification.

Les rôles prévus dans l'architecture sont :

| Rôle | Description |
|---|---|
| Administrateur | Gestion et administration de la plateforme |
| Éditeur | Gestion des contenus éditoriaux |
| Membre | Accès à l'espace membre |

L'inscription publique doit attribuer le rôle de membre par défaut. Les privilèges administratifs ne doivent jamais être attribués par un formulaire public.

### Administration

L'architecture prévoit un espace d'administration permettant progressivement de gérer :

- Les utilisateurs.
- Les rôles et permissions.
- Les contenus.
- Les publications.
- Les différentes sections de la plateforme.
- Les paramètres généraux.

### Recherche

La recherche initiale permet de découvrir les différentes sections publiques d'INDOCILE.

Elle est conçue pour évoluer vers une recherche centralisée dans les contenus enregistrés sur la plateforme.

---

## 💻 TECHNOLOGIES

INDOCILE est développé avec une architecture Laravel moderne.

| Technologie | Utilisation |
|---|---|
| PHP 8.2+ | Langage serveur |
| Laravel 12 | Framework principal |
| MySQL / SQLite | Gestion des données |
| Blade | Moteur de templates |
| Bootstrap 5.3 | Interface et composants |
| Bootstrap Icons | Icônes |
| Sass / SCSS | Styles personnalisés |
| Vite | Compilation des ressources |
| JavaScript | Interactions côté client |
| Laravel Breeze | Authentification |
| Git | Gestion des versions |
| GitHub | Hébergement du code source |

Les versions exactes des dépendances sont définies dans `composer.json`, `composer.lock` et les fichiers npm du projet.

---

## 🎨 IDENTITÉ VISUELLE

INDOCILE possède une identité inspirée de la culture DIY, du punk, des fanzines et de l'esthétique des publications indépendantes.

L'interface cherche volontairement à se distinguer des designs corporatifs conventionnels.

### Palette de couleurs

| Couleur | Code | Utilisation |
|---|---|---|
| Noir | `#111111` | Fonds et typographie |
| Rouge | `#D92727` | Accents et éléments forts |
| Papier | `#E8E3D5` | Fonds éditoriaux |
| Blanc cassé | `#F5F2E9` | Contrastes |
| Gris | `#777268` | Texte secondaire |

### Typographies

- **Permanent Marker** — Titres manuscrits et effets Sharpie.
- **Rock Salt** — Annotations et détails manuscrits.
- **Barlow Condensed** — Titres et typographie éditoriale.
- **DM Sans** — Texte courant et lisibilité.

### Principes de design

- Esthétique photocopie et collage.
- Affiches DIY.
- Textures papier.
- Typographie expressive.
- Contrastes marqués.
- Éléments graphiques décalés.
- Animations discrètes.
- Interface responsive.
- Respect des préférences de réduction des animations.

---

## 🚀 INSTALLATION LOCALE

### Prérequis

Avant de commencer, assure-toi d'avoir installé :

- PHP 8.2 ou supérieur.
- Composer.
- Node.js et npm.
- Git.
- MySQL ou SQLite.

### 1. Cloner le dépôt

```bash
git clone https://github.com/jimmy-steve/indocile.git
```

Accéder au dossier :

```bash
cd indocile
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configurer l'environnement

Créer une copie du fichier d'environnement :

```bash
cp .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

### 5. Configurer la base de données

Pour une installation locale avec SQLite :

Créer le fichier :

```bash
touch database/database.sqlite
```

Dans le fichier `.env` :

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Pour une installation MySQL, configurer plutôt :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=indocile
DB_USERNAME=root
DB_PASSWORD=
```

Adapter les identifiants à ton environnement local.

### 6. Exécuter les migrations

```bash
php artisan migrate
```

Si des seeders sont disponibles et configurés pour ton environnement :

```bash
php artisan db:seed
```

### 7. Compiler les ressources

Pour le développement :

```bash
npm run dev
```

Pour générer les fichiers de production :

```bash
npm run build
```

### 8. Démarrer le serveur

```bash
php artisan serve
```

Ouvrir :

```text
http://127.0.0.1:8000
```

---

## 🔧 CONFIGURATION

Les principales variables d'environnement sont définies dans `.env`.

Exemple de configuration locale :

```env
APP_NAME=INDOCILE
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_CA

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

**Important :**

- Ne jamais publier le fichier `.env`.
- Ne jamais partager la clé `APP_KEY`.
- Désactiver `APP_DEBUG` en production.
- Utiliser des identifiants de base de données sécurisés.
- Ne jamais lancer une migration destructive en production sans sauvegarde préalable.

---

## 🛠 COMMANDES UTILES

### Laravel

```bash
php artisan serve
php artisan migrate
php artisan migrate:status
php artisan route:list
php artisan optimize:clear
php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Vite et npm

```bash
npm install
npm run dev
npm run build
```

### Git

Vérifier les modifications :

```bash
git status
```

Ajouter les modifications :

```bash
git add -A
```

Créer un commit :

```bash
git commit -m "feat: description du changement"
```

Envoyer les modifications :

```bash
git push
```

---

## 📁 STRUCTURE DU PROJET

Les principaux répertoires de l'application Laravel sont organisés comme suit :

```text
indocile/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   └── PublicPageController.php
│   │   └── Middleware/
│   │
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── build/
│
├── resources/
│   ├── scss/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── components/
│       ├── layouts/
│       └── pages/
│           ├── home.blade.php
│           ├── culture.blade.php
│           ├── musique.blade.php
│           ├── artistes.blade.php
│           ├── fanzines.blade.php
│           ├── repertoire.blade.php
│           ├── communaute.blade.php
│           └── search.blade.php
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── storage/
│
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
└── README.md
```

Cette structure présente les principaux éléments attendus. Les fichiers et sous-dossiers peuvent évoluer avec le développement.

---

## 🗺 FEUILLE DE ROUTE

INDOCILE est un projet évolutif. Voici les grandes orientations envisagées.

### Site public

- [x] Identité visuelle INDOCILE.
- [x] Navigation principale.
- [x] Page d'accueil.
- [x] Pages publiques principales.
- [x] Première interface de recherche.
- [ ] Contenus éditoriaux dynamiques.
- [ ] Gestion des métadonnées et du référencement.
- [ ] Optimisation des performances.

### Comptes et administration

- [x] Authentification Laravel Breeze.
- [ ] Finalisation des rôles et permissions.
- [ ] Gestion complète des membres.
- [ ] Tableau de bord administrateur.
- [ ] Gestion des contenus.
- [ ] Gestion des publications.

### Culture et publications

- [ ] Articles et dossiers.
- [ ] Catalogue de fanzines.
- [ ] Profils d'artistes.
- [ ] Soumission de publications.
- [ ] Gestion des médias.
- [ ] Répertoire dynamique.

### Communauté

- [ ] Profils publics.
- [ ] Discussions.
- [ ] Publications des membres.
- [ ] Commentaires.
- [ ] Modération.
- [ ] Notifications.

### Recherche

- [x] Recherche dans les sections publiques.
- [ ] Recherche dans les publications.
- [ ] Recherche dans les profils.
- [ ] Filtres par catégorie.
- [ ] Indexation centralisée.

Les cases cochées représentent les éléments déjà présents dans la première version du projet, et non une garantie que toutes les fonctionnalités sont déjà finalisées.

---

## 🤘 DÉVELOPPEMENT ET CONTRIBUTION

INDOCILE est un projet en construction.

Les idées, les propositions et les contributions qui respectent la philosophie du projet sont les bienvenues.

Pour proposer une amélioration :

1. Forker le dépôt.
2. Créer une branche dédiée.
3. Effectuer les modifications.
4. Tester les changements.
5. Soumettre une Pull Request avec une description claire.

Exemple :

```bash
git checkout -b feature/nom-de-la-fonctionnalite
```

Garder les changements ciblés, documenter les fonctionnalités et éviter d'introduire des dépendances inutiles.

---

## 🖤 PHILOSOPHIE

INDOCILE n'a pas été créé pour plaire à tout le monde.

Il existe pour celles et ceux qui préfèrent créer plutôt que suivre, découvrir plutôt que consommer, partager plutôt que garder pour soi.

Nous croyons encore aux projets faits avec conviction.

Aux publications bricolées.

Aux artistes indépendants.

Aux scènes locales.

Aux idées qui dérangent.

Aux communautés qui se construisent sans attendre qu'on leur donne la permission.

**Le Web est à nous.**

**Fais du bruit. Pas du trafic.**

---

## 📄 LICENCE

Le régime de licence du projet doit être défini par son propriétaire avant toute redistribution ou réutilisation.

Sauf indication contraire, aucune autorisation de réutilisation du code, de la marque ou des éléments graphiques n'est accordée par ce README.

---

<p align="center">

**INDOCILE**

*LE WEB HORS DES RANGS.*

`DIY / CULTURE / LIBERTÉ`

</p>
