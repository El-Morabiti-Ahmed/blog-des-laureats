---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  section {
    font-family: Inter, system-ui, sans-serif;
    padding: 48px 64px;
  }
  h1, h2 {
    margin-bottom: 16px;
  }
  table {
    font-size: 0.72em;
    width: 100%;
  }
---

# Game Corner — Product Backlog
## Estimation, MoSCoW & Contrats DoR / DoD
Atelier T.351.113 • Scrum & Gouvernance Agile • Ahmed El Morabiti

---

## Contexte du Projet : Game Corner
- **Domaine :** Portail Esport, tournois, équipes et résultats en direct
- **Architecture :** PHP POO, stockage JSON, endpoints REST, appels AJAX / Fetch
- **UI :** Mise en page sobre avec Tailwind CSS
- **Objectif :** Prioriser un MVP livrable dès le Sprint 1

---

## Story Points vs. Heures Fermes
- **Story Points :** Effort relatif (complexité, volume, incertitude)
- **Heures fermes :** Durée absolue sensible aux écarts individuels
- **Échelle Fibonacci (1, 2, 3, 5, 8) :** L'incertitude croît avec la taille
- **Avantage :** Stabilise la capacité de livraison sans sur-précision artificielle

---

## Méthode MoSCoW & Cadrage MVP
- **Must :** Socle indispensable du Sprint 1 (MVP)
- **Should :** Forte valeur ajoutée, planifiable juste après
- **Could :** Améliorations confort selon capacité restante
- **Won't :** Écarté du périmètre actuel pour éviter la dispersion

---

## Backlog Priorisé — Game Corner

| ID | User Story | Points | MoSCoW | Périmètre |
| :--- | :--- | :---: | :---: | :--- |
| US-01 | Consulter tournois et matchs | 2 | **Must** | MVP Sprint 1 |
| US-02 | S'inscrire à un tournoi / créer une équipe | 5 | **Must** | MVP Sprint 1 |
| US-03 | Publier / mettre à jour les résultats | 3 | **Must** | MVP Sprint 1 |
| US-04 | Filtrer tournois et actualités | 3 | **Should** | Sprint 2 |
| US-05 | Consulter profil d'équipe et historique | 5 | **Should** | Sprint 2 |
| US-06 | Mode sombre & alertes de match | 2 | **Could** | Optionnel |
| US-07 | Billetterie physique & paris intégrés | 8 | **Won't** | Hors scope |

---

## Definition of Ready (DoR)
- **Énoncé clair :** Rôle, besoin et bénéfice métier explicites
- **Testabilité :** Critères d'acceptation vérifiables définis
- **Technique prête :** Contrats API REST, données JSON et vues identifiés
- **Estimation saine :** Chiffrée en Story Points (1 à 8) et faisable dans le Sprint

---

## Definition of Done (DoD)
- **Fonctionnel :** Parcours complets validés côté backend PHP POO et frontend Fetch
- **Données & API :** Lecture/écriture JSON et codes/réponses REST fiables
- **Interface :** Rendu responsive et propre sous Tailwind CSS
- **Qualité & dépôt :** Zéro erreur bloquante, code versionné et prêt pour la revue