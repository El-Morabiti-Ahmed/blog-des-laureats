# Sprint 0 — Cadrage et préparation du Blog des Lauréats

> Plan de préparation du produit, de l'équipe et de l'environnement avant le premier Sprint de réalisation. Les personnes, les dates calendaires et les disponibilités restent à confirmer avec le concepteur ; aucune affectation nominative n'est supposée ici.

## Repères

- **Produit :** Blog des Lauréats, média institutionnel pour publier et consulter des parcours et conseils professionnels.
- **Statut :** préparation proposée — à valider par le concepteur / chef de projet.
- **Durée de référence :** 80 heures de travail d'équipe, conformément à la note de cadrage. Cette charge est une enveloppe de planification, à ajuster à la capacité réelle.
- **Dates :** à fixer par le concepteur.
- **Équipe Scrum :** Product Owner, Developers et Scrum Master à désigner. Une personne peut porter plusieurs responsabilités si l'organisation le prévoit ; les responsabilités Scrum restent explicites.
- **Références produit :** [note de cadrage](../blog-des-laureats/docs/cadrage/note-cadrage.md), [vision et besoins](../blog-des-laureats/tutoriels/scrum/initiation-scrum/vision-besoins/vision-besoins.md), [Product Backlog initial](../blog-des-laureats/tutoriels/scrum/initiation-scrum/product-backlog-initial/product-backlog-initial.md), [backlog ordonné](../blog-des-laureats/tutoriels/scrum/initiation-scrum/product-backlog/product-backlog.md).

## Objectif du Sprint 0

> À la fin de cette préparation, l'équipe dispose d'un cap produit et d'un MVP compris, d'un backlog initial ordonné et suffisamment clarifié pour commencer, de décisions d'architecture documentées, ainsi que d'un environnement et d'un mode de travail prêts pour livrer un premier incrément du Blog des Lauréats.

La réussite se juge à la disponibilité et à la validation des résultats ci-dessous, pas au nombre d'heures consommées. Le Product Goal du produit est de permettre aux lauréats de partager leurs expériences professionnelles et aux apprenants de les consulter dans un espace durable, accessible et organisé.

## Résultats attendus et critères de sortie

| Résultat | Critère de vérification | Responsable de validation |
|---|---|---|
| Cadrage partagé | Vision, utilisateurs, parcours prioritaires, inclusions et exclusions du MVP sont relus avec le référent. Les hypothèses et questions ouvertes sont visibles. | Product Owner / référent pédagogique |
| Backlog prêt à démarrer | Les premières stories prioritaires décrivent un rôle, un besoin, une valeur et des critères observables ; dépendances et inconnues majeures sont signalées. L'ordre est confirmé par le Product Owner. | Product Owner avec les Developers |
| Architecture décidée | L'équipe tranche la divergence documentée entre architecture en deux couches et architecture trois tiers, puis consigne le choix et ses raisons. La version Laravel est confirmée avant initialisation. | Developers, décision partagée avec le référent |
| Maquettes de parcours | Des maquettes basse fidélité couvrent au minimum la consultation d'un article et le parcours de rédaction / soumission ; elles sont revues avec le référent ou des utilisateurs disponibles. | Product Owner / référent |
| Environnement prêt | Dépôt et accès d'équipe sont disponibles ; versions et prérequis sont consignés ; l'application peut être initialisée et démarrée selon une procédure écrite. | Developers |
| Qualité et collaboration explicites | Une Definition of Done initiale, un mode de suivi des tâches, une fréquence de coordination et une procédure de revue du code sont convenus. | Toute l'équipe Scrum |
| Préparation du Sprint suivant | Le Product Owner a ordonné les prochains éléments candidats. Les Developers ont vérifié compréhension, dépendances et capacité disponible avant de proposer le périmètre du prochain Sprint. | Product Owner et Developers |

## Backlog de préparation

L'ordre est une proposition à confirmer. Le travail est découpé en résultats et tâches vérifiables ; il ne s'agit pas d'engagements individuels. La priorité va aux décisions qui débloquent le démarrage.

