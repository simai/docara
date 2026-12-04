---
description: Afficher une formule TeX dans le texte ou sur sa propre ligne, avec un libellé pour les lecteurs d’écran.
---

# Formule mathématique

Ce bloc affiche une formule écrite en TeX. Utilisez-le pour une expression courte ou une formule autonome. Pour un développement long, répartissez les étapes entre plusieurs blocs et intercalez vos explications.

## Exemple

:::example {label="Formule"}
```markdown
:::math {label="Théorème de Pythagore"}
a^2 + b^2 = c^2
:::
```
:::

## Syntaxe

```markdown
:::math {label="Aire d’un disque"}
S = \pi r^2
:::
```

- Écrivez uniquement la formule TeX, sans les délimiteurs `$`.
- Un bloc vide interrompt la génération avec l’erreur `MARKDOWN_MATH_SOURCE_REQUIRED`.

Docara conserve la source TeX dans la page sans l’interpréter à la génération. Le navigateur affiche la formule avec KaTeX. Cette bibliothèque est fournie avec Docara et chargée uniquement sur les pages contenant des formules. Aucune connexion externe n’est nécessaire.

## Variantes

### Affichage

Avec `display=block`, la formule occupe sa propre ligne. Avec `display=inline`, elle s’intègre au texte.

:::example {label="Formule dans le texte et formule en bloc"}
```markdown
:::math {display=inline label="Théorème de Pythagore"}
a^2 + b^2 = c^2
:::

:::math {display=block label="Intégrale de zéro à l’infini"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## États

### Sans JavaScript

Si les scripts sont désactivés, la source TeX s’affiche dans une police à chasse fixe.

## Accessibilité

- L’élément porte le rôle `math`. Son nom accessible provient de `label` et est annoncé par les lecteurs d’écran.
- Le libellé exprime le sens de la formule, par exemple « Théorème de Pythagore », plutôt qu’une simple lecture des symboles.
- Sans `label`, le nom est générique (« Formule mathématique » sur la page française). Donnez à chaque formule un libellé qui lui est propre.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` affiche la formule sur sa propre ligne et `inline` l’insère dans le texte. |
| `label` | chaîne | `Mathematical formula` | Description de la formule pour les lecteurs d’écran. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Diagramme](../diagram/)
- [Code](../code/)
