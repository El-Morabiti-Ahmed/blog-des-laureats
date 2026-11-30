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
# Vision Produit & User Stories
### Initiation Scrum — Module M5 (C.351)

**Projet technique :** Game Corner (Portail Esports)  
**Auteur :** Ahmed El Morabiti

---

## 1. Notions Fondamentales

<div class="grid">
<div class="card">

### Vision Produit
* **Cap stratégique** : Pourquoi le produit existe
* **Cible & Valeur** : Pour qui et quel problème résolu
* **Boussole** : Guide les décisions de l'équipe

</div>
<div class="card">

### Personas
* **Profils fictifs réalistes** : Basés sur des données réelles
* **Empathie** : Comprendre objectifs et frustrations
* **Ancrage** : Éviter le développement "pour soi"

</div>
</div>

---

## 1. Notions Fondamentales (Suite)

<div class="grid">
<div class="card">

### User Story (Gabarit)
* **Qui :** *En tant que* [rôle/persona]
* **Quoi :** *Je veux* [action/fonctionnalité]
* **Pourquoi :** *Afin de* [bénéfice/valeur]

</div>
<div class="card">

### Critères d'Acceptation & MVP
* **Critères d'acceptation** : Conditions binaires (Validé / Refusé), testables et mesurables
* **MVP (Minimum Viable Product)** : Noyau fonctionnel minimal livrable rapidement pour valider la valeur

</div>
</div>

---

## 2. Vision Produit : Game Corner

<div class="card">

* **Pour** les joueurs compétitifs et fans d'Esports
* **Qui** peinent à suivre les tournois, classements et actualités dispersés sur plusieurs plateformes
* **Game Corner** est un portail web centralisé
* **Qui** regroupe résultats en direct, fiches équipes et actualités ciblées
* **Contrairement** aux sites généralistes surchargés de publicités
* **Notre produit** offre une interface rapide, épurée et sans friction

</div>

---

## 3. Personas Cibles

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

## 4. User Stories & Critères d'Acceptation (1/2)

### US 1 — Consultation des matchs
> **En tant que** visiteur (Yassine), **je veux** filtrer les matchs par jeu et statut (À venir / Terminé), **afin de** trouver rapidement les scores qui m'intéressent.

* **CA 1 :** Affichage des scores exacts, logos des équipes et heure du match.
* **CA 2 :** Le filtrage met à jour la liste en moins de 500 ms sans rechargement de page.

### US 2 — Détail d'une équipe
> **En tant que** fan d'Esports (Yassine), **je veux** consulter la fiche d'une équipe (roster et historique), **afin de** suivre ses performances récentes.

* **CA 1 :** Affichage de la liste des joueurs actifs et de leurs rôles.
* **CA 2 :** Affichage des 5 derniers matchs joués avec résultat (Victoire/Défaite).

---

## 4. User Stories & Critères d'Acceptation (2/2)

### US 3 — Gestion des résultats (Admin)
> **En tant que** rédactrice (Salma), **je veux** ajouter ou modifier le score d'un match via un formulaire dédié, **afin de** maintenir le portail à jour.

* **CA 1 :** Validation des champs obligatoires (équipes différentes, scores numériques positifs).
* **CA 2 :** Sauvegarde immédiate et affichage d'une confirmation visuelle.

### US 4 — Recherche rapide
> **En tant que** visiteur, **je veux** rechercher une équipe ou un tournoi par mot-clé, **afin d'** accéder directement à sa page sans parcourir tout le site.

* **CA 1 :** Résultats pertinents affichés dès 3 caractères saisis.
* **CA 2 :** Message explicite ("Aucun résultat") si aucune correspondance n'existe.

---

## 5. Périmètre du MVP vs Versions Futures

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