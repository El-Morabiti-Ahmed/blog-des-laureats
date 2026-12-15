# Fiche technique — Atelier : définir la Vision Produit

- **Module :** M5 — Initiation Scrum (`C.351`)
- **Thème :** Définir la vision produit et exprimer les besoins en User Stories
- **Projet technique :** Game Corner (Portail Esports et gaming)
- **Auteur :** Ahmed El Morabiti
- **Référence de l'atelier :** [Définir la vision produit](https://solicode-web-mobile.github.io/autoformations-professionaliser/tutos/definir-vision-produit/)
- **Livrables associés :**
  - Fiche technique : `tutoriels/scrum/initiation-scrum/vision-besoins/vision-besoins.md`
  - Diaporama Marp (16:9) : `tutoriels/scrum/initiation-scrum/vision-besoins/presentation-vision-besoins.md`

---

## 1. Notions Fondamentales

### 1.1 Vision Produit
La **Vision Produit** décrit le changement que le produit veut créer à long terme, pour qui il existe et quel problème important il aide à résoudre. Elle donne une direction aux décisions sans figer une liste de fonctionnalités ni imposer une solution technique.

Une formulation de travail peut suivre ce canevas :

> Pour **[utilisateurs]** qui **[besoin ou problème]**, **[produit]** est **[type de produit]** qui **[bénéfice principal]**. Contrairement à **[solution ou difficulté actuelle]**, il **[différence ou valeur distinctive]**.

La vision est une hypothèse à confronter aux retours des utilisateurs et des parties prenantes. Elle aide l'équipe à examiner si une idée de fonctionnalité contribue à la direction recherchée.

### 1.2 Product Goal
Le **Product Goal** est l'objectif à long terme du produit : un résultat concret vers lequel le Product Backlog évolue. Il traduit la direction de la vision en un objectif compréhensible et vérifiable, sans devenir une simple liste de livrables.

**Exemple Game Corner — Product Goal :**

> Centraliser le suivi des tournois et des matchs Esport pour que les visiteurs trouvent les rencontres et résultats à jour, et que les organisateurs puissent publier ces résultats de façon fiable.

La **vision** exprime le cap et la valeur souhaitée ; le **Product Goal** formule l'objectif produit actuel qui aide à choisir les prochaines étapes.

### 1.3 Personas
Un **Persona** est un profil utilisateur fictif mais réaliste, construit à partir d'observations et de besoins concrets du terrain. Il permet à l'équipe de garder un visage humain en tête pendant la conception et le développement. En explicitant les objectifs, les habitudes, les contraintes et les frustrations de chaque profil, les personas évitent de concevoir un outil calqué uniquement sur les préférences des développeurs.

### 1.4 Structure canonique d'une User Story
Une **User Story** formule un besoin fonctionnel du point de vue de l'utilisateur final en respectant le gabarit standard :
> **En tant que** *[rôle ou persona]*, **je veux** *[action souhaitée]*, **afin de** *[bénéfice ou valeur apportée]*.

Cette structure impose de clarifier la valeur métier avant l'implémentation technique et garde l'histoire suffisamment petite pour être estimée, développée et testée dans le cadre d'un sprint.

### 1.5 Critères d'acceptation
Les **critères d'acceptation** précisent les conditions concrètes, mesurables et vérifiables qu'une User Story doit remplir pour être considérée comme terminée et validée. Ils réduisent l'ambiguïté entre le Product Owner, les développeurs et les testeurs, tout en servant de base directe aux scénarios de recette et de test.

### 1.6 Principe du Minimum Viable Product (MVP)
Le **Minimum Viable Product (MVP)** correspond à la version la plus réduite du produit capable d'apporter une valeur réelle aux premiers utilisateurs tout en permettant de valider les hypothèses clés du projet. Délimiter clairement un périmètre MVP protège contre la dérive des fonctionnalités (`scope creep`), accélère la mise en production et permet d'itérer sur les versions suivantes à partir de retours réels.

---

## 2. Application au Projet Technique : Game Corner

### 2.1 Contexte technique du projet
**Game Corner** est une application web dédiée à l'Esports et au gaming, développée en **PHP orienté objet**, **JSON** pour la persistance des données, **API REST**, **AJAX / Fetch** pour les interactions dynamiques sans rechargement complet et **Tailwind CSS** pour l'interface utilisateur.

### 2.2 Formulation de la Vision Produit
> Pour les joueurs compétitifs et les fans d'Esport qui peinent à suivre les matchs, classements et actualités dispersés sur plusieurs plateformes, **Game Corner** est un portail centralisé qui facilite le suivi des compétitions et des équipes. Contrairement aux sites généralistes surchargés, il vise une consultation rapide et claire des informations utiles.

### 2.3 Product Goal proposé
> Centraliser la consultation des tournois, matchs, équipes et résultats, tout en permettant aux organisateurs de maintenir les informations à jour.

Ce Product Goal sert de repère pour ordonner le backlog. Les détails de réalisation restent ouverts à la discussion avec les utilisateurs et l'équipe.

---

## 3. Personas Cibles

### Persona 1 : Yassine — Joueur compétitif et spectateur régulier
- **Âge et profil :** 21 ans, joueur compétitif (VALORANT / Counter-Strike) et suiveur assidu des compétitions.
- **Objectifs :** Vérifier rapidement les scores récents, les horaires des prochains matchs et l'historique récent d'une équipe avant ou après une session de jeu.
- **Contraintes :** Temps limité entre deux parties, connexion parfois instable, préférence pour une navigation fluide et épurée.
- **Frustrations :** Pages lentes, pop-ups ou bandeaux envahissants et informations éparpillées qui ralentissent l'accès à l'essentiel.

