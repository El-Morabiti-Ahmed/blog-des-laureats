# Découvrir la Vision Produit et les User Stories

## 1. Contexte

Avant de choisir les fonctionnalités à développer, l’équipe doit comprendre qui utilisera le produit, quel besoin il doit satisfaire et quelle valeur il doit apporter. Cette fiche présente le Point de Vue (POV), le Product Goal et la rédaction de User Stories selon INVEST, puis les applique au projet **Blog des Lauréats**.

## 2. Notions essentielles

### 2.1 Point de Vue (POV)

Le **POV** résume un utilisateur cible, son besoin et le problème qui explique ce besoin. Il aide l’équipe à formuler le problème avant de décider d’une solution.

**Forme possible :**

> [Utilisateur] a besoin de [besoin] parce que [problème ou observation].

**Exemple TodoList :**

> Une personne qui organise ses tâches au quotidien a besoin de voir clairement ce qu’il lui reste à faire, parce que ses notes dispersées lui font oublier certaines échéances.

### 2.2 Vision Produit et Product Goal

La **Vision Produit** décrit la direction générale et la valeur recherchée pour les utilisateurs. Le **Product Goal** est l’objectif concret qui guide les prochains travaux du produit. Il doit être compréhensible et permettre à l’équipe de vérifier si elle s’en rapproche.

**Exemple TodoList — Product Goal :**

> Permettre à une personne de regrouper ses tâches, de les organiser par échéance et de suivre celles qui sont terminées depuis une interface simple.

### 2.3 User Story et critères INVEST

Une **User Story** décrit brièvement un besoin du point de vue de la personne qui utilisera le produit. Elle exprime la valeur recherchée sans imposer la solution technique.

**Format :**

> En tant que **[rôle]**, je veux **[action ou besoin]**, afin de **[bénéfice]**.

Une User Story de qualité suit les critères **INVEST** :

| Lettre | Critère | Explication |
|---|---|---|
| I | Indépendante | Elle peut être réalisée sans dépendre fortement d’une autre story. |
| N | Négociable | Elle décrit un besoin ; les détails de réalisation peuvent être discutés avec l’équipe. |
| V | Valeureuse | Elle apporte un bénéfice identifiable à un utilisateur ou au produit. |
| E | Estimable | L’équipe comprend suffisamment le besoin pour estimer l’effort. |
| S | Small (petite) | Elle peut être réalisée dans un délai court, généralement au cours d’un sprint. |
| T | Testable | Il est possible de vérifier objectivement si le besoin est satisfait. |

Les **critères d’acceptation** précisent les résultats observables qui permettent de valider la User Story. Ils doivent être clairs et vérifiables.

**Exemple TodoList :**

> En tant qu’utilisateur, je veux marquer une tâche comme terminée, afin de suivre mon avancement.

- La tâche marquée comme terminée apparaît visuellement comme terminée.
- Son état reste terminé après actualisation de la page.
- L’utilisateur peut remettre la tâche à l’état non terminée.

## 3. Application au projet technique : Blog des Lauréats

Le **Blog des Lauréats** est une application destinée à la communauté de Solicode Tanger. Les lauréats peuvent rédiger et publier des articles professionnels ; les apprenants et visiteurs peuvent consulter ces retours d’expérience.

### 3.1 POV

> Un apprenant ou visiteur de Solicode a besoin de trouver et lire des retours d’expérience professionnels de lauréats, parce que ces conseils et parcours sont dispersés et difficiles à retrouver durablement.

### 3.2 Product Goal

> Permettre aux apprenants et visiteurs de découvrir et lire facilement les articles professionnels publiés par les lauréats, et aux lauréats de partager leurs expériences sur une plateforme accessible.

### 3.3 User Stories et critères d’acceptation

#### US-01 — Consulter un article publié

> En tant que visiteur, je veux parcourir les articles publiés et ouvrir un article, afin de découvrir les retours d’expérience des lauréats.

**Critères d’acceptation :**

- La liste publique contient uniquement des articles publiés.
- Chaque article de la liste présente son titre, le nom de son auteur et sa date de publication.
- L’ouverture d’un article affiche son titre, son contenu, son auteur et sa date de publication.
- Un article inexistant ou non publié n’est pas accessible comme contenu public et un message compréhensible est affiché.

#### US-02 — Enregistrer un brouillon

> En tant que lauréat connecté, je veux enregistrer mon article en brouillon, afin de pouvoir continuer sa rédaction avant de le soumettre ou de le publier.

**Critères d’acceptation :**

- L’auteur peut saisir un titre et un contenu, puis enregistrer l’article en brouillon.
- Après l’enregistrement, une confirmation indique que le brouillon a été sauvegardé.
- Le brouillon apparaît dans l’espace de son auteur avec le statut « Brouillon ».
- L’auteur peut rouvrir son brouillon et retrouver le titre et le contenu enregistrés.
- Un autre utilisateur ne peut pas modifier le brouillon de cet auteur.

## 4. Vérification rapide selon INVEST

Les deux stories expriment une valeur utilisateur précise, restent centrées sur un résultat fonctionnel et possèdent des critères observables. Elles peuvent être discutées et estimées séparément par l’équipe ; les critères pourront être affinés avec le Product Owner avant leur réalisation.

## 5. Synthèse

- Le **POV** précise pour qui le produit est conçu, le besoin à satisfaire et le problème rencontré.
- Le **Product Goal** formule l’objectif principal vers lequel le produit avance.
- Une **User Story** décrit un besoin du point de vue de l’utilisateur avec le format « En tant que…, je veux…, afin de… ».
- **INVEST** aide à vérifier que la story est indépendante, négociable, porteuse de valeur, estimable, petite et testable.
- Les **critères d’acceptation** rendent la validation d’une story concrète et vérifiable.
