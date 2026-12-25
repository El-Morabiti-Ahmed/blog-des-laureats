# ADR-01 : Consultation des articles

## Contexte

Dans le Sprint 1, l'US-01 permet au lecteur de consulter la liste des articles publiés et le contenu complet d'un article. Si les requêtes de données, les règles de publication et les calculs nécessaires à la consultation sont placés directement dans le contrôleur, celui-ci devient lourd et mélange les responsabilités de présentation, de logique métier et d'accès aux données.

Le choix doit préserver une structure adaptée à Laravel tout en rendant les consultations faciles à faire évoluer et à tester.

## Décision

Le projet adopte une architecture **MVC + Couche Service** :

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur (Présentation)"]
    CTRL --> SVC["Couche Service (Logique métier)"]
    SVC --> MODEL["Modèle (Accès aux données)"]
    MODEL --> DB[("Base de données")]
    CTRL --> VIEW["Vue (Affichage HTML)"]
```

- **Vue** : présente les articles au lecteur avec les gabarits Blade.
- **Contrôleur** : reçoit la requête HTTP, appelle le service approprié et renvoie la vue ou une réponse d'erreur. Il reste mince.
- **Couche Service** : porte les règles métier de la consultation, notamment la sélection des articles publiés et la récupération d'un article disponible.
- **Modèle** : représente les données accessibles via Eloquent et effectue les opérations d'accès aux données.
- **Base de données** : conserve les informations persistantes des articles.

## Conséquences

### Avantages

- Les responsabilités sont séparées et plus faciles à comprendre.
- Le contrôleur reste court et se concentre sur la coordination de la requête.
- Les règles métier peuvent être testées indépendamment des vues HTTP.
- Le service facilite la réutilisation de la logique de consultation entre plusieurs contrôleurs.

### Limites

- L'ajout d'une classe Service crée un fichier supplémentaire, même pour une consultation simple.
- Le flux comprend une étape de délégation entre le contrôleur et le modèle.
- Cette organisation demande de respecter une responsabilité unique dans chaque classe pour éviter de transférer simplement toute la logique dans le service.
