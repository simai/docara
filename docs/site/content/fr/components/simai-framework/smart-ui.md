---
title: "Composants ui.* de SIMAI Framework"
description: "Insérer des composants Smart de SIMAI Framework dans Markdown et les autoriser dans le fichier de verrouillage du site : bouton, alerte, badge, étiquette, infobulle, avatar, barre de progression, carte de lien et bouton de copie."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# Composants ui.* de SIMAI Framework

Les composants Smart `ui.*` fournissent des éléments d’interface de SIMAI Framework, notamment des boutons, des alertes et des champs de saisie. En Markdown, insérez un bloc `:::ui.nom` et indiquez ses paramètres en JSON. Docara vérifie leur conformité à la description du composant lors de la génération. Dans le navigateur, le composant se comporte comme dans les autres produits qui utilisent SIMAI Framework.

Le choix entre un bloc Docara et un composant Smart dépend du comportement attendu.

- Un composant Docara classique, comme le [bloc d’alerte](/fr/components/blocks/alert/) `:::alert`, accepte du texte Markdown et convient à la plupart des pages.
- Un composant Smart accepte les paramètres définis par le Framework. Utilisez-le pour afficher, par exemple, un bouton qui indique un chargement ou une alerte avec un titre et un texte explicatif.

## Autoriser les composants sur le site

Un site peut utiliser les composants Smart énumérés dans la section `manifests` du fichier `simai-framework.lock.json`, situé à côté de `docara.json`. Pour chacun, ce fichier fixe le fournisseur, sa révision exacte et la somme de contrôle de la description du composant. Il précise aussi les restrictions applicables au site statique.

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init` crée ce fichier. Une mise à jour de Docara le laisse intact. Lors de la génération, Docara compare les sommes de contrôle aux descriptions des composants livrées avec l’outil. La génération s’arrête si le composant est absent du fichier ou si sa description ne correspond pas. Comme pour un nouveau projet, le fichier de ce site autorise `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` et `ui.button-copy`. Pour connaître les champs disponibles, consultez le [fichier de verrouillage du Framework](/fr/reference/framework-lock/).

## Bouton ui.button

```markdown
:::ui.button
{"preset":"primary","text":"Continuer","aria-label":"Poursuivre la configuration"}
:::
```

Résultat :

:::ui.button
{"preset":"primary","text":"Continuer","aria-label":"Poursuivre la configuration"}
:::

`preset` sélectionne une apparence prédéfinie parmi `primary`, `secondary`, `tonal_on_surface`, `outline`, `outline_on_surface`, `link`, `link_on_surface` et `on_surface`. Les autres paramètres sont présentés ci-dessous.

| Paramètre | Valeur |
| --- | --- |
| `text` | Libellé du bouton, limité à 120 caractères |
| `aria-label` | Nom annoncé par les lecteurs d’écran, limité à 120 caractères |
| `size` | `1/3`, `1/2`, `1`, `2` ou `3` |
| `loading` | Avec `true`, le bouton indique qu’un chargement est en cours |
| `disabled` | Avec `true`, le bouton est désactivé |
| `native-type` | `button`, `submit` ou `reset` |

:::ui.button
{"preset":"outline","text":"Enregistrement","loading":true,"disabled":true,"native-type":"button","aria-label":"Enregistrement en cours"}
:::

`ui.button` déclenche une action dans l’interface. Pour ouvrir une autre page, utilisez un [lien en forme de bouton](/fr/components/inline/button/) `:button[...]` ou le [bloc cta](/fr/components/layout/landing-blocks/).

## Alerte ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"Vérification des paramètres à la génération","supporting-text":"Un paramètre inconnu ou une valeur incorrecte arrête la génération avant la publication.","closable":false,"aria-label":"Vérification des paramètres à la génération"}
:::
```

Résultat :

:::ui.alert
{"type":"info","variant":"default","title":"Vérification des paramètres à la génération","supporting-text":"Un paramètre inconnu ou une valeur incorrecte arrête la génération avant la publication.","closable":false,"aria-label":"Vérification des paramètres à la génération"}
:::

| Paramètre | Valeur |
| --- | --- |
| `type` | `clear`, `info`, `warning` ou `danger` |
| `variant` | `default`, `flat` ou `outlined` |
| `title` | Titre, limité à 160 caractères |
| `supporting-text` | Texte explicatif, limité à 500 caractères |
| `closable` | Seule la valeur `false` est autorisée. L’alerte reste affichée sur le site statique. |
| `aria-label` | Nom annoncé par les lecteurs d’écran |

