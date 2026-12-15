# Fiche technique — Atelier : bâtir le Product Backlog initial

- **Module :** M5 — Initiation Scrum (`C.351`)
- **Thème :** Passer de la vision produit aux premiers éléments du backlog
- **Projet technique :** Game Corner — portail Esport et gaming
- **Livrables associés :** [Vision Produit](../vision-besoins/vision-besoins.md) · [Product Backlog : estimation et affinement](../product-backlog/product-backlog.md) · [Support de présentation](./presentation-product-backlog-initial.md)
- **Référence de l'atelier :** [Bâtir le Product Backlog initial](https://solicode-web-mobile.github.io/autoformations-professionaliser/tutos/batir-product-backlog-initial/)

---

## 1. Objectifs de l'atelier

À la fin de l'atelier, l'équipe doit pouvoir transformer une vision produit en une première liste de besoins ordonnée, identifier un périmètre initial utile et expliciter les hypothèses qui restent à valider.

Le Product Backlog initial est un point de départ pour apprendre et livrer progressivement. Il ne cherche pas à prévoir toutes les fonctionnalités ni tous les détails avant de commencer.

## 2. Ce qu'il faut avant de commencer

Le Product Owner et l'équipe s'appuient sur :

- la **Vision Produit**, qui donne la direction et explique la valeur recherchée ;
- le **Product Goal**, qui formule l'objectif produit à long terme ;
- les utilisateurs et parties prenantes connus, leurs besoins et leurs contraintes ;
- les règles métier, limites et risques déjà identifiés.

Pour Game Corner, la vision et le Product Goal sont présentés dans la [fiche Définir la Vision Produit](../vision-besoins/vision-besoins.md). Les exemples de ce tutoriel sont des hypothèses de travail à confirmer avec les joueurs, les organisateurs et le Product Owner.

## 3. Démarche de construction

### Étape 1 — Repartir des résultats recherchés

Décrire les résultats attendus pour les utilisateurs, pas une liste de technologies ou d'écrans. Demander : qui rencontre quel problème, dans quelle situation, et quelle amélioration permettrait de constater une différence ?

**Game Corner :** un fan veut repérer rapidement les matchs qui l'intéressent ; un organisateur veut publier des informations de tournoi fiables.

### Étape 2 — Regrouper les grands besoins

Rassembler les besoins par capacité produit ou parcours utilisateur. Ces groupes, parfois appelés thèmes ou épopées, aident à structurer les conversations ; ils ne sont pas des éléments à planifier tous ensemble dans un Sprint.

| Thème Game Corner | Résultat recherché |
|---|---|
| Suivre les compétitions | Consulter tournois, matchs, statuts et résultats |
| Participer | S'inscrire à un tournoi ou créer une équipe |
| Administrer les rencontres | Publier les matchs et mettre à jour les scores |
| Découvrir et suivre | Rechercher, filtrer et consulter les équipes |

### Étape 3 — Décrire les premiers éléments

Décomposer les grands besoins en User Stories compréhensibles :

> En tant que **[rôle]**, je veux **[besoin]**, afin de **[bénéfice]**.

Ajouter des critères d'acceptation qui décrivent des résultats visibles. Garder les éléments lointains plus généraux ; préciser les éléments proches du travail. Si un besoin est trop large pour être compris, estimé et réalisé dans un Sprint, le découper en résultats plus petits qui gardent une valeur.

### Étape 4 — Ordonner une première fois

Le Product Owner ordonne le backlog en considérant la valeur, les risques, les dépendances, l'urgence et le coût du retard. L'équipe apporte sa connaissance du travail et des contraintes. On peut distinguer les besoins indispensables au premier parcours utile des améliorations reportables, tout en gardant un ordre clair.

Cet ordre initial est une hypothèse révisable. « Prioritaire » ne signifie pas « garanti » : le produit et le backlog évoluent selon les retours et les apprentissages.

### Étape 5 — Vérifier et continuer l'affinement

Relire les éléments avec l'équipe et les parties prenantes : les rôles sont-ils compréhensibles ? Les critères sont-ils vérifiables ? Les règles ou dépendances importantes sont-elles visibles ? Les suppositions doivent-elles être testées avant de construire ?

Estimer les éléments suffisamment compris lorsque cela aide les décisions. L'estimation du backlog initial reste indicative ; les Story Points ne sont pas des heures ni une capacité garantie. L'affinement continue pendant le développement.

## 4. Exemple de Product Backlog initial — Game Corner

