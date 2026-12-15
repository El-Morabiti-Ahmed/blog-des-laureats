# Fiche technique — Atelier T.351.114 : planifier et piloter un Sprint

- **Module :** M5 — Initiation Scrum (`C.351`)
- **Thème :** Sprint Planning, Sprint Backlog, Daily Scrum et suivi du travail
- **Projet technique :** Game Corner — portail Esport et gaming
- **Stack :** PHP orienté objet, stockage JSON, API REST, AJAX / Fetch, Tailwind CSS
- **Livrable associé :** [Support de présentation](./presentation-sprint-planning-execution.md)

---

## 1. Objectifs de l'atelier

À la fin de l'atelier, l'équipe doit pouvoir définir un objectif de Sprint centré sur la valeur, sélectionner un volume de travail adapté à sa capacité, construire un plan de réalisation, puis inspecter et adapter ce plan pendant le Sprint.

## 2. Notions essentielles

### 2.1 Le Sprint et le Sprint Goal

Le **Sprint** est une période fixe d'un mois ou moins pendant laquelle l'équipe transforme une sélection de travail en incrément utilisable. Le **Sprint Goal** est l'objectif unique qui donne une direction au Sprint. Il explique pourquoi les éléments sélectionnés sont importants ensemble et aide l'équipe à prendre des décisions lorsque le plan doit évoluer.

Le Sprint Goal est défini pendant la Sprint Planning par toute l'équipe Scrum. Les Developers choisissent le travail qu'ils pensent pouvoir réaliser et construisent le plan ; le périmètre peut être clarifié et négocié avec le Product Owner sans compromettre l'objectif.

### 2.2 Les trois sujets de la Sprint Planning

La Sprint Planning répond à trois questions :

1. **Pourquoi ce Sprint a-t-il de la valeur ?** L'équipe formule le Sprint Goal.
2. **Que peut-on terminer pendant ce Sprint ?** Les Developers sélectionnent des éléments du Product Backlog en tenant compte de leur compréhension, de la capacité et du travail déjà en cours.
3. **Comment le travail choisi sera-t-il réalisé ?** Les Developers préparent un plan concret, qu'ils peuvent ajuster au fil du Sprint.

Les estimations et la vélocité passée sont des repères de planification, pas des promesses ni des quotas individuels. Le plan doit tenir compte des absences, des activités prévues, des dépendances et des incertitudes.

### 2.3 Sprint Backlog et tâches

Le **Sprint Backlog** comprend le Sprint Goal, les éléments du Product Backlog sélectionnés et le plan réalisable pour livrer l'incrément. C'est un plan créé par et pour les Developers ; il est mis à jour au fur et à mesure que l'équipe apprend.

Les éléments peuvent être découpés en tâches techniques si cela aide l'équipe à organiser le travail. Scrum n'impose pas de durée maximale de tâche : des tâches courtes peuvent rendre le progrès plus visible, mais le découpage doit rester utile et adapté au contexte.

### 2.4 Daily Scrum et adaptation

Le **Daily Scrum** est un événement de 15 minutes pour les Developers. Il sert à inspecter le progrès vers le Sprint Goal et à adapter le plan pour la prochaine journée de travail. L'équipe choisit le format qui lui est utile ; une série de trois questions imposées n'est pas obligatoire.

Exemples de questions utiles :

- Sommes-nous toujours en mesure d'atteindre le Sprint Goal ?
- Qu'est-ce qui a changé dans notre plan depuis hier ?
- Quel obstacle devons-nous traiter et qui peut aider ?

Les échanges détaillés peuvent continuer après le Daily Scrum avec les personnes concernées.

### 2.5 Visualiser le flux et limiter le travail en cours

Un tableau de flux peut aider l'équipe à rendre le travail visible, par exemple : `À faire` → `En cours` → `En revue / Test` → `Terminé`. Une limite de travail en cours (WIP) peut aider à réduire le multitâche et révéler les blocages. Les colonnes et limites sont des choix d'équipe, pas des prescriptions de Scrum.

Le tableau ne remplace pas le Sprint Backlog : il en est une représentation possible. Un élément est « terminé » selon la Definition of Done de l'équipe.

## 3. Application — Sprint 1 de Game Corner

### Sprint Goal proposé

> Permettre à un visiteur de consulter les tournois et matchs, à un joueur de s'inscrire ou de créer une équipe, et à un organisateur de publier des résultats fiables.

Ce goal est ambitieux pour un Sprint pédagogique. Avant de s'engager, l'équipe doit vérifier sa capacité et peut réduire le périmètre tout en conservant un objectif cohérent. Les trois stories ci-dessous servent d'exemple, pas de charge imposée.

