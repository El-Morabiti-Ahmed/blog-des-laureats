---
marp: true
theme: default
paginate: true
size: 16:9
---

<!-- _class: lead -->

# Planifier et piloter un Sprint

### Atelier T.351.114 — Initiation Scrum

**Application : Game Corner, portail Esport**

---

## Objectifs

- Formuler un Sprint Goal utile.
- Sélectionner un travail adapté à la capacité de l'équipe.
- Préparer puis adapter le Sprint Backlog.
- Rendre le progrès et les blocages visibles.

---

## Sprint Goal

Un objectif unique qui explique la valeur du Sprint et donne une direction à l'équipe.

**Exemple Game Corner :**

> Permettre aux fans de consulter les matchs Esport et aux organisateurs de publier des résultats fiables.

Le périmètre peut être clarifié et négocié pendant le Sprint si l'objectif reste protégé.

---

## Les trois sujets de la Sprint Planning

1. **Pourquoi ce Sprint a-t-il de la valeur ?** Définir le Sprint Goal.
2. **Que peut-on terminer ?** Sélectionner le travail selon la capacité et la compréhension de l'équipe.
3. **Comment le réaliser ?** Préparer un plan concret que les Developers peuvent adapter.

Les estimations aident à planifier ; elles ne sont ni des promesses ni des quotas individuels.

---

## Exemple de sélection — Game Corner

| ID | Résultat recherché | Points indicatifs |
|---|---|:---:|
| GC-01 | Consulter les tournois et matchs | 2 |
| GC-02 | S'inscrire ou créer une équipe | 5 |
| GC-03 | Publier et mettre à jour les résultats | 3 |

Cette sélection est candidate. L'équipe vérifie sa capacité et peut ajuster le périmètre.

---

## Exemple de plan de réalisation

Pour afficher les matchs :

- Définir les informations nécessaires dans le JSON.
- Implémenter la lecture côté PHP et l'endpoint `GET`.
- Afficher les rencontres avec Tailwind CSS.
- Gérer le chargement, l'état vide et les erreurs.

Le plan appartient aux Developers et évolue avec ce qu'ils apprennent.

---

## Daily Scrum

15 minutes pour que les Developers inspectent le progrès vers le Sprint Goal et adaptent le plan.

Exemples de questions :

- Sommes-nous toujours en mesure d'atteindre le Sprint Goal ?
- Qu'est-ce qui a changé dans notre plan ?
- Quel obstacle devons-nous traiter ?

Une série de trois questions fixes n'est pas obligatoire.

---

## Visualiser le flux

`À faire` → `En cours` → `En revue / Test` → `Terminé`

- Le tableau rend le travail et les blocages visibles.
- Une limite WIP peut réduire le multitâche.
- Les Developers choisissent et ajustent les règles selon ce qu'ils observent.
- Le tableau est une représentation possible du Sprint Backlog.

---

## Exemple de blocage

**Problème :** le formulaire envoie une structure JSON différente de celle attendue par l'API.

**Adaptation :** aligner le contrat de données, vérifier la validation serveur, puis tester une inscription valide et un cas invalide.

Le Daily Scrum sert à adapter le plan. Les échanges techniques détaillés continuent ensuite avec les personnes concernées.

---

## Review et Retrospective

### Sprint Review

Inspecter l'incrément avec les parties prenantes, recueillir leurs retours et discuter de la suite du Product Backlog.

### Sprint Retrospective

Inspecter la collaboration et les pratiques, puis choisir une amélioration concrète pour le Sprint suivant.

---

<!-- _class: lead -->

## À retenir

**Le Sprint Goal donne la direction. Le Sprint Backlog donne un plan vivant. Les Developers l'adaptent à mesure qu'ils apprennent.**

Planifier · Inspecter · Adapter
