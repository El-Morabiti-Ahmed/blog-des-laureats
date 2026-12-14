# Cadrage du projet — Blog des Lauréats

> Livrable d'ingénierie logicielle — Étape 2 : cadrage et périmètre du produit.

---

## 1. Contexte et valeur

Les retours d'expérience et conseils de carrière des lauréats sont aujourd'hui dispersés sur des réseaux sociaux externes ou partagés de façon informelle, sans être conservés durablement. Le **Blog des Lauréats**, média numérique institutionnel et convivial, permettra de :

- Documenter les réalisations, parcours et expertises professionnelles des lauréats.
- Donner aux apprenants accès à des témoignages concrets.
- Valoriser l'excellence technique et le dynamisme de la communauté.

---

## 2. Objectifs SMART

- **Spécifique (S) :** proposer une plateforme web autonome pour rédiger, relire, publier et consulter des articles professionnels classés par catégorie.
- **Mesurable (M) :** accueillir au moins 50 articles publiés au premier trimestre ; charger un article en moins de 300 ms en conditions normales ; offrir une interface accessible et responsive sur mobile, tablette et ordinateur.
- **Atteignable (A) :** avancer par sprints Scrum de 80 heures, avec des fonctionnalités livrées en parcours complets et testées de bout en bout.
- **Réaliste (R) :** s'appuyer sur Laravel 13, MySQL, Tailwind CSS, Preline UI et Alpine.js afin de limiter la complexité et la dette architecturale.
- **Temporel (T) :** Sprint 0 pour finaliser le cadrage, l'infrastructure et les prototypes ; Sprint 1 pour le socle technique, la persistance et une première fonctionnalité opérationnelle ; fin du cycle pour le déploiement en production.

---

## 3. Périmètre du MVP

### Inclus

- **Consultation publique :** accueil mettant en avant les derniers articles ; pages détaillées avec typographie soignée et métadonnées (auteur, date, catégorie) ; filtres thématiques, recherche textuelle simple et pagination.
- **Espace auteur lauréat :** inscription, connexion et réinitialisation du mot de passe ; profil (nom, biographie, photo, liens LinkedIn et GitHub) ; tableau de bord personnel ; éditeur riche épuré ; statuts d'article : brouillon, soumis à modération ou publié.
- **Administration et modération :** tableau de suivi des articles soumis ; validation et publication ou demande de correction motivée ; gestion des catégories (création, modification, archivage), des utilisateurs et des rôles RBAC.

### Exclu du MVP

- Messagerie instantanée et chat ; les contacts passent par les profils externes.
- Abonnements payants, dons et monétisation e-commerce.
- Applications natives iOS et Android ; le site web responsive couvre les usages mobiles.
- Notes par étoiles et recommandations prédictives par IA.
- Import et export automatisés d'articles depuis Medium, WordPress ou d'autres plateformes.

---

## 4. Contraintes et facteurs de réussite

### Contraintes

- **Technique :** hébergement PHP/MySQL classique, sans dépendance à des infrastructures propriétaires complexes ; architecture en deux couches (contrôleurs minces et services métier) ; rendu Blade enrichi par Alpine.js, sans SPA lourde côté client.
- **RGPD :** consentement explicite à la création du compte ; droits d'accès, de rectification et de suppression des données personnelles ; mots de passe hachés et protection contre les vulnérabilités courantes.
- **Accessibilité et ergonomie :** contraste WCAG AA, conception mobile-first lisible sur smartphone et HTML5 sémantique compatible avec les lecteurs d'écran.

### Facteurs clés de réussite

- Un parcours de rédaction simple et rapide pour les lauréats.
- Une expérience de lecture claire pour les apprenants.
- Une modération éditoriale fluide.

---

## 5. Parties prenantes et responsabilités

Les rôles ci-dessous décrivent les responsabilités attendues dans le projet. Les personnes qui les occuperont et leur disponibilité restent à confirmer par l'équipe.

| Partie prenante | Attentes et responsabilités |
| --- | --- |
| Commanditaire / référent pédagogique | Valide les objectifs, le périmètre du MVP et les livrables ; arbitre les changements importants. |
| Équipe de réalisation | Recueille les besoins, conçoit et développe le produit, documente les décisions et présente les incréments. |
| Lauréat auteur | Crée et maintient son profil, rédige ses articles et les soumet à la modération. |
| Modérateur / administrateur éditorial | Examine les soumissions, publie ou demande des corrections motivées et gère les catégories. |
| Apprenant lecteur / visiteur | Consulte les articles, utilise la recherche et les filtres ; peut accéder au contenu public sans compte. |
| Responsable technique / exploitation | Prépare l'hébergement, les sauvegardes, les mises à jour et le suivi des incidents. Cette responsabilité peut être assurée par un membre de l'équipe. |

