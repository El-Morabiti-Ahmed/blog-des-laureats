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

# Game Corner — Sprint Planning & Pilotage
## Sprint Goal, Micro-tâches, Kanban WIP & Daily Scrum
Atelier T.351.114 • Scrum & Gouvernance Agile

---

## Sprint Goal — Sprint 1 (Game Corner)
- **Objectif :** Rendre opérationnel le cœur du portail Esport dès le Sprint 1
- **Parcours couverts :** Consultation tournois/matchs, inscription/création d'équipe, mise à jour des résultats
- **Stack :** PHP POO, stockage JSON, API REST, AJAX / Fetch, Tailwind CSS
- **Bénéfice :** Focus clair sur un incrément utile et démontrable

---

## Découpage en Micro-tâches (1 à 3h)
- **Règle :** Chaque User Story est découpée en tâches de `1h` à `3h`
- **Intérêt :** Visibilité fine sur l'avancement quotidien
- **Prévient :** Les tâches interminables et les angles morts techniques
- **Application :** Découpage des `US-01`, `US-02` et `US-03` en tâches courtes

---

## Sprint Backlog — Micro-tâches Techniques

| Story | Micro-tâche technique | Durée |
| :--- | :--- | :---: |
| US-01 | Schéma JSON, repository PHP POO, endpoint GET, Fetch + Tailwind | 2h / 2h / 2h |
| US-02 | Formulaire Tailwind, logique PHP POO + JSON, POST Fetch, tests | 2h / 3h / 2h / 2h |
| US-03 | Endpoint mise à jour + classement POO, UI + Fetch, vérification JSON | 2h / 2h / 1h |

---

## Tableau Kanban & Limitation WIP
- **Colonnes :** `À faire` → `En cours` → `En revue / Test` → `Terminé`
- **WIP limit (`En cours = 2`) :** Évite la dispersion sur trop de tâches
- **Fluidité :** Priorise la finition des tâches avant d'en ouvrir de nouvelles
- **Transparence :** Montre immédiatement les blocages et goulots d'étranglement

---

## Daily Scrum (15 min) & Résolution de Blocage
- **3 questions :** Fait hier • Prévu aujourd'hui • Blocages rencontrés
- **Blocage type :** Structure JSON imbriquée et écriture cohérente côté PHP POO
- **Action :** Isoler l'accès JSON dans une classe dédiée et valider le contrat REST
- **Résultat :** Déblocage rapide de l'intégration Fetch sur l'inscription d'équipe