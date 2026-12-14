---
marp: true
theme: default
paginate: true
---

# Stack technique
## Blog des Lauréats

Cette fiche présente les outils retenus pour le MVP : une application web responsive, consultable sur ordinateur et téléphone.

---

## Serveur et données

### PHP

PHP est le langage exécuté côté serveur. Il permet à l'application de traiter les requêtes et de produire les pages du site.

### Laravel

Laravel est le framework PHP du projet. Il organise le code, traite les requêtes, applique les règles métier et relie les pages à la base de données.

### MySQL

MySQL est le système de base de données relationnelle. Il stocke notamment les comptes, les profils, les articles et les catégories.

---

## Interface et interactions

### Tailwind CSS

Tailwind CSS fournit des classes de style pour construire une interface cohérente et l'adapter aux différentes tailles d'écran.

### Preline UI

Preline UI fournit des composants d'interface prêts à personnaliser, comme des menus, boutons et formulaires.

### Alpine.js

Alpine.js ajoute de petites interactions dans les pages, par exemple ouvrir un menu ou afficher un panneau, sans construire une application JavaScript séparée.

---

## Connexion et autorisations

### Sécurité intégrée à Laravel

Laravel fournit les mécanismes de base pour les sessions, la connexion, le hachage des mots de passe, la validation des données et la protection contre certaines attaques courantes.

### Policies, Gates et rôles

Les Gates et Policies permettent de vérifier si un utilisateur peut effectuer une action précise, par exemple modifier un article. Les rôles (auteur, modérateur, administrateur) doivent être définis dans l'application et associés à ces autorisations.

### Laravel Sanctum

Sanctum sert à authentifier des requêtes vers une API ou une interface séparée. Il ne crée pas à lui seul les rôles ni les permissions. Pour les pages web rendues par Laravel, l'authentification par session peut suffire ; Sanctum est utile si le projet expose une API nécessitant cette authentification.

---

## Qualité et collaboration

### PHPUnit

PHPUnit exécute des tests automatiques pour vérifier le comportement du code, par exemple la connexion, les permissions et la publication d'un article.

### Git

Git conserve l'historique des modifications du code. Il permet de travailler par étapes, de créer des branches et de revenir sur une modification si nécessaire.

---

## Outils de développement

- **Composer** installe et gère les dépendances PHP, dont Laravel.
- **Node.js et npm** exécutent les outils de construction des ressources frontend et gèrent leurs dépendances.
- **MySQL** est utilisé en développement et en production pour conserver les données de l'application.

Les versions des outils seront alignées sur les fichiers de dépendances et la configuration du projet.

---

## Périmètre mobile

Le MVP est un site web responsive : Tailwind CSS et les vues Laravel permettent une consultation sur téléphone. Une application native Android ou iOS n'est pas prévue dans le périmètre du MVP.
