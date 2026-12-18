# UI Kit — Blog des Lauréats

## 1. Palette

| Usage | Classes Tailwind |
|---|---|
| Couleur principale | `bg-indigo-600`, `text-indigo-600`, `border-indigo-600` |
| Survol principal | `hover:bg-indigo-700` |
| Focus accessible | `focus-visible:ring-2`, `focus-visible:ring-indigo-600`, `focus-visible:ring-offset-2` |
| Fond de page | `bg-slate-50` |
| Surface | `bg-white` |
| Titre | `text-slate-900` |
| Texte secondaire | `text-slate-600` |
| Bordures | `border-slate-200` |
| Texte sur fond sombre | `text-white` |

### Couleurs des catégories

| Catégorie | Classes du badge |
|---|---|
| Conseils Carrière | `bg-amber-100 text-amber-800` |
| Tutoriels Laravel | `bg-red-100 text-red-800` |
| Insertion Professionnelle | `bg-emerald-100 text-emerald-800` |
| Architecture & Bonnes Pratiques | `bg-indigo-100 text-indigo-800` |

## 2. Typographie

| Élément | Classes |
|---|---|
| Logo | `text-xl font-bold tracking-tight text-slate-900` |
| Titre Hero mobile | `text-3xl font-bold leading-tight text-slate-900` |
| Titre Hero desktop | `md:text-5xl lg:text-6xl` |
| Titre de section | `text-2xl font-bold text-slate-900 md:text-3xl` |
| Titre de carte | `text-lg font-semibold leading-snug text-slate-900` |
| Texte normal | `text-base leading-relaxed text-slate-600` |
| Métadonnées | `text-xs text-slate-500 sm:text-sm` |

Police : `font-sans`.

## 3. Fond, rayons et ombres

- Conteneur : `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`
- Carte : `rounded-2xl border border-slate-200 bg-white shadow-sm`
- Survol : `hover:-translate-y-1 hover:shadow-lg transition`
- Bouton : `rounded-lg`
- Badge : `rounded-full`
- Ombres principales : `shadow-sm`, `shadow-lg`, `shadow-2xl`

## 4. Boutons

### Bouton principal

```html
<a class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2">
  Explorer les articles
</a>
```

### Bouton secondaire

```html
<button class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
  Espace Lauréat
</button>
```

## 5. Champ de recherche

```html
<input
  type="search"
  class="h-11 w-full rounded-lg border border-slate-300 bg-white px-10 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600"
>
```

## 6. Badges

```html
<span class="rounded-full px-3 py-1 text-xs font-semibold">Conseils Carrière</span>
```

## 7. Carte d'article

- Conteneur : `overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm`
- Image : `aspect-[16/9] w-full object-cover`
- Corps : `p-5`
- Badge : catégorie avec une couleur dédiée
- Titre : `mt-3 text-lg font-semibold text-slate-900`
- Métadonnées : `text-sm text-slate-500`
- Interactivité : `cursor-pointer transition hover:-translate-y-1 hover:shadow-lg`

## 8. Header / Navbar

- Grand écran : `hidden h-16 items-center justify-between md:flex`
- Mobile : bouton menu `md:hidden`
- Menu tiroir : position fixe, largeur complète, fermeture explicite
- Recherche visible dans le Header sur grand écran

## 9. Hero

- Section : `py-12 md:py-20`
- Grille : `grid items-center gap-10 lg:grid-cols-2`
- Chiffres clés : trois blocs `grid grid-cols-3 gap-3`
- Appel à l'action : bouton principal indigo

## 10. Filtres

- Conteneur : `overflow-x-auto`
- Liste : boutons arrondis
- Actif : `bg-indigo-600 text-white`
- Inactif : `border border-slate-200 bg-white text-slate-700 hover:border-indigo-300`

## 11. Footer

- Fond : `border-t border-slate-200 bg-white`
- Contenu : `grid gap-8 md:grid-cols-3`
- Liens : `text-sm text-slate-600 hover:text-indigo-600`

## 12. Responsive

- Mobile : une colonne, menu hamburger, filtres en défilement horizontal
- Tablette : deux colonnes
- Desktop : trois colonnes
- Le conteneur central conserve des marges via `px-4 sm:px-6 lg:px-8`
