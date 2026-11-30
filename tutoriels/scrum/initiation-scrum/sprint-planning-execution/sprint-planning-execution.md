# Fiche Technique — Atelier T.351.114 : Planifier, découper et piloter un Sprint de développement

- **Auteur :** Ahmed El Morabiti
- **Projet technique :** Game Corner (Portail Esport & Gaming)
- **Stack technique :** PHP POO, stockage JSON, API REST, AJAX / Fetch, Tailwind CSS

---

## 1. Notions fondamentales

### Rôle du Sprint Goal
Le Sprint Goal fixe l'objectif concret et orienté valeur de l'itération en cours. Il aligne l'équipe sur un résultat cohérent plutôt que sur une simple liste d'éléments isolés, et aide à arbitrer les priorités si un imprévu survient en cours de Sprint.

### Règle d'or du découpage en micro-tâches (1 à 3 heures)
Chaque User Story sélectionnée est découpée en tâches techniques courtes (`1h` à `3h` maximum). Ce format réduit l'incertitude, rend l'avancement quotidien observable, facilite la détection précoce des blocages et évite qu'une tâche reste « presque finie » pendant plusieurs jours.

### Tableau Kanban et règles WIP
- **Colonnes de flux :** `À faire` (To Do), `En cours` (In Progress), `En revue / Test` (Review / Test), `Terminé` (Done).
- **Limitation du travail en cours (WIP) :** Plafonne le nombre d'éléments simultanément actifs dans une colonne (par exemple `WIP = 2` sur `En cours`). Cela limite le multi-tâche coûteux, met en évidence les goulets d'étranglement et pousse à terminer ce qui est déjà entamé avant d'ouvrir de nouveaux sujets.

### Les 3 questions rituelles du Daily Scrum (15 minutes)
1. Qu'ai-je accompli hier pour faire progresser vers le Sprint Goal ?
2. Qu'est-ce que j'ai prévu aujourd'hui pour avancer vers le Sprint Goal ?
3. Y a-t-il un obstacle ou un blocage qui ralentit ou empêche la progression ?

---

## 2. Planification & Découpage — Sprint 1 (Game Corner)

### Sprint Goal
Permettre aux visiteurs de consulter les tournois et matchs Esport, aux joueurs de s'inscrire ou créer une équipe, et aux organisateurs de mettre à jour les résultats avec persistance JSON et mises à jour asynchrones via API REST et AJAX / Fetch.

### Sprint Backlog & Micro-tâches techniques

#### US-01 : Consulter la liste des tournois et matchs Esport (2 Story Points)
- **Tâche 1.1 (2h) :** Structurer le schéma JSON des tournois et matchs et créer le service/repository en PHP POO.
- **Tâche 1.2 (2h) :** Exposer l'endpoint REST de lecture (`GET`) et gérer les réponses JSON/erreurs.
- **Tâche 1.3 (2h) :** Intégrer l'appel Fetch côté client et afficher la liste en cartes Tailwind CSS.

#### US-02 : S'inscrire à un tournoi ou créer une équipe (5 Story Points)
- **Tâche 2.1 (2h) :** Concevoir le formulaire d'inscription/création d'équipe en Tailwind CSS et valider les champs côté client.
- **Tâche 2.2 (3h) :** Implémenter les classes métiers PHP POO et la validation/écriture sécurisée dans le fichier JSON.
- **Tâche 2.3 (2h) :** Créer l'endpoint REST d'enregistrement (`POST`) et connecter la soumission asynchrone via Fetch.
- **Tâche 2.4 (2h) :** Tester les cas limites (doublons, champs invalides, persistance après rechargement).

#### US-03 : Publier et mettre à jour les résultats des matchs (3 Story Points)
- **Tâche 3.1 (2h) :** Créer l'endpoint REST de mise à jour (`PUT` / `PATCH`) et la logique de calcul de score/classement en PHP POO.
- **Tâche 3.2 (2h) :** Ajouter l'interface de saisie/édition des résultats et synchroniser l'affichage via AJAX / Fetch.
- **Tâche 3.3 (1h) :** Vérifier la cohérence des données JSON et corriger les éventuels états d'affichage.

---

## 3. Pilotage Kanban & Simulation Daily Scrum

### Organisation du tableau Kanban
- **À faire :** Micro-tâches planifiées pour le Sprint 1, triées par priorité de story.
- **En cours (`WIP max = 2`) :** Tâches activement codées ou intégrées.
- **En revue / Test (`WIP max = 2`) :** Vérification des endpoints REST, persistance JSON, rendu Tailwind CSS et cas d'erreur.
- **Terminé :** Tâches validées et conformes à la Definition of Done.

### Simulation d'un Daily Scrum — Levée d'un blocage
- **Hier :** Endpoints `GET` des tournois et structure JSON mis en place ; début de l'endpoint `POST` pour la création d'équipe (`US-02`).
- **Aujourd'hui :** Finaliser la persistance des équipes dans le stockage JSON et brancher la requête Fetch sur le formulaire d'inscription.
- **Blocage identifié :** Conflit d'écritures concurrentes ou format incohérent lors de la mise à jour d'un tableau JSON imbriqué côté PHP POO.
- **Action de résolution :** Centraliser la lecture/écriture atomique dans une classe dédiée (`JsonStorage`), normaliser la structure des données et tester avec des payloads JSON types avant de poursuivre l'UI.