## 6. Besoins et scénarios d'usage prioritaires

### Besoins

- **B1 — Découvrir :** un visiteur doit pouvoir parcourir les articles publiés, les filtrer par catégorie, effectuer une recherche simple et naviguer entre les pages de résultats.
- **B2 — Lire :** un lecteur doit pouvoir identifier l'auteur, la date et la catégorie d'un article et lire son contenu sur mobile comme sur ordinateur.
- **B3 — Rédiger :** un lauréat authentifié doit pouvoir gérer son profil et créer, modifier et conserver un article en brouillon.
- **B4 — Soumettre :** un lauréat doit pouvoir soumettre un article à la modération et connaître son état ainsi que le motif d'une demande de correction.
- **B5 — Modérer :** un modérateur autorisé doit pouvoir consulter les soumissions, publier un article ou demander une correction motivée.
- **B6 — Administrer :** un administrateur autorisé doit pouvoir gérer les catégories, les comptes et les rôles, sans donner de droits excessifs.
- **B7 — Protéger les données :** le système doit limiter l'accès aux fonctions selon le rôle, protéger les données personnelles et permettre le traitement des demandes relatives à ces données.

### Parcours prioritaires

1. **Lecture publique :** ouvrir l'accueil → parcourir ou filtrer les articles → ouvrir un article → consulter son auteur et sa catégorie.
2. **Publication d'un article :** se connecter → rédiger et enregistrer un brouillon → soumettre → recevoir une décision de modération → corriger si demandé ou consulter l'article publié.
3. **Modération :** se connecter avec un rôle autorisé → examiner une soumission → publier ou renvoyer avec un motif → le statut est mis à jour et visible par l'auteur.
4. **Administration :** se connecter avec le rôle approprié → créer, modifier ou archiver une catégorie, ou gérer les comptes et rôles → vérifier que les droits appliqués correspondent à l'action.

## 7. Hypothèses, dépendances et points à confirmer

- Le site est une application web responsive ; le MVP ne comprend pas d'application mobile native.
- Les auteurs et modérateurs disposent d'un accès Internet et d'une adresse électronique utilisable pour leur compte.
- Les articles sont fournis et relus par la communauté ; le rythme d'alimentation éditoriale et les responsables de cette activité restent à définir.
- Le nom de domaine, l'hébergeur, le budget disponible, les conditions d'exploitation et les responsables de traitement des données ne sont pas précisés dans les éléments du projet consultés ; ils doivent être confirmés avant la mise en production.
- La note mentionne une architecture en deux couches, tandis que `docs/produit/README.md` décrit une architecture trois tiers. L'équipe doit trancher ce vocabulaire et documenter l'architecture retenue avant la conception détaillée.
- Les versions des dépendances, dont Laravel, devront être vérifiées au démarrage technique et verrouillées dans les fichiers de dépendances du projet.

## 8. Risques principaux et réponses prévues

| Risque | Probabilité / impact | Réponse prévue |
| --- | --- | --- |
| Peu d'articles disponibles au lancement | Moyenne / élevée | Identifier des auteurs volontaires et préparer un premier lot d'articles avant l'ouverture publique. |
| Retard de validation des articles | Moyenne / moyenne | Définir un responsable de modération, un délai cible de traitement et un message clair sur le statut des soumissions. |
| Extension du périmètre pendant le MVP | Élevée / élevée | Consigner les demandes, estimer leur impact et ne les intégrer qu'après arbitrage ; préserver les exclusions définies. |
| Faille de sécurité ou droits mal attribués | Moyenne / élevée | Appliquer les autorisations côté serveur, limiter les privilèges, maintenir les dépendances et vérifier les parcours par rôle avant la mise en ligne. |
| Perte ou divulgation de données personnelles | Faible à moyenne / élevée | Collecter uniquement les données nécessaires, limiter leur accès, prévoir des sauvegardes protégées et documenter une procédure de suppression et de restauration. |
| Performance insuffisante avec l'augmentation du contenu | Moyenne / moyenne | Mesurer les pages représentatives, paginer les listes, optimiser les requêtes et les médias, puis corriger les goulots identifiés. |
| Indisponibilité de l'hébergement ou absence de maintenance | Moyenne / élevée | Choisir un hébergement compatible, définir un responsable d'exploitation, surveiller la disponibilité et tester la restauration des sauvegardes. |
| Retard lié à une dépendance ou à une compétence manquante | Moyenne / moyenne | Vérifier tôt les prérequis, documenter les choix et prévoir une solution de repli compatible avec le MVP. |

