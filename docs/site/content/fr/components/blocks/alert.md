---
description: Mettre en évidence un conseil, un avertissement ou un message d’erreur au fil du texte.
---

# Alerte

Une alerte attire l’attention du lecteur sur un conseil, un résultat, un avertissement ou une erreur.

## Exemple

:::example {label="Alerte"}
```markdown
:::alert {type=info}
#### Bon à savoir

Vous pouvez poursuivre normalement.
:::
```
:::

## Syntaxe

```markdown
:::alert {type=warning}
#### Titre court décrivant la situation

Expliquez ce qui s’est passé et indiquez la prochaine action.
:::
```

- La première ligne peut contenir un titre de niveau `##` à `#####` qui résume la situation.
- Faites suivre le titre d’une explication ou de l’action à effectuer. Une alerte sans contenu interrompt la génération.
- Vous pouvez omettre le titre pour une annonce d’une ou deux lignes concernant toute la page.

Ce bloc utilise le composant d’alerte de SIMAI Framework (`sf-alert`).

## Variantes

### Type

Le paramètre `type` exprime le sens du message et détermine sa couleur et son icône.

:::example {label="Types d’alerte"}
```markdown
:::alert {type=clear}
#### Pour information

Aucune action n’est requise.
:::

:::alert {type=info}
#### Bon à savoir

Vous pouvez poursuivre normalement.
:::

:::alert {type=success}
#### Vérification réussie

La vérification du site généré a réussi.
:::

:::alert {type=warning}
#### Attention

Vérifiez les paramètres avant de publier.
:::

:::alert {type=danger}
#### Correction nécessaire

La configuration a échoué à la validation.
:::
```
:::

### Sans titre

Placez une annonce courte et sans titre en tête de page pour signaler une version de documentation, une date limite ou un changement important qui concerne toute la page.

:::example {label="Alerte sans titre"}
```markdown
:::alert {type=warning variant=flat}
Cette version ne reçoit plus de correctifs de sécurité.
:::
```
:::

L’ancien bloc `:::banner` produit toujours le même résultat. La commande `docara validate page` suggère de le remplacer par une alerte sans titre (`MARKDOWN_PARAMETER_DEPRECATED`).

### Présentation

Le paramètre `variant` ajuste l’intensité visuelle du message tout en conservant sa signification.

:::example {label="Présentation de l’alerte"}
```markdown
:::alert {type=info variant=default}
#### Avec fond

Convient à la plupart des alertes.
:::

:::alert {type=info variant=flat}
#### Sans ombre

Pour un message discret.
:::

:::alert {type=info variant=outlined}
#### Avec bordure

Pour attirer l’attention plus légèrement.
:::
```
:::

## Accessibilité

- L’alerte est une région `status` nommée d’après son titre. Les lecteurs d’écran l’annoncent comme un bloc distinct. Une alerte de type `danger` sans titre a le rôle `alert` et est annoncée immédiatement.
- L’icône et le titre complètent la couleur pour indiquer le type de message. Employez des titres explicites comme « Attention » ou « Correction nécessaire ».
- Évitez d’enchaîner les alertes, car le lecteur risque de ne plus les remarquer.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Description |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | Sens du message. Utilisez `clear` pour un message neutre, `info` pour une information, `success` pour un succès, `warning` pour un avertissement et `danger` pour un danger ou une erreur. |
| `variant` | `default`, `flat`, `outlined` | `default` | Présentation avec fond (`default`), sans ombre (`flat`) ou avec bordure (`outlined`). |

<!-- docara:component-parameters:end -->

## Voir aussi

- [Bloc dépliable](../details/) pour une explication complémentaire
- [Composants ui.* de SIMAI Framework](../../simai-framework/smart-ui/) pour l’alerte `ui.alert`
