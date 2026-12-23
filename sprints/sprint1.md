
# Sprint 1 : Initialisation, cadrage et première fonctionnalité Laravel

## Engagement du Sprint

- **Statut** : Actif
- **Branche Git** : `sprint1`
- **Niveau d'encadrement** : Découvrir (Imiter)
- **Durée** : Session de formation du Sprint 1
- **Epic associé** : Epic 1 — Consultation des articles
- **User Story** : US-01 — Lire un article
- **Estimation** : 2 points

## Sprint Goal

Livrer une première fonctionnalité Laravel permettant à un lecteur de consulter depuis l'application un article publié complet dans une interface Blade responsive. Le Sprint doit également permettre de mettre en place l'organisation Scrum, les modèles UML, la base de données, l'architecture MVC avec couche Service, les tests PHPUnit et les rituels de clôture.

## Story US-01

> En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.

## Critères d'acceptation de US-01

- La liste des articles publiés est accessible depuis la page d'accueil.
- Chaque article publié peut être ouvert depuis un lien vers sa page de détail.
- La page de détail affiche le contenu complet de l'article.
- Les informations visibles permettent d'identifier clairement l'article consulté.
- Les articles non publiés ne sont pas présentés comme disponibles au lecteur.
- La consultation d'un identifiant invalide ou d'un article inexistant affiche une page ou une réponse 404.
- La mise en page est responsive grâce à un gabarit Blade.
- Les tests unitaires et Feature couvrent au minimum la récupération des données, l'affichage de la page de détail et le cas 404.
- L'ensemble des tests automatisés concernés passe avec succès.

## Découpage technique de US-01

| Axe | Issue GitHub à créer | Travail demandé | Message de commit associé |
|---|---:|---|---|
| Conception UML | `US-01 — Conception UML` | Diagramme de contexte, cas d'utilisation du Sprint 1 et diagramme de classes des articles. | `docs(sprint1): concevoir US-01 avec les vues UML\n\nCloses #<numéro>` |
| Décision d'architecture | `US-01 — ADR-01` | Rédiger ADR-01 pour confirmer l'architecture MVC avec une couche Service. | `docs(sprint1): ajouter l'ADR-01\n\nCloses #<numéro>` |
| Base de données | `US-01 — Migration Article` | Configurer MySQL et créer la migration Laravel de la table `articles`. | `feat(sprint1): créer la migration articles\n\nCloses #<numéro>` |
| Modèle | `US-01 — Modèle Eloquent Article` | Implémenter le modèle `Article` avec les propriétés fillable, les casts et les scopes nécessaires. | `feat(sprint1): ajouter le modèle Article\n\nCloses #<numéro>` |
| Données de test | `US-01 — Factory et Seeder` | Créer `ArticleFactory` et `ArticleSeeder` afin de produire des données réalistes. | `test(sprint1): générer les données des articles\n\nCloses #<numéro>` |
| Back-end | `US-01 — ArticleService` | Créer `ArticleService` pour encapsuler les consultations Eloquent et conserver des contrôleurs minces. | `feat(sprint1): ajouter ArticleService\n\nCloses #<numéro>` |
| Back-end / Front-end | `US-01 — Contrôleurs, routes et vues` | Créer les contrôleurs minces, les routes, le layout Blade, la page d'accueil et la page de détail. | `feat(sprint1): afficher les articles avec Blade\n\nCloses #<numéro>` |
| Front-end | `US-01 — Pagination et 404` | Ajouter la pagination à la liste des articles et une réponse 404 pour une consultation inexistante. | `feat(sprint1): ajouter pagination et page 404\n\nCloses #<numéro>` |
| Tests | `US-01 — Tests PHPUnit` | Ajouter les tests unitaires du service et les tests Feature de consultation et de gestion 404. | `test(sprint1): couvrir la consultation US-01\n\nCloses #<numéro>` |
| Clôture | `US-01 — DoD, Review et Rétrospective` | Contrôler la qualité technique, rédiger le rapport DoD, préparer la démonstration et clôturer le Sprint 1. | `docs(sprint1): clôturer la revue et la rétro du Sprint 1\n\nCloses #<numéro>` |

## Liste des Issues du Sprint

Avant de démarrer la réalisation, publier une Issue GitHub distincte pour chaque ligne du tableau précédent. Chaque Issue doit :

- avoir pour titre la valeur indiquée dans la colonne `Issue GitHub à créer`;
- mentionner clairement `US-01`;
- décrire le travail technique attendu;
- être reliée à l'Epic 1 et à la Story US-01;
- être fermée automatiquement par son commit grâce à `Closes #<numéro>`.

Remplacer `<numéro>` par le numéro réel attribué par GitHub lors de la publication de l'Issue correspondante.

## Déroulement du Sprint

- Initialiser le dépôt Laravel et publier le projet sur GitHub.
- Outiller l'environnement avec GitHub CLI, l'Agent IA et les missions du catalogue.
- Formaliser le flux de travail Git et les conventions de commits.
- Cadrer le périmètre Scrum avec US-01.
- Modéliser le contexte, les cas d'utilisation et les classes avec Mermaid.
- Décider et documenter l'architecture MVC avec couche Service dans ADR-01.
- Créer la migration, le modèle, les données de test et le service Article.
- Développer les contrôleurs minces, les routes, les vues Blade, la pagination et la 404.
- Écrire et exécuter les tests PHPUnit.
- Contrôler la Definition of Done, présenter US-01 en Sprint Review et mener la Rétrospective.

## Definition of Done du Sprint 1

US-01 est considérée comme terminée lorsque tous les points suivants sont validés :

- La branche `sprint1` contient le code du Sprint 1.
- Les vues UML de US-01 sont présentes dans le dépôt.
- ADR-01 explique et justifie l'architecture retenue.
- La migration, le modèle `Article`, la factory et le seeder fonctionnent.
- `ArticleService` applique les lectures Eloquent nécessaires.
- Les contrôleurs restent fins et délèguent la logique métier au service.
- Les routes permettent d'ouvrir la page d'accueil et la page de détail.
- La pagination est fonctionnelle.
- Une page ou réponse 404 est affichée pour un article absent.
- Les vues Blade utilisent le layout maître et sont responsives.
- Les tests PHPUnit passent localement sur une base de données isolée.
- Les erreurs PHP, Laravel et les erreurs de compilation des assets sont corrigées.
- Le rapport DoD du Sprint 1 est rédigé.
- Chaque Issue technique est publiée sur GitHub et fermée par son commit contenant `Closes #<numéro>`.
- US-01 est démontrable lors de la Sprint Review.
- Le Product Backlog est affiné pour préparer le Sprint 2.
- La Rétrospective du Sprint 1 identifie au moins les améliorations retenues pour la suite.