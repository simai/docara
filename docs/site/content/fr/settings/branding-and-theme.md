---
description: Configurez le logo, le nom, le sous-titre, l’icône et la mention de Docara. Déclinez une couleur principale en thèmes clair et sombre et réglez le flou et les arrondis.
tags: [logo, favicon, identité, thème, couleur, couleurs]
---

# Identité visuelle et thème

L’identité visuelle comprend le logo, le nom affiché, un sous-titre facultatif et l’icône du site. Les fichiers appartiennent au projet et sont préservés lors des mises à jour de Docara. Le composant Smart `docara.brand` affiche la marque dans l’en-tête sans demander de HTML, de chemin de modèle ni de classe CSS dans la configuration. Le thème détermine les couleurs du site et leur déclinaison claire ou sombre.

## Fichiers de l’identité visuelle

Placez les images dans le répertoire `assets` à la racine :

```text
assets/
  logo.svg
  favicon.ico
```

Utilisez des chemins relatifs, sans `..`, barre oblique inverse ni `/` initial. Les fichiers doivent être réels, sans lien symbolique. Pour un SVG, définissez `viewBox` afin que l’image s’adapte aux petits écrans.

Les formats SVG, PNG, JPG, WebP et ICO sont admis jusqu’à 2 Mio. Avant d’effacer la compilation précédente, Docara rejette les liens symboliques, les chemins sous un répertoire réservé ou de sortie et les logos sombres sans logo principal. L’icône du site accepte SVG, PNG et ICO.

## Configuration dans docara.json

Voici une configuration minimale complète avec une identité visuelle :

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "content_root": "content/fr",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "fr",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` est le nom du produit et le nom accessible du lien vers l’accueil. Il reste obligatoire même lorsque le logo seul est affiché. `branding.logo` peut servir pour les deux thèmes. Ajoutez `logo_dark` si vous avez une image propre aux fonds sombres.

`branding.mode` règle la disposition des éléments :

| Valeur | Éléments affichés | Usage |
| --- | --- | --- |
| `compact` | Logo et nom sur une ligne | Recommandé pour la documentation |
| `full` | Logo, nom et sous-titre facultatif | Lorsque le sous-titre apporte une information |
| `logo` | Logo seul | Pour une marque reconnaissable. `title` reste disponible pour les lecteurs d’écran. |
| `text` | Nom et sous-titre facultatif, sans logo | En l’absence de symbole graphique |

En mode `logo`, seule l’image apparaît dans l’en-tête. `title` donne son nom accessible au lien vers l’accueil. Le logo est rendu avec `<img>` ; `logo_dark` peut fournir une image différente pour le thème sombre.

Sur téléphone, un logo large avec du texte peut manquer de place à côté de la recherche, des langues et des préférences. En mode `logo`, indiquez dans `branding.logo_icon` un symbole sans texte, par exemple l’emblème carré du produit. Sous 456 px, il remplace le logo dans les deux thèmes. Sans `logo_icon`, le logo rétrécit pour éviter les boutons. Sous 360 px, le lien du dépôt disparaît de l’en-tête pour laisser de la place aux autres commandes.

`branding.label` ajoute une courte deuxième ligne, par exemple « Documentation » ou « API », dans les modes `full` et `text`. Utilisez-la si elle apporte une information. `branding.size` accepte `small`, `medium` ou `large` et redimensionne l’ensemble selon l’échelle de SIMAI Framework. Le logo mesure alors 24, 32 ou 40 px de haut et conserve ses proportions. Un nom long reste sur une ligne et se termine par des points de suspension sans déplacer les boutons de l’en-tête.

Exemple avec le logo seul :

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` est une région de la mise en page. Par défaut, elle accueille la section système `docara.header`, qui appelle le composant Smart `docara.brand`. Celui-ci reçoit l’objet `branding` déjà validé. Le fichier JSON de l’auteur peut ainsi se passer de HTML et de chemin vers un modèle de logo.

## Sélecteur de langue

Sur les sites multilingues, le sélecteur apparaît dans l’en-tête et, sur téléphone, dans le panneau latéral. Le champ `header.language.trigger` de `docara.json` définit le contenu du bouton :

| Valeur | Contenu du bouton |
| --- | --- |
| `code` | Icône, code de la langue actuelle et flèche. Valeur par défaut. |
| `icon` | Icône seule dans un bouton carré, comme celui des préférences. |
| `name` | Icône et nom de la langue dans sa propre écriture, par exemple « Français » ou « English », avec l’apparence d’un lien. |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

