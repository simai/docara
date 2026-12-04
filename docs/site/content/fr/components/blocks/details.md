---
description: Placer les précisions facultatives dans un bloc dépliable pour garder les instructions principales bien en vue.
---

# Bloc dépliable

Le bloc dépliable masque une explication jusqu’à ce que le lecteur l’ouvre. Il convient aux précisions et aux réponses aux questions fréquentes. Les instructions principales restent visibles sur la page.

## Exemple

:::example {label="Bloc dépliable"}
```markdown
:::details
## Que se passe-t-il après la génération ?

Docara crée un site statique consultable sans environnement d’exécution côté serveur.
:::
```
:::

## Syntaxe

```markdown
:::details
## Une question courte

Rédigez la réponse sous forme de paragraphes, de listes ou de code.
:::
```

- Commencez le bloc par un titre de niveau `##`, `###` ou `####`. Il sert de libellé au bouton et ne figure pas dans le sommaire.
- Ajoutez au moins un élément de contenu après le titre. La génération s’arrête si le titre ou le contenu manque.

Ce bloc utilise le composant accordéon de SIMAI Framework (`sf-accordion`).

## Variantes

### Présentation

Le paramètre `layout` détermine la présentation du bloc tout en conservant son sens.

:::example {label="Présentation du bloc"}
```markdown
:::details
## Bordure fine

La présentation par défaut convient à la plupart des situations.
:::

:::details {layout=surface}
## Fond coloré

Pour mettre en évidence un bloc isolé.
:::

:::details {layout=lines}
## Lignes de séparation

Pour une série de questions.
:::

:::details {layout=lines}
## Une autre question

Les lignes séparent les blocs adjacents.
:::
```
:::

## États

### Ouvert au chargement

Par défaut, le bloc est fermé. Utilisez `open=true` lorsqu’une précision facultative mérite d’être visible dès l’ouverture de la page.

:::example {label="Bloc ouvert"}
```markdown
:::details {open=true}
## Ouvert par défaut

Le lecteur voit le contenu immédiatement et peut le replier.
:::
```
:::

## Accessibilité

- Le libellé du bloc est un bouton. La touche Tab lui donne le focus. Entrée ou Espace permet de déplier ou de replier le bloc.
- Le bouton est associé au contenu et indique aux lecteurs d’écran si le bloc est ouvert ou fermé (`aria-expanded`).
- La recherche dans la page du navigateur trouve également le texte des blocs repliés et les ouvre automatiquement.
- Gardez les actions obligatoires, les erreurs et les avertissements visibles pour tous les lecteurs.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `open` | `true`, `false` | `false` | Ouvre le bloc dès le chargement de la page. |
| `layout` | `outline`, `surface`, `lines` | `outline` | Bordure fine (`outline`), fond coloré (`surface`) ou lignes de séparation (`lines`). L’ancien nom `view` est accepté avec un avertissement. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Liens entrants](../backlinks/) pour lister les pages qui renvoient à celle-ci
- [Alerte](../alert/) pour un message qui doit rester visible
- [Onglets](../tabs/) pour présenter plusieurs variantes