Cet exemple part du Product Goal Game Corner : permettre de suivre les compétitions et donner aux organisateurs un moyen fiable d'actualiser les résultats.

| Ordre indicatif | ID | Thème | User Story initiale | Première valeur / vérification |
|---:|---|---|---|---|
| 1 | GC-01 | Suivre les compétitions | En tant que visiteur, je veux consulter les tournois et matchs, afin de suivre les compétitions Esport. | La liste présente les rencontres, les équipes, le jeu, le statut et la date. |
| 2 | GC-03 | Administrer les rencontres | En tant qu'organisateur, je veux publier et mettre à jour les résultats, afin de tenir les informations à jour. | Un résultat valide est enregistré et visible après actualisation. |
| 3 | GC-02 | Participer | En tant que joueur, je veux m'inscrire à un tournoi ou créer une équipe, afin de participer aux compétitions. | Le joueur reçoit une confirmation et l'inscription reste enregistrée. |
| 4 | GC-04 | Découvrir et suivre | En tant que visiteur, je veux filtrer les matchs par jeu ou statut, afin de trouver rapidement une rencontre. | Les résultats reflètent les filtres choisis ; un état vide est expliqué. |
| 5 | GC-05 | Découvrir et suivre | En tant qu'utilisateur, je veux consulter la fiche et l'historique d'une équipe, afin de suivre ses performances. | La composition et les rencontres récentes sont consultables. |
| 6 | GC-08 | Évolution future | En tant qu'administrateur, je veux gérer la billetterie et des paris intégrés, afin de monétiser les événements. | À clarifier ; hors du périmètre de la première version proposée. |

L'ordre des lignes est un exemple pédagogique, pas une décision prise à la place du Product Owner. L'équipe doit discuter des dépendances — notamment des règles d'accès et des informations obligatoires — et confirmer si le premier parcours est cohérent et faisable.

## 5. Définir le premier périmètre utile

Le MVP (produit minimum viable) est le plus petit périmètre qui permet d'apporter une valeur réelle et de vérifier des hypothèses importantes auprès des utilisateurs. Il ne s'agit pas nécessairement d'une version de mauvaise qualité ou d'un Sprint unique.

Pour Game Corner, une hypothèse de premier parcours pourrait être :

1. consulter les tournois et matchs ;
2. ouvrir les informations principales d'une rencontre ;
3. permettre à un organisateur autorisé de publier ou corriger un résultat.

L'inscription des joueurs, la gestion d'équipe, les filtres avancés, les rappels et la billetterie peuvent être ordonnés selon les besoins confirmés et les dépendances. Le Product Owner et les parties prenantes valident le périmètre selon la valeur recherchée.

## 6. Hypothèses à valider pour Game Corner

- Les informations prioritaires d'une rencontre sont le jeu, les équipes, le statut, l'horaire et le score.
- Les organisateurs doivent être autorisés à modifier les résultats ; les règles d'accès restent à préciser.
- Les règles d'inscription, de création d'équipe et de doublon doivent être définies avant de finaliser GC-02.
- La fréquence de mise à jour attendue pour les scores doit être clarifiée avant de promettre du « temps réel ».
- Les besoins de recherche, filtres, notifications ou billetterie doivent être confirmés avec les utilisateurs visés.

Une hypothèse n'est pas un fait. On peut la valider par une discussion, une maquette, un prototype ou l'observation du parcours utilisateur avant d'investir dans une réalisation complète.

## 7. Atelier pratique

En équipe, bâtissez ou révisez un premier backlog Game Corner :

1. Reformulez le Product Goal en une phrase compréhensible.
2. Identifiez les rôles d'utilisateur et un besoin important pour chacun.
3. Regroupez les besoins en thèmes de parcours.
4. Rédigez trois User Stories avec un bénéfice observable.
5. Ajoutez au moins deux critères d'acceptation par story.
6. Ordonnez les stories en expliquant la valeur, les risques et les dépendances.
7. Choisissez une hypothèse à valider avant de développer.

## 8. Synthèse

- Le backlog initial naît de la vision et du Product Goal ; il en traduit progressivement la valeur en besoins ordonnés.
- Commencer par les résultats utilisateur, regrouper les grands besoins, puis détailler les éléments les plus proches.
- L'ordre initial et le périmètre MVP sont des hypothèses révisables, pas un contrat figé.
- Le Product Owner est responsable de l'ordre du Product Backlog ; l'équipe et les parties prenantes contribuent à sa compréhension.
- L'affinement continue au fil des retours et ne vise pas l'exhaustivité avant le premier Sprint.
