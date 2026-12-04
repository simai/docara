---
description: Insérer un bouton SIMAI Framework dans le texte et définir son libellé et son apparence directement en Markdown avec ui.button.
---

# Insérer un bouton dans le texte

Trois lignes de Markdown suffisent pour insérer un bouton aux couleurs de SIMAI Framework, sans écrire de HTML.

::::example {src="/fr/demonstrator-results/smart-button/" label="Résultat"}
### Source Markdown de la page

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## Fonctionnement

1. `:::ui.button` insère le bouton de SIMAI Framework.
2. `text` définit son libellé. Le préréglage `preset` détermine son apparence et fournit les autres paramètres.
3. Le bouton n’ouvre aucune page par défaut. Pour diriger le lecteur vers une autre page, utilisez le [lien en forme de bouton de Docara](/fr/components/inline/button/).

## Réglages

| Paramètre | Effet |
|---|---|
| `text` | Libellé du bouton, limité à 120 caractères |
| `preset` | Apparence prédéfinie parmi `primary`, `secondary`, `outline`, `link` et leurs variantes `_on_surface` |
| `size` | Taille parmi `1/3`, `1/2`, `1`, `2` et `3` |
| `disabled` | Désactive le bouton |
| `aria-label` | Nom du bouton annoncé par les lecteurs d’écran |

## Voir aussi

- [En-tête avec bouton d’action](../region-header/)
- [Insérer une alerte dans le texte](../smart-alert/)
- [Composants SIMAI Framework](/fr/components/simai-framework/smart-ui/)
