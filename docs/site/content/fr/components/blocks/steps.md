---
description: Présenter les étapes d’une procédure dans une liste numérotée ou sur une chronologie qui indique la progression.
---

# Étapes

Ce bloc présente une courte séquence d’actions à effectuer dans l’ordre. Une chronologie permet de distinguer les étapes terminées, en cours et à venir. Une liste simple convient à une procédure sans suivi de progression.

Réservez ce bloc aux procédures. Pour énumérer les pages d’une rubrique ou des tâches réalisables dans n’importe quel ordre, utilisez une liste ordinaire ou une [liste de définitions](/fr/authoring/markdown/#listes-de-tâches-et-de-définitions), avec le lien sur la ligne du terme et la description en dessous.

## Exemple

:::example {label="Étapes"}
```markdown
:::steps {current=2}
1. Créez le projet.
2. Ajoutez les pages.
3. Publiez le site.
:::
```
:::

## Syntaxe

```markdown
:::steps
1. Effectuez la première action.
2. Passez à l’action suivante.
3. Terminez la procédure.
:::
```

- Le bloc doit contenir exactement une liste numérotée. Si elle manque ou si vous utilisez un autre type de liste, la génération s’arrête.
- Employez des formulations courtes et cohérentes comme « Créez… » ou « Ajoutez… ». Écrivez les titres d’étape en **gras** plutôt que d’utiliser un titre `###`.
- Pour distinguer les étapes du texte principal, placez-les dans une [bande de contenu](../../layout/surface/).

## Variantes

### Présentation

Avec `layout=timeline`, les étapes suivent une ligne verticale et portent des indicateurs de progression. Avec `layout=list`, elles forment une liste numérotée compacte sans indicateurs.

:::example {label="Liste sans indicateurs"}
```markdown
:::steps {layout=list}
1. Préparez le Markdown.
2. Vérifiez le JSON.
3. Générez le site statique.
:::
```
:::

## États

### Étape en cours

Le paramètre `current` désigne l’étape en cours par son numéro, à partir de `1`. Une coche marque les étapes précédentes comme terminées. Les suivantes sont indiquées comme à venir. Utilisez ce paramètre uniquement pour situer le lecteur dans une procédure en cours. Sans `current`, chaque étape porte simplement son numéro.

:::example {label="Troisième étape en cours"}
```markdown
:::steps {current=3}
1. La structure est prête.
2. Les pages ont été ajoutées.
3. Vérifiez le résultat.
:::
```
:::

## Accessibilité

- Les étapes forment une liste numérotée. Les lecteurs d’écran annoncent le numéro et le texte de chaque étape.
- Quand `current` est défini, `aria-current="step"` signale l’étape en cours aux lecteurs d’écran. La coche des étapes terminées est purement visuelle. Si cette information est importante, précisez-la dans le texte.
- Le repère et le texte occupent des colonnes distinctes pour éviter tout chevauchement lorsque la police est agrandie.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `layout` | `timeline`, `list` | `timeline` | Chronologie avec indicateurs de progression (`timeline`) ou simple liste numérotée (`list`). L’ancien nom `view` est accepté avec un avertissement. |
| `current` | Nombre entier | — | Numéro de l’étape en cours. Les précédentes sont marquées comme terminées. Si le paramètre est omis, aucune étape n’est mise en évidence. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Onglets](../tabs/) pour présenter plusieurs variantes
- [Listes et citations](/fr/authoring/markdown/#listes-et-citations)
- [Bloc dépliable](../details/)
