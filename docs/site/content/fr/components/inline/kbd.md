---
description: "Indiquer une touche ou un raccourci clavier dans une procédure pour les distinguer du texte et du code."
---

# Saisie au clavier

Dans une procédure, utilisez ce composant pour distinguer une touche du reste du texte et du code.

## Exemple

:::example {label="Touche"}
```markdown
Appuyez sur :kbd[Échap] pour fermer la fenêtre.
```
:::

## Syntaxe

```markdown
:kbd[Ctrl]
```

- Indiquez entre crochets le libellé qui figure sur la touche. Il est traité comme du texte brut : le HTML n’est pas interprété et les signes `<` et `>` s’affichent tels quels.
- Une touche vide `:kbd[]` interrompt la génération avec l’erreur `CONTENT_COMPONENT_SLOT_REQUIRED`.

## Variantes

### Raccourcis clavier

Écrivez chaque touche séparément et reliez-les par le signe `+` en texte brut. SIMAI Framework affiche les touches d’un raccourci côte à côte, sans le signe `+`. Pour des touches à enfoncer l’une après l’autre, séparez-les par un mot comme « puis ».

:::example {label="Raccourci clavier"}
```markdown
Ouvrez la recherche avec :kbd[⌘] + :kbd[K], puis appuyez sur :kbd[Entrée].
```
:::

## Accessibilité

- Chaque touche utilise l’élément `<kbd class="sf-kbd">` de SIMAI Framework. Une touche à un seul caractère (`⌘`, `K`) est carrée. Un raccourci regroupe les touches dans un élément `<kbd class="sf-kbd--group">`. Le signe `+` reste présent dans le balisage sous forme d’élément `.sf-kbd-join`. Les lecteurs d’écran peuvent ainsi reconnaître une saisie au clavier.
- Reprenez le mot ou le symbole qui figure sur la touche, par exemple `Échap`, `Entrée` ou `⌘`.
- Pour une commande de menu, un nom de fichier ou du code, utilisez du texte ordinaire ou des accents graves.

## Paramètres

<!-- docara:component-parameters:start -->

Aucun paramètre.

<!-- docara:component-parameters:end -->

L’ajout d’un paramètre, par exemple `:kbd[Échap]{size=1}`, interrompt la génération avec l’erreur `CONTENT_COMPONENT_PROP_UNKNOWN`.

## Voir aussi

- [Badge](../badge/)
- [Code](../../code-and-data/code/)
