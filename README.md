# Système de Gestion Intelligente des Emplois du Temps Scolaires (SGET)

Mini-projet 1 
Option Informatique Lycée — Formateur : Pr. Rachid MAMA

---

## 1. Description

SGET est une application web développée en **PHP** (architecture MVC maison, sans framework externe) connectée à une base de données relationnelle **MySQL**.

Elle permet de gérer l'ensemble des entités d'un établissement scolaire (enseignants, classes, matières, salles, créneaux horaires) et de générer automatiquement les emplois du temps tout en détectant les conflits (enseignant déjà occupé, salle déjà occupée, classe déjà occupée sur un même créneau).

**Fonctionnalités principales :**

- authentification et tableau de bord ;
- gestion CRUD des enseignants, classes, matières, salles et créneaux ;
- gestion des séances avec détection automatique des conflits ;
- génération automatique des emplois du temps (algorithme glouton avec sélection du meilleur créneau disponible) ;
- affichage des emplois du temps par classe ;
- statistiques d'occupation (volume horaire, charge des enseignants) ;
- export des données (`ExportService`).

Côté base de données, le projet intègre des contraintes SQL (`PRIMARY KEY`, `FOREIGN KEY`, `CHECK`, `UNIQUE`, `NOT NULL`), des vues, des triggers empêchant les doubles réservations (salle / enseignant / classe) et des procédures stockées, dont la génération automatique de l'emploi du temps.

---

## 2. Prérequis

- PHP 8.0 ou supérieur (extension `PDO` + `PDO_MYSQL` activée) ;
- MySQL ou MariaDB (5.7+ / 10.3+) ;
- Un serveur Apache avec le module `mod_rewrite` activé (un fichier `.htaccess` est fourni dans `public/`) ;
- Ou simplement le serveur de développement intégré de PHP (aucune dépendance externe, aucun Composer requis).

---

## 3. Étapes d'installation

### Étape 1 — Récupérer les fichiers
Décompresser l'archive et placer le dossier du projet dans le répertoire servi par votre serveur (ex : `htdocs/` pour WAMP/XAMPP, `www/` pour MAMP).

### Étape 2 — Créer la base de données
Exécuter, dans cet ordre, depuis un terminal MySQL (ou via phpMyAdmin) :

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/data.sql
mysql -u root -p < database/triggers.sql
mysql -u root -p < database/procedures.sql
mysql -u root -p < database/views.sql
```

`schema.sql` crée la base `emploi_temps` et toutes les tables ; `data.sql` insère des données de démonstration réalistes.

### Étape 3 — Configurer la connexion à la base
Le fichier `app/Core/Database.php` contient les paramètres de connexion :

| Paramètre | Valeur par défaut |
|---|---|
| host | `localhost` |
| base | `emploi_temps` |
| user | `root` |
| password | *(vide)* |

Adapter ces valeurs à votre environnement si nécessaire.

### Étape 4 — Lancer l'application

**Option A — serveur intégré PHP (le plus simple pour une démo) :**

```bash
cd public
php -S localhost:8000
```

Puis ouvrir `http://localhost:8000` dans le navigateur.

**Option B — Apache / WAMP / XAMPP / MAMP :**
configurer un VirtualHost (ou utiliser `htdocs`) pointant vers le dossier `public/` comme racine web, puis ouvrir l'URL correspondante.

### Étape 5 — Se connecter
Utiliser les identifiants de démonstration créés par `data.sql` (voir le rapport, section *Tests et validation*).

---

## 4. Structure du livrable

```
NomGroupe_EmploiDuTemps/
│
├── README.md                  → ce fichier (description, installation, structure)
├── Rapport.pdf   → rapport complet du projet
│
├── database/                  → scripts SQL (ScriptSQL.sql / Triggers_Procedures.sql)
│   ├── schema.sql              CREATE TABLE + contraintes (PK, FK, CHECK, UNIQUE)
│   ├── data.sql                INSERT INTO — données réalistes
│   ├── triggers.sql            7 triggers : conflits salle / enseignant / classe
│   ├── procedures.sql          8 procédures, dont GenererEmploiDuTemps
│   └── views.sql               Vues : emploi du temps, charge enseignants...
│
├── app/                        → code source (CodeSource/)
│   ├── Controllers/             logique applicative par entité
│   ├── Core/                    Router, Database, Controller, Model, Validator
│   ├── Models/                  Enseignant, Classe, Matiere, Salle, Créneau,
│   │                            Seance, Personne, Entite (héritage / POO)
│   ├── Services/                GenerateurEmploi, DetecteurConflits, Export
│   └── Views/                   templates d'affichage par module
│
├── public/                     → point d'entrée web (CodeSource/)
│   ├── index.php                front controller / routeur
│   ├── .htaccess                réécriture d'URL
│   └── assets/                  CSS, JS
│
├
│   ├── diagrams/                → Diagrammes/ (12 fichiers .puml : cas
│   │                              d'utilisation, classes, séquence, activité,
│   │                              états, composants, déploiement, MCD, MLD)
│   ├── captures/                → Captures/ (captures d'écran de l'application)
│  
│
├── exports/                    → exemples d'exports générés (PDF/Excel)
│

```

> **Remarque :** cette arborescence reprend le contenu réellement livré. Les fichiers SQL ont été répartis par thème (schema / data / triggers / procedures / views) plutôt que regroupés en deux fichiers uniques, pour plus de lisibilité ; leur contenu couvre l'intégralité de ce qui est demandé dans `ScriptSQL.sql` et `Triggers_Procedures.sql`.