:::ui.alert
{"type":"warning","variant":"outlined","title":"Vérifiez l’adresse du catalogue","supporting-text":"Dans les adresses externes, indiquez un commit précis plutôt qu’une branche.","closable":false,"aria-label":"Vérifiez l’adresse du catalogue"}
:::

Le fichier de verrouillage interdit `type=success` et `closable=true` car le site statique ne gère pas ces comportements. Si vous indiquez l’une de ces valeurs, la génération s’arrête avec l’erreur `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`. Docara attribue automatiquement l’identifiant `id`.

## Badge ui.badge

Un badge indique un état, une catégorie ou un nombre.

```markdown
:::ui.badge
{"text":"Payé","status":"success"}
:::
```

Résultat :

:::ui.badge
{"text":"Payé","status":"success"}
:::

| Paramètre | Valeur |
| --- | --- |
| `text` | Libellé, limité à 80 caractères |
| `status` | Signification du badge parmi `info`, `success`, `warning` et `error` |
| `appearance` | `tonal` (par défaut), `outline` ou `main`. Réservez `main` aux compteurs dont le statut est `error`. |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary` ou `on-surface` |
| `size` | `1/3` (par défaut), `1/2` ou `1` |
| `line` | Hauteur de ligne parmi `1/2`, `1`, `2` et `text`. Permet d’insérer le badge sans modifier la hauteur de la ligne de texte ou de tableau. |
| `activity` | État d’une tâche parmi `running`, `waiting`, `done`, `stopped`, `failed`, `paused` et `queued`. Le badge choisit l’icône et le libellé dans la langue de la page. |
| `icon`, `icon-position` | Nom de l’icône et position, `start` ou `end` |
| `icon-only` | Avec `true`, seule l’icône est visible. Le libellé reste accessible aux lecteurs d’écran. |
| `tight` | Avec `true`, réduit les marges intérieures dans les espaces étroits |
| `aria-label` | Nom annoncé par les lecteurs d’écran, limité à 120 caractères |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

Pour placer un badge dans une phrase, utilisez le [badge en ligne de Docara](/fr/components/inline/badge/) `:badge[...]`.

## Étiquette ui.tag

L’étiquette identifie un contenu en quelques mots. Avec `checkbox`, elle permet de filtrer les éléments. Un clic la sélectionne, un second clic la désélectionne.

```markdown
:::ui.tag
{"text":"Composants","kind":"checkbox","count":"12"}
:::
```

Résultat :

:::ui.tag
{"text":"Composants","kind":"checkbox","count":"12"}
:::

| Paramètre | Valeur |
| --- | --- |
| `text` | Libellé, limité à 80 caractères |
| `kind` | `default` (par défaut) pour une simple étiquette, `checkbox` pour un filtre à cocher |
| `status` | `info`, `success`, `warning` ou `error` |
| `appearance` | `default`, `outline` ou `ghost` |
| `size` | `1/3`, `1/2` (par défaut), `1`, `2` ou `3` |
| `height` | `low`, `default`, `high` ou `highest` |
| `inline` | Avec `true`, affiche l’étiquette sur la même ligne qu’un autre élément |
| `count` | Nombre après le libellé, par exemple `12` ou `99+` |
| `disabled` | Avec `true`, désactive l’étiquette |
| `aria-label` | Nom annoncé par les lecteurs d’écran |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

Docara refuse les étiquettes munies d’une croix de suppression ou d’un menu, car le site statique ne peut pas traiter ces actions.

## Infobulle ui.tooltip

Le composant affiche la bulle du Framework avec un texte court, une deuxième ligne et un raccourci clavier. Ici, la bulle est présentée seule, sans l’élément qu’elle accompagne habituellement.

```markdown
:::ui.tooltip
{"text":"Copier l’adresse","shortcut":"mod+c","arrow":"top-center"}
:::
```

Résultat :

:::ui.tooltip
{"text":"Copier l’adresse","shortcut":"mod+c","arrow":"top-center"}
:::

| Paramètre | Valeur |
| --- | --- |
| `text` | Texte principal, limité à 160 caractères |
| `supporting-text` | Deuxième ligne, limitée à 300 caractères |
| `shortcut` | Raccourci clavier, par exemple `mod+c` ou `shift+/` |
| `appearance` | `dark` (par défaut) ou `light` |
| `arrow` | Position de la pointe parmi `none` (par défaut), `top-center`, `bottom-center`, `inline-start`, `inline-end`, `bottom-inline-start` et `bottom-inline-end` |

Toutes les infobulles de SIMAI Framework ont la même taille. Si vous indiquez `size`, Docara arrête la génération avec l’erreur `FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"Brouillon","supporting-text":"Vous seul pouvez voir cette page.","appearance":"light","arrow":"inline-start"}
:::

