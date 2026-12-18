# User Flow de la page d'accueil — Blog des Lauréats

- **Projet :** Blog des Lauréats
- **Référence du tutoriel :** [Créer le User Flow de la page d'accueil du Blog](https://solicode-web-mobile.github.io/autoformations-professionaliser/tutos/user-flow-page-accueil-blog/)
- **Personas :** [Youssef, Sara et le visiteur](../analyse/personas.md)
- **Point d'entrée principal :** `/`

## 1. Acteurs et objectifs

| Acteur | Objectif sur la page d'accueil | Besoin principal |
|---|---|---|
| Youssef — apprenant lecteur | Trouver rapidement un témoignage correspondant à ses intérêts | Recherche, filtres, métadonnées et lecture claire |
| Sara — lauréate auteure | Accéder à son espace auteur | Accès visible à `/login`, connexion fiable et retour vers ses outils |
| Visiteur | Découvrir les articles publiés sans compte | Parcours public simple et contenu accessible |

## 2. Parcours principal

Le parcours principal couvre la découverte publique depuis l'accueil :

1. Arrivée sur `/`
2. Lecture de la Navbar et de la Hero Section
3. Recherche ou choix d'une catégorie
4. Consultation des cartes d'articles
5. Ouverture d'une modale de lecture rapide ou d'une fiche lauréat/article
6. Retour à la liste, passage à la page suivante ou fin de la consultation

```mermaid
flowchart TD
    A([Arrivée sur /]) --> B[Afficher la Navbar]
    B --> C[Afficher la Hero Section]
    C --> D{Quel parcours utiliser ?}

    D -- Parcours lecteur ou visiteur --> E[Afficher les derniers articles]
    D -- Accès Lauréat --> F[Cliquer sur Espace Lauréat]
    F --> G[/login]
    G --> H{Identifiants validés ?}
    H -- Non --> I[Afficher une erreur de connexion]
    I --> G
    H -- Oui --> J[Afficher l'espace Lauréat]

    E --> K{Filtrer ou rechercher ?}
    K -- Filtrer par catégorie --> L[Choisir une catégorie]
    K -- Saisir une recherche --> M[Entrer des mots-clés]
    K -- Ne pas filtrer --> N[Afficher les cartes d'articles]

    L --> O{Des articles correspondent-ils ?}
    M --> O
    O -- Oui --> N
    O -- Non --> P[Afficher l'état vide Aucun résultat]
    P --> Q{Modifier les critères ?}
    Q -- Oui --> R[Effacer ou modifier recherche et filtres]
    R --> K
    Q -- Non --> S[Revenir aux derniers articles]
    S --> N

    N --> T{Choisir une carte ?}
    T -- Oui --> U{Quel contenu ouvrir ?}
    U -- Lecture rapide --> V[Ouvrir la modale de lecture rapide]
    U -- Fiche lauréat --> W[Afficher la fiche lauréat]
    U -- Article complet --> X[Afficher la fiche complète de l'article]
    T -- Non --> Y{Changer de page ?}
    Y -- Oui --> Z[Afficher la pagination suivante]
    Z --> N
    Y -- Non --> AA([Fin de la consultation])

    V --> AB{Fermer ou poursuivre ?}
    AB -- Fermer --> N
    AB -- Lire l'article --> X
    W --> AC{Revenir à la liste ?}
    AC -- Oui --> N
    AC -- Non --> AA
    X --> AD{Revenir à la liste ?}
    AD -- Oui --> N
    AD -- Non --> AA
```

## 3. Description des étapes

### Navbar

La barre de navigation permet d'atteindre l'accueil, les catégories, la recherche et l'espace Lauréat. Sur mobile, les liens peuvent être regroupés dans un menu hamburger. Le lien vers `/login` reste identifiable sans masquer les actions publiques.

### Hero Section

La Hero Section présente la valeur du blog et un appel à l'action principal vers les articles. Elle doit être courte sur mobile pour éviter de repousser trop loin la liste des contenus.

### Filtres et recherche

Youssef peut filtrer les articles par catégorie ou saisir des mots-clés. Les critères actifs doivent rester visibles afin qu'il puisse comprendre les résultats affichés et les modifier facilement.

### Cartes d'articles

Chaque carte présente au minimum le titre, la catégorie, l'auteur, la date et une courte description. Sur grand écran, plusieurs cartes peuvent être affichées dans une grille. Sur mobile, une carte est principalement présentée sur toute la largeur.

### Pagination

Lorsqu'une liste contient plusieurs pages, la pagination permet de changer de groupe d'articles sans perdre les filtres ou les mots-clés actifs. Un lien vers la page précédente et suivante doit être clairement accessible au clavier.

### Modale de lecture rapide

La modale peut afficher un résumé étendu, les métadonnées principales et un lien vers l'article complet. Elle doit être fermable avec le bouton prévu, la touche Échap et un clic extérieur si celui-ci ne crée pas d'action accidentelle.

### Fiche lauréat

Depuis une carte ou une modale, le visiteur peut ouvrir la fiche du lauréat pour voir son nom, sa biographie succincte et ses liens autorisés. Ce choix reste secondaire face à la lecture de l'article.

## 4. Cas particuliers

### Aucun article ne correspond

Si la recherche ou les filtres ne donnent aucun résultat, l'interface affiche un état vide. Le message explique qu'aucun contenu ne correspond et propose de réinitialiser les filtres ou de modifier les mots-clés.

### Accès à l'espace Lauréat

Le lien « Espace Lauréat » conduit à `/login`. En cas d'identifiants incorrects, une erreur compréhensible reste affichée près du formulaire et permet une nouvelle tentative. Après validation, l'utilisateur accède à son espace.

### Erreur de chargement

En cas d'échec du chargement des articles, l'interface affiche un message avec une possibilité de réessayer. Elle ne doit pas présenter une liste vide comme si aucun article n'existait.

### Navigation mobile

Sur mobile, le menu, les filtres et les cartes restent empilés. Les boutons doivent avoir une zone tactile suffisante, les textes doivent être lisibles et les modales ne doivent pas dépasser la largeur de l'écran.

### Accessibilité

Les contrôles sont utilisables au clavier. Les décisions, états vides et modales doivent fournir des informations accessibles aux lecteurs d'écran. Le focus revient à l'élément déclencheur lorsque la modale se ferme.

## 5. Critères de validation

- [ ] Le diagramme Mermaid représente l'arrivée sur `/`.
- [ ] La Navbar et la Hero Section sont décrites.
- [ ] La recherche et les filtres par catégorie sont présents.
- [ ] Les cartes d'articles, la pagination et la fiche lauréat sont représentées.
- [ ] La modale de lecture rapide est prévue.
- [ ] L'accès à `/login` et l'état après authentification sont représentés.
- [ ] L'état vide « aucun article ne correspond » permet de modifier les critères.
- [ ] Les cas mobile, erreur de chargement et accessibilité sont décrits.
