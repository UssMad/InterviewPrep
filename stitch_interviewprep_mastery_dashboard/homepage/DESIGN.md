---
name: InterviewPrep Ecosystem
colors:
  surface: '#141218'
  surface-dim: '#141218'
  surface-bright: '#3b383e'
  surface-container-lowest: '#0f0d13'
  surface-container-low: '#1d1b20'
  surface-container: '#211f24'
  surface-container-high: '#2b292f'
  surface-container-highest: '#36343a'
  on-surface: '#e6e0e9'
  on-surface-variant: '#cbc4d2'
  inverse-surface: '#e6e0e9'
  inverse-on-surface: '#322f35'
  outline: '#948e9c'
  outline-variant: '#494551'
  surface-tint: '#cfbcff'
  primary: '#cfbcff'
  on-primary: '#381e72'
  primary-container: '#6750a4'
  on-primary-container: '#e0d2ff'
  inverse-primary: '#6750a4'
  secondary: '#cdc0e9'
  on-secondary: '#342b4b'
  secondary-container: '#4d4465'
  on-secondary-container: '#bfb2da'
  tertiary: '#e7c365'
  on-tertiary: '#3e2e00'
  tertiary-container: '#c9a74d'
  on-tertiary-container: '#503d00'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#e9ddff'
  primary-fixed-dim: '#cfbcff'
  on-primary-fixed: '#22005d'
  on-primary-fixed-variant: '#4f378a'
  secondary-fixed: '#e9ddff'
  secondary-fixed-dim: '#cdc0e9'
  on-secondary-fixed: '#1f1635'
  on-secondary-fixed-variant: '#4b4263'
  tertiary-fixed: '#ffdf93'
  tertiary-fixed-dim: '#e7c365'
  on-tertiary-fixed: '#241a00'
  on-tertiary-fixed-variant: '#594400'
  background: '#141218'
  on-background: '#e6e0e9'
  surface-variant: '#36343a'
typography:
  display-lg:
    fontFamily: Geist
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.04em
  headline-md:
    fontFamily: Geist
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
    letterSpacing: -0.02em
  body-base:
    fontFamily: Geist
    fontSize: 15px
    fontWeight: '400'
    lineHeight: '1.6'
    letterSpacing: -0.01em
  code-sm:
    fontFamily: JetBrains Mono
    fontSize: 13px
    fontWeight: '400'
    lineHeight: '1.5'
    letterSpacing: '0'
  label-caps:
    fontFamily: Geist
    fontSize: 11px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

## Brand & Style

Le système de design est conçu pour une audience de développeurs et d'ingénieurs exigeants. Il repose sur une esthétique de haute précision, alliant la clarté fonctionnelle de GitHub à la fluidité interactive de Raycast. La personnalité de la marque est **professionnelle**, **efficace**, et **sophistiquée**, reflétant une intelligence artificielle intégrée de manière transparente et non intrusive.

Le style visuel privilégie le "Dark Mode" comme expérience principale, utilisant des contrastes subtils et des bordures ultra-fines pour délimiter l'espace sans l'encombrer. L'objectif est de réduire la charge cognitive pour permettre une concentration totale sur la préparation technique.

## Colors

La palette chromatique est ancrée dans un gris ardoise profond (`#0B0C0E`) pour le mode sombre, créant une toile de fond cinématographique. Les accents sont utilisés avec parcimonie pour diriger l'attention :
- **Bleu Électrique (#3B82F6) :** Actions principales et focus.
- **Violet Royal (#8B5CF6) :** Fonctionnalités liées à l'IA et aux analyses prédictives.
- **Émeraude (#10B981) :** Indicateurs de réussite et validation de code.

Les bordures utilisent des valeurs de transparence (Alpha) pour s'adapter dynamiquement aux variations de couleurs de surface, garantissant une cohérence visuelle constante.

## Typography

Nous utilisons **Geist** pour sa clarté technique et son approche géométrique mais lisible. Le crénage (tracking) est légèrement resserré pour renforcer l'aspect moderne et dense du design. 

Pour les segments de code ou les données brutes, **JetBrains Mono** est privilégié pour maintenir l'aspect familier d'un IDE. La hiérarchie est strictement maintenue via des variations de poids plutôt que de taille massive, afin de conserver une interface compacte.

## Layout & Spacing

Le système de mise en page adopte une grille fluide de 12 colonnes avec des gouttières de 24px pour le bureau. Sur mobile, nous passons à une structure à colonne unique avec des marges de 16px.

Le rythme vertical repose sur une unité de base de 4px (échelle 4-8-12-16-24-32). L'espacement doit être généreux entre les sections majeures pour compenser la densité des données techniques, créant ainsi des "zones de respiration" visuelle.

## Elevation & Depth

La profondeur n'est pas rendue par des ombres portées lourdes, mais par une superposition de couches tonales.
- **Niveau 0 (Background) :** `#0B0C0E`
- **Niveau 1 (Cards/Sidebar) :** Un léger incrément de luminosité avec une bordure subtile.
- **Niveau 2 (Overlays/Modals) :** Utilisation du **Glassmorphism**. Un flou d'arrière-plan (`backdrop-filter: blur(12px)`) combiné à une opacité de surface de 70% et une bordure blanche à 10% d'opacité.

Les ombres, lorsqu'elles sont nécessaires (ex: menus contextuels), sont extrêmement diffuses et de couleur sombre, sans aucune teinte portée, pour simuler une lumière ambiante neutre.

## Shapes

La géométrie des composants suit une règle stricte de 12px (`rounded-lg`) pour les cartes principales et les conteneurs de contenu. Les boutons et les champs de saisie utilisent un rayon de 8px pour paraître plus précis.

Cette approche "arrondie mais contenue" adoucit l'aspect rigide du code et des données techniques sans basculer dans un style trop ludique ou enfantin.

## Components

### Boutons (Actions)
Les boutons primaires utilisent le bleu électrique avec un texte blanc. Les boutons secondaires sont fantômes (ghost) avec une bordure fine qui s'illumine au survol. L'état "Focus" doit toujours être clairement marqué par un halo de 2px.

### Cartes (Fiches d'Exercices)
Les cartes sont le cœur de l'expérience. Elles possèdent une bordure de 1px `rgba(255,255,255,0.08)` et un fond légèrement plus clair que le background principal. Au survol, la bordure gagne en intensité.

### Champs de Saisie (Inputs)
Fond sombre, texte clair, et libellés en mode "Label Caps" au-dessus du champ. L'indicateur de focus utilise une transition fluide vers la couleur de l'accent primaire.

### Badges de Statut (Chips)
Utilisés pour les langages de programmation (ex: Python, TS) ou la difficulté. Ils sont petits, avec un fond à faible opacité basé sur la couleur sémantique (ex: Vert pour "Facile", Rouge pour "Difficile").

### Interface IA (AI Insight)
Les composants assistés par l'IA se distinguent par une bordure dégradée subtile utilisant le "Royal Purple" et un effet de lueur interne très léger pour signaler leur nature dynamique.