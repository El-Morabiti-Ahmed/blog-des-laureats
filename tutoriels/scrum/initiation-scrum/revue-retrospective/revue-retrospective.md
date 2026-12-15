# Fiche technique — Atelier T.351.115 : conduire la Sprint Review et la Sprint Retrospective

- **Module :** M5 — Initiation Scrum (`C.351`)
- **Thème :** Inspecter l'incrément, recueillir les retours et améliorer la façon de travailler
- **Projet technique :** Game Corner — portail Esport et gaming
- **Stack :** PHP orienté objet, stockage JSON, API REST, AJAX / Fetch, Tailwind CSS
- **Livrable associé :** [Support de présentation](./presentation-revue-retrospective.md)

---

## 1. Objectifs de l'atelier

À la fin de l'atelier, l'équipe doit pouvoir expliquer la différence entre la Sprint Review et la Sprint Retrospective, préparer et animer ces deux événements, puis transformer les retours et constats en décisions utiles pour la suite.

## 2. Deux événements, deux objectifs

| Événement | Ce que l'équipe inspecte | Participants principaux | Résultat recherché |
|---|---|---|---|
| **Sprint Review** | L'incrément et l'évolution du produit par rapport à l'objectif | Équipe Scrum et parties prenantes invitées | Compréhension partagée, retours et adaptations possibles du Product Backlog |
| **Sprint Retrospective** | La qualité et l'efficacité de la façon de travailler | Équipe Scrum | Améliorations concrètes à essayer pendant le prochain Sprint |

La Review porte sur le produit et son contexte. La Retrospective porte sur la collaboration, le processus, les outils et la qualité. Ce ne sont ni des réunions de validation formelle ni des évaluations individuelles.

## 3. Sprint Review

### 3.1 But et préparation

La Sprint Review est un événement de travail à la fin du Sprint. L'équipe Scrum et les parties prenantes inspectent ce qui a été réalisé, discutent des changements du contexte et décident de la suite. La démonstration de l'incrément peut aider, mais la Review ne se limite pas à une présentation.

Avant la rencontre :

- rappeler le Sprint Goal et les éléments sélectionnés ;
- préparer un environnement de démonstration et des données adaptées ;
- distinguer clairement les résultats terminés selon la Definition of Done du travail non terminé ;
- inviter les parties prenantes utiles et recueillir leurs questions ;
- préparer les points à clarifier et les risques connus.

### 3.2 Déroulement possible

1. **Rappeler le contexte :** Sprint Goal, retours précédents et changements importants.
2. **Inspecter l'incrément :** parcourir les fonctionnalités terminées et leurs comportements réels.
3. **Échanger :** recueillir les observations, besoins et questions des parties prenantes.
4. **Regarder la suite :** revoir les priorités, dépendances et opportunités du Product Backlog.
5. **Conclure :** résumer les décisions, les éléments à clarifier et les prochaines étapes.

L'équipe indique honnêtement ce qui est terminé et ce qui ne l'est pas. Un élément non terminé ne fait pas partie de l'incrément ; il est réévalué avec le Product Owner et les Developers.

### 3.3 Exemple Game Corner

**Sprint Goal illustratif :** permettre aux visiteurs de consulter les matchs et aux organisateurs d'actualiser les résultats.

L'équipe présente les parcours terminés : affichage des matchs et mise à jour d'un score par une personne autorisée. Les parties prenantes essaient le parcours, posent des questions sur les statuts « à venir » et « terminé », et demandent un filtre par jeu. Le Product Owner tient compte de ces retours pour réordonner ou préciser le Product Backlog ; le filtre n'est pas ajouté automatiquement au Sprint en cours.

Questions utiles pendant la Review :

- Le résultat répond-il au besoin des joueurs, des fans et des organisateurs ?
- Les informations du match sont-elles compréhensibles et suffisamment à jour ?
- Quelles règles métier ou situations n'avons-nous pas encore considérées ?
- Quel retour devrait modifier l'ordre ou le contenu du Product Backlog ?

## 4. Sprint Retrospective

### 4.1 But et cadre

La Sprint Retrospective permet à l'équipe Scrum d'inspecter la qualité et l'efficacité de son travail, puis de planifier des façons de les améliorer. Elle porte sur les personnes, les interactions, le processus, les outils et la Definition of Done.

La discussion doit rester respectueuse et orientée vers l'apprentissage. On cherche à comprendre les conditions qui ont produit un résultat, sans blâmer une personne. Les constats doivent s'appuyer sur des exemples concrets.

### 4.2 Déroulement possible : « Démarrer, arrêter, continuer »

1. **Poser le cadre :** rappeler l'objectif et convenir d'un échange respectueux.
2. **Recueillir les faits :** événements, réussites, difficultés, données de flux ou retours observés.
3. **Chercher les causes :** repérer les obstacles ou pratiques qui ont influencé le travail.
4. **Choisir une amélioration :** sélectionner une action réaliste et définir comment voir son effet.

| Démarrer | Arrêter | Continuer |
|---|---|---|
| Partager le contrat JSON avant d'intégrer le formulaire et l'API | Commencer plusieurs éléments à la fois sans les finir | Tester les parcours avec des données représentatives |

Les exemples du tableau sont des pistes de discussion, pas des constats présumés sur l'équipe.

### 4.3 Transformer un constat en action

Une action d'amélioration utile est précise, réalisable par l'équipe et vérifiable pendant le Sprint suivant.

**Constat illustratif :** l'intégration du formulaire d'inscription a été retardée par une différence de structure JSON entre le navigateur et l'API.

**Action possible :** avant de développer la prochaine intégration Fetch, l'équipe écrit et partage un exemple de requête et de réponse JSON. À la prochaine Review, elle vérifie si cette pratique a réduit les corrections d'intégration.

Éviter les actions vagues comme « mieux communiquer » ou les plans qui dépendent entièrement d'une personne extérieure à l'équipe.

## 5. Atelier pratique

À partir d'un Sprint fictif de Game Corner :

- GC-01 (consultation des matchs) respecte ses critères d'acceptation et la Definition of Done.
- GC-02 (inscription d'une équipe) fonctionne pour le parcours standard, mais les doublons ne sont pas encore gérés.
- Un retour des organisateurs demande de distinguer les matchs en cours des matchs terminés.
- L'intégration du formulaire a été reprise après une divergence de contrat JSON.

### Exercice A — Préparer la Review

1. Définissez ce que l'équipe peut démontrer comme terminé.
2. Préparez deux questions pour les parties prenantes.
3. Notez le feedback qui peut conduire à adapter le Product Backlog.
4. Expliquez clairement le statut de GC-02 sans présenter un travail incomplet comme un incrément terminé.

### Exercice B — Animer la Retrospective

1. Classez les observations entre produit, processus et collaboration.
2. Cherchez une cause liée à l'intégration JSON sans désigner de responsable individuel.
3. Choisissez une action à essayer et un signe observable de progrès.

## 6. Synthèse

- La Sprint Review inspecte l'incrément avec les parties prenantes et aide à adapter la suite du produit.
- La Sprint Retrospective inspecte la manière de travailler de l'équipe et mène à des améliorations concrètes.
- Les deux événements encouragent une transparence utile et l'adaptation ; aucun ne sert à blâmer ou à évaluer les personnes.
- Le feedback de la Review peut influencer le Product Backlog ; une action de la Retrospective améliore le travail du prochain Sprint.
