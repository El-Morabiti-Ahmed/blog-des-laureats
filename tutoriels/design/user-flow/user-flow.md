# Modéliser les User Flows du Blog des Lauréats

- **Projet :** Blog des Lauréats, plateforme de publication et de lecture de témoignages professionnels.
- **Référence du tutoriel :** [User Flow](https://solicode-web-mobile.github.io/autoformations-professionaliser/tutos/user-flow/)
- **Prérequis :** [Modéliser les personas du Blog](../design-thinking-empathie/modeliser-personas-blog/modeliser-personas-blog.md).
- **Références projet :** [Parcours prioritaires de la note de cadrage](../../../docs/cadrage/note-cadrage.md), [diagramme de cas d'utilisation](../../../rapport/chapitres/14.diagramme-de-cas-d-utilisation.md).

## 1. Objectifs

À la fin de l'activité, l'équipe doit pouvoir :

- représenter les étapes qui permettent à un utilisateur d'atteindre un objectif ;
- rendre visibles les décisions, erreurs et issues alternatives d'un parcours ;
- repérer les frictions, étapes inutiles et besoins non couverts ;
- relier le parcours à un persona, à des besoins et à des critères d'acceptation ;
- faire évoluer un flow après une revue ou un test utilisateur.

## 2. Qu'est-ce qu'un User Flow ?

Un **User Flow** (parcours utilisateur) représente les étapes, actions et décisions qui conduisent une personne vers un objectif dans un produit. Il peut montrer les pages ou états de l'interface, les choix possibles, les erreurs et le résultat attendu.

Un User Flow répond à la question **« quelles étapes et décisions permettent à cette personne d'atteindre son objectif ? »**. Il complète :

- le persona, qui décrit un profil et ses besoins ;
- le diagramme de cas d'utilisation, qui montre les fonctions offertes aux acteurs ;
- le wireframe, qui précise la disposition d'un écran ;
- le diagramme technique, qui décrit le fonctionnement interne du système.

Un flow ne décrit pas nécessairement le design visuel final ni l'architecture du code. Il doit rester au niveau utile pour comprendre et discuter le parcours.

## 3. Symboles de lecture

Les diagrammes Mermaid ci-dessous utilisent ces conventions :

- un rectangle arrondi représente une page ou une étape ;
- un losange représente une question ou une décision ;
- une flèche décrit la transition ;
- les issues alternatives rendent visibles les états vides, erreurs ou refus.

Le vocabulaire et la notation peuvent varier selon les équipes. L'essentiel est que les étapes et les branches soient faciles à comprendre.

## 4. Méthode de création

1. **Choisir un objectif utilisateur.** Un flow traite un objectif précis, par exemple lire un article publié.
2. **Préciser le contexte et le persona.** Décrire ce que la personne cherche à accomplir et les contraintes pertinentes.
3. **Définir le début et la réussite.** Indiquer le point d'entrée et le résultat observable qui répond à l'objectif.
4. **Tracer le parcours principal.** Noter les actions et écrans nécessaires, dans l'ordre.
5. **Ajouter les décisions et variantes.** Inclure les cas qui changent le parcours : aucun résultat, identifiants incorrects, contenu non publié ou validation refusée.
6. **Relire du point de vue utilisateur.** Repérer les étapes inutiles, termes ambigus, retours manquants et culs-de-sac.
7. **Valider et maintenir le flow.** Le comparer aux besoins, aux règles métier et aux retours de tests ; l'actualiser lorsque le parcours change.

## 5. Flow A — l'apprenant lit un article

**Persona concerné :** apprenant lecteur.

**Objectif :** trouver un témoignage professionnel et en lire le contenu.

**Départ :** l'apprenant arrive sur le site. **Réussite :** il consulte un article publié et peut revenir à la liste.

```mermaid
flowchart TD
    A([Arrivée sur le site]) --> B[Afficher la liste des articles publiés]
    B --> C{Un article correspond-il à sa recherche ?}
    C -- Non --> D[Afficher l'état vide et proposer de réinitialiser la recherche]
    D --> B
    C -- Oui --> E[Choisir un article]
    E --> F{L'article est-il publié et disponible ?}
    F -- Oui --> G[Afficher titre, auteur, date, catégorie et contenu]
    G --> H{Retourner à la liste ?}
    H -- Oui --> B
    H -- Non --> I([Lecture terminée])
    F -- Non --> J[Afficher une page introuvable compréhensible]
    J --> B
```

La recherche et les filtres appartiennent au périmètre du MVP selon le cadrage. La manière exacte dont un apprenant les utilise et les informations qui l'aident à choisir un article restent à vérifier avec des utilisateurs.

## 6. Flow B — le lauréat prépare et soumet un article

**Persona concerné :** lauréat auteur.

**Objectif :** enregistrer un brouillon, puis le soumettre à la modération.

```mermaid
flowchart TD
    A([Début]) --> B[Ouvrir l'espace auteur]
    B --> C{Session ouverte ?}
    C -- Non --> D[Se connecter]
    D --> E{Authentification réussie ?}
    E -- Non --> F[Afficher une erreur et permettre une nouvelle tentative]
    F --> D
    E -- Oui --> G[Ouvrir le tableau de bord auteur]
    C -- Oui --> G
    G --> H[Créer ou reprendre un brouillon]
    H --> I[Saisir ou modifier le titre et le contenu]
    I --> J{Enregistrer le brouillon ?}
    J -- Oui --> K[Confirmer la sauvegarde et afficher le statut Brouillon]
    K --> L{Prêt à soumettre ?}
    L -- Non --> H
    L -- Oui --> M[Soumettre à la modération]
    M --> N{Informations valides ?}
    N -- Non --> O[Signaler les champs à corriger]
    O --> I
    N -- Oui --> P[Confirmer la soumission et afficher le statut]
    P --> Q([Fin du parcours de soumission])
```

Les règles de validation, les champs obligatoires et la possibilité de retirer une soumission doivent être confirmés avec le Product Owner. Le flow ne doit pas inventer ces règles.

## 7. Flow C — le modérateur traite une soumission

**Persona concerné :** modérateur éditorial.

**Objectif :** examiner une soumission et communiquer une décision claire.

```mermaid
flowchart TD
    A([Début]) --> B[Ouvrir l'espace de modération]
    B --> C{Utilisateur autorisé ?}
    C -- Non --> D[Refuser l'accès et afficher un message adapté]
    D --> Z([Fin])
    C -- Oui --> E[Afficher les articles en attente]
    E --> F{Une soumission est-elle disponible ?}
    F -- Non --> G[Afficher la liste vide]
    G --> Z
    F -- Oui --> H[Ouvrir une soumission]
    H --> I[Examiner le contenu et les informations associées]
    I --> J{Décision éditoriale}
    J -- Publier --> K[Publier l'article et confirmer le nouveau statut]
    J -- Demander une correction --> L[Saisir un motif compréhensible]
    L --> M{Motif renseigné ?}
    M -- Non --> L
    M -- Oui --> N[Enregistrer la demande et informer l'auteur]
    K --> Z
    N --> Z
```

Les critères éditoriaux et le mécanisme de notification restent à définir avec les responsables concernés. Le diagramme représente les décisions prévues au cadrage, pas une interface déjà testée.

## 8. Examiner et améliorer un flow

Pour relire un parcours, demander :

- L'objectif est-il clair et utile pour le persona concerné ?
- Le point de départ est-il réaliste ?
- Chaque étape contribue-t-elle à la réussite ou à une règle importante ?
- L'utilisateur reçoit-il un retour après une action ?
- Les erreurs et états vides offrent-ils une façon de continuer ?
- Les droits et les contenus protégés sont-ils traités dans les branches nécessaires ?
- Le parcours est-il utilisable sur mobile et avec les technologies d'assistance ?
- Les hypothèses de conception ont-elles été vérifiées auprès d'utilisateurs ?

Un flow doit aider à voir le parcours, pas imposer un enchaînement rigide si les usages réels sont différents.

## 9. Passer du flow aux maquettes et critères d'acceptation

Chaque étape qui correspond à un écran peut devenir un wireframe ou un écran de maquette. Les décisions et issues alternatives deviennent des états à concevoir : chargement, liste vide, erreur de validation, accès refusé, article introuvable ou confirmation.

Les critères d'acceptation décrivent les résultats observables. Exemple pour la lecture :

- un article publié affiche son titre, son auteur, sa date, sa catégorie et son contenu ;
- un article non publié n'est pas présenté comme un contenu public ;
- un article introuvable affiche un état d'erreur compréhensible et une façon de revenir aux articles.

Le flow ne remplace ni les critères d'acceptation ni les tests ; il aide à repérer les cas qui doivent y figurer.

## 10. Atelier pratique

1. Choisir l'un des trois flows et vérifier son persona associé.
2. Faire relire le parcours par une autre personne de l'équipe sans lui expliquer chaque branche.
3. Vérifier le flow avec les règles du cadrage et marquer les inconnues.
4. Transformer les écrans en croquis rapides ou wireframes.
5. Proposer une tâche réaliste à un utilisateur et observer son parcours dans le prototype.
6. Noter les écarts entre le flow prévu et ce que la personne fait réellement.
7. Adapter le flow, la maquette ou la formulation du besoin selon les apprentissages.

## 11. Synthèse

- Un User Flow visualise les étapes et décisions d'un utilisateur vers un objectif.
- Les flows du Blog des Lauréats couvrent la lecture, la contribution et la modération.
- Les alternatives, erreurs, états vides et permissions font partie du parcours à concevoir.
- Les flows proposés sont des hypothèses de conception tant qu'ils n'ont pas été confrontés aux utilisateurs.
- Les retours de tests peuvent modifier les étapes, les écrans et même l'objectif initial.
