# Fiche technique — Atelier T.351.113 : créer, estimer et ordonner le Product Backlog

- **Module :** M5 — Initiation Scrum (`C.351`)
- **Thème :** Créer, estimer, prioriser et affiner le Product Backlog
- **Projet technique :** Game Corner — portail Esport et gaming
- **Stack :** PHP orienté objet, stockage JSON, API REST, AJAX / Fetch, Tailwind CSS
- **Livrable associé :** [Support de présentation](./presentation-product-backlog.md)

---

## 1. Objectifs de l'atelier

À la fin de cet atelier, l'équipe doit pouvoir expliquer le rôle du Product Backlog, transformer les besoins de Game Corner en éléments ordonnés, estimer leur effort de façon relative et vérifier qu'un élément est assez clair avant de le sélectionner pour un Sprint.

Le backlog ci-dessous est un exemple à discuter avec le Product Owner. Son ordre et ses estimations ne sont pas des engagements définitifs : ils évoluent avec les retours, les risques et les apprentissages de l'équipe.

Pour partir de la vision et établir les premiers éléments, consultez le tutoriel [Bâtir le Product Backlog initial](../product-backlog-initial/product-backlog-initial.md). Cette fiche porte ensuite sur l'ordre, l'estimation et l'affinement du backlog.

## 2. Notions essentielles

### 2.1 Product Backlog

Le **Product Backlog** est une liste ordonnée, évolutive et visible de ce qui peut améliorer le produit. Il peut contenir des fonctionnalités, des corrections, des besoins techniques et des travaux de qualité. Le Product Owner en est responsable : il clarifie les éléments et leur ordre en tenant compte de la valeur, des risques et des retours.

Le backlog n'est pas un plan figé. Les éléments les plus proches d'une réalisation sont décrits avec davantage de détails ; les idées plus lointaines peuvent rester plus générales.

### 2.2 Élément de backlog et User Story

Une User Story peut suivre la forme :

> En tant que **[rôle]**, je veux **[besoin]**, afin de **[bénéfice]**.

Les critères d'acceptation décrivent les résultats observables qui permettront de valider le besoin, sans imposer inutilement une solution technique.

### 2.3 Ordonnancement et méthode MoSCoW

Le Product Owner ordonne les éléments selon la valeur utilisateur, l'urgence, les dépendances, le risque et le coût du retard. Les catégories MoSCoW peuvent aider à discuter du périmètre :

- **Must have :** indispensable à l'objectif de livraison considéré.
- **Should have :** important, mais une livraison reste possible sans lui.
- **Could have :** utile si la capacité le permet.
- **Won't have pour cette version :** volontairement reporté, sans être nécessairement abandonné.

MoSCoW est un outil de conversation, pas un substitut à l'ordre précis du backlog. « Must » ne signifie pas que tout peut tenir dans un Sprint.

### 2.4 Estimation relative en Story Points

Les **Story Points** expriment un effort relatif en tenant compte de la quantité de travail, de la complexité et de l'incertitude. Ils ne sont ni des heures ni une promesse de durée. Une échelle de Fibonacci simplifiée (`1, 2, 3, 5, 8, 13`) rend visible l'incertitude croissante ; une story estimée à 13 points mérite souvent d'être clarifiée ou découpée.

L'équipe estime ensemble, puis apprend de sa capacité observée. La vélocité passée peut aider à planifier, mais ne sert pas à comparer les personnes ni à imposer un quota.

### 2.5 Affinement et critères Ready / Done

L'**affinement** est une activité continue : clarifier le besoin, ajouter des critères d'acceptation, identifier les dépendances, estimer et découper les éléments trop grands.

La **Definition of Ready** est un accord d'équipe facultatif sur les conditions utiles avant de sélectionner un élément. Scrum ne prescrit pas de DoR officielle. La **Definition of Done** décrit le niveau de qualité commun exigé de l'incrément ; elle s'applique au travail terminé et ne se réduit pas à la validation d'une seule story.

## 3. Contexte de Game Corner

Game Corner est un portail Esport qui centralise les tournois, matchs, équipes et résultats. L'exemple technique de l'atelier utilise PHP orienté objet, des données JSON, des endpoints REST, des échanges AJAX / Fetch et une interface Tailwind CSS.

**Objectif produit proposé :**

> Permettre aux joueurs et aux fans d'Esport de suivre facilement les tournois et les matchs, et aux organisateurs de maintenir des résultats fiables.

La première livraison vise un parcours exploitable : consulter les rencontres, permettre aux joueurs de s'inscrire ou de créer une équipe, puis permettre aux organisateurs de publier les résultats. Le périmètre et l'ordre restent à valider avec le Product Owner.

## 4. Product Backlog ordonné — exemple

