# Cas d'utilisation : Visiteur - Itération 1

- **Phase :** Analyse
- **Itération :** 1
- **Sprint :** Sprint 1
- **Acteur :** Visiteur / Apprenant (Youssef)

Cette vue présente uniquement les actions réalisées par le Visiteur pendant le Sprint 1.

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Cas d'utilisation : Visiteur (Itération 1)"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```

## Cas d'utilisation

- **UC1.1 : Consulter la liste des articles publiés** : permet au visiteur d'accéder aux articles publiés depuis la page d'accueil.
- **UC1.2 : Lire un article publié complet** : permet au visiteur d'ouvrir un article depuis la liste et de consulter son contenu complet.

La relation `extend` indique que la lecture d'un article complète la consultation de la liste.