Les niveaux sont des estimations initiales qualitatives ; l'équipe devra les réévaluer au fil des sprints.

## 9. Ressources et enveloppe budgétaire

### Ressources nécessaires

- **Humaines :** coordination produit/pédagogique, développement, conception d'interface, modération éditoriale et exploitation. Une même personne peut assurer plusieurs rôles ; l'affectation et la charge sont à confirmer.
- **Techniques :** postes de développement, Git et dépôt distant, PHP/Composer, Node.js/npm, environnement MySQL, hébergement web compatible PHP, nom de domaine et canal de sauvegarde.
- **Contenus :** textes, biographies et images de profil fournis avec autorisation de publication ; règles de modération et catégories définies par le référent éditorial.

### Budget

Aucun montant ni budget plafond n'est fourni dans les documents disponibles. Le budget est donc **à chiffrer**, et ne peut pas être considéré comme validé. Avant le lancement, estimer au minimum :

- le temps de réalisation et de coordination ;
- le domaine, l'hébergement, les sauvegardes et les éventuels services de courrier électronique ;
- les coûts de maintenance et de renouvellement ;
- les éventuels achats de contenus, d'outils ou de services tiers.

Les composants open source réduisent les frais de licence, mais ne suppriment pas les coûts d'hébergement, de réalisation et d'exploitation.

## 10. Jalons prévisionnels

Les dates calendaires et durées exactes ne figurent pas dans les documents consultés. Le séquencement ci-dessous reprend les étapes déjà évoquées dans l'objectif temporel ; il reste à planifier avec l'équipe.

| Jalon | Résultat attendu | Condition de passage |
| --- | --- | --- |
| Sprint 0 — Cadrage et préparation | Périmètre validé, architecture choisie, environnement et premières maquettes préparés. | Validation du cadrage, des rôles, des risques et des critères du MVP. |
| Sprint 1 — Socle et premier parcours | Application démarrable, persistance configurée et premier parcours vertical utilisable. | Parcours présenté et vérifié dans l'environnement de développement. |
| Sprints suivants — Fonctionnalités MVP | Lecture publique, comptes auteurs, rédaction et modération livrés par incréments. | Critères d'acceptation des fonctionnalités prioritaires satisfaits. |
| Préparation de la mise en production | Hébergement configuré, données et contenus prêts, sauvegardes et procédure d'exploitation définies. | Contrôles de sécurité, accessibilité, compatibilité mobile et performance effectués. |
| Mise en ligne et suivi initial | Version MVP accessible et incidents suivis. | Validation de mise en ligne par le référent ; responsables de maintenance identifiés. |

## 11. Critères d'acceptation du MVP

Le MVP pourra être accepté lorsque les conditions suivantes seront vérifiées et consignées :

- un visiteur peut consulter les articles publiés, les rechercher, les filtrer et naviguer dans les résultats ;
- un lauréat peut gérer son profil, enregistrer un brouillon, le soumettre et suivre son statut ;
- un modérateur autorisé peut publier une soumission ou demander une correction avec un motif ;
- les actions de gestion des comptes, rôles et catégories sont réservées aux rôles autorisés ;
- les parcours essentiels fonctionnent sur smartphone et ordinateur, avec une navigation clavier et des contrôles d'accessibilité de base ;
- le temps de chargement d'un article est mesuré sur un environnement représentatif et respecte la cible de moins de 300 ms dans les conditions de mesure convenues ;
- la cible de 50 articles publiés au premier trimestre est suivie à partir de la date de lancement, avec une source de comptage convenue ;
- une procédure de sauvegarde et de restauration, ainsi que les responsabilités de maintenance, sont documentées avant la mise en production.

Les conditions de mesure de performance (environnement, cache, métrique et échantillon) doivent être fixées avant de déclarer la cible des 300 ms atteinte.
