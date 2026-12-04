---
description: "Placer un avertissement sous le sommaire avec une alerte SIMAI Framework dans la deuxième section de la région outline."
---

# Une note à côté du sommaire

L’avertissement reste visible sous le sommaire, à droite, pendant la lecture. Cet emplacement convient pour rappeler une règle importante.

::::example {src="/fr/demonstrator-results/region-aside/" label="Résultat"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### Source Markdown de la page

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

Cliquez sur « Tester la mise en page adaptative » au-dessus de l’exemple et choisissez un téléphone. La colonne de droite disparaît, et la note avec elle. Pour qu’un avertissement soit visible sur tous les écrans, placez-le dans le corps de la page.

## Fonctionnement

1. La région `outline` correspond à la colonne de droite. Sa première section, `docara.outline`, construit le sommaire à partir des titres de la page.
2. La deuxième section contient une alerte `ui.alert` de SIMAI Framework. Docara vérifie ses paramètres lors de la compilation.
3. L’alerte adopte le thème du site et passe donc en mode sombre avec lui.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## Paramètres

| Paramètre | Effet |
|---|---|
| `type` | Nature de l’alerte (`info`, `success`, `warning`, `danger` ou `clear`) |
| `variant` | Style de l’alerte (`default` pour un fond coloré, `flat` pour un aspect plat, `outlined` pour une bordure) |
| `title` | Titre, limité à 160 caractères |
| `supporting-text` | Texte du message, limité à 500 caractères |
| `closable` | Autorise la fermeture de l’alerte |
| `aria-label` | Nom de l’alerte annoncé par les lecteurs d’écran |

## Voir aussi

- [Un conseil sous le menu](../region-sidebar/)
- [Une alerte dans le corps de la page](../smart-alert/)
- [Composants SIMAI Framework](/fr/components/simai-framework/smart-ui/)
