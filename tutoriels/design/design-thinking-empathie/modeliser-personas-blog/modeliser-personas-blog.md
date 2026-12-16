# Modéliser les personas du Blog des Lauréats

- **Projet :** Blog des Lauréats, plateforme de publication et de lecture de témoignages professionnels.
- **Référence du tutoriel :** [Modéliser les personas du Blog](https://solicode-web-mobile.github.io/autoformations-professionaliser/tutos/modeliser-personas-blog/)
- **Étape suivante :** [Modéliser les User Flows du Blog](../../user-flow/user-flow.md)
- **Prérequis :** [Immersion et carte d'empathie — Blog des Lauréats](../immersion-carte-empathie-blog/immersion-carte-empathie-blog.md) et [Construire des personas à partir de l'empathie](../empathie-personas/empathie-personas.md).
- **Livrables associés :** [Carte d'empathie](../../../../rapport/chapitres/11.carte-d-empathie.md), [définition du problème](../../../../rapport/chapitres/12.definition-du-probleme.md) et [Product Backlog](../../../scrum/initiation-scrum/product-backlog/product-backlog.md).

## 1. Objectifs

À la fin de l'activité, l'équipe doit pouvoir :

- transformer les observations d'immersion en profils cohérents ;
- distinguer les besoins des apprenants, des lauréats auteurs et des modérateurs ;
- documenter la provenance et le niveau de confiance de chaque information ;
- relier un persona à un scénario d'usage et à une décision de conception ;
- mettre à jour ou retirer les profils lorsque la recherche les contredit.

## 2. Contexte et niveau de preuve

La note de cadrage décrit trois rôles principaux : apprenant lecteur, lauréat auteur et modérateur éditorial. Elle précise leurs responsabilités et les parcours prévus pour le produit. Les documents actuellement disponibles ne contiennent pas de comptes rendus d'entretiens ni de données d'observation auprès de ces utilisateurs.

Les trois profils de ce document sont donc des **proto-personas** : ils organisent les informations de cadrage en hypothèses de travail. Ils ne sont pas des résultats d'enquête validés. Les objectifs et besoins repris du cadrage sont indiqués comme tels ; les comportements individuels et difficultés vécues restent à rechercher.

## 3. Méthode de modélisation

### Étape 1 — Rassembler les sources

Réunir les notes d'entretiens, observations, retours de tests, données d'usage et documents de cadrage pertinents. Associer à chaque élément un identifiant de source anonymisé. Une affirmation sans source doit être marquée comme hypothèse ou retirée.

### Étape 2 — Regrouper par objectifs et comportements

Classer les éléments selon les tâches, objectifs, stratégies et contraintes observés. Ne pas former les groupes uniquement à partir de l'âge, du genre, du niveau d'étude ou du statut professionnel : ces caractéristiques ne sont utiles que si elles modifient réellement l'usage.

### Étape 3 — Vérifier les différences entre groupes

Créer des personas distincts lorsque des objectifs, contextes ou besoins différents entraînent des choix de conception différents. Ne pas fusionner des rôles incompatibles dans une fiche générique « utilisateur du blog ».

### Étape 4 — Rédiger une fiche concise

Pour chaque profil, préciser son objectif, ses besoins, le scénario principal, les contraintes connues, les éléments incertains et les décisions concernées. Une fiche n'est utile que si elle aide l'équipe à répondre à une question produit.

### Étape 5 — Revoir avec les données

Comparer les profils aux prochaines observations et entretiens. Confirmer, séparer ou corriger les personas selon les éléments recueillis ; ne pas demander à une personne de « valider » un archétype fictif comme s'il s'agissait de son portrait exact.

## 4. Canevas de fiche persona

Réutiliser ce canevas et ne conserver que les rubriques utiles :

### [Rôle ou libellé du persona]

- **Type :** proto-persona / persona appuyé par la recherche.
- **Résumé du contexte :**
- **Objectif principal :**
- **Besoins :**
- **Tâches et comportements observés :**
- **Contraintes :**
- **Scénario représentatif :**
- **Sources et éléments de preuve :**
- **Hypothèses et niveau de confiance :**
- **Décisions de conception concernées :**
- **Questions de recherche restantes :**

Éviter les âges, citations, photographies ou détails biographiques inventés. Utiliser un libellé de rôle jusqu'à ce qu'un nom fictif apporte une réelle aide à la discussion.

## 5. Proto-personas pour le Blog des Lauréats

### Persona A — Apprenant lecteur

**Résumé :** apprenant de Solicode qui souhaite accéder à des retours d'expérience et des conseils professionnels publiés par les lauréats.

- **Objectif produit documenté :** découvrir et lire des articles publiés ; rechercher ou filtrer des contenus et naviguer entre les résultats.
- **Besoins documentés :** trouver des témoignages concrets et pouvoir identifier l'auteur, la date et la catégorie d'un article.
- **Scénario à explorer :** l'apprenant cherche un témoignage sur un sujet, vérifie qu'il correspond à son besoin, ouvre l'article et le lit sur son appareil.
- **Éléments encore inconnus :** les sujets réellement recherchés, les canaux de découverte actuels, les critères de confiance, les habitudes de lecture et les difficultés rencontrées sur mobile.
- **Décisions concernées :** contenu de la liste d'articles, métadonnées visibles, recherche, filtres, navigation et lisibilité.
- **Sources :** note de cadrage, sections « Besoins et scénarios d'usage » et « Parcours prioritaires ».
- **Confiance :** le rôle et le besoin produit sont documentés ; les comportements et difficultés personnelles ne sont pas validés.

### Persona B — Lauréat auteur

**Résumé :** lauréat qui veut partager son expérience professionnelle et la rendre utile aux apprenants.

- **Objectif produit documenté :** créer, modifier et conserver un article, le soumettre à la modération et connaître son état.
- **Besoins documentés :** gérer son profil, enregistrer un brouillon, transmettre un article et comprendre une demande de correction.
- **Scénario à explorer :** le lauréat prépare un témoignage, le sauvegarde, le soumet et reprend son travail selon le retour reçu.
- **Éléments encore inconnus :** son processus actuel de rédaction, les obstacles à la contribution, les consignes nécessaires et le retour qu'il attend après la soumission.
- **Décisions concernées :** parcours auteur, sauvegarde, champs du formulaire, statuts, consignes et communications de modération.
- **Sources :** note de cadrage, besoins B3 et B4 et parcours de publication.
- **Confiance :** les fonctions attendues sont documentées ; les motivations et contraintes individuelles restent des hypothèses.

### Persona C — Modérateur éditorial

**Résumé :** personne autorisée à examiner les articles soumis et à publier ou demander des corrections motivées.

- **Objectif produit documenté :** assurer la revue des articles et informer l'auteur de la décision.
- **Besoins documentés :** consulter les soumissions, appliquer les règles éditoriales, publier ou renvoyer avec un motif.
- **Scénario à explorer :** le modérateur ouvre une soumission, l'examine, prend une décision et vérifie que l'auteur peut la comprendre.
- **Éléments encore inconnus :** critères éditoriaux, volume de soumissions, délai de traitement, informations nécessaires et méthode actuelle de suivi.
- **Décisions concernées :** file de modération, affichage des statuts, actions autorisées, motifs de correction et suivi.
- **Sources :** note de cadrage, besoin B5 et parcours de modération.
- **Confiance :** les responsabilités attendues sont documentées ; l'organisation réelle du travail reste à préciser.

## 6. Vérifier que les personas sont distincts

Les trois rôles accomplissent des tâches et ont des droits différents : lecture publique, contribution éditoriale et modération. Ils doivent rester des profils séparés si les recherches confirment ces différences de besoins et de parcours.

Un profil supplémentaire ne doit être ajouté que si des données révèlent un groupe dont les objectifs ou contraintes changent la conception. Par exemple, administrateur éditorial et modérateur peuvent être une seule personne ou deux rôles différents selon l'organisation réelle ; le cadrage ne permet pas de trancher.

## 7. Du persona au scénario et au backlog

Pour chaque persona, décrire un scénario en indiquant le contexte, l'objectif, les étapes utiles et le résultat recherché. Formuler ensuite un besoin sans imposer la solution technique.

**Exemple de besoin pour l'apprenant, issu du cadrage :**

> En tant qu'apprenant, je veux consulter et filtrer les articles publiés, afin de trouver des retours d'expérience pertinents.

Cette formulation doit être affinée avec les utilisateurs : les termes de recherche, les filtres utiles et les critères de pertinence ne sont pas encore établis par des tests. Le Product Owner peut ensuite ordonner les éléments associés dans le Product Backlog.

## 8. Questions pour les entretiens de validation

### Pour l'apprenant

- Raconte-moi ta dernière recherche d'un témoignage ou conseil professionnel.
- Qu'est-ce qui t'a aidé à choisir un contenu ?
- Quelles informations sur l'auteur voulais-tu connaître ?
- Qu'est-ce qui t'a empêché de trouver ou de lire ce que tu cherchais ?

### Pour le lauréat auteur

- Raconte-moi la dernière fois où tu as préparé un contenu destiné aux apprenants.
- Quelles étapes as-tu suivies et quels outils as-tu utilisés ?
- Qu'est-ce qui t'a motivé ou freiné ?
- Quel retour aurais-tu voulu recevoir après l'envoi ?

### Pour le modérateur

- Raconte-moi la dernière fois où tu as examiné un contenu à publier.
- Quels critères et informations ont guidé ta décision ?
- Comment as-tu suivi et communiqué la décision ?
- Qu'est-ce qui reste difficile dans ce processus ?

## 9. Atelier de modélisation

1. Réunir les notes anonymisées de l'immersion et les documents de cadrage.
2. Marquer chaque élément comme observation, parole, interprétation ou hypothèse.
3. Regrouper les éléments liés aux objectifs et comportements, sans ajouter de caractéristiques démographiques décoratives.
4. Rédiger une fiche par profil distinct et indiquer ses sources.
5. Écrire un scénario représentatif et identifier les décisions de conception qu'il éclaire.
6. Lister les contradictions et questions qui nécessitent de nouvelles recherches.
7. Mettre à jour les proto-personas après les entretiens et conserver une trace des changements.

## 10. Critères de qualité

Un persona est prêt à guider une décision lorsque :

- son objectif et son contexte sont compréhensibles ;
- ses besoins sont formulés comme des résultats, non comme des fonctionnalités imposées ;
- les éléments importants sont reliés à des sources ;
- les hypothèses et incertitudes sont visibles ;
- le profil se distingue par des besoins ou comportements utiles à la conception ;
- un scénario concret permet à l'équipe d'en tirer des décisions.

## 11. Synthèse

Les proto-personas ci-dessus rendent le cadrage du Blog des Lauréats plus facile à discuter, mais ils ne remplacent pas l'immersion. La recherche auprès des apprenants, des lauréats et des modérateurs permettra de confirmer les profils, de corriger leurs besoins et d'éviter que des suppositions de l'équipe deviennent des exigences produit.
