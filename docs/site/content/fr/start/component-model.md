# Comprendre les composants

Commencez une page de documentation en Markdown. Utilisez un composant lorsqu’un élément a une fonction propre, des paramètres, un état ou des règles de composition. Dans tous les cas, le processus est le même : Markdown et configuration → Recipe → Composition Document final → HTML. Docara crée la Recipe automatiquement et le compilateur commun de SIMAI Framework valide la structure de la page.

Pour lire le Markdown, Docara utilise une représentation intermédiaire typée, `DocumentIr`. Le Composition Document décrit la page finale avec ses régions, ses sections et ses blocs. Les étapes de compilation sont détaillées dans [Architecture](/fr/development/architecture/).

## Choisir le bon outil

| Besoin | Outil | Référence |
| --- | --- | --- |
| Titre, paragraphe, lien, image, liste, citation, code ou tableau | Markdown | [Markdown](/fr/authoring/markdown/) |
| Badge, bouton-lien, icône ou raccourci clavier dans une ligne de texte | Composant en ligne de Docara | [Catalogue de composants](/fr/components/) |
| Élément de contenu ayant une fonction propre | Composant de bloc de Docara | [Catalogue de composants](/fr/components/) |
| Plusieurs blocs imbriqués soumis à des contraintes | Conteneur Docara | [Surface](/fr/components/layout/surface/) et [grille](/fr/components/layout/grid/) |
| Élément d’interface déjà validé de SIMAI Framework | Composant Smart de SIMAI Framework | [Composants de SIMAI Framework](/fr/development/smart-components/#intégrer-un-composant-de-simai-framework) |
| Composant propre au projet | Composant Smart du projet ou extension de la structure du site | [SDK pour les développeurs](/fr/development/developer-sdk/) |

## Markdown

Markdown est le format à privilégier. Il prend en charge les titres, le texte, les liens, les images, les listes, les citations, le code en ligne ou en bloc, les tableaux et les notes de bas de page. Le HTML brut arrête la compilation avec `MARKDOWN_RAW_HTML_FORBIDDEN`. Le [catalogue de composants](/fr/components/) répertorie les constructions prises en charge. Le [guide Markdown](/fr/authoring/markdown/) en détaille l’usage.

## Composant en ligne de Docara

Un composant en ligne s’insère dans un paragraphe :

```markdown
Compilation :badge[prête]{variant=main scheme=success size=1/2}.
Appuyez sur :kbd[⌘ K] ou :button[ouvrez le catalogue]{href=/fr/components/ variant=link}.
```

Les noms pris en charge sont `badge`, `button`, `icon` et `kbd`. Docara rejette les noms ou paramètres inconnus et les valeurs présentant un risque avant de générer le HTML.

## Composant de bloc de Docara

Un composant de bloc occupe une zone distincte dans la page :

```markdown
:::alert {type=warning variant=outlined}
#### Attention

Vérifiez les paramètres avant de publier.
:::
```

Docara cherche le nom qui suit `:::` dans son registre de composants typés. La page de chaque composant décrit ses paramètres et ses erreurs.

## Conteneurs et composition

Un conteneur accepte uniquement les blocs enfants et les emplacements (slots) déclarés dans sa définition. Il vérifie `min_children`, `max_children`, l’ordre et la profondeur d’imbrication. Le nombre de deux-points dans `::::` permet d’exprimer le niveau d’imbrication sans changer le type de bloc ni ses règles de validation.

```markdown
::::grid {columns=2 gap=2}
:::card
### Première étape

Vérifiez la configuration.
:::
:::card
### Deuxième étape

Compilez la page.
:::
::::
```

Utilisez [Surface](/fr/components/layout/surface/) pour créer une bande de contenu. Hero, Showcase et Promo ont déjà les styles de Surface et peuvent se passer d’un conteneur supplémentaire.

## SIMAI Framework

Docara accepte les composants Smart d’une version précisément verrouillée après approbation par leur responsable et validation sur plusieurs systèmes hôtes. La description du composant, les vues, les préréglages, les emplacements, les modèles, les ressources et l’activation dans le navigateur (hydratation) sont vérifiés avant la production du HTML. Le statut `supported` s’applique individuellement à chaque composant explicitement approuvé.

Dans cet exemple, l’enfant `ui.list-item` occupe l’emplacement `options` de `ui.dropdown`. La composition nécessite un `simai-framework.lock.json` autorisant les deux composants. Celui de ce site admet `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` et `ui.button-copy`. L’exemple est donc présenté sous forme de code.

```markdown
::::ui.dropdown {label="Forfait"}
:::ui.list-item {slot=options type=text value=team label="Équipe"}
:::
::::
```

## Composants du projet

Un projet peut conserver ses propres composants Smart et ses extensions de structure dans les répertoires prévus à cet effet. La configuration sélectionne des identifiants autorisés et rejette les fonctions de rappel, les classes PHP et les chemins arbitraires vers des modèles ou des fichiers. La simulation (`dry-run`) consigne les modifications prévues et les empreintes des fichiers d’entrée. Le plan ne peut être appliqué que si son contenu et les fichiers n’ont pas changé.

Procédure : [inspect → scaffold → validate → preview → test](/fr/development/developer-sdk/).

## Un nom par notion

Les paramètres qui ont la même fonction portent le même nom dans les différents composants :

| Paramètre | Fonction |
| --- | --- |
| `type` | Sens du message : information, succès, avertissement ou danger |
| `variant` | Style visuel : plein, avec contour ou sans bordure |
| `scheme` | Couleur de la palette de SIMAI Framework |
| `layout` | Disposition des éléments du bloc |
| `size` | Taille dans l’échelle commune de SIMAI Framework |
| `ratio` | Rapport largeur/hauteur, par exemple `16/9` |
| `label` | Nom accessible pour les lecteurs d’écran, éventuellement masqué visuellement |
| `title` | Titre visible |
| `caption` | Légende |
| `href`, `src` | Adresse du lien et adresse du fichier |
| `open` | Indique si le bloc est ouvert au départ |
| `sync` | Groupe de blocs qui changent d’état ensemble |
| `tone` | Tonalité du fond |

Les noms `caption` et `sync` sont réservés aux nouveaux composants.

## Anciens noms de paramètres

Les paramètres utilisent désormais un vocabulaire commun. Les anciens noms et valeurs continuent de fonctionner et préservent l’apparence de la page. La compilation indique combien de noms obsolètes sont encore utilisés. `docara validate page <adresse>` détaille chaque occurrence avec son numéro de ligne, l’ancien nom et son remplacement (code `MARKDOWN_PARAMETER_DEPRECATED`). Les anciens noms resteront pris en charge au moins jusqu’à la prochaine version mineure.

| Composant | Ancien nom ou valeur | Remplacement |
| --- | --- | --- |
| [Badge](/fr/components/inline/badge/) et [bouton-lien](/fr/components/inline/button/) | `type` | `variant` |
| [Volet dépliable](/fr/components/blocks/details/) et [étapes](/fr/components/blocks/steps/) | `view` | `layout` |
| [Bandeau d’accueil](/fr/components/layout/hero/) | `variant` | `layout` |
| [Téléchargement](/fr/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [Contenu intégré](/fr/components/images-and-files/embed/) | `title` | `label` |
| [Citation avec attribution](/fr/authoring/markdown/) | `url` | `href` |
| Image, [figure](/fr/components/images-and-files/figure/), [média](/fr/components/images-and-files/media/) et contenu intégré | `ratio=16x9` | `ratio=16/9` |
| [Logos](/fr/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

Les figures, les médias et les contenus intégrés acceptent les mêmes proportions : `1/1`, `4/3`, `3/2`, `16/9` et `21/9`.

## Quand la compilation s’arrête-t-elle ?

La compilation s’arrête si elle rencontre un composant ou un paramètre inconnu, un bloc ou un emplacement interdit, un nombre, un ordre ou une profondeur d’imbrication incorrects, un délimiteur `:::` non fermé, un conflit d’espaces de noms ou une empreinte différente de celle attendue. Elle s’arrête aussi lorsqu’un chemin sort du projet via `..` ou un lien symbolique, ou lorsqu’un chemin exécutable ou interdit est fourni. Les contrôles précèdent l’exécution des modèles et s’appliquent également en aperçu.
