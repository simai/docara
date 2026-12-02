---
description: Afficher un extrait de fichier à jour en sélectionnant des lignes, une région nommée ou deux lignes repères.
---

# Code issu d’un fichier

Ce bloc inclut un extrait de fichier sans recopier le code dans le Markdown. Docara lit le fichier à la génération, de sorte que le code publié correspond à l’état de la source à cet instant.

## Exemple

:::example {label="Code issu d’un fichier"}
```markdown
:::code {src="../../../../snippets/install.fr.php" lines="1-8"}
:::
```
:::

## Syntaxe

```markdown
:::code {src="../../../../snippets/install.fr.php" lines="1-8"}
:::
```

- Laissez le bloc vide. Le code provient du fichier désigné par `src`. Le chemin est relatif au dossier de la page et doit rester dans le projet.
- Le nom du fichier détermine le langage et la légende. Vous pouvez les préciser avec `lang` et `title`.
- Choisissez l’extrait avec une seule méthode parmi `lines`, `region` ou le couple `start_after` et `end_before`. En combiner deux interrompt la génération avec l’erreur `MARKDOWN_CODE_OPTIONS_CONFLICT`.
- `highlight`, `numbers`, `focus` et `layout` fonctionnent comme dans un [bloc de code ordinaire](../code/).

## Variantes

### Lignes du fichier

`lines` accepte un numéro comme `4` ou une plage comme `4-12`. La première ligne porte le numéro 1. Si la borne supérieure dépasse la dernière ligne du fichier, l’extrait s’arrête à celle-ci.

### Région du fichier

Délimitez la région dans le fichier avec des commentaires adaptés au langage, par exemple `// #region build` et `// #endregion build`. Les formes `# region build` et `<!-- #region build -->` sont également acceptées. Les lignes de délimitation restent masquées.

:::example {label="Région build avec les numéros du fichier"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

Avec `numbers`, les numéros correspondent aux lignes du fichier source. `highlight` compte à partir du début de l’extrait. `dedent=true` retire l’indentation commune à toutes les lignes affichées.

### Entre deux lignes repères

Si le fichier ne définit aucune région, sélectionnez l’extrait à l’aide du texte qui le précède et le suit. Les lignes contenant `start_after` ou `end_before` sont exclues.

:::example {label="Entre deux lignes repères"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## États

### Vérification à la génération

Docara vérifie le fichier et interrompt la génération dans les cas suivants.

- Le chemin est absolu ou sort de la racine du projet.
- Le fichier est introuvable, ou le chemin désigne un dossier ou un lien symbolique.
- Le fichier dépasse 1 Mio ou son encodage diffère de UTF-8.
- La plage `lines` est mal formée, ses bornes sont inversées ou son début dépasse la dernière ligne du fichier.
- La région `region` ou l’un des repères `start_after` et `end_before` est introuvable.

Consultez le [catalogue des erreurs de contenu](/fr/reference/errors/content/) pour connaître les codes et les corrections possibles.

## Accessibilité

- Le bloc offre les mêmes commandes de copie et de retour à la ligne et les mêmes marqueurs de modification qu’un bloc de code ordinaire.
- La légende affiche par défaut le nom du fichier. Pour un extrait, précisez la partie concernée, par exemple `title="install.php, installation"`.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `src` (obligatoire) | chaîne | — | Chemin du fichier du projet d’où provient le code. |
| `lang` | chaîne | `text` | Langage utilisé pour la coloration syntaxique. |
| `lines` | chaîne | — | Plage de lignes du fichier, par exemple `10-24`. |
| `title` | chaîne | — | Légende au-dessus du code. Par défaut, Docara affiche le nom du fichier. |
| `highlight` | chaîne | — | Numéros ou plages de lignes à surligner, séparés par des virgules. |
| `numbers` | chaîne | `false` | Affiche les numéros de ligne. Accepte `true` ou le numéro de départ. |
| `focus` | chaîne | — | Lignes à mettre en avant. Les autres sont atténuées. |
| `layout` | `default`, `terminal` | `default` | `terminal` présente le bloc comme une fenêtre de terminal. |
| `region` | chaîne | — | Nom d’une région délimitée par les commentaires `#region` et `#endregion` dans le fichier. |
| `start_after` | chaîne | — | Texte repère. L’extrait commence à la ligne suivante. |
| `end_before` | chaîne | — | Texte repère. L’extrait s’arrête juste avant cette ligne. |
| `dedent` | `true`, `false` | `false` | Retire l’indentation commune à toutes les lignes de l’extrait. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Code](../code/)
- [Exemple interactif](../../blocks/example/) pour partager un exemple du projet
- [Fichiers du projet](/fr/start/project-files/)
