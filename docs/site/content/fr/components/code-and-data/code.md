---
description: Afficher du code dans Docara avec un nom de fichier, la coloration syntaxique, la numérotation des lignes, le surlignage, les modifications, le mode terminal, la copie et le retour à la ligne.
---

# Code

Docara présente tout extrait délimité par trois accents graves comme un bloc de code, qu’il s’agisse de HTML, de PHP, de JSON, d’une commande, d’une configuration ou de texte brut. Le bloc conserve les espaces et les sauts de ligne, colore la syntaxe et permet de copier le contenu sans l’exécuter.

## Exemple

:::example {label="Bloc de code"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## Syntaxe

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo 'Terminé';
```
~~~

- Indiquez le langage juste après les accents graves d’ouverture. Il détermine la coloration syntaxique et apparaît dans l’en-tête. En son absence, l’en-tête affiche `Code`.
- Placez les paramètres entre accolades après le langage, dans l’ordre de votre choix. Un paramètre sans valeur, tel que `numbers`, active l’option.
- La numérotation commence à 1 à la première ligne du bloc. Un numéro qui dépasse le nombre de lignes ou une plage inversée interrompt la génération avec l’erreur `MARKDOWN_CODE_RANGE_INVALID`.

La syntaxe reprend des conventions courantes. Comme dans MkDocs Material, les paramètres suivent le nom du langage, ici entre accolades. Comme dans VitePress, un commentaire `[!code ++]` signale une modification et la notation courte `` ```js{1,4-6} `` surligne des lignes.

Le bloc utilise le composant de coloration syntaxique de SIMAI Framework (`sf-highlight`).

## Variantes

### Surligner et numéroter les lignes

`highlight` surligne des lignes et `numbers` les numérote. Vous pouvez choisir le premier numéro pour reprendre, par exemple, celui du fichier source avec `numbers=42`.

:::example {label="Lignes numérotées et surlignées"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo 'Terminé';
```
````
:::

### Modifications du code

Pour marquer un ajout ou une suppression, terminez la ligne par un commentaire dans la syntaxe du langage, par exemple `// [!code ++]`, `# [!code --]` ou `<!-- [!code ++] -->`. Docara retire le marqueur du code affiché.

| Marqueur | Signification |
| --- | --- |
| `[!code ++]` | Ligne ajoutée |
| `[!code --]` | Ligne supprimée |
| `[!code focus]` | Ligne mise en avant |
| `[!code highlight]` | Ligne surlignée |

:::example {label="Ajout et suppression d’une ligne"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

Pour afficher le marqueur lui-même, doublez le point d’exclamation. Ainsi `[!!code ++]` s’affiche sous la forme `[!code ++]`. Dans un bloc `markdown`, les marqueurs restent tels quels pour permettre de montrer la syntaxe.

### Mise en avant

`focus` met en avant les lignes indiquées et atténue les autres. Survolez le bloc ou placez-y le focus au clavier pour que toutes les lignes retrouvent leur contraste habituel.

:::example {label="Mettre une ligne en avant"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### Terminal

`layout=terminal` présente le bloc comme une fenêtre de terminal. Une ligne commençant par `$ ` contient une commande. L’invite `$` s’affiche séparément et est exclue de la copie. Les autres lignes correspondent à la sortie des commandes.

:::example {label="Commandes et sortie du terminal"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## États

### Retour à la ligne

Par défaut, les longues lignes défilent horizontalement dans le bloc sans élargir la page. Le bouton de retour à la ligne modifie leur affichage tout en préservant le texte source, l’indentation et le contenu copié. Le navigateur mémorise ce choix et l’applique à tous les blocs de code de la page.

Utilisez `code.wrap` pour désactiver ce bouton à l’échelle du site, d’une section ou d’une page.

```json
{
  "code": {
    "wrap": false
  }
}
```

### Copie

Le bouton « Copier » place dans le presse-papiers le code à réutiliser.

- Les numéros de ligne, les signes « + » et « − » et les marqueurs `[!code …]` sont exclus.
- Les lignes supprimées sont omises pour obtenir le code après modification.
- Dans un terminal, seules les commandes sont copiées, sans invite `$` ni sortie.

## Accessibilité

- La touche Tab permet d’atteindre les boutons de copie et de retour à la ligne. Un contour indique le focus lors de la navigation au clavier.
- Les lignes ajoutées portent le signe « + » sur fond vert, les lignes supprimées le signe « − » sur fond rouge. Les lecteurs d’écran annoncent « ajouté » ou « supprimé » avant la ligne. Les clés `code.added` et `code.removed` de `lang.json` permettent de personnaliser ces annonces.
- Gardez les mots de passe, jetons et autres secrets hors des exemples. Si le lecteur doit exécuter le code, précisez l’environnement requis et le résultat attendu.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `title` | chaîne | — | Légende au-dessus du code, par exemple le nom du fichier. Par défaut, le langage est affiché. |
| `highlight` | chaîne | — | Numéros ou plages de lignes à surligner, séparés par des virgules, par exemple `1,4-6`. |
| `numbers` | chaîne | `false` | Affiche les numéros de ligne. Accepte `true` ou le numéro de départ. |
| `focus` | chaîne | — | Lignes à mettre en avant, avec la même syntaxe que `highlight`. Les autres sont atténuées. |
| `layout` | `default`, `terminal` | `default` | `terminal` présente les commandes dans une fenêtre de terminal avec l’invite `$`. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Code issu d’un fichier](../code-from-file/) pour afficher un extrait avec les mêmes options
- [Code en Markdown](/fr/authoring/markdown/#code)
- [Exemple interactif](../../blocks/example/)
