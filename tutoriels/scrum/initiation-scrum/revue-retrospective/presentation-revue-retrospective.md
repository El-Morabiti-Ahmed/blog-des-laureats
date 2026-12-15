---
marp: true
theme: default
paginate: true
size: 16:9
---

<!-- _class: lead -->

# Sprint Review & Retrospective

### Atelier T.351.115 — Initiation Scrum

**Application : Game Corner, portail Esport**

---

## Deux événements, deux objectifs

| Sprint Review | Sprint Retrospective |
|---|---|
| Inspecter l'incrément et le contexte produit | Inspecter la façon de travailler |
| Équipe Scrum et parties prenantes | Équipe Scrum |
| Recueillir des retours et adapter la suite | Choisir des améliorations concrètes |

---

## Sprint Review : préparer

- Rappeler le Sprint Goal et le contexte.
- Préparer un environnement et des données de démonstration.
- Identifier ce qui est terminé selon la Definition of Done.
- Inviter les parties prenantes utiles.
- Préparer les sujets et questions à clarifier.

La Review est une rencontre de travail, pas seulement une démonstration ou une approbation.

---

## Sprint Review : déroulement possible

1. Rappeler l'objectif du Sprint.
2. Inspecter les comportements réellement livrés.
3. Échanger avec les parties prenantes et recueillir leurs retours.
4. Discuter des changements et des prochaines opportunités.
5. Adapter le Product Backlog si nécessaire.

Un élément non terminé n'est pas présenté comme un incrément terminé.

---

## Exemple Review — Game Corner

**Parcours terminé :** consulter les matchs et voir un score actualisé.

Les organisateurs demandent un filtre pour distinguer les matchs en cours des matchs terminés.

**Suite possible :** clarifier ce besoin avec le Product Owner, puis réordonner le Product Backlog. Le retour ne devient pas automatiquement du travail du Sprint en cours.

---

## Sprint Retrospective : améliorer le travail

L'équipe Scrum inspecte :

- sa collaboration et ses interactions ;
- son processus et ses outils ;
- la qualité de son travail ;
- sa Definition of Done.

Le but est de choisir des changements utiles, dans un cadre respectueux et sans blâme.

---

## Exercice : Démarrer, arrêter, continuer

| Démarrer | Arrêter | Continuer |
|---|---|---|
| Partager un contrat JSON avant l'intégration | Ouvrir trop de tâches en parallèle | Tester avec des données représentatives |

Ce sont des pistes à valider avec les faits du Sprint, pas des conclusions toutes faites.

---

## Du constat à l'action

**Constat :** le formulaire et l'API attendaient des structures JSON différentes.

**Action à essayer :** partager un exemple de requête et de réponse avant la prochaine intégration Fetch.

**Signe de progrès :** moins de corrections liées au format des données lors de la prochaine intégration.

---

## Mise en pratique

Pour le Sprint fictif :

- La consultation des matchs est terminée.
- L'inscription fonctionne, sauf la détection des doublons.
- Les organisateurs demandent de nouveaux filtres.
- L'intégration Fetch a été retardée par un contrat JSON imprécis.

Préparez une Review, puis choisissez une amélioration d'équipe pour la Retrospective.

---

<!-- _class: lead -->

## À retenir

**La Review améliore la compréhension du produit. La Retrospective améliore la façon dont l'équipe le construit.**

Inspecter · Échanger · Adapter
