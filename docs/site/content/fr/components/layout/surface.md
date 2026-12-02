---
description: Regrouper du Markdown sur un bandeau de la largeur du texte ou de toute la région, avec une couleur de fond, une image décorative et un voile.
---

# Bandeau

Le bandeau applique un fond à un groupe de paragraphes, à une grille de cartes ou à un composant du projet. Il peut suivre la largeur du texte ou s’étendre jusqu’aux bords de sa région tout en gardant son texte aligné avec le reste de la page.

La [bannière d’accueil](../hero/), `showcase` et `promo` ont déjà leur propre habillage. Placez-les directement dans la page.

## Exemple

:::example {label="Bandeau pleine largeur"}
```markdown
:::surface {width=full tone=muted padding=lg}
## Un alignement continu

Le texte du bandeau reste aligné avec les paragraphes qui l’entourent.
:::
```
:::

## Syntaxe

```markdown
:::surface {width=full tone=muted}
## Titre

Du Markdown ordinaire : paragraphes, listes ou grille de cartes.
:::
```

- Utilisez du Markdown ordinaire et les blocs autorisés en imbrication, comme les grilles, les cartes, les étapes et les composants du projet déclarés intégrables.
- La génération refuse un bandeau dans un autre bandeau ou autour d’une bannière d’accueil, d’un bloc `showcase` ou d’un bloc `promo`.
- Vous pouvez placer une grille de cartes dans un bandeau.

## Variantes

### Largeur

`width=content` limite le bandeau à la largeur du texte. `width=full` occupe toute la région disponible, jusqu’aux bords de la fenêtre sur une page de présentation ou de la colonne principale dans la documentation. Le menu latéral et le sommaire restent dégagés.

`content_width` règle la largeur du contenu intérieur. Avec `container`, le texte reste aligné sur le reste de la page. Avec `full`, il dispose de toute la largeur du bandeau.

### Tonalité et espacement

`tone` règle le fond : normal, discret, accentué ou contrasté.
`padding` règle les marges intérieures. Avec `content_width=container`, seules les marges supérieure et inférieure changent. Les marges latérales suivent celles du texte principal.

:::example {label="Bandeau accentué de la largeur du texte"}
```markdown
:::surface {width=content tone=accent padding=md}
## Mise en valeur

Un bandeau de la largeur du texte avec un fond accentué.
:::
```
:::

### Fond décoratif

`background_image` utilise une image du répertoire `assets/` du projet. Réglez son ajustement et sa position avec `background_fit`, `background_x` et
`background_y`. Pour garder le texte lisible, éclaircissez ou assombrissez l’image avec `overlay` et
`overlay_strength`.

:::example {label="Image de fond assombrie"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## La documentation comme produit

Le texte reste au premier plan.
:::
```
:::

### Intégrer un composant du projet

Un bandeau accepte les composants du projet déclarés intégrables via `content.embeddable`. Comme ces composants ne s’affichent pas dans l’aperçu interactif d’un exemple, vous trouverez ci-dessous le bandeau en fonctionnement suivi de son code.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"fr","title":"Configurateur local","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"fr","title":"Configurateur local","base_price":2500,"team_price":4500,"business_price":8000,"currency":"€"}
:::
:::::
``````

## États

### Contrôles à la génération

| Erreur de configuration | Résultat |
| --- | --- |
| Bandeau dans un bandeau ou autour d’une bannière d’accueil, de `showcase` ou de `promo` | Imbrication refusée |
| Image à une adresse externe ou `data:`, chemin hors du projet ou lien symbolique | Chemin refusé |
| `background_x`, `background_y` ou `background_fit` sans `background_image` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay_strength` sans `overlay` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| Paramètre inconnu, classe ou style CSS | Erreur de paramètres |

## Accessibilité

- L’image de fond est décorative. Son texte alternatif est vide et elle reste masquée pour les lecteurs d’écran.
- Le voile ne reçoit ni le focus ni les clics. Le texte et les liens restent accessibles dans l’ordre du document.
- Choisissez une intensité qui préserve la lisibilité du texte en thème clair comme en thème sombre.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | Largeur du texte avec `content`, toute la largeur disponible avec `full`. |
| `content_width` | `container`, `full` | `container` | Largeur du contenu intérieur, limitée au conteneur ou étendue à tout le bandeau. |
| `background_image` | chaîne | — | Image de fond du bandeau. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Ajustement de l’image aux dimensions du bandeau. |
| `background_x` | `left`, `center`, `right` | `center` | Position horizontale du fond. |
| `background_y` | `top`, `center`, `bottom` | `center` | Position verticale du fond. |
| `overlay` | `none`, `light`, `dark` | `none` | Voile clair ou sombre appliqué à l’image de fond. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensité du voile. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | Marges intérieures du bandeau. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | Fond normal, discret, accentué ou contrasté. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Bannière d’accueil](../hero/)
- [Grille](../grid/) et [carte](../card/)
- [Blocs de page de présentation](../landing-blocks/)
- [Étapes](../../blocks/steps/) pour présenter une séquence dans un bandeau