### Persona 2 : Salma — Rédactrice et animatrice communautaire
- **Âge et profil :** 24 ans, chargée de suivre les tournois locaux et de publier les résultats pour la communauté.
- **Objectifs :** Ajouter de nouveaux matchs, mettre à jour les scores et maintenir les informations d'équipes exactes sans attendre une intervention technique.
- **Contraintes :** Peu de disponibilité pour manipuler des fichiers de données bruts ou du code ; besoin d'une interface d'administration claire et guidée.
- **Frustrations :** Formulaires confus, absence de validation des saisies ou erreurs silencieuses lors de la mise à jour des données.

---

## 4. User Stories & Critères d'Acceptation

### US-01 — Filtrage des matchs par jeu et statut
> **En tant que** visiteur (Yassine), **je veux** filtrer la liste des matchs par jeu et par statut (À venir, En cours, Terminé), **afin de** consulter immédiatement les rencontres qui m'intéressent.

- **Critère d'acceptation 1 :** Chaque match affiché présente le nom du jeu, les deux équipes opposées, le statut, la date/heure et le score lorsque la rencontre est terminée ou en cours.
- **Critère d'acceptation 2 :** La sélection d'un filtre met à jour la liste affichée de manière dynamique via Fetch/API REST sans rechargement complet de la page.
- **Critère d'acceptation 3 :** Lorsqu'aucun match ne correspond aux filtres actifs, un message clair informe l'utilisateur et propose de réinitialiser les filtres.

### US-02 — Consultation de la fiche détaillée d'une équipe
> **En tant que** fan d'Esports (Yassine), **je veux** ouvrir la fiche d'une équipe pour consulter sa composition et ses derniers résultats, **afin de** évaluer sa forme récente.

- **Critère d'acceptation 1 :** La fiche affiche le nom de l'équipe, le jeu principal, la liste des joueurs actifs ainsi que leur rôle.
- **Critère d'acceptation 2 :** La section historique affiche les derniers matchs joués avec l'adversaire, le score et l'issue (Victoire, Défaite ou Égalité).
- **Critère d'acceptation 3 :** Si l'identifiant d'équipe demandé n'existe pas, l'application retourne une réponse gérée proprement (statut HTTP approprié et message d'erreur lisible).

### US-03 — Création et mise à jour d'un match via l'espace d'administration
> **En tant que** rédactrice (Salma), **je veux** créer un match ou modifier son score via un formulaire dédié, **afin de** publier des résultats fiables en temps utile.

- **Critère d'acceptation 1 :** Le formulaire vérifie que les deux équipes sélectionnées sont distinctes et que les scores saisis sont des entiers positifs ou nuls.
- **Critère d'acceptation 2 :** En cas de données invalides, la soumission est bloquée et des messages d'erreur explicites s'affichent à côté des champs concernés.
- **Critère d'acceptation 3 :** Une saisie valide persiste immédiatement dans le stockage JSON via l'API et affiche un retour visuel confirmant l'enregistrement.

### US-04 — Recherche instantanée par mot-clé
> **En tant que** visiteur, **je veux** rechercher une équipe ou un tournoi par mot-clé, **afin d'** accéder directement à l'élément recherché sans parcourir l'ensemble du catalogue.

- **Critère d'acceptation 1 :** La recherche retourne les équipes et matchs dont le nom ou le libellé correspond au mot-clé saisi (insensible à la casse).
- **Critère d'acceptation 2 :** Les résultats s'actualisent dynamiquement après la saisie d'au moins 2 caractères avec un temps de réponse perceptible quasi instantané.
- **Critère d'acceptation 3 :** Un état vide explicite s'affiche si aucun résultat ne correspond au terme recherché.

---

## 5. Délimitation du Périmètre : MVP vs Versions Futures

| Catégorie | Périmètre MVP (v1.0 — Priorité absolue) | Versions Futures (v2.0+ — Évolutions planifiées) |
| :--- | :--- | :--- |
| **Consultation** | Catalogue des matchs, filtrage par jeu/statut, recherche par mot-clé et fiches équipes | Classements saisonniers automatisés, statistiques détaillées par joueur et calendrier exportable |
| **Administration** | Création, modification et suppression (CRUD) des matchs et équipes via API REST et stockage JSON | Gestion multi-rôles avec authentification sécurisée et journal d'audit des modifications |
| **Engagement** | Interface responsive soignée avec Tailwind CSS et thème clair/sombre cohérent | Pronostics communautaires, système de favoris persistants et espace commentaires |
| **Intégrations** | Architecture modulaire en PHP POO exposant des endpoints JSON propres | Connexion OAuth (Discord / comptes joueurs) et notifications temps réel |

---

## 6. Synthèse des Critères de Validation

- **Vision Produit :** Formulée autour des utilisateurs, de leur problème et de la valeur recherchée par **Game Corner**.
- **Product Goal :** Résultat produit à long terme auquel contribuent les éléments ordonnés du backlog.
- **Personas :** Deux profils contrastés (**Yassine** côté consultation rapide, **Salma** côté édition/administration) avec leurs objectifs, contraintes et frustrations.
- **User Stories :** Quatre stories respectant strictement la syntaxe *En tant que… je veux… afin de…*.
- **Critères d'acceptation :** Trois critères concrets et vérifiables par User Story.
- **Périmètre MVP :** Séparation nette entre le socle fonctionnel indispensable au lancement et les fonctionnalités reportées aux versions ultérieures.
