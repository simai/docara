---
description: Ouvrir une page de présentation avec une bannière pleine largeur associant titre, description, actions et image ou effet de fond.
---

# Bannière d’accueil

La bannière présente en quelques mots l’intérêt d’une page ou d’un produit et propose la prochaine action. Elle ouvre une page de présentation et s’utilise une seule fois, en dehors du corps de l’article. Elle occupe automatiquement toute la largeur de la fenêtre et gère son propre fond, sans
[bandeau](../surface/) supplémentaire.

## Exemple

:::example {label="Bannière d’accueil"}
```markdown
:::hero
# Une documentation facile à rédiger et à lire

Docara transforme le Markdown et les paramètres JSON validés en un site statique rapide.

[Ouvrir le guide de démarrage rapide](../../../start/)

![Page de documentation et ses composants](../../../assets/hero-split.webp)
:::
```
:::

## Syntaxe

```markdown
:::hero
# Un titre court

Une ou deux phrases pour expliquer l’intérêt de la page.

[Action principale](/fr/start/)

![Description de l’image](/assets/hero.webp)
:::
```

- Commencez le bloc par un seul titre `#`, suivi d’un ou deux paragraphes.
- Ajoutez ensuite jusqu’à deux liens d’action, puis une image, dans cet ordre.
- La bannière n’accepte pas de blocs Docara ni de composants Smart imbriqués. La génération refuse également un bandeau autour d’elle, car elle gère déjà sa largeur et son fond.

Sans image ni effet de fond, la bannière utilise un fond discret avec des touches de couleur translucides. Elle suit automatiquement le thème clair ou sombre.

## Variantes

### Disposition

Avec `layout=split`, le texte et l’image se partagent deux colonnes sur écran large.
Utilisez `centered` pour centrer l’ensemble ou `compact` pour une introduction courte sans image.

:::example {label="Disposition centrée ou compacte"}
```markdown
:::hero {layout=centered}
# Commencez avec un répertoire vide

Une commande crée la structure du site et permet de la vérifier.

[Ouvrir le guide de démarrage rapide](../../../start/)
:::

:::hero {layout=compact}
# Une brève introduction

La variante compacte convient aux pages intérieures sans image.
:::
```
:::

### Côté de l’image

Sur écran large, `side=left` place l’image ou l’effet à gauche du texte. Par défaut, il s’affiche à droite. Ce réglage s’applique uniquement avec `layout=split`. Le texte vient toujours en premier dans le document et les lecteurs d’écran le lisent d’abord. Sur téléphone, l’image se place sous le texte.

### Hauteur

`padding` règle les marges intérieures en haut et en bas. La valeur par défaut est `lg` pour `compact` et `xl` pour les autres dispositions.

| Valeur | Marges supérieure et inférieure |
| --- | --- |
| `lg` | Palier 3 de SIMAI Framework : 16 px sur écran étroit, 24 px à partir de 960 px |
| `xl` | Palier 4 de SIMAI Framework : 24 px sur écran étroit, 32 px à partir de 960 px |
| `2xl` | Espacement progressif selon la largeur de la fenêtre : 48 px jusqu’à 400 px de large et jusqu’à 112 px à partir de 1 470 px |

Avec `2xl`, la bannière gagne en hauteur sans CSS supplémentaire. La marge inférieure suffit à accueillir le bouton de pause de l’effet sans agrandir davantage le bloc.

:::example {label="Bannière haute"}
```markdown
:::hero {layout=centered padding=2xl}
# Une documentation agréable à lire

Les marges de cette grande bannière augmentent avec la largeur de la fenêtre.

[Ouvrir le guide de démarrage rapide](../../../start/)
:::
```
:::

### Image

`media` définit le rôle de l’image.

| Valeur | Rôle |
| --- | --- |
| `auto` | Image facultative, placée à côté du texte |
| `side` | Une image porteuse d’information, à côté du texte et avec un texte alternatif. Requiert `layout=split`. |
| `background` | Une image décorative en arrière-plan, avec un texte alternatif vide `![](…)` |
| `none` | Aucune image |