| Ordre | ID | Élément / User Story | Valeur attendue | Estimation | MoSCoW | Cible indicative |
|---:|---|---|---|:---:|:---:|---|
| 1 | GC-01 | En tant que visiteur, je veux consulter les tournois et matchs, afin de suivre les compétitions Esport. | Accès aux rencontres | 2 | Must | MVP |
| 2 | GC-02 | En tant que joueur, je veux m'inscrire à un tournoi ou créer une équipe, afin de participer aux compétitions. | Participation | 5 | Must | MVP |
| 3 | GC-03 | En tant qu'organisateur, je veux publier et mettre à jour les résultats, afin de tenir les classements à jour. | Résultats fiables | 3 | Must | MVP |
| 4 | GC-04 | En tant que visiteur, je veux filtrer les tournois et matchs par jeu ou statut, afin de trouver rapidement une rencontre. | Recherche ciblée | 3 | Should | Itération suivante |
| 5 | GC-05 | En tant qu'utilisateur, je veux consulter la fiche d'une équipe et ses dernières rencontres, afin de suivre ses performances. | Suivi des équipes | 5 | Should | Itération suivante |
| 6 | GC-06 | En tant qu'utilisateur, je veux choisir un thème clair ou sombre, afin d'améliorer mon confort de consultation. | Confort d'usage | 2 | Could | À réévaluer |
| 7 | GC-07 | En tant qu'utilisateur, je veux recevoir un rappel avant un match suivi, afin de ne pas manquer son début. | Rappel utile | 5 | Could | À réévaluer |
| 8 | GC-08 | En tant qu'administrateur, je veux gérer une billetterie physique et des paris intégrés, afin de monétiser les événements. | Monétisation | 8 | Won't (version initiale) | Hors périmètre initial |

Les points sont des estimations de travail relatives, pas des heures. « MVP » ne signifie pas que les trois premiers éléments tiennent automatiquement dans un seul Sprint : l'équipe tient compte de sa capacité et des dépendances pendant la planification.

## 5. Exemple détaillé : GC-01

### User Story

> En tant que visiteur, je veux consulter les tournois et matchs, afin de suivre les compétitions Esport.

### Critères d'acceptation proposés

- Chaque match affiche au minimum le jeu, les équipes, le statut et la date ou l'heure.
- Un score est visible lorsqu'il est disponible.
- Le visiteur peut ouvrir la liste des rencontres depuis la navigation principale.
- Un état vide compréhensible apparaît lorsqu'aucun match ne correspond à la période affichée.
- Une erreur de chargement produit un message clair et permet de réessayer.

### Estimation

L'équipe estime **2 points** à titre d'exemple. Elle vérifie d'abord que les informations d'un match, les statuts et la source de données sont compris. Les points sont relatifs à la référence choisie par cette équipe.

## 6. Exemple de Definition of Ready de l'équipe

À adapter collectivement ; cette liste n'est pas une règle imposée par Scrum.

- Le rôle, le besoin et la valeur sont compris.
- Les critères d'acceptation décrivent des résultats vérifiables.
- Les dépendances et questions ouvertes importantes sont visibles.
- L'élément est assez petit pour être réalisé dans un Sprint et peut être estimé par l'équipe.
- L'équipe sait comment vérifier le résultat dans l'interface, l'API REST et les données JSON concernées.

## 7. Exemple de Definition of Done de l'équipe

La Definition of Done est partagée pour l'incrément. Selon les règles de l'équipe, elle peut inclure :

- Le comportement répond aux critères d'acceptation et fonctionne dans le parcours concerné.
- Les entrées et erreurs principales sont gérées côté interface et API.
- La lecture ou l'écriture JSON concernée conserve des données cohérentes.
- L'interface reste utilisable sur les tailles d'écran ciblées.
- Les changements sont relus, intégrés et vérifiés selon les pratiques de l'équipe.

Si le projet ou l'organisation possède déjà une Definition of Done, elle prévaut sur cet exemple.

## 8. Exercice d'affinement

En équipe, choisissez un élément du backlog et :

1. Vérifiez qu'il exprime une valeur utilisateur et non une solution technique isolée.
2. Reformulez les critères d'acceptation pour qu'ils soient observables.
3. Repérez une dépendance, un risque ou une question à poser au Product Owner.
4. Estimez l'effort relativement à un élément de référence connu.
5. Décidez si l'élément est assez petit ; sinon, proposez un découpage qui conserve une valeur utilisable.
6. Expliquez si son ordre doit changer au vu de la valeur, du risque ou d'un retour utilisateur.

## 9. Synthèse

- Le Product Backlog est ordonné, visible et évolutif.
- Le Product Owner est responsable de son contenu et de son ordre ; l'équipe contribue à l'affinement et aux estimations.
- Les Story Points expriment un effort relatif et une incertitude, jamais un nombre d'heures garanti.
- MoSCoW aide à discuter du périmètre ; l'ordre du backlog guide les décisions de travail.
- La Definition of Ready est un accord possible de l'équipe ; la Definition of Done formalise la qualité commune de l'incrément.