## Avatar ui.avatar

Un avatar représente une personne ou une organisation par ses initiales ou une icône. Un indicateur peut apparaître dans un coin.

```markdown
:::ui.avatar
{"heading":"Anne Martin","hue":"auto","status":"online"}
:::
```

Résultat :

:::ui.avatar
{"heading":"Anne Martin","hue":"auto","status":"online"}
:::

| Paramètre | Valeur |
| --- | --- |
| `heading` | Nom qui fournit les initiales et le libellé annoncé par les lecteurs d’écran |
| `text` | Initiales personnalisées, limitées à 8 caractères |
| `icon` | Icône à la place des initiales, par exemple pour un robot ou un service |
| `size` | `1/4`, `1/3`, `1/2`, `1` (par défaut), `2` ou `3` |
| `shape` | `circle` (par défaut) pour une personne, `square` pour une organisation, un projet ou un groupe |
| `hue` | Couleur des initiales. Utilisez `auto` pour la déduire du nom, ou indiquez une couleur comme `red`, `teal` ou `indigo`. |
| `status` | Indicateur dans un coin parmi `online`, `away`, `offline`, `company`, `verified` et `none` |
| `badge-count`, `badge-dot` | Compteur ou point sur l’avatar |
| `line` | Hauteur de ligne parmi `1/2`, `1` et `2` lorsque l’avatar accompagne du texte |
| `aria-label` | Nom annoncé par les lecteurs d’écran |

:::ui.avatar
{"heading":"Équipe de documentation","shape":"square","hue":"indigo","status":"verified"}
:::

## Barre de progression ui.progress-bar

La barre indique l’avancement d’une tâche ou la part utilisée d’une capacité connue, comme l’espace disque.

```markdown
:::ui.progress-bar
{"value":40,"label":"Chargement","text-position":"top"}
:::
```

Résultat :

:::ui.progress-bar
{"value":40,"label":"Chargement","text-position":"top"}
:::

| Paramètre | Valeur |
| --- | --- |
| `value` | Pourcentage réalisé, de 0 à 100 |
| `label` | Libellé décrivant l’opération en cours |
| `value-text` | Valeur à annoncer aux lecteurs d’écran, par exemple « 3 fichiers sur 8 » |
| `text-position` | Position du pourcentage. Avec `none` (par défaut), il est masqué. Avec `top`, il apparaît au-dessus de la barre, avec `inline-end`, en fin de ligne. |
| `status` | Couleur. Sans valeur, la barre reprend la couleur principale du thème. Autres valeurs possibles : `neutral`, `info`, `success`, `warning` ou `error`. |
| `warning-at`, `error-at` | Seuils en pourcentage à partir desquels la barre indique un avertissement ou une erreur |
| `indeterminate` | Anime un segment lorsque l’opération est en cours mais que le volume total est encore inconnu |
| `paused` | Indique que l’opération est en pause |
| `meter` | Mesure la part utilisée d’une capacité, par exemple un quota ou un disque |
| `inline` | Place une petite barre en fin de ligne, par exemple dans une cellule de tableau. À utiliser avec `meter`. |
| `size` | `1/3`, `1/2`, `1` (par défaut), `2` ou `3` |
| `aria-label` | Nom annoncé par les lecteurs d’écran |

