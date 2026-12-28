# Cas d'utilisation : Sprint 1 - Itération 1

- **Phase :** Analyse
- **Itération :** 1
- **Sprint :** Sprint 1
- **Epic :** Consultation des articles
- **User Story :** US-01 - Lire un article

Cette vue regroupe uniquement les fonctionnalités du périmètre à développer pendant le Sprint 1.

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Périmètre : Sprint 1"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```

## Périmètre fonctionnel

- Afficher la liste des articles publiés sur la page d'accueil.
- Ouvrir un article publié depuis la liste.
- Afficher le contenu complet de l'article sélectionné.
- Proposer une réponse adaptée lorsqu'un article est inexistant ou que son identifiant est invalide.

Cette vue montre les cas d'utilisation inclus dans US-01. Les fonctionnalités réservées aux lauréats ou à l'administrateur ne sont pas ajoutées au périmètre du Sprint 1.
