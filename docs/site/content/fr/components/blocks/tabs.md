---
description: Présenter plusieurs variantes dans des onglets que le lecteur peut parcourir à la souris ou au clavier.
---

# Onglets

Les onglets regroupent plusieurs variantes dans un même bloc, par exemple des commandes pour différents systèmes, des méthodes d’installation ou du code en plusieurs langages. Le lecteur passe de l’une à l’autre sans quitter la page.

## Exemple

:::example {label="Onglets"}
````markdown
:::tabs {sync=install default="Archive"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### Archive

Téléchargez l’archive et extrayez-la dans un répertoire vide.

### Résultat

Le site généré apparaît dans le répertoire de sortie.
:::
````
:::

## Syntaxe

```markdown
:::tabs
### Premier onglet

Contenu du premier onglet.

### Deuxième onglet

Contenu du deuxième onglet.
:::
```

- Chaque onglet commence par un titre `###` qui lui sert de libellé. Limitez ce libellé à un ou deux mots.
- Prévoyez au moins deux onglets et du contenu dans chacun. Vous pouvez y placer du texte, des listes, des liens ou du code en Markdown ordinaire.

Ce bloc utilise les onglets Smart de SIMAI Framework (`sf-tabs`) dans leur variante soulignée. Chaque titre devient un onglet et le contenu qui le suit forme le panneau associé.

## Choisir l’onglet ouvert

Par défaut, le premier onglet est ouvert. Pour en sélectionner un autre, indiquez dans `default` son libellé ou son nom, obtenu en mettant le libellé en minuscules et en remplaçant les espaces et les signes de ponctuation par des traits d’union.

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

Si aucun onglet ne correspond, la génération s’arrête avec l’erreur `MARKDOWN_TABS_DEFAULT_NOT_FOUND` et indique les noms des onglets du bloc.

## Synchroniser les onglets

Le paramètre `sync` donne un nom au groupe. Les blocs qui partagent ce nom changent d’onglet ensemble. Le choix est mémorisé pour les pages suivantes. Un lecteur qui sélectionne Linux au début du guide retrouvera cet onglet sur les pages suivantes.

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- Le nom peut contenir jusqu’à 32 caractères parmi les lettres latines minuscules, les chiffres et le trait d’union.
- La correspondance se fait par nom. Deux blocs peuvent proposer des onglets différents ou dans un autre ordre. Les onglets portant le même nom se synchronisent.
- Le choix est enregistré dans le navigateur du lecteur (`localStorage`). En l’absence de choix enregistré, le bloc utilise l’onglet prévu dans le Markdown.

## Variantes

Par défaut, les onglets sont soulignés (`variant=underline`). La variante `variant=pills` utilise un sélecteur arrondi de SIMAI Framework. Sur une page d’accueil ou de présentation, il permet par exemple de choisir quelle démonstration afficher.

Un onglet peut contenir un exemple, du code, une image ou une alerte. Dans ce cas, délimitez le bloc d’onglets par `::::tabs` et `::::` pour que les trois deux-points `:::` du bloc imbriqué ne le ferment pas. Un exemple masqué se charge à l’ouverture de son onglet.

::::tabs {variant=pills}
### Bouton

:::example {label=Bouton}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Enregistrer</span></button>
```
:::

### Texte

:::example {label=Texte}
```markdown
**Terminé.** Le site a été généré et vérifié.
```
:::
::::

Voici le code source du bloc.

~~~markdown
::::tabs {variant=pills}
### Bouton

:::example {label=Bouton}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Enregistrer</span></button>
```
:::

### Texte

:::example {label=Texte}
```markdown
**Terminé.** Le site a été généré et vérifié.
```
:::
::::
~~~

## États

### Onglet sélectionné

À l’ouverture de la page, le premier onglet ou celui indiqué dans `default` est sélectionné. Pour des onglets synchronisés, le choix mémorisé du lecteur s’applique. Le contenu sélectionné est visible avant le chargement des scripts. Placez donc les informations essentielles en premier.

## Accessibilité

- Les onglets forment une liste (`tablist`). Tab place le focus sur l’onglet sélectionné, les flèches gauche et droite changent d’onglet. Début et Fin sélectionnent le premier et le dernier.
- Chaque onglet est associé à son panneau et les lecteurs d’écran annoncent l’onglet sélectionné.
- Si les scripts sont désactivés, les contenus s’affichent à la suite, chacun précédé de son libellé.
- Pour une procédure, le lecteur doit pouvoir suivre toutes les [étapes](../steps/). Évitez de les répartir entre plusieurs onglets.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `sync` | Chaîne | — | Nom du groupe. Les blocs du même groupe changent d’onglet ensemble et le choix est conservé d’une page à l’autre. |
| `default` | Chaîne | — | Onglet ouvert au chargement, désigné par son libellé ou son nom (libellé en minuscules avec des traits d’union à la place des espaces et de la ponctuation). |
| `variant` | `underline`, `pills` | `underline` | Onglets soulignés ou sélecteur arrondi. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Étapes](../steps/) pour une suite d’actions
- [Code](../../code-and-data/code/) pour insérer du code dans les onglets
- [Exemple interactif](../example/) pour afficher le résultat et son code source
