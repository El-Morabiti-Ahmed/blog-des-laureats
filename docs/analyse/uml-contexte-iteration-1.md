# Diagramme de contexte - Itération 1

- **Phase :** Analyse
- **Itération :** 1
- **Système :** Blog des Lauréats

Le Blog des Lauréats est représenté comme une boîte noire : seuls ses échanges avec les acteurs externes sont montrés, sans son fonctionnement interne.

## Acteurs externes

- **Visiteur / Apprenant (Youssef)** : consulte les articles publiés.
- **Lauréat Auteur (Sara)** : rédige et suit ses articles.
- **Modérateur / Admin (Karim)** : modère les articles et gère les catégories.

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")
Blog[Blog des Lauréats]

Visiteur -- Consulte les articles -- Blog
Laureat -- Rédige et suit ses articles -- Blog
Moderateur -- Modère les articles et catégories -- Blog
```
