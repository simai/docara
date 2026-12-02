---
description: Indiquez le nom, le format, la taille et la somme de contrôle d’un fichier avant son téléchargement.
---

# Téléchargement

Ce bloc propose un bouton de téléchargement accompagné du nom, du format, de la taille et, si nécessaire, de la somme de contrôle du fichier.

## Exemple

:::example {label="Téléchargement"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 Ko"}
[Télécharger le logo Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Syntaxe

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4,8 Mo"}
[Télécharger l’archive](../../../files/archive.zip)
:::
```

- Le bloc doit contenir exactement un lien Markdown vers le fichier. Si le lien manque, la génération s’arrête.
- Le texte du lien sert de libellé au bouton. Précisez l’action et le fichier concerné.
- Tous les paramètres sont facultatifs. Si vous les omettez, seul le bouton de téléchargement s’affiche.

## Variantes

### Informations sur le fichier

Les valeurs de `title`, `format`, `file_size` et `checksum` s’affichent à côté du bouton. Vérifiez-les avant de les indiquer.

:::example {label="Avec somme de contrôle"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 Ko" checksum="SHA-256: 061e…fa90"}
[Télécharger et vérifier](../../../assets/docara-mark.svg)
:::
```
:::

### Action

`action=download` propose d’enregistrer le fichier. Avec `action=open`, le navigateur l’ouvre directement, ce qui est pratique pour les PDF et les images.

:::example {label="Ouvrir dans le navigateur"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[Ouvrir le logo Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Accessibilité

- Le bouton est un lien. La touche Tab permet de l’atteindre et la touche Entrée de l’activer.
- Le lecteur d’écran annonce le texte du lien. Un libellé comme « Télécharger l’archive de la documentation » indique quel fichier le lecteur va télécharger.
- Le format et la taille figurent en toutes lettres à côté du bouton. Le lecteur connaît ainsi les caractéristiques du fichier avant de cliquer.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Rôle |
| --- | --- | --- | --- |
| `title` | chaîne | — | Nom du fichier affiché. L’ancien nom `name` est accepté avec un avertissement. |
| `format` | chaîne | — | Format du fichier, par exemple `PDF` ou `ZIP`. |
| `file_size` | chaîne | — | Taille du fichier, par exemple `2 Mo`. L’ancien nom `size` est accepté avec un avertissement. |
| `checksum` | chaîne | — | Somme de contrôle permettant de vérifier le fichier. |
| `action` | `download`, `open` | `download` | `download` télécharge le fichier. `open` l’ouvre dans le navigateur. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Lien sous forme de bouton](../../inline/button/) — lien sans informations sur le fichier
- [Illustration](../figure/)
- [Liens et images](/fr/authoring/markdown/#liens-et-images)