| Ordre | ID | Travail | Résultat / critère d'acceptation | Dépendance |
|---:|---|---|---|---|
| 1 | S0-01 | Confirmer les rôles, les participants, leurs disponibilités et le canal de décision. | Les interlocuteurs et responsabilités sont consignés ; les absences prévisibles sont prises en compte dans la capacité. | Aucune |
| 2 | S0-02 | Relire la vision, les personas, les parcours et le périmètre MVP avec le référent. | Les arbitrages sont notés ; hypothèses, exclusions et questions sans réponse restent identifiables. | S0-01 |
| 3 | S0-03 | Ordonner et affiner les éléments du Product Backlog liés au premier parcours. | Les éléments les plus proches ont des critères vérifiables, les dépendances sont visibles, et le Product Owner confirme l'ordre. | S0-02 |
| 4 | S0-04 | Décider l'architecture et confirmer la stack. | La contradiction deux couches / trois tiers est résolue dans les documents ; la version du framework et les contraintes d'hébergement sont vérifiées. | S0-02 |
| 5 | S0-05 | Préparer les maquettes des parcours prioritaires. | Le référent peut parcourir les écrans et commenter les états essentiels : contenu disponible, liste vide, validation et erreur. | S0-02, S0-03 |
| 6 | S0-06 | Préparer le dépôt, l'environnement local et la procédure de démarrage. | Un membre de l'équipe peut suivre la procédure sur un environnement propre et obtenir l'application démarrée. | S0-01, S0-04 |
| 7 | S0-07 | Convenir de la Definition of Done et du flux de travail. | L'équipe partage les critères de qualité, les colonnes de suivi et la façon de traiter les revues et blocages. | S0-01 |
| 8 | S0-08 | Réexaminer les risques et préparer le prochain Sprint. | Les risques prioritaires ont une réponse ou un responsable à désigner ; le prochain périmètre est proposé selon la capacité réelle et le backlog ordonné. | S0-03 à S0-07 |

## Definition of Done initiale

À adapter avec l'équipe et à appliquer aux travaux déclarés terminés :

- Le résultat répond aux critères convenus et sa documentation nécessaire est à jour.
- Le changement est intégré au dépôt partagé et relu selon la procédure de l'équipe.
- L'application démarre avec les versions et étapes décrites dans la documentation.
- Les parcours concernés restent utilisables sur mobile et ordinateur ; les erreurs et états vides prévus sont expliqués.
- Les choix concernant les données personnelles, les accès et la sécurité sont visibles dès qu'ils concernent le travail réalisé.
- Les vérifications manuelles ou automatisées pertinentes sont consignées. Aucun résultat n'est déclaré vérifié sans preuve.

Cette définition est un accord initial d'équipe et pourra évoluer. Les critères de qualité applicables au produit ou à l'organisation prévalent s'ils sont plus exigeants.

## Capacité, suivi et adaptation

Avant de sélectionner du travail, les Developers estiment la capacité disponible à partir des personnes réellement présentes, des absences, des activités prévues et des contraintes. Les 80 heures sont une durée de référence globale du projet, pas une mesure de vélocité ni un quota individuel. Aucun volume de points n'est présumé.

Le travail peut être suivi avec les colonnes `À faire` → `En cours` → `En revue` → `Terminé`, en rendant les blocages visibles. L'équipe choisit une limite de travail en cours si elle lui est utile et l'ajuste d'après ce qu'elle observe. La coordination quotidienne, si retenue, sert à inspecter l'avancement vers l'objectif et à adapter le plan ; elle ne remplace pas les échanges de résolution détaillée.

Si une décision ou une dépendance bloque le démarrage, l'équipe la rend visible, sollicite la personne concernée et réordonne le travail pour continuer sur les éléments disponibles sans masquer le risque.

## Risques et points à résoudre

| Point | Traitement prévu |
|---|---|
| Divergence entre l'architecture en deux couches de la note de cadrage et les trois tiers cités dans les documents produit. | Comparer les responsabilités attendues et documenter une décision avant de structurer l'application. |
| Version Laravel et versions des outils à confirmer. | Vérifier les versions supportées et les contraintes du poste / hébergement, puis verrouiller les dépendances. |
| Rôles, dates, disponibilité et budget non confirmés. | Les faire préciser par le concepteur ; ne pas fabriquer d'affectations ou de dates. Réviser le périmètre selon la capacité obtenue. |
| Disponibilité des auteurs et contenu initial. | Confirmer les contributeurs volontaires et les autorisations de publication avant de dépendre de contenus réels. |
| Protection des données et droits d'accès. | Clarifier les données strictement nécessaires, les rôles et les règles de conservation avant les parcours d'inscription et de modération. |

## Revue et rétrospective de préparation

À la fin de la période, l'équipe présente au référent les décisions, les maquettes, le backlog prêt et la procédure d'environnement. Les retours peuvent modifier l'ordre du Product Backlog et les critères du MVP.

L'équipe examine ensuite sa façon de travailler : ce qui a facilité la préparation, ce qui l'a ralentie et une amélioration concrète à essayer au Sprint suivant. Les éléments non terminés restent visibles et sont réévalués par le Product Owner ; ils ne sont pas réputés terminés du seul fait que la période est achevée.

## À compléter lors de la planification effective

- **Dates retenues :** à renseigner par le concepteur.
- **Participants et responsabilités nominatives :** à confirmer.
- **Capacité réellement disponible :** à établir avec les Developers.
- **Décisions prises / liens vers les comptes rendus :** à consigner.
- **Éléments prêts proposés pour la suite :** à confirmer par le Product Owner et les Developers.
