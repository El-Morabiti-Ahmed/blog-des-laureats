# Découvrir le User Flow de la page d'accueil

- **Projet :** Blog des Lauréats
- **Persona principal :** apprenant lecteur
- **Objectif :** trouver un témoignage professionnel publié, puis consulter son contenu
- **Sources :** [note de cadrage](../../../../docs/cadrage/note-cadrage.md) et [diagramme de cas d'utilisation](../../../../rapport/chapitres/14.diagramme-de-cas-d-utilisation.md)

## 1. Scénario principal

Un apprenant arrive sur la page d'accueil du Blog des Lauréats pour découvrir des retours d'expérience professionnels. Il parcourt les derniers articles, peut rechercher ou filtrer les publications, puis choisit un article dont le titre et les métadonnées lui semblent pertinents.

Le parcours réussit lorsque l'apprenant consulte un article publié avec son titre, son auteur, sa date et sa catégorie.

## 2. User Flow

```mermaid
flowchart TD
    A([Arrivée sur la page d'accueil]) --> B[Afficher les derniers articles publiés]
    B --> C{L'apprenant utilise-t-il la recherche ou les filtres ?}
    C -- Oui --> D[Saisir des mots-clés ou choisir une catégorie]
    D --> E{Des articles correspondent-ils ?}
    E -- Oui --> F[Afficher les résultats et leurs métadonnées]
    E -- Non --> G[Afficher un état vide]
    G --> H{Modifier la recherche ?}
    H -- Oui --> D
    H -- Non --> I[Afficher les derniers articles]
    I --> J[Choisir un article]
    C -- Non --> J
    F --> J
    J --> K{L'article est-il publié et disponible ?}
    K -- Oui --> L[Afficher le titre, l'auteur, la date, la catégorie et le contenu]
    L --> M([Fin : l'apprenant lit le témoignage])
    K -- Non --> N[Afficher une page introuvable compréhensible]
    N --> O[Proposer de revenir à la liste des articles]
    O --> B
```

## 3. Choix et cas particuliers

- **Recherche ou filtrage :** l'apprenant peut parcourir directement les articles récents ou affiner la liste.
- **Aucun résultat :** un état vide explique qu'aucun article ne correspond et permet de modifier la recherche.
- **Article indisponible :** une page introuvable fournit un retour clair et une manière de revenir à la liste.
- **Navigation mobile :** les actions doivent rester visibles, utilisables au clavier et lisibles sur un petit écran.

## 4. Critères de validation

- le diagramme représente clairement le point d'entrée, les actions, les décisions et la réussite ;
- au moins un losange permet de choisir entre plusieurs issues ;
- le cas où aucun article ne correspond à la recherche est prévu ;
- le livrable décrit un parcours cohérent avec les besoins du Blog des Lauréats.
