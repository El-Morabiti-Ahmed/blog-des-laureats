---
marp: true
theme: default
paginate: true
size: 16:9
---

<!-- _class: lead -->

# Créer et ordonner un Product Backlog

### Atelier T.351.113 — Initiation Scrum

**Application : Game Corner, portail Esport**

---

## Objectifs

- Comprendre le rôle du Product Backlog.
- Transformer les besoins de Game Corner en éléments ordonnés.
- Estimer l'effort de façon relative.
- Affiner les éléments avant leur sélection dans un Sprint.

---

## Le Product Backlog

Liste **ordonnée**, **visible** et **évolutive** de ce qui peut améliorer le produit.

Il peut contenir des fonctionnalités, des corrections, des besoins techniques et des travaux de qualité.

Le Product Owner en est responsable. Le backlog évolue avec les retours et les apprentissages.

---

## Du besoin à l'élément

> En tant que **[rôle]**, je veux **[besoin]**, afin de **[bénéfice]**.

Les critères d'acceptation décrivent des résultats observables.

**Exemple :**

> En tant que visiteur, je veux consulter les tournois et matchs, afin de suivre les compétitions Esport.

---

## Ordonner, c'est faire des choix

Considérer ensemble :

- la valeur pour les joueurs, les fans et les organisateurs ;
- l'urgence et le coût du retard ;
- les dépendances et les risques ;
- l'effort et les retours disponibles.

MoSCoW aide à discuter du périmètre : **Must**, **Should**, **Could**, **Won't pour cette version**. Ces catégories ne remplacent pas l'ordre précis du backlog.

---

## Estimer l'effort relatif

Les **Story Points** représentent un effort relatif en tenant compte du travail, de la complexité et de l'incertitude.

Échelle indicative : **1 · 2 · 3 · 5 · 8 · 13**

- Ce ne sont pas des heures.
- Une grande estimation signale souvent un besoin à clarifier ou à découper.
- L'équipe estime ensemble et apprend de sa capacité observée.

---

## Exemple de Product Backlog — Game Corner

| Ordre | Besoin | Points | Priorité indicative |
|---:|---|:---:|:---:|
| 1 | Consulter les tournois et matchs | 2 | Must |
| 2 | S'inscrire à un tournoi ou créer une équipe | 5 | Must |
| 3 | Publier et mettre à jour les résultats | 3 | Must |
| 4 | Filtrer par jeu ou statut | 3 | Should |
| 5 | Consulter la fiche et l'historique d'une équipe | 5 | Should |
| 6 | Choisir un thème clair ou sombre | 2 | Could |
| 7 | Recevoir un rappel de match | 5 | Could |

Exemple à discuter avec le Product Owner : l'ordre et les estimations peuvent évoluer.

---

## Contexte technique de l'atelier

- Backend en PHP orienté objet.
- Persistance des données au format JSON.
- Endpoints API REST et interactions AJAX / Fetch.
- Interface responsive avec Tailwind CSS.

Les User Stories décrivent le besoin utilisateur ; ces choix techniques aident ensuite l'équipe à discuter de la réalisation.

---

## Affiner un élément

1. Clarifier le rôle, le besoin et la valeur.
2. Décrire des critères d'acceptation vérifiables.
3. Repérer dépendances, risques et questions ouvertes.
4. Estimer ensemble et découper si l'élément est trop grand.

L'affinement est une activité continue, pas une réunion qui fige le backlog.

---

## Ready et Done

### Definition of Ready

Accord facultatif de l'équipe sur les éléments assez clairs pour être sélectionnés. Scrum ne prescrit pas de DoR officielle.

### Definition of Done

Niveau de qualité commun requis pour l'incrément. Elle couvre l'intégration et la vérification du travail terminé.

---

## Mise en pratique

Choisissez un besoin Game Corner et demandez-vous :

- Quelle valeur apporte-t-il au joueur, au fan ou à l'organisateur ?
- Comment vérifier qu'il fonctionne ?
- Quelles dépendances ou incertitudes restent à résoudre ?
- Est-il assez petit pour un Sprint ?
- Son ordre est-il cohérent avec la valeur et les risques ?

---

<!-- _class: lead -->

## À retenir

**Un backlog utile aide Game Corner à livrer d'abord les capacités qui apportent le plus de valeur, puis à apprendre des retours.**

Responsabilité du Product Owner · Affinement de l'équipe · Ordre évolutif
