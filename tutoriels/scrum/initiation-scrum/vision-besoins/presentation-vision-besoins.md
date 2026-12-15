---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  section {
    background-color: #0f172a;
    color: #f8fafc;
    font-family: 'Segoe UI', system-ui, sans-serif;
    padding: 40px 60px;
  }
  h1 {
    color: #38bdf8;
    font-size: 2.2em;
    border-bottom: 2px solid #1e293b;
    padding-bottom: 10px;
  }
  h2 {
    color: #38bdf8;
    font-size: 1.6em;
  }
  h3 {
    color: #94a3b8;
    font-size: 1.2em;
  }
  strong {
    color: #38bdf8;
  }
  .grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-top: 20px;
  }
  .card {
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 20px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 0.9em;
  }
  th {
    background-color: #1e293b;
    color: #38bdf8;
    padding: 10px;
    text-align: left;
  }
  td {
    border-bottom: 1px solid #334155;
    padding: 10px;
  }
---

<!-- _class: lead -->
# Définir la Vision Produit
### Initiation Scrum — Module M5 (C.351)

**Projet technique :** Game Corner (Portail Esports)

---

## 1. Vision Produit et Product Goal

<div class="grid">
<div class="card">

### Vision Produit
* **Direction à long terme** : Quel changement rechercher
* **Utilisateurs & problème** : Pour qui et pourquoi
* **Boussole** : Oriente les décisions sans figer les fonctionnalités

</div>
<div class="card">

### Product Goal
* **Objectif produit à long terme** : Résultat vers lequel le backlog évolue
* **Concret** : Aide à choisir et ordonner les prochains travaux
* **Aligné** : Contribue à la vision, sans être une liste de fonctionnalités

</div>
</div>

---

## 2. Des besoins aux User Stories

<div class="grid">
<div class="card">

### User Story (Gabarit)
* **Qui :** *En tant que* [rôle/persona]
* **Quoi :** *Je veux* [action/fonctionnalité]
* **Pourquoi :** *Afin de* [bénéfice/valeur]

</div>
<div class="card">

### Critères d'Acceptation & MVP
* **Critères d'acceptation** : Résultats observables et vérifiables
* **MVP (Minimum Viable Product)** : Périmètre réduit qui apporte une valeur réelle et aide à valider des hypothèses

</div>
</div>

---

## 3. Vision Produit : Game Corner

<div class="card">

* **Pour** les joueurs compétitifs et les fans d'Esport
* **Qui** peinent à suivre les matchs, classements et actualités dispersés
* **Game Corner** est un portail centralisé
* **Qui** facilite le suivi des compétitions et des équipes
* **Contrairement** aux sites généralistes surchargés
* **Le produit vise** une consultation rapide et claire des informations utiles

---

## 4. Product Goal : Game Corner

> Centraliser la consultation des tournois, matchs, équipes et résultats, tout en permettant aux organisateurs de maintenir les informations à jour.

La vision donne le cap. Le Product Goal décrit l'objectif produit à long terme qui aide à ordonner le Product Backlog.

</div>

---

## 5. Personas Cibles

<div class="grid">
<div class="card">

### Persona 1 : Yassine (21 ans)
* **Profil :** Joueur compétitif (VALORANT / CS)
* **Objectif :** Consulter scores et horaires des matchs VCT en 10 secondes
* **Contraintes :** Navigation mobile rapide, allergique aux interfaces lentes
* **Frustration :** Perte de temps sur des sites lourds

</div>
<div class="card">

### Persona 2 : Salma (24 ans)
* **Profil :** Rédactrice & organisatrice communautaire
* **Objectif :** Publier des résultats et mettre à jour les classements facilement
* **Contraintes :** Zéro compétence en code, besoin d'un formulaire simple
* **Frustration :** Outils d'administration complexes

</div>
</div>

---

## 6. User Stories & Critères d'Acceptation (1/2)

### US 1 — Consultation des matchs
> **En tant que** visiteur (Yassine), **je veux** filtrer les matchs par jeu et statut (À venir / Terminé), **afin de** trouver rapidement les scores qui m'intéressent.

* **CA 1 :** Chaque match présente le jeu, les deux équipes, le statut, la date/heure et le score lorsqu'il est disponible.
* **CA 2 :** Les filtres actualisent la liste sans rechargement complet de la page.
* **CA 3 :** Un message clair apparaît quand aucun match ne correspond, avec une option pour réinitialiser les filtres.

### US 2 — Détail d'une équipe
> **En tant que** fan d'Esports (Yassine), **je veux** consulter la fiche d'une équipe (roster et historique), **afin de** suivre ses performances récentes.

* **CA 1 :** La fiche affiche le nom de l'équipe, son jeu principal, les joueurs actifs et leurs rôles.
* **CA 2 :** L'historique affiche les derniers matchs, l'adversaire, le score et l'issue.
* **CA 3 :** Un identifiant d'équipe inconnu produit un statut HTTP approprié et un message d'erreur lisible.

---

## 6. User Stories & Critères d'Acceptation (2/2)

### US 3 — Gestion des résultats (Admin)
> **En tant que** rédactrice (Salma), **je veux** ajouter ou modifier le score d'un match via un formulaire dédié, **afin de** maintenir le portail à jour.

* **CA 1 :** Le formulaire vérifie que les équipes sont différentes et que les scores sont des entiers positifs ou nuls.
* **CA 2 :** Les données invalides sont refusées avec des messages explicites près des champs concernés.
* **CA 3 :** Une saisie valide est enregistrée dans le stockage JSON via l'API et une confirmation s'affiche.

### US 4 — Recherche rapide
> **En tant que** visiteur, **je veux** rechercher une équipe ou un tournoi par mot-clé, **afin d'** accéder directement à sa page sans parcourir tout le site.

* **CA 1 :** La recherche correspond aux noms ou libellés sans tenir compte des majuscules.
* **CA 2 :** Les résultats se mettent à jour à partir de deux caractères saisis.
* **CA 3 :** Un état vide explicite s'affiche si aucun résultat ne correspond.

---

## 7. Périmètre du MVP vs Versions Futures

| Périmètre MVP (v1.0 — Prioritaire) | Versions Futures (v2.0+ — Reporté) |
| :--- | :--- |
| Catalogue des matchs & filtrage par jeu | Système de pronostics entre utilisateurs |
| Fiches équipes & rosters | Espace commentaires & forum communautaire |
| Espace administration CRUD (matchs/équipes) | Notifications push en temps réel |
| Recherche instantanée par mot-clé | Authentification OAuth (Discord / Riot ID) |
| Interface responsive (Tailwind CSS) | API publique pour développeurs tiers |

---

<!-- _class: lead -->
# Merci de votre attention
### Questions & Échanges