`code` et `icon` ont une largeur fixe pour que l’en-tête reste en place au chargement. `name` prend la largeur du nom. Dans un en-tête étroit, `code` se réduit au code de langue. `icon` et `name` conservent leur contenu.

## Identité visuelle d’une section

Dans `content/api/section.json`, vous pouvez changer le sous-titre d’un répertoire et de ses descendants :

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "Référence de l’API",
    "mode": "full"
  }
}
```

Les autres champs sont hérités de `docara.json`. Pour les remplacer dans leur ensemble, commencez l’objet par `"$reset": true`, puis donnez les nouvelles valeurs. Consultez [Héritage et réinitialisation](/fr/settings/levels-and-inheritance/#exemples-d-héritage-et-de-réinitialisation).

## Mention « Créé avec Docara »

En bas du menu de gauche, Docara affiche une mention accompagnée de son logo de 14 px de haut. Le libellé dépend de la langue disponible : en anglais, il indique « Made with ». L’ensemble renvoie vers <https://docara.io/> dans le même onglet. Le nom accessible et l’infobulle donnent la mention complète avec le nom du produit.

Le logo est un SVG intégré : un carré gris, un anneau clair et des lettres dans la couleur de la mention (`on-surface-variant`). Il convient aux deux thèmes. Au survol, le contraste des lettres augmente et le carré devient rouge.

La mention reste en bas du panneau, séparée par un filet. Comme le menu défile indépendamment, elle reste visible. Dans le panneau de navigation mobile, elle apparaît en dessous de l’arborescence. Les pages sans menu gauche, par exemple les pages de présentation, ne l’affichent pas.

Pour supprimer la mention sur tout le site, ajoutez ce réglage dans `docara.json` :

```json
{
  "branding": {"credit": false}
}
```

La mention et son filet disparaissent. `credit` vaut `true` par défaut et se règle uniquement au niveau du site. Dans `section.json` ou `*.page.json`, il provoque `BRANDING_CREDIT_SITE_ONLY`. Le lecteur ne peut pas le modifier dans ses préférences.

## Thème, densité, flou et arrondis

La branche `settings` est héritée. `section.json` et `<page>.page.json` peuvent en remplacer les valeurs. Seules les valeurs suivantes sont admises :

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme` : `system`, `light` ou `dark`. Définit le thème de la première visite. Le choix du lecteur dans ses [préférences](/fr/settings/reader-preferences/) est prioritaire.
- `settings.density` : `normal` (valeur par défaut) ou `compact`. En mode compact, les boutons, champs, menus et tableaux et leurs espacements internes diminuent d’un cran sur l’échelle de SIMAI Framework. Davantage de données tiennent à l’écran. Docara pose `data-sf-density="compact"` à la racine et la densité s’applique même sans scripts. Le lecteur peut la changer dans ses [préférences](/fr/settings/reader-preferences/).
- `settings.modal_blur` : `none`, `small`, `medium` ou `large`. Règle le flou derrière les boîtes de dialogue de recherche et de préférences. `none`, la valeur par défaut, conserve l’assombrissement habituel sans flou.
- `settings.ui_radius` : `default`, `medium` ou `large`. Contrôle la variable commune `--sf-radius--ui` du Framework. `default` conserve `--sf-radius-1/3`, `medium` applique `--sf-radius-1/2` et `large` applique `--sf-radius-1`. Les composants utilisent leurs propres variables avec cette valeur en repli.

Le flou et les arrondis relèvent de l’auteur et ne figurent pas parmi les préférences du lecteur. Le Framework produit les styles. La configuration n’accepte pas de CSS arbitraire.

## Décliner une couleur principale sur le site

La clé `theme` de `docara.json` indique la couleur de départ dont Docara dérive les autres :

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

Docara transmet la couleur au générateur de SIMAI Framework (`SF.ThemePalette`, qui effectue le même calcul que `sf-theme-generator`). Celui-ci produit quatre palettes de 16 tons : principale, secondaire, complémentaire et neutre. Les 64 variables `--sf-<palette>-<ton>` et les 80 variantes translucides `--sf-<palette>-<ton>--alfa-<n>` forment un total de 144 variables. Les couleurs d’erreur, d’avertissement, de succès et d’information sont des constantes du Framework. Les couleurs sémantiques (`--sf-primary`, `--sf-surface`, `--sf-outline`, etc.) dérivent des palettes. Boutons, liens, fonds et bordures changent donc ensemble dans les deux thèmes. Les exemples dans des cadres reçoivent les mêmes couleurs avec les autres variables de la page.

