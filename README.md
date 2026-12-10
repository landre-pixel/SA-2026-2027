# SmartGames – SAE 3 | BUT Informatique

## Présentation du projet

SmartGames est une plateforme web de jeux et de défis développée dans le cadre de la SAE 3 du BUT Informatique.

L'objectif du projet est de proposer une plateforme permettant aux utilisateurs d'accéder à différents jeux, de résoudre des énigmes et de consulter leur progression.

Le site comprend un système de gestion des utilisateurs, un espace personnel ainsi que plusieurs fonctionnalités liées aux jeux.

## Fonctionnalités

### Gestion des utilisateurs
- Création d'un compte utilisateur.
- Connexion et déconnexion.
- Gestion du profil.
- Modification du mot de passe.
- Gestion des rôles et des accès.

### Jeux et progression
- Accès aux différents modules de jeux.
- Jeu « Will You Escape? » basé sur la résolution d'énigmes.
- Vérification automatique des réponses.
- Chronomètre et suivi de la progression.
- Sauvegarde des parties en cours.
- Enregistrement des résultats des parties terminées.

### Administration
- Gestion des utilisateurs selon les rôles.
- Consultation des données liées aux comptes et aux parties.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Mise en forme et responsive design |
| JavaScript | Interactions et logique des jeux |
| PHP | Traitement côté serveur |
| MariaDB | Gestion de la base de données |
| Git / GitHub | Gestion des versions |

## Arborescence du projet

```text
SmartGames_RPI/
│
├── index.php
│
└── site_web/
    ├── analyse/
    ├── conceptions/
    ├── css/
    │   └── style.css
    ├── fonts/
    ├── img/
    ├── spec/
    └── src/
        ├── action_connexion.php
        ├── action_inscription.php
        ├── adminsys.php
        ├── connexion.php
        ├── deconnexion.php
        ├── enregistrer_resultat.php
        ├── fonctions.php
        ├── inscription.php
        ├── jeux.php
        ├── profil.php
        ├── update_passwd.php
        └── will_you_escape.php
```

## Installation et lancement

### 1. Cloner le dépôt

```bash
git clone https://github.com/landre-pixel/SA-2026-2027.git
```

### 2. Configurer l'environnement

Le lancement du projet nécessite :
- Un serveur web compatible avec PHP (Apache recommandé).
- PHP avec l'extension MySQLi.
- Une base de données MariaDB.

### 3. Configurer la base de données

Importer la base de données dans MariaDB, puis vérifier les paramètres de connexion dans `site_web/src/fonctions.php`.

### 4. Accéder au site

Démarrer Apache et MariaDB, puis ouvrir le navigateur à l'adresse correspondant à l'installation locale du projet.

## Membres du groupe

- ANDRE Lou-Anh
- SIMON Raphael
- KHAMPRASONG Enzo
- LAPERS Rose
- MEIRA Alexandre

## Évolutions possibles

- Développement de nouveaux jeux.
- Amélioration de l'espace administrateur.
- Ajout de statistiques sur les performances des joueurs.
- Amélioration de l'expérience utilisateur.

---

Projet réalisé dans le cadre de la SAE 3 – BUT Informatique.
