---
description: "Ajouter un badge dans le texte pour indiquer un état, une version ou une catégorie. Choisir son aspect, sa couleur et sa taille."
---

# Badge

Un badge signale un état, une version ou une catégorie dans une ligne de texte. Utilisez-le pour mettre en évidence un ou deux mots.

## Exemple

:::example {label="Badge"}
```markdown
Le composant est prêt :badge[Nouveau]{variant=tonal scheme=primary size=1}
```
:::

## Syntaxe

```markdown
:badge[Libellé]{scheme=success}
```

- Placez le libellé entre crochets et les paramètres entre accolades. Tous les paramètres sont facultatifs.
- Insérez un badge dans un paragraphe, un élément de liste, une cellule de tableau ou un titre.
- Un paragraphe composé uniquement de badges forme une rangée. Les badges passent à la ligne en conservant un espacement régulier.

Ce composant utilise le badge de SIMAI Framework (`sf-badge`).

## Variantes

### Aspect

`variant` détermine le contraste du badge avec le texte environnant.

:::example {label="Aspect du badge"}
```markdown
:badge[Fond plein]{variant=main size=1}
:badge[Fond teinté]{variant=tonal size=1}
:badge[Contour]{variant=outline size=1}
```
:::

### Couleur

`scheme` sélectionne une couleur dans la palette de SIMAI Framework : primaire, secondaire, tertiaire, neutre ou associée à un état.

:::example {label="Couleurs du badge"}
```markdown
:badge[Primaire]{scheme=primary size=1}
:badge[Secondaire]{scheme=secondary size=1}
:badge[Tertiaire]{scheme=tertiary size=1}
:badge[Neutre]{scheme=neutral size=1}
:badge[Information]{scheme=info size=1}
:badge[Succès]{scheme=success size=1}
:badge[Avertissement]{scheme=warning size=1}
:badge[Erreur]{scheme=danger size=1}
:badge[Sur la surface]{variant=main scheme=on-surface size=1}
```
:::

### Taille

`size` correspond à un échelon de l’échelle de tailles de SIMAI Framework. Par défaut, le badge reste petit pour s’intégrer à la ligne de texte.

:::example {label="Tailles du badge"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### Nom et valeur

`value` ajoute une valeur au libellé, par exemple la version après le nom d’un paquet. Un filet vertical de la hauteur du texte sépare les deux. Le badge tient sur une ligne : si le nom est trop long, il se termine par des points de suspension et la valeur reste lisible en entier. Sans `value`, seul le libellé apparaît.

:::example {label="Badge avec nom et valeur"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[État de la génération]{value=Terminé scheme=success size=1}
```
:::

Entourez de guillemets toute valeur contenant une espace, par exemple `value="1.19.1 beta"`. Une valeur vide interrompt la génération. Le badge est statique et un clic ne copie aucun texte.

## Accessibilité

- Les lecteurs d’écran lisent le badge dans le fil du texte. Choisissez un libellé compréhensible sans sa couleur.
- Accompagnez la couleur d’une indication explicite, par exemple le mot « Erreur » sur un fond rouge.
- Le badge ne réagit pas aux clics. Pour naviguer vers une autre page, utilisez un [lien en forme de bouton](../button/).

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | Aspect du badge. `main` applique un fond plein, `tonal` un fond teinté et `outline` un contour seul. L’ancien nom `type` est accepté avec un avertissement. |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | Couleur de la palette SIMAI Framework : primaire, secondaire, tertiaire, neutre ou associée à un état. |
| `size` | `1/3`, `1/2`, `1` | `1/3` | Taille du badge. |
| `value` | chaîne | — | Valeur affichée après le nom et séparée par un filet, par exemple la version d’un paquet. Une valeur vide provoque une erreur. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Lien en forme de bouton](../button/)
- [Icône](../icon/)
- [Saisie au clavier](../kbd/)
