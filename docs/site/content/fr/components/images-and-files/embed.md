---
description: Intégrez une vidéo, une carte ou un autre contenu externe dans un cadre adaptatif qui se charge à la demande du lecteur.
---

# Contenu intégré

Ce bloc affiche une vidéo, une carte ou un autre contenu de confiance dans un cadre aux proportions fixes. Le site externe reçoit sa première requête lorsque le lecteur demande à charger le contenu.

## Exemple

:::example {label="Vidéo intégrée"}
```markdown
:::embed {provider=video label="Démonstration externe"}
[Afficher la démonstration](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## Syntaxe

```markdown
:::embed {provider=map ratio=4/3 label="Carte interactive"}
[Afficher la carte](https://www.openstreetmap.org/export/embed.html)
:::
```

- Placez un seul lien Markdown dans le bloc. Son adresse désigne le contenu à intégrer et son texte sert de libellé au bouton de chargement.
- Docara vérifie l’adresse lors de la génération. Si elle est interdite, la génération s’arrête avec l’erreur `MARKDOWN_EMBED_ORIGIN_FORBIDDEN`.

## Variantes

### Fournisseur

`provider` détermine les adresses autorisées.

| `provider` | Adresses autorisées |
| --- | --- |
| `generic` | Uniquement un chemin à partir de la racine du même site, par exemple `/demo/widget/`. |
| `video` | Uniquement en `https` sur `youtube.com`, `www.youtube.com`, `youtube-nocookie.com`, `www.youtube-nocookie.com` ou `player.vimeo.com`. |
| `map` | Uniquement en `https` sur `openstreetmap.org` ou `www.openstreetmap.org`. |
| `external` | Toute adresse en `https`, à condition d’utiliser `consent=required`. |

:::example {label="Carte et widget externe"}
```markdown
:::embed {provider=map ratio=4/3 label="Carte interactive"}
[Afficher la carte](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="Widget externe"}
[Afficher le widget externe](https://example.com/)
:::
```
:::

### Proportions

`ratio` fixe les proportions du cadre. La page réserve d’emblée l’espace nécessaire, ce qui évite un décalage à l’affichage du contenu.

## États

### Avant le consentement

Avec `consent=required`, un bouton de chargement occupe l’emplacement du contenu. Lorsque le lecteur active le bouton, le cadre s’y charge.

### Chargement immédiat

Avec `consent=none`, le contenu se charge à l’ouverture de la page. Cette option est réservée aux adresses du même site. Les vidéos, les cartes et les widgets externes attendent toujours une action du lecteur.

## Accessibilité

- Avant le chargement, le lecteur peut atteindre le bouton avec la touche Tab. Son libellé reprend le texte du lien.
- Renseignez toujours `label`. Ce libellé donne un nom au cadre pour les lecteurs d’écran, même s’il n’apparaît pas à l’écran.
- Le cadre est isolé. Le site intégré ne peut pas accéder à la page de documentation.

## Paramètres

<!-- docara:component-parameters:start -->

| Paramètre | Valeurs | Par défaut | Rôle |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | Type de contenu intégré. `generic` désigne une page, `video` une vidéo, `map` une carte et `external` un service externe. |
| `id` | chaîne | — | Identifiant du bloc, utilisable dans un lien sous la forme `#id`. Accepte les lettres latines, les chiffres, le point, le trait d’union et le trait de soulignement. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Rapport entre la largeur et la hauteur du cadre. |
| `label` | chaîne | `Embedded content` | Nom du contenu intégré pour les lecteurs d’écran. L’ancien nom `title` est accepté avec un avertissement. |
| `consent` | `required`, `none` | `required` | Avec `required`, le chargement attend le consentement du lecteur. Avec `none`, il est immédiat. |

<!-- docara:component-parameters:end -->

## Voir aussi

- [HTML isolé](../../code-and-data/html/)
- [Illustration](../figure/)
- [Sécurité](/fr/reference/security-and-errors/)
