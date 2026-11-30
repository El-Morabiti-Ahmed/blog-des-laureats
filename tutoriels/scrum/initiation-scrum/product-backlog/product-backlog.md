# Fiche Technique — Atelier T.351.113 : Créer, estimer et ordonner le Product Backlog

- **Auteur :** Ahmed El Morabiti
- **Projet technique :** Game Corner (Portail Esport & Gaming)
- **Stack technique :** PHP POO, stockage JSON, API REST, AJAX / Fetch, Tailwind CSS

---

## 1. Notions fondamentales

### Rôle du Product Backlog
Le Product Backlog est la liste ordonnée et évolutive de tout ce qui doit exister dans le produit (fonctionnalités, améliorations techniques, corrections). Géré sous la responsabilité du Product Owner, il reflète la valeur métier et s'adapte à chaque itération sans figer un périmètre rigide dès le départ.

### Story Points vs. heures fermes
- **Story Points :** Mesurent l'effort relatif d'une User Story en combinant complexité technique, volume de travail et incertitude. Ils restent stables d'une personne à l'autre et servent à calculer la vélocité de l'équipe.
- **Heures fermes :** Estiment une durée calendaire absolue, souvent biaisée par l'optimisme individuel, les interruptions ou la différence de vitesse entre développeurs.

### Suite de Fibonacci (1, 2, 3, 5, 8)
L'écart croissant entre les nombres matérialise l'augmentation de l'incertitude : plus une story est large ou complexe, moins il est pertinent d'affiner au point près. Cela pousse l'équipe à découper les grosses stories avant de les engager dans un Sprint.

### Méthode MoSCoW et MVP
- **Must :** Indispensable pour livrer un produit fonctionnel et viable dès le Sprint 1 (périmètre du MVP).
- **Should :** Important et à forte valeur, mais non bloquant pour une première mise en service exploitable.
- **Could :** Souhaitable si le temps et la capacité le permettent, sans impacter la livraison principale.
- **Won't :** Écarté pour le cycle actuel afin de protéger le focus et la date de livraison.

### Différence essentielle entre DoR et DoD
- **Definition of Ready (DoR) — entrée en Sprint :** Porte d'entrée qui vérifie qu'une User Story est assez claire, découpée et testable pour être développée sans blocage.
- **Definition of Done (DoD) — sortie de Sprint :** Contrat de qualité final qui garantit qu'une story développée est réellement terminée, testée, intégrée et prête pour la revue.

---

## 2. Product Backlog — Game Corner

| ID | User Story | Valeur métier | Story Points | Priorité MoSCoW | Cible |
| :--- | :--- | :--- | :---: | :---: | :--- |
| US-01 | En tant que visiteur, je veux consulter la liste des tournois et matchs Esport afin de suivre les compétitions. | Élevée | 2 | **Must** | MVP (Sprint 1) |
| US-02 | En tant que joueur, je veux m'inscrire à un tournoi ou créer une équipe afin de participer aux compétitions. | Élevée | 5 | **Must** | MVP (Sprint 1) |
| US-03 | En tant qu'organisateur, je veux publier et mettre à jour les résultats des matchs via l'interface afin d'actualiser le classement. | Élevée | 3 | **Must** | MVP (Sprint 1) |
| US-04 | En tant que visiteur, je veux filtrer les tournois et actualités par jeu ou statut afin de trouver rapidement l'information. | Moyenne | 3 | **Should** | Itération suivante |
| US-05 | En tant qu'utilisateur, je veux consulter le profil détaillé d'une équipe et l'historique de ses rencontres afin d'analyser ses performances. | Moyenne | 5 | **Should** | Itération suivante |
| US-06 | En tant qu'utilisateur, je veux activer le mode sombre et recevoir des alertes de début de match afin d'améliorer mon confort de suivi. | Faible | 2 | **Could** | Backlog / Optionnel |
| US-07 | En tant qu'administrateur, je veux gérer un système de billetterie physique et de paris intégrés afin de monétiser l'événement. | Faible | 8 | **Won't** | Hors périmètre actuel |

---

## 3. Contrats qualité (DoR & DoD)

### Definition of Ready (DoR) — Avant engagement en Sprint
- [ ] Rédaction claire au format *En tant que... Je veux... Afin de...* avec valeur métier explicite.
- [ ] Critères d'acceptation précis et vérifiables définis.
- [ ] Dépendances techniques identifiées (endpoints REST PHP POO, structure JSON, composants Tailwind CSS).
- [ ] Estimation validée en Story Points sur l'échelle Fibonacci (1, 2, 3, 5, 8) sans dépassement de capacité.

### Definition of Done (DoD) — Avant validation de l'incrément
- [ ] Code PHP POO et requêtes AJAX / Fetch fonctionnels sans erreur ni régression.
- [ ] Persistance JSON validée et gestion des cas d'erreur / réponses HTTP cohérentes sur l'API REST.
- [ ] Interface responsive et cohérente avec Tailwind CSS vérifiée sur desktop et mobile.
- [ ] Critères d'acceptation validés manuellement et code poussé proprement sur Git.