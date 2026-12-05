---
description: Rédigez une page Docara en Markdown avec métadonnées, titres, emphase, listes, citations, liens, images, tableaux, code et notes de bas de page.
tags: [markdown, balisage, front-matter, tableaux, liens, notes]
---

# Markdown

Une page Docara est un fichier Markdown ordinaire. Commencez par un seul titre H1, puis utilisez des titres de H2 à H6, paragraphes, listes, liens, images, citations, code, tableaux et notes de bas de page. Ajoutez un composant si Markdown ne suffit pas.

```markdown
# Installation

Expliquez en quelques mots ce que le lecteur pourra faire à l’issue de cette page.

## Étapes

1. Installez le paquet.
2. Initialisez le site.

| Commande | Résultat |
| --- | --- |
| `docara build production` | Répertoire statique pour la production |
```

## Métadonnées de la page

Avant le H1, vous pouvez placer un en-tête de métadonnées (*front matter*) entre deux lignes `---` :

```markdown
---
title: Installation
description: Préparez votre premier site Docara.
tags: [démarrage, installation]
draft: false
translation_key: guide.install
---

# Installation
```

Seules les clés suivantes sont admises. Toute autre clé arrête la compilation avec [`FRONT_MATTER_KEY_UNKNOWN`](/fr/reference/errors/content/#en-tête-de-page-front-matter) :

- `title` et `description` : titre et description.
- `tags` : liste sur une seule ligne, par exemple `tags: [déploiement, publication]`. La [recherche](/fr/settings/search/#ajouter-des-synonymes-avec-des-étiquettes) trouve la page grâce à ces étiquettes.
- `draft` : `true` ou `false`. Un brouillon n’est pas publié et `--page` ne peut pas le compiler en tant que page publique.
- `noindex` : `true` ou `false`. Avec `true`, la page est publiée avec `<meta name="robots" content="noindex">` et exclue de `sitemap.xml` et de `llms.txt` (voir [Adresse du site](/fr/settings/site-address/)). La recherche interne se règle séparément dans `<route>.page.json` avec `"search": {"indexed": false}`.
- `translation_key` : clé stable reliant les traductions d’une même page.
- `profile` : [profil de validation](/fr/authoring/page-profiles/) intégré (`landing`, `article`, `tutorial`, `how_to`, `reference` ou `explanation`).
- `template` : [modèle de page](/fr/authoring/page-templates/) de `docara.authoring.json` définissant les sections et leur ordre.
- `template_omit` : sections du modèle omises volontairement, sous forme de liste sur une seule ligne, par exemple `template_omit: [classes]`.
- `composition_recipe` : chemin, depuis la racine du projet, du descripteur JSON d’une recette de composition. Consultez la [recette de composition d’un en-tête développé](/fr/demonstrator-recipes/expanded/).
- `sources` : fichiers de code décrits par la page, sous forme de liste sur une seule ligne, par exemple `sources: [ui-source:src/smart/settings/index.js]`. Utilisé par la source `page_sources` ; consultez [Suivi de la documentation](/fr/authoring/documentation-tracking/#fichiers-décrits-par-une-page).

Les métadonnées n’acceptent ni mise en page, ni HTML, ni champs arbitraires. Les erreurs indiquent le fichier source, la ligne et la colonne. Les autres réglages se placent dans le fichier voisin `<page>.page.json`. Consultez [Site, section et page](/fr/settings/levels-and-inheritance/).

## Titres et texte

Les titres divisent l’article en sections. Utilisez le Markdown standard pour mettre des mots en valeur sans écrire de HTML.

:::example {label="Titres et mise en valeur"}
```markdown
## Configuration du projet

Définissez d’abord les **paramètres obligatoires**, puis ajoutez *une précision utile*. Vous pouvez barrer une ~~recommandation obsolète~~ ou ==surligner les mots recherchés==.
```
:::

| Syntaxe | Usage |
| --- | --- |
| `#` | Titre de la page, une seule fois |
| `##` | Section principale |
| `###` | Sous-section |
| `####`–`######` | Niveaux supplémentaires pour les cas qui le nécessitent |

Le niveau indique la place du titre dans le document. Le thème gère la taille des caractères. Évitez de sauter un niveau pour changer l’apparence d’un titre.

```markdown
**texte important**
*mise en relief*
~~expression obsolète~~
==mots recherchés==
`parameter_name`
```

Utilisez le gras pour un résultat important, l’italique pour une courte mise en relief, le barré pour une ancienne formulation et le code en ligne pour une commande, un fichier ou une valeur. Deux signes égal permettent de surligner un mot, par exemple pour montrer la correspondance dans un résultat de recherche. Évitez le HTML arbitraire.

Sur une seule ligne, par exemple une légende sous un titre, séparez les éléments courts par le caractère `•` entouré d’espaces. Il devient un séparateur centré, plus petit et plus discret que le texte, que les lecteurs d’écran ignorent.

:::example {label="Séparateur sur une ligne"}
```markdown
`appearance` • valeur par défaut : `default` • [référence](#titres-et-texte)
```
:::

Sans espaces de chaque côté ou à l’intérieur d’un fragment de code, la puce reste du texte ordinaire.

Docara attribue aux titres des ancres déterministes. [Navigation dans la documentation](/fr/settings/reading/#création-des-ancres) explique comment elles sont formées. Un nouveau titre change l’adresse du fragment : relancez `verify-static` après modification.

## Listes et citations

Utilisez des listes pour énumérer des éléments ou présenter des étapes. Une citation distingue les mots exacts d’une source de ceux de l’auteur.

:::example {label="Liste et citation"}
```markdown
1. Vérifiez la configuration.
2. Compilez la documentation.
3. Ouvrez la page générée.

> Une bonne documentation aide le lecteur à accomplir sa tâche.
```
:::

Si l’ordre importe peu, utilisez une liste à puces :

- Une brève explication de la fonction.
- Les paramètres admis.
- Les limites à connaître.

Pour une procédure, utilisez une liste numérotée :

1. Préparez le Markdown.
2. Lancez la compilation.
3. Vérifiez les liens et la présentation de la page.

L’imbrication permet de distinguer des détails. Limitez le nombre de niveaux pour préserver la lisibilité.

Vous pouvez attribuer une citation à sa source :

> Définissez d’abord la tâche du lecteur, puis expliquez comment fonctionne le système.
{author="Auteur de l’article" source="Titre de la publication" href="https://example.com/source"}

```markdown
> Définissez d’abord la tâche du lecteur, puis expliquez comment fonctionne le système.
{author="Auteur de l’article" source="Titre de la publication" href="https://example.com/source"}
```

`author` nomme l’auteur, `source` la publication et `href` ajoute un lien sûr. Si vous ignorez un renseignement, omettez-le. Une citation sans attribution vaut mieux qu’une référence inventée.

## Listes de tâches et de définitions

Une liste de tâches indique ce qui a déjà été fait. Une liste de définitions explique les termes de la page de façon à pouvoir les consulter séparément.

:::example {label="Liste de tâches et de définitions"}
```markdown
- [x] Décrire la tâche du lecteur
- [ ] Tester l’exemple dans le navigateur

Recette
: Plan de construction d’une page que Docara écrit automatiquement.

Document de composition
: Page terminée avec ses régions, ses sections et ses blocs.
```
:::

`[x]` affiche une case cochée et `[ ]` une case vide. Sur le site compilé, ces cases indiquent un état et ne sont pas interactives. Ce format convient aux procédures de publication ou aux plans de travail. Cochez une tâche en modifiant la page source.

Écrivez le terme sur sa propre ligne et commencez la suivante par deux-points suivis d’une espace. Vous pouvez enchaîner plusieurs termes et fournir plusieurs définitions par terme.

Si le terme est un lien, le résultat est une liste de liens avec chaque titre sur sa ligne et sa description en dessous, dans une couleur plus discrète. L’index [Premiers pas](/fr/start/) en donne un exemple.

```markdown
[Démarrage rapide](/fr/start/quick-start/)
: Quatre étapes pour passer d’un répertoire vide à un site accessible par HTTP.
```

## Liens et images

Un lien guide le lecteur vers l’étape suivante. Une image complète l’explication avec une illustration claire et un texte de remplacement accessible.

:::example {label="Lien et image"}
```markdown
[Ouvrir le catalogue des composants](/fr/components/)

![Emblème de Docara](../../assets/docara-mark.svg)
```
:::

Donnez à chaque lien un texte qui indique sa destination :

- [Lire le démarrage rapide](/fr/start/quick-start/).
- [Voir la page des liens entrants](/fr/components/blocks/backlinks/).
- [Consulter le dépôt de Docara](https://github.com/simai/docara).

Évitez les libellés vagues comme « cliquez ici ». Utilisez des chemins depuis la racine pour les pages du site et des chemins relatifs vers les images du projet. Le générateur applique `base_url` si nécessaire et rejette les protocoles dangereux.

![Emblème de Docara dans un cadre 16:9](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| Paramètre | Valeurs | Fonction |
| --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | Proportions de la zone d’image |
| `fit` | `cover`, `contain` | Rogner pour remplir le cadre ou afficher toute l’image |

```markdown
![Page avec une illustration](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

Le texte de remplacement décrit la fonction de l’image. Une image décorative ne remplace pas un titre ou une consigne. Utilisez le composant [Figure](/fr/components/images-and-files/figure/) pour une légende et des proportions définies.

## Tableaux

Un tableau compare plusieurs éléments selon les mêmes critères. Sur petit écran, le tableau défile dans sa propre zone.

:::example {label="Tableau"}
```markdown
| Fichier | Fonction |
| --- | --- |
| `docara.json` | Configuration du site |
| `section.json` | Configuration d’une section |
| `.page.json` | Configuration d’une page |
```
:::

Utilisez des tableaux pour les paramètres, la compatibilité et les comparaisons courtes. Si les cellules contiennent plusieurs longs paragraphes ou des listes imbriquées, divisez plutôt le contenu en sections.

| Fonction | Compilation complète | Compilation d’une page | Résultat |
| --- | --- | --- | --- |
| Markdown | Toutes les pages sélectionnées | Une route | HTML |
| Vérification des liens | Tout le site | Contexte complet conservé | Aucun lien cassé |
| Navigation | Ordre commun | Même ordre | Mêmes liens |

La première ligne contient les en-têtes et la deuxième les séparateurs. La syntaxe est celle d’un tableau Markdown ordinaire. Une vue de données interactive complexe nécessite un autre contrat.

## Code

Un bloc délimité par trois accents graves produit du `<pre><code>` statique et lisible. La version verrouillée de SIMAI Framework ajoute un en-tête avec le langage, un bouton de copie accessible, la coloration syntaxique et le défilement des lignes longues. Seul le code est copié. Sans dictionnaire pour le langage, le code reste affiché sous forme de texte sûr et lisible. Après le nom du langage, vous pouvez préciser le fichier, la numérotation, les lignes à mettre en évidence, la zone à mettre en avant ou la présentation terminal : `` ```php {title="app.php" highlight="2-3" numbers} ``. Les options et l’inclusion de sources du projet sont décrites dans [Code](/fr/components/code-and-data/code/) et [Code issu d’un fichier](/fr/components/code-and-data/code-from-file/).

Dans un bloc de code ordinaire, les directives s’affichent comme du texte. Vous pouvez ainsi montrer l’appel d’un composant :

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## Notes de bas de page et sources

Une note de bas de page ajoute une précision vérifiable ou une source sans interrompre le texte. Le lecteur peut aller à la note, puis revenir à l’appel de note.

:::example {label="Note de bas de page"}
```markdown
Docara génère une documentation à partir de Markdown.[^source]

[^source]: Guide du projet, version actuelle et adresse de publication.
```
:::

Placez un identifiant court et stable entre `[^` et `]`, par exemple `source`, `api` ou un numéro. Il relie un appel de note à sa définition.

| Élément | Fonction |
| --- | --- |
| `[^source]` | Appel de note dans le texte principal |
| `[^source]: ...` | Texte de la note ou description de la source |
| Adresse de publication | Permet de vérifier l’affirmation |

Une note complète une explication qui doit rester compréhensible par elle-même. Si une affirmation dépend d’une source externe, précisez l’auteur, le titre, la version ou la date et une adresse accessible.

## Quand utiliser un composant ?

Le HTML brut ne peut pas être inséré librement dans la page. Si le Markdown ordinaire ne suffit pas :

1. Ouvrez le [catalogue de composants](/fr/components/).
2. Choisissez un composant au statut `supported`.
3. Copiez l’appel exact depuis sa page de référence.
4. Recompilez et vérifiez le site.

Utilisez [Surface](/fr/components/layout/surface/) pour une bande de contenu mise en forme et [Hero](/fr/components/layout/hero/) pour le bandeau d’accueil. Hero, Showcase et Promo utilisent déjà la présentation commune de Surface. Évitez de les imbriquer dans un autre Surface ou de leur ajouter du CSS, des chemins de modèles ou des fonds indépendants.

Relevez les paramètres dans le catalogue produit par la compilation actuelle et lisez les explications sur la page du composant. Des pages anciennes ou issues d’un autre projet peuvent les décrire autrement. Le modèle général est expliqué dans [Comprendre les composants](/fr/start/component-model/).

## Vérification

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` détecte les liens vers des pages ou ancres introuvables, les `id` HTML dupliqués et les fragments d’URL mal encodés.

## Voir aussi

- [Menu et sections](/fr/authoring/navigation/) : comment une page entre dans le menu.
- [Catalogue de composants](/fr/components/)
- [Codes d’erreur des pages](/fr/reference/errors/content/)
