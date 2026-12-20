# Rétrospective — Sprint 0

- **Projet :** Blog des Lauréats
- **Sprint :** 0 — Cadrage et préparation
- **Date de rédaction :** 20 décembre 2026
- **Statut :** bilan préparatoire à enrichir après échange avec les participants. Les observations ci-dessous s'appuient sur le dépôt et les vérifications disponibles ; elles ne prétendent pas rapporter des propos d'équipe.

## Ce qui a bien fonctionné

- Le dépôt contient des bases de cadrage, des personas, un parcours utilisateur et un UI Kit qui donnent une direction au produit.
- Le socle Laravel inclut la route `/hello`, sa vue et un test de fonctionnalité.
- La vérification technique est reproductible : le 20 décembre 2026, `php artisan test` a réussi avec 3 tests et 6 assertions, et `npm run build` a compilé les ressources frontend.
- La maquette HTML contient des mises en page responsive et un menu mobile prévu.

## Difficultés rencontrées

- Le premier contrôle de `/hello` a révélé une discordance entre le nom de vue demandé par le contrôleur et le nom du fichier. Après correction, un autre contrôle a montré que les ressources Vite devaient être compilées avant de servir la page.
- Les livrables de vision produit, d'empathie et de backlog du Blog des Lauréats ne sont pas regroupés dans les emplacements projet attendus. Les supports d'atelier présents ne doivent pas être confondus avec ces livrables, car certains décrivent Game Corner.
- La documentation n'est pas entièrement cohérente sur la version Laravel visée : Laravel 13 est installé et mentionné dans le README, alors que le plan de Sprint 1 cite Laravel 12.
- La présence de règles responsive dans le HTML ne remplace pas un essai visuel effectif sur plusieurs tailles d'écran ; cette validation reste à réaliser.

## Apprentissages

- Vérifier une page Laravel implique de contrôler le parcours complet : route, contrôleur, nom de vue et ressources frontend compilées.
- Un test automatisé vert valide les comportements couverts par ce test ; il ne prouve pas à lui seul que la maquette a été examinée sur un appareil réel ou que tous les livrables de cadrage sont complets.
- Les supports pédagogiques et les livrables propres au produit doivent être clairement séparés et reliés depuis un emplacement de référence.
- Une décision de passage de Sprint doit être appuyée par des preuves et consignée avec le Product Owner, plutôt que déduite de la seule présence de fichiers.

## Actions concrètes pour le Sprint 1

| Action | Responsable à désigner | Résultat vérifiable |
|---|---|---|
| Créer ou consolider les livrables propres au Blog des Lauréats pour la vision produit, l'empathie et le Product Backlog, puis les relier depuis la documentation du projet. Ne pas recopier les exemples Game Corner comme contenu validé du Blog. | Concepteur / équipe produit | Les trois documents sont disponibles dans leurs emplacements projet attendus et relus par le Product Owner. |
| Décider la version Laravel de référence et harmoniser le README, le plan de Sprint et les notes de stack avec le projet réellement installé. | Responsable technique, avec validation du Product Owner | Une seule version cible est indiquée dans les documents de référence et correspond à `src/composer.lock`. |
| Utiliser une checklist avant chaque démonstration : `php artisan test`, `npm run build`, vérification HTTP de la route présentée et parcours de la maquette sur ordinateur et téléphone. | Développeur présentant l'incrément | Les résultats sont consignés dans le compte rendu de revue ; tout échec est traité avant de déclarer l'incrément prêt. |
| Tenir la revue avec le Product Owner, recueillir ses retours et consigner les éléments acceptés ainsi que la décision Go/No-Go. | Product Owner et équipe | Le procès-verbal de revue est complété avec participants, retours et décision explicite. |

## Point à reprendre lors de la prochaine rétrospective

Comparer les résultats à ces actions : vérifier quels livrables ont été validés, si la version de référence a été harmonisée et si la checklist de démonstration a permis de détecter les problèmes avant la revue.
