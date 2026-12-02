---
description: "Présenter un lien vers une page ou un fichier sous forme de bouton et choisir son aspect, sa couleur, sa taille et son icône."
---

# Lien en forme de bouton

Ce bouton met en évidence un lien vers l’étape suivante, une autre page ou un fichier. Il s’agit d’un lien ordinaire présenté sous forme de bouton, qui fonctionne même sans script.

## Exemple

:::example {label="Lien en forme de bouton"}
```markdown
:button[Voir les composants]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## Syntaxe

```markdown
:button[Ouvrir le guide]{href=/fr/start/}
```

- Placez le libellé entre crochets et les paramètres entre accolades. L’adresse `href` est obligatoire. Si elle manque, la génération s’arrête.
- Indiquez un chemin du site, une ancre ou une URL en `https://`. La génération refuse les adresses dangereuses.

Ce composant utilise le bouton de SIMAI Framework (`sf-button`).

## Variantes

### Aspect

`variant` règle l’importance visuelle de l’action, du bouton principal à fond plein au simple lien.

:::example {label="Aspect du bouton"}
```markdown
:button[Fond plein]{href=../../../ variant=default}
:button[Fond teinté]{href=../../../ variant=tonal}
:button[Contour]{href=../../ variant=outline}
:button[Lien]{href=../../../ variant=link}
```
:::

### Couleur

`scheme` applique la couleur primaire, la couleur secondaire ou celle du texte de la page.

:::example {label="Couleurs du bouton"}
```markdown
:button[Primaire]{href=../../../ scheme=primary}
:button[Secondaire]{href=../../../ scheme=secondary}
:button[Couleur du texte]{href=../../../ variant=outline scheme=on-surface}
```
:::

### Taille et icône

`size` définit la taille. Passez le nom d’une icône Material Symbols à `icon` pour l’ajouter au bouton.

:::example {label="Tailles et icône"}
```markdown
:button[Compact]{href=../../../ size=1/2}
:button[Standard]{href=../../../ size=1 icon=arrow_forward}
:button[Grand]{href=../../../ size=2}
```
:::

## Accessibilité

- Le bouton est un lien `<a>`. Utilisez Tab pour le sélectionner et Entrée pour l’ouvrir.
- Les lecteurs d’écran annoncent le texte du bouton et ignorent son icône décorative. Décrivez l’action, par exemple « Télécharger l’archive ».
- Réservez le bouton à fond plein à l’action principale de l’écran. Pour les autres actions, utilisez un contour ou l’apparence d’un lien.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `href` (obligatoire) | chaîne | — | Destination du bouton : chemin du site, ancre ou adresse en `https://`. |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | `default` applique un fond plein, `tonal` un fond teinté, `outline` un contour et `link` l’aspect d’un lien. L’ancien nom `type` est accepté avec un avertissement. |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | Couleur primaire, secondaire ou identique à celle du texte. |
| `size` | `1/2`, `1`, `2` | `1` | Taille du bouton. |
| `icon` | chaîne | — | Nom de l’icône Material Symbols affichée après le libellé. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Badge](../badge/) pour afficher un libellé statique
- [Composants ui.* de SIMAI Framework](../../simai-framework/smart-ui/) pour le bouton `ui.button`
- [Liens et images](/fr/authoring/markdown/#liens-et-images)
