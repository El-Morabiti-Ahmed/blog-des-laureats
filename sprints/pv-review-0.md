# Procès-verbal — Sprint Review 0

- **Projet :** Blog des Lauréats
- **Sprint :** 0 — Cadrage et préparation
- **Date de rédaction :** 20 décembre 2026
- **Participants / Product Owner :** à renseigner lors de la revue
- **Statut :** compte rendu préparatoire fondé sur les éléments présents dans le dépôt. La présentation au Product Owner et son retour ne sont pas consignés ; aucune acceptation ne lui est attribuée.

## Objectif de la revue

Vérifier les livrables de cadrage, de conception et le socle technique du Sprint 0, puis décider si le projet peut passer au Sprint 1.

## Vérifications effectuées

| Domaine | Éléments vérifiés | Résultat |
|---|---|---|
| Cadrage et analyse | [Note de cadrage](../docs/cadrage/note-cadrage.md), [stack technique](../docs/cadrage/stack-technique.md), [personas](../docs/analyse/personas.md) | Présents dans le dépôt. |
| Vision, empathie et backlog du projet | Fichiers projet attendus `docs/produit/vision-produit.md`, `docs/analyse/empathie.md` et `docs/produit/product-backlog.md` | Non présents à ces emplacements. Des supports d'atelier existent sous `tutoriels/`, mais certains portent sur le projet d'exemple Game Corner et ne constituent pas les livrables du Blog des Lauréats. |
| Conception | [User flow](../docs/conception/user-flow.md), [UI Kit](../docs/conception/ui-kit.md), [maquette](../docs/conception/maquettes/index.html) | Présents. Le HTML de la maquette contient des variantes responsive. Une vérification visuelle réelle sur téléphone et ordinateur reste à faire. |
| Route Hello World | Route `/hello`, contrôleur et vue dans `src/` | Vérification antérieure : la route a répondu HTTP 200 après correction du nom de vue et génération du manifeste Vite. |
| Tests et ressources frontend | `php artisan test`, `npm run build` depuis `src/` | Vérifiés le 20 décembre 2026 : 3 tests réussis, 6 assertions ; compilation Vite réussie. |
| Cohérence de la stack | [README du projet](../README.md), [plan du Sprint 1](./sprint.md), configuration Laravel dans `src/` | À harmoniser : le README et l'installation indiquent Laravel 13, alors que le plan du Sprint 1 mentionne Laravel 12. |

## Retours du Product Owner

À compléter pendant la présentation. Aucun commentaire ni accord du Product Owner n'a été fourni ou consigné à la date de rédaction.

## Décision de passage au Sprint 1

**NO-GO proposé à ce stade — en attente de revue et de validation du Product Owner.**

Le socle technique est vérifié, mais les livrables projet de vision, d'empathie et de backlog ne sont pas présents aux emplacements attendus. La version Laravel prévue pour le Sprint 1 doit également être clarifiée. Le Product Owner pourra réexaminer la décision après présentation des corrections et des preuves de vérification responsive.

## Conditions de réexamen

1. Rédiger ou rassembler les livrables du Blog des Lauréats dans les emplacements projet attendus, sans reprendre les exemples Game Corner comme s'il s'agissait du contenu du projet.
2. Confirmer et harmoniser la version Laravel de référence dans le plan de Sprint et la documentation.
3. Présenter l'incrément, les résultats des tests et la maquette au Product Owner ; vérifier cette dernière sur ordinateur et téléphone.
4. Consigner les remarques, les éléments acceptés et la décision finale du Product Owner.