- `color` accepte `#rgb` ou `#rrggbb`, sans distinction de casse. Il est obligatoire en l’absence de `choices`.
- `hue` (0 à 360) et `chroma` (0 à 150) sont facultatifs. Ils représentent la teinte et la chroma du générateur, comme les réglages fins de `sf-theme-generator`. Les valeurs explicites l’emportent sur celles déduites de la couleur. Pour reproduire un choix réalisé avec le générateur, transmettez à `theme` les trois valeurs : `value` comme `color`, puis `hue` et `chroma`.
- Sans `theme`, les couleurs du Framework s’appliquent. Le résultat est identique, octet pour octet, à une compilation sans cette option.

Le ton principal de la palette peut différer de la couleur choisie. Le générateur en reprend la teinte et la chroma, puis construit la palette selon ses propres règles. Avec `#0a7d4f`, la couleur principale du thème clair (`--sf-primary-40`) est `#006d44`.

Les variantes translucides servent aux fonds des conteneurs et des boutons de style tonal, ainsi qu’aux états de sélection et de survol. Elles suivent elles aussi la couleur choisie.

Le thème vaut pour tout le site et se définit uniquement dans `docara.json`. `settings.theme` sélectionne le mode clair ou sombre, tandis que `theme` définit les couleurs elles-mêmes.

La compilation publie `_docara/docara-theme.<sha256>.css`, chargé sur chaque page après les styles initiaux. `resolved-page-plans.json` consigne le lien et les données de vérification dans `build.theme`. `docara verify-static` vérifie que le fichier correspond au registre, qu’il contient uniquement les variables de tons et leurs variantes translucides et qu’il est lié depuis chaque page.

### Couleurs proposées au lecteur

`theme.choices` ajoute une ligne Couleur aux [préférences de lecture](/fr/settings/reader-preferences/#couleur). Le lecteur peut conserver Couleur du site ou choisir une option. La sélection est enregistrée comme les autres préférences :

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"fr": "Forêt", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"fr": "Brique", "en": "Brick"}}
    ]
  }
}
```

- `id` commence par une lettre et accepte les lettres latines minuscules, les chiffres et les traits d’union. `site` est réservé à Couleur du site.
- `color`, `hue` et `chroma` ont la même signification que pour la couleur principale.
- `title` indique le nom affiché dans le menu, sur 40 caractères au plus. Il peut s’agir d’une chaîne ou d’un objet donnant le nom par langue. Si la langue de la page manque, le premier nom est utilisé.
- Vous pouvez proposer entre une et huit options.

Si vous définissez des alternatives, la couleur principale peut être omise : Couleur du site reprendra alors les couleurs d’origine du Framework. Le générateur prépare chaque option et l’inscrit dans le CSS sous `:root[data-docara-color="<id>"]`. Avant le premier affichage, le choix du lecteur ajoute cet attribut à la racine. Sans `choices`, la ligne Couleur n’apparaît pas.

Erreurs possibles :

- `THEME_COLOR_INVALID` : `color` n’est ni au format `#rgb` ni au format `#rrggbb`, par exemple `"green"` ou `"#0a7d4"`.
- `THEME_CHOICES_INVALID` : `choices` est vide ou contient plus de huit éléments, `id`, `color` ou `title` manque, ou un `id` est dupliqué, vaut `site` ou présente un format incorrect.
- `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` : la valeur est en dehors de l’intervalle autorisé.
- `THEME_FRAMEWORK_UNSUPPORTED` : `simai-framework.lock.json` verrouille une distribution sans générateur de thèmes. Remplacez ce fichier par `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.
- `PORTABLE_INCREMENTAL_THEME_CHANGED` : une page a été recompilée avec `build --page` après modification de la couleur. Recompilez le site entier, car les autres pages utilisent encore l’ancien thème.

## Vérification

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Vérifiez l’en-tête, l’icône du site et les deux thèmes, puis arrêtez l’aperçu avec `Ctrl+C`. S’il manque une ressource ou si un chemin sort du projet, la compilation doit s’arrêter avant de remplacer le résultat précédent.

## Voir aussi

- [Mise en page et régions](/fr/settings/layout-and-regions/) : l’en-tête comme région de la page.
- [Préférences de lecture](/fr/settings/reader-preferences/) : choix du thème par le lecteur.
- [Champs branding, settings et theme](/fr/reference/docara-json/#apparence)