### Sélection candidate du Product Backlog

| ID | Élément | Estimation indicative | Résultat observable |
|---|---|:---:|---|
| GC-01 | Consulter les tournois et matchs Esport | 2 points | La liste affiche les rencontres et leurs informations principales. |
| GC-02 | S'inscrire à un tournoi ou créer une équipe | 5 points | Une inscription valide est enregistrée et retrouvée après rechargement. |
| GC-03 | Publier ou mettre à jour les résultats | 3 points | Un organisateur peut enregistrer un résultat et voir l'information actualisée. |

### Exemple de plan de réalisation

#### GC-01 — Consulter les tournois et matchs

- Définir les données nécessaires pour représenter une rencontre dans le JSON.
- Implémenter la lecture des données côté PHP et l'endpoint `GET`.
- Afficher les rencontres dans l'interface responsive avec Tailwind CSS.
- Gérer les états de chargement, la liste vide et l'erreur de chargement.

#### GC-02 — Inscription ou création d'équipe

- Préciser les champs obligatoires et les règles d'inscription avec le Product Owner.
- Construire le formulaire et présenter les erreurs de validation.
- Valider les données côté serveur et enregistrer une inscription cohérente dans le JSON.
- Relier le formulaire à l'endpoint `POST` avec Fetch et confirmer la réussite ou l'échec.
- Vérifier les doublons, les données invalides et la persistance après rechargement.

#### GC-03 — Publication des résultats

- Préciser les règles de modification des scores et les rôles autorisés.
- Implémenter la mise à jour des données et l'endpoint HTTP approprié.
- Ajouter la saisie des résultats et actualiser l'affichage après confirmation.
- Gérer les erreurs et vérifier que les données restent cohérentes.

Les Developers peuvent réorganiser ce plan, le détailler en tâches ou en créer de nouvelles en cours de Sprint. Toute réalisation doit respecter la Definition of Done de l'équipe.

## 4. Exemple de tableau de suivi

| À faire | En cours | En revue / Test | Terminé |
|---|---|---|---|
| Définir les règles d'inscription | Implémenter la lecture des matchs | Vérifier les réponses de l'API | — |

L'équipe peut, par exemple, essayer une limite de deux éléments en cours et l'ajuster selon ce qu'elle observe. Si une colonne se bloque, les Developers se coordonnent pour aider à terminer le travail avant d'en commencer davantage.

## 5. Simulation d'un Daily Scrum

**Situation :** l'endpoint de lecture des matchs fonctionne. L'inscription d'une équipe échoue parce que la structure JSON attendue par le serveur diffère de celle envoyée par le formulaire.

- **Progrès vers le Sprint Goal :** la consultation des matchs avance ; l'inscription reste bloquée.
- **Adaptation décidée par les Developers :** aligner le contrat de données avant de poursuivre l'interface, puis vérifier ensemble l'enregistrement et la lecture.
- **Aide à mobiliser :** une personne examine la validation serveur et le format JSON ; une autre prépare des exemples de requêtes valides et invalides.
- **Vérification du résultat :** une inscription valide est conservée après rechargement, et une donnée invalide reçoit un retour compréhensible.

Le Daily Scrum ne sert pas à faire un compte rendu au Scrum Master. L'équipe inspecte le plan et s'organise elle-même.

## 6. Fin de Sprint : inspection et amélioration

À la **Sprint Review**, l'équipe présente l'incrément aux parties prenantes, recueille leurs retours et discute de la suite du Product Backlog. Ce n'est pas seulement une démonstration ou une approbation formelle.

À la **Sprint Retrospective**, l'équipe inspecte sa collaboration, ses pratiques et ses outils, puis choisit des améliorations concrètes à essayer au prochain Sprint.

Un élément sélectionné mais non terminé ne fait pas partie de l'incrément. Le Product Owner et les Developers réévaluent alors son état et son ordre dans le Product Backlog.

## 7. Synthèse

- La Sprint Planning construit un objectif de valeur, une sélection réaliste et un plan de travail.
- Le Sprint Goal donne une direction ; le Sprint Backlog est le plan des Developers et évolue pendant le Sprint.
- Le Daily Scrum permet aux Developers d'inspecter le progrès et d'adapter le plan.
- Le tableau Kanban, les limites WIP et la taille des tâches sont des pratiques possibles choisies par l'équipe.
- La Review recueille des retours sur l'incrément ; la Retrospective améliore la façon de travailler.