Pour une image de fond, utilisez la syntaxe Markdown habituelle à la fin du bloc. Placez le fichier dans le répertoire `assets/` du projet. La génération refuse les adresses externes et les chemins hors du projet. Pour régler la position du fond et l’intensité du voile, utilisez
`background_fit`, `background_x`, `background_y`, `overlay` et
`overlay_strength`. Ces paramètres nécessitent `media=background`.

:::example {label="Image à côté du texte"}
```markdown
:::hero {layout=split media=side}
# Une commande pour générer votre documentation

Le texte occupe la gauche et l’image la droite. Son texte alternatif décrit l’information qu’elle apporte.

[Démarrage rapide](/fr/start/quick-start/)

![Page de documentation avec menu latéral et sommaire](/assets/hero-side.webp)
:::
```
:::

:::example {label="Image de fond"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# Une documentation simple à gérer

Le voile sombre assure la lisibilité du texte.

![](/assets/hero-backdrop.webp)
:::
```
:::

### Effet de fond

À la place d’une image de fond, la bannière peut afficher une animation du catalogue d’effets SIMAI. Configurez le catalogue une fois dans `docara.json` et choisissez l’animation avec `effect`. Ce paramètre est incompatible avec `media=background`.

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# Une documentation agréable à lire

L’effet s’anime derrière le texte sans gêner la lecture.
:::
```

Si vous indiquez explicitement `layout=split` sans fournir d’image, l’effet prend sa place dans la seconde moitié de la bannière. Le texte conserve le fond habituel et l’effet passe en dessous sur écran étroit. Si vous omettez `layout` et indiquez `media=none`, l’effet couvre tout le fond du bloc.

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# Une documentation à partir de fichiers

Le site est généré à partir du Markdown et de paramètres vérifiables.

[Commencer](/fr/start/)
:::
```

Pour configurer le catalogue, choisir une animation et connaître les règles Content-Security-Policy à appliquer chez votre hébergeur, consultez la page
[Effets de fond](../effects/).

## États

### Pause et réduction des animations

Lorsque l’effet est animé, un bouton de pause apparaît dans la marge inférieure. Si le système du lecteur demande une réduction des animations, l’effet affiche une image fixe.

## Accessibilité

- Le titre de la bannière est le titre principal de la page, son unique `<h1>`.
- Les liens d’action sont des liens ordinaires, accessibles avec Tab et Entrée. Utilisez un libellé explicite comme « Ouvrir le guide de démarrage rapide ».
- Une image informative (`side`) doit avoir un texte alternatif. Sans lui, la génération s’arrête. Une image de fond est décorative et son texte alternatif reste vide.
- Le voile (`overlay`) assure le contraste entre le texte et l’image. Vérifiez la lisibilité en thème clair et en thème sombre.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | Disposition de la bannière. Avec `split`, texte et image sont côte à côte. Avec `centered`, tout est centré. Avec `compact`, le bloc est moins haut. L’ancien nom `variant` est accepté avec un avertissement. |
| `padding` | `lg`, `xl`, `2xl` | — | Marges intérieures en haut et en bas. |
| `media` | `auto`, `side`, `background`, `none` | `auto` | Position de l’image : selon la disposition (`auto`), à côté du texte (`side`), en fond (`background`) ou aucune image (`none`). |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | Ajustement de l’image de fond aux dimensions du bloc. |
| `background_x` | `left`, `center`, `right` | `center` | Position horizontale de l’image de fond. |
| `background_y` | `top`, `center`, `bottom` | `center` | Position verticale de l’image de fond. |
| `overlay` | `light`, `dark` | `dark` | Voile clair ou sombre qui améliore la lisibilité du texte. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | Intensité du voile. |
| `effect` | chaîne | — | Nom de l’effet de fond SIMAI Framework. |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | Thème de l’effet : celui de la page, toujours sombre ou toujours clair. |
| `effect_settings` | chaîne | — | Paramètres de l’effet au format JSON. |
| `effect_data` | chaîne | — | Chemin du fichier de données JSON de l’effet depuis le répertoire du site. |
| `side` | `left`, `right` | `right` | Côté de l’image ou de l’effet sur écran large avec `layout=split`. Le texte précède toujours l’image dans le document et la surplombe sur téléphone. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Effets de fond](../effects/)
- [Blocs de page de présentation](../landing-blocks/)
- [Bandeau](../surface/)
- [Alerte](../../blocks/alert/) pour insérer une annonce dans un article
