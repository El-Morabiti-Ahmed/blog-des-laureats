# Diagramme de classes - Itération 1

- **Phase :** Conception
- **Itération :** 1
- **Sprint :** Sprint 1
- **Entité métier :** Article

Ce diagramme représente la vue statique des données nécessaires pour consulter les articles publiés.

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```
