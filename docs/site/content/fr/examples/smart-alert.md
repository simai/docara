---
description: Insérer une alerte SIMAI Framework au milieu d’une page en définissant les paramètres de ui.alert directement en Markdown.
---

# Insérer une alerte dans le texte

Une alerte attire l’attention sur une information au fil de la lecture. Ici, elle rappelle qu’en mode test, aucun montant ne sera débité. Elle s’écrit en Markdown, sans HTML.

::::example {src="/fr/demonstrator-results/smart-alert/" label="Résultat"}
### Source Markdown de la page

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## Fonctionnement

1. `:::ui.alert` insère le composant d’alerte de SIMAI Framework.
2. La ligne suivante contient les paramètres au format JSON. Docara les vérifie lors de la génération et s’arrête si un paramètre est inconnu ou si sa valeur est incorrecte.
3. L’alerte reprend le thème du site.

## Réglages

| Paramètre | Effet |
|---|---|
| `type` | Type d’alerte parmi `info`, `success`, `warning`, `danger` et `clear` |
| `variant` | Apparence parmi `default`, `flat` et `outlined` |
| `title` | Titre, limité à 160 caractères |
| `supporting-text` | Texte, limité à 500 caractères |
| `closable` | Autorise le lecteur à fermer l’alerte |
| `aria-label` | Nom de l’alerte annoncé par les lecteurs d’écran |

Pour une simple note sans SIMAI Framework, utilisez le [bloc d’alerte de Docara](/fr/components/blocks/alert/).

## Voir aussi

- [Note à côté du sommaire](../region-aside/)
- [Insérer un bouton dans le texte](../smart-button/)
- [Composants SIMAI Framework](/fr/components/simai-framework/smart-ui/)