:::ui.progress-bar
{"value":83,"label":"Disque","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"Préparation","indeterminate":true}
:::

## Carte de lien ui.reference-link

La carte rend un lien plus visible dans la page. Elle associe un titre, une courte annotation et une icône indiquant le type de lien.

```markdown
:::ui.reference-link
{"label":"Modèle de composants","href":"/fr/start/component-model/","text":"Premiers pas"}
:::
```

Résultat :

:::ui.reference-link
{"label":"Modèle de composants","href":"/fr/start/component-model/","text":"Premiers pas"}
:::

| Paramètre | Valeur |
| --- | --- |
| `label` | Titre du lien |
| `href` | Destination sur le site (`/…`, `./…`, `#…`) ou adresse externe en `https://…` |
| `text` | Courte annotation à côté du titre, par exemple une rubrique, une source ou un numéro |
| `appearance` | `card` (par défaut) pour une carte distincte, `inline` pour un lien dans le texte, `plain` pour un lien sur sa propre ligne |
| `icon` | Icône avant le titre. En son absence, la carte affiche une flèche. |
| `target` | `_self` (par défaut) ou `_blank` pour ouvrir un nouvel onglet |
| `state` | Avec `missing`, la page a été supprimée. Avec `forbidden`, l’accès est refusé. Le lien est inactif dans les deux cas. |
| `disabled` | Désactive le lien |
| `size`, `line` | Taille du champ de formulaire ou hauteur de ligne parmi `1/2`, `1` et `2`, par exemple dans une cellule de tableau |
| `aria-label` | Nom annoncé par les lecteurs d’écran |

:::ui.reference-link
{"label":"Ancienne page","state":"missing"}
:::

## Bouton de copie ui.button-copy

Le bouton copie une valeur ou le texte d’un élément de la page. Il affiche brièvement une coche et annonce le résultat aux lecteurs d’écran.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"Copier la commande"}
:::
```

Résultat :

:::ui.button-copy
{"value":"composer require simai/docara","label":"Copier la commande"}
:::

| Paramètre | Valeur |
| --- | --- |
| `value` | Texte à copier |
| `target` | Identifiant `#id` d’un élément dont le texte ou la valeur du champ sera copié. Utilisez ce paramètre à la place de `value`. |
| `text` | Libellé visible. Sans libellé, seule l’icône apparaît. |
| `label` | Libellé annoncé par les lecteurs d’écran, par exemple « Copier la commande ». Par défaut, il indique « Copier ». |
| `size` | `1/3`, `1/2`, `1` (par défaut), `2` ou `3` |
| `appearance` | `ghost` (par défaut), `outline`, `tonal` ou `plain`. Avec `plain`, seule l’icône apparaît, sans fond. |
| `icon`, `success-icon` | Icône avant le clic (`content_copy`) et après une copie réussie (`check`) |
| `success-text`, `error-text` | Messages personnalisés de réussite et d’erreur |
| `duration` | Durée d’affichage du résultat en millisecondes, par défaut 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"Copier le lien","icon":"link","appearance":"tonal"}
:::

## Autres composants

- Docara fournit aussi `ui.input`, `ui.checkbox`, `ui.dropdown` et `ui.list-item` (uniquement en version texte au sein de `ui.dropdown`). Les composants propres au site les utilisent, par exemple pour générer une commande d’installation dans les [exemples d’extensions](/fr/examples/extensions/). Vous pouvez les appeler directement en Markdown si le fichier de verrouillage du site les autorise.
- Les [onglets de Docara](/fr/components/blocks/tabs/) intègrent les onglets du Framework (`sf-tabs`). Docara n’accepte pas l’appel direct à `ui.tabs`. En attendant la prise en charge de `ui.dataview`, utilisez un [tableau Markdown](/fr/authoring/markdown/#tableaux).

Pour afficher les composants disponibles sur votre site, exécutez `php vendor/bin/docara atlas --json`. Pour obtenir les détails d’un composant, utilisez `php vendor/bin/docara inspect smart ui.button --json`. La rubrique [Composants Smart de Docara](/fr/development/smart-components/) explique leur fonctionnement et la création de vos propres composants.

## Erreurs

Un appel incorrect interrompt la génération. Voici les erreurs les plus fréquentes.

| Code | Cause |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Les paramètres ne forment pas un JSON valide |
| `FRAMEWORK_PROP_UNKNOWN` | Le composant ne reconnaît pas ce paramètre |
| `FRAMEWORK_PROP_ENUM_INVALID` | La valeur ne figure pas parmi les valeurs autorisées |
| `FRAMEWORK_PROP_MANAGED` | Docara définit elle-même ce paramètre, par exemple `id` |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | Le fichier de verrouillage interdit cette valeur sur le site statique |

Consultez le [catalogue des erreurs de contenu](/fr/reference/errors/content/) pour retrouver les causes de chaque erreur et les corrections possibles.
