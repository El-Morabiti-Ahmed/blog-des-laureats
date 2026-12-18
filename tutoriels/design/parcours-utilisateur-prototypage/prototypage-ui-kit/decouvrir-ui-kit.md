# Découvrir l'UI Kit du Blog des Lauréats

- **Projet :** Blog des Lauréats
- **Référence du tutoriel :** [Découvrir l'UI Kit avec Tailwind CSS et Preline UI](https://solicode-web-mobile.github.io/autoformations-professionaliser/tutos/prototypage-ui-kit/)
- **Références projet :** [Cadrage du projet](../../../../docs/cadrage/note-cadrage.md), [User Flow de lecture](../../user-flow/user-flow.md)

## 1. Objectif

Cette fiche définit une première palette, une échelle typographique et quatre composants principaux pour la page d'accueil du Blog des Lauréats. Elle sert de base commune à la maquette desktop et à la maquette mobile.

Le blog doit rester lisible, professionnel et institutionnel tout en mettant en valeur les témoignages des lauréats. Les classes proposées utilisent Tailwind CSS et les composants peuvent être réalisés avec Preline UI.

## 2. Palette de couleurs

| Usage | Couleur Tailwind | Classe principale | Exemple d'emploi |
|---|---|---|---|
| Couleur principale | Bleu indigo | `bg-indigo-600`, `text-indigo-600`, `border-indigo-600` | Boutons principaux, liens actifs, accents |
| Couleur principale au survol | Indigo foncé | `hover:bg-indigo-700`, `focus-visible:ring-indigo-600` | États interactifs |
| Catégorie Technique | Bleu | `bg-blue-100 text-blue-800` | Badge catégorie |
| Catégorie Parcours | Violet | `bg-violet-100 text-violet-800` | Badge catégorie |
| Catégorie Conseils | Vert | `bg-emerald-100 text-emerald-800` | Badge catégorie |
| Catégorie Expérience | Ambre | `bg-amber-100 text-amber-800` | Badge catégorie |
| Fond de page | Gris très clair | `bg-slate-50` | Arrière-plan général |
| Fond de surface | Blanc | `bg-white` | Navbar, cartes, sections |
| Texte principal | Gris foncé | `text-slate-900` | Titres et contenu |
| Texte secondaire | Gris moyen | `text-slate-600` | Métadonnées et descriptions |
| Texte sur couleur sombre | Blanc | `text-white` | Boutons et héros |
| Bordure | Gris clair | `border-slate-200` | Séparation des cartes et sections |
| Succès | Vert | `text-emerald-700`, `bg-emerald-50` | Confirmation |
| Erreur | Rouge | `text-red-700`, `bg-red-50` | Erreur de formulaire |

Le contraste doit être vérifié avant intégration. Pour les textes sur fond clair, les couleurs `slate-900` et `slate-600` constituent les choix principaux.

## 3. Typographie

| Élément | Mobile | Grand écran | Classes Tailwind |
|---|---|---|---|
| Grand titre | 32 px | 48 px | `text-3xl md:text-5xl font-bold leading-tight tracking-tight text-slate-900` |
| Titre de section | 24 px | 30 px | `text-2xl md:text-3xl font-semibold text-slate-900` |
| Titre de carte | 18 px | 20 px | `text-lg md:text-xl font-semibold text-slate-900` |
| Texte normal | 16 px | 16 px | `text-base leading-relaxed text-slate-600` |
| Texte secondaire | 14 px | 14 px | `text-sm text-slate-500` |
| Petite métadonnée | 12 px | 14 px | `text-xs md:text-sm text-slate-500` |

Police proposée : `font-sans`, en conservant une hauteur de ligne généreuse pour les articles. La police exacte pourra être choisie lors de l'intégration, mais elle devra conserver une forte lisibilité sur les écrans mobiles.

## 4. Styles communs

- Arrondi : `rounded-lg` pour les cartes, boutons et conteneurs ; `rounded-full` pour les avatars et badges.
- Ombre légère : `shadow-sm` pour les cartes.
- Ombre au survol : `hover:shadow-md`.
- Espacement : `p-4 sm:p-6` pour les cartes ; `py-12 md:py-20` pour les grandes sections.
- Conteneur : `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`.
- Mise en page responsive : approches `grid`, `sm`, `md`, `lg` et classes empilées puis réorganisées.
- Focus clavier : `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2`.
- Bouton principal : `inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700`.
- Bouton secondaire : `inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50`.

## 5. Composants principaux

### 5.1 Header / Barre de navigation

**Rôle :** permettre d'accéder rapidement à l'accueil, aux articles, aux catégories et à l'espace utilisateur.

**Classe de base :**

```html
<header class="border-b border-slate-200 bg-white">
  <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
    ...
  </nav>
</header>
```

**Mobile :**

- Logo ou nom du blog sur la gauche.
- Bouton menu hamburger sur la droite, avec une zone tactile suffisante.
- Le menu s'ouvre verticalement sous la barre.
- Liens empilés : Accueil, Articles, Catégories.
- Le bouton principal reste accessible dans le menu.

Classes indicatives : `sticky top-0 z-50`, `lg:hidden`, `hidden lg:flex`, `flex-col`.

**Grand écran :**

- Logo à gauche.
- Liens horizontaux au centre ou à gauche.
- Barre de recherche et bouton « Se connecter » à droite.
- Le lien actif utilise `text-indigo-600`.
- Conserver une hauteur stable avec `h-16`.

Classes indicatives : `hidden md:flex`, `md:flex-row`, `md:items-center`, `md:gap-6`.

### 5.2 Hero Section

**Rôle :** présenter l'identité du blog et guider immédiatement le visiteur vers la découverte des articles.

**Classe de base :**

```html
<section class="bg-slate-50 py-12 md:py-20">
  <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
    ...
  </div>
</section>
```

**Mobile :**

- Titre principal en haut.
- Texte court expliquant la valeur du blog.
- Boutons empilés ou sur une ligne si l'espace le permet.
- Aucune illustration ne doit pousser le contenu principal hors de l'écran.

Classes indicatives : `grid`, `grid-cols-1`, `gap-6`, `text-center sm:text-left`, `flex-col sm:flex-row`.

**Grand écran :**

- Texte à gauche et illustration ou statistiques à droite.
- Bouton principal « Découvrir les articles ».
- Bouton secondaire « Devenir auteur » si cette action fait partie du MVP affiché publiquement.
- Titre limité en largeur avec `max-w-2xl`.

Classes indicatives : `md:grid-cols-2`, `md:items-center`, `md:text-left`, `lg:max-w-2xl`.

### 5.3 Carte d'article

**Rôle :** présenter rapidement les informations utiles avant l'ouverture d'un article : titre, résumé, auteur, date, catégorie et lecture.

**Classe de base :**

```html
<article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
  ...
</article>
```

**Mobile :**

- Une carte par ligne.
- Image en haut, puis catégorie, titre et résumé.
- Informations auteur et date sous le titre.
- Une surface entière cliquable peut améliorer la découverte, sans exclure un lien texte explicite.

Classes indicatives : `grid grid-cols-1`, `gap-4`, `p-4`, `text-lg`, `line-clamp-2`.

**Grand écran :**

- Grille de deux ou trois cartes selon la largeur.
- Image cohérente en ratio stable avec `aspect-[16/9] object-cover`.
- Titre limité à deux lignes avec `line-clamp-2`.
- Résumé limité à trois lignes avec `line-clamp-3`.
- Métadonnées alignées horizontalement.

Classes indicatives : `sm:grid-cols-2`, `lg:grid-cols-3`, `items-center`, `gap-6`.

Éléments typiques :

```html
<span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">Technique</span>
<h3 class="text-lg font-semibold text-slate-900 md:text-xl">Titre de l'article</h3>
<p class="text-sm text-slate-600">Auteur · Date · temps de lecture</p>
```

### 5.4 Footer

**Rôle :** fournir les liens secondaires, les informations institutionnelles et les accès utiles sans surcharger la lecture principale.

**Classe de base :**

```html
<footer class="border-t border-slate-200 bg-white">
  <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    ...
  </div>
</footer>
```

**Mobile :**

- Sections empilées avec une séparation claire.
- Liens accessibles en taille suffisante.
- Afficher le copyright, les catégories, les liens utiles et les réseaux seulement si ceux-ci sont disponibles.
- Éviter plusieurs colonnes serrées.

Classes indicatives : `grid grid-cols-1`, `gap-8`, `text-sm`, `flex flex-col`.

**Grand écran :**

- Trois ou quatre colonnes : présentation, navigation, catégories et contact.
- Copyright aligné sous les colonnes.
- Liens sociaux possibles à droite.

Classes indicatives : `md:grid-cols-3`, `lg:grid-cols-4`, `md:flex-row`, `md:justify-between`.

## 6. Exemple de structure responsive de la page d'accueil

```html
<body class="bg-slate-50 text-slate-900">
  <header class="sticky top-0 z-50 border-b border-slate-200 bg-white">
    ...
  </header>

  <main>
    <section class="py-12 md:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        ...
      </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
      <h2 class="text-2xl font-semibold md:text-3xl">Derniers articles</h2>
      <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        ...
      </div>
    </section>
  </main>

  <footer class="border-t border-slate-200 bg-white">
    ...
  </footer>
</body>
```

## 7. Utilisation de Preline UI

Preline UI peut fournir le HTML de base et les comportements JavaScript des composants suivants :

- **Header :** navbar responsive avec menu mobile.
- **Hero :** section de présentation et appels à l'action.
- **Carte :** carte d'article avec image, badges et métadonnées.
- **Footer :** pied de page organisé en liens.

Les classes Tailwind restent celles définies dans cette fiche afin de garantir une identité visuelle homogène. Alpine.js pourra gérer les interactions simples sans transformation en application monopage.

## 8. Checklist de validation

- [ ] Les couleurs principales, de catégorie, de fond et de texte sont documentées.
- [ ] Les tailles de texte sont définies pour mobile et grand écran.
- [ ] Les rayons d'angle, ombres, espacements et états de focus sont indiqués.
- [ ] Le Header décrit ses versions mobile et desktop.
- [ ] Le Hero décrit ses versions mobile et desktop.
- [ ] La Carte décrit ses versions mobile et desktop.
- [ ] Le Footer décrit ses versions mobile et desktop.
- [ ] Les composants utilisent Tailwind CSS et Preline UI comme références.
- [ ] Le contraste texte/fond respecte un niveau WCAG AA.
