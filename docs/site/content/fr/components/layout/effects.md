---
description: Configurer les effets de fond de la bannière, leur thème, la pause, la réduction des animations et la politique Content-Security-Policy. Résoudre les erreurs de génération.
tags: [animation, animations, effet, effets, effects, arrière-plan]
---

# Effets de fond

Un effet de fond anime l’arrière-plan de la [bannière d’accueil](/fr/components/layout/hero/) avec un ciel étoilé, une grille, des vagues ou un autre motif. Il remplace l’image de fond et peut être réutilisé dans toutes les langues. Le texte qui le recouvre fait partie de la page. Il reste sélectionnable, traduisible et accessible à la recherche.

SIMAI Framework dessine les animations à partir du catalogue d’effets SIMAI. Docara indique l’effet choisi dans la bannière et vérifie ses paramètres lors de la génération.

## Configurer un effet

### 1. Connecter le catalogue

Configurez le catalogue une seule fois pour l’ensemble du site dans `docara.json`.

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` est l’adresse du catalogue. Indiquez un commit précis. Une branche comme `@main` pourrait changer l’apparence du site sans intervention de votre part. Ce site utilise l’adresse ci-dessus.

Deux champs supplémentaires sont facultatifs.

| Champ | Fonction |
| --- | --- |
| `index` | Chemin de la liste des effets dans le catalogue. La valeur par défaut est `catalogue/index.json`. |
| `index_sha256` | Empreinte SHA-256 de la liste. Si vous la renseignez, le navigateur refuse d’exécuter les effets provenant d’une liste modifiée. |

### 2. Choisir un effet

Consultez les aperçus et les paramètres des effets sur
[effects.simai.io](https://effects.simai.io/). Vous pouvez y ajuster les réglages et les copier. Le catalogue complet est tenu à jour sur ce site. Docara ne le télécharge pas pendant la génération.

Notez l’identifiant de l’effet, composé de lettres latines minuscules, de chiffres et de tirets, par exemple `constellation-net` ou `aurora-curtain`.

### 3. Indiquer l’effet dans la bannière

:::example {label="Constellations"}
```markdown
:::hero {layout=centered effect=constellation-net}
# Une documentation agréable à lire

L’effet s’anime derrière le texte sans gêner la lecture.
:::
```
:::

La [page d’accueil](/fr/) de ce site utilise un autre effet, les figures de Chladni (`chladni`), avec une grande marge intérieure `padding=2xl`. Toutes les dispositions de bannière acceptent un effet, mais celui-ci est incompatible avec une image de fond. Choisissez soit `effect`, soit
`media=background`.

## Paramètres

| Paramètre | Valeur |
| --- | --- |
| `effect` | Identifiant de l’effet dans le catalogue (2 à 41 caractères) ou adresse `https` de son fichier `effect.json` dans le catalogue. |
| `effect_theme` | Version claire ou sombre. Avec `auto`, la valeur par défaut, l’effet suit le thème de la page. Vous pouvez aussi fixer `dark` ou `light`. |
| `effect_settings` | Paramètres sous forme d’objet JSON entre apostrophes, par exemple `'{"speed": 80}'`. Les réglages propres à chaque effet figurent sur effects.simai.io. |
| `effect_data` | Chemin relatif au répertoire du site vers un fichier `.json` dont l’effet lira les données dans la page, par exemple `data/registry-graph.json`. |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# Une bannière sombre

L’effet conserve sa version sombre et le texte s’affiche en clair.
:::
```

### Thème de l’effet

Avec `effect_theme=auto`, l’effet suit les changements de thème du lecteur. Avec `dark` ou `light`, il conserve le même thème et le texte de la bannière s’y adapte. La couleur du fond et celle du texte s’appliquent dès le chargement, de sorte que le texte reste lisible en attendant l’animation.

Si la variante demandée manque, par exemple si l’effet propose uniquement un thème sombre alors que la page est claire, la bannière s’affiche sans effet.

### Données de l’effet

Certains effets représentent des données propres au site, comme le graphe des composants de SIMAI Framework. L’effet lit les données depuis un élément
`<script type="application/json">` dont l’attribut `id` correspond à son nom. Placez le fichier JSON dans le répertoire du site et indiquez son chemin dans
`effect_data`:

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Les composants du Framework et leurs relations

Chaque point représente un composant et chaque ligne indique où il est utilisé.
:::
```

Docara vérifie que le fichier se trouve dans le répertoire du site et contient du JSON. Il l’insère après les boutons de la bannière dans un élément
`<script type="application/json" id="registry-graph">`. L’effet définit le format des données, que Docara n’interprète pas. Si vous indiquez l’adresse du fichier
`effect.json`, le nom du répertoire de l’effet sert d’identifiant. La taille maximale du fichier est de 1 Mio. Le fichier est relu à chaque génération.

## Autres effets

Les trois effets suivants proviennent du catalogue utilisé sur ce site. Chacun possède une version claire et une version sombre. Changez le thème de la page pour les comparer. L’animation s’exécute uniquement lorsqu’elle est visible à l’écran et s’arrête si l’onglet est masqué.

:::example {label="Guides de lumière"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# Guides de lumière

Des impulsions lumineuses parcourent une grille hexagonale.
:::
```
:::

:::example {label="Marée de caractères"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# Marée de caractères

Une vague de caractères défile. Le paramètre `charset` remplace les caractères hexadécimaux par des chiffres binaires.
:::
```
:::

:::example {label="Courbes de niveau"}
```markdown
:::hero {layout=compact effect=contour-map}
# Courbes de niveau

Des lignes d’altitude se dessinent comme sur une carte topographique.
:::
```
:::

Retrouvez tous les effets et leurs paramètres sur
[effects.simai.io](https://effects.simai.io/).

## Scène sur toute la bannière

Avec `layout=stage`, la bannière devient une scène animée qui occupe 82 % de la hauteur de la fenêtre, avec un minimum de 576 px et un maximum de 832 px. Le texte se superpose à l’effet. Cette disposition exige `effect` et refuse les images. La génération s’arrête si l’effet est absent.

:::example {label="Scène sur toute la bannière"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# Une documentation agréable à lire
Des éléments prêts à l’emploi, des tokens aux composants Smart. Chargez-les depuis un CDN, sans npm ni étape de compilation.

[Démarrer en cinq minutes](/fr/start/quick-start/)
:::
```
:::

Par rapport à une bannière animée ordinaire, la scène présente les particularités suivantes.

- **La scène est interactive.** L’effet reçoit les survols, les clics, les appuis prolongés, le défilement avec Ctrl et les interactions tactiles. Le texte laisse passer les événements. Seuls les liens et les boutons sont cliquables.
- **Le texte reste lisible.** Un voile de la couleur du fond recouvre la scène du côté du texte : à gauche sur écran large, à droite pour une langue écrite de droite à gauche et en haut sur téléphone.
- **La scène reste visible sur téléphone.** Le texte s’affiche en haut, sur la zone couverte par le voile.
- **Le titre est plus grand.** Il utilise la taille d’affichage 11 de SIMAI Framework sur écran large et 9 sur téléphone.
- **La scène peut être passée au clavier.** Le premier appui sur Tab affiche le lien « Passer la scène », qui mène au bloc suivant. Son libellé provient de `effects.skip` dans `lang.json`.

`effect_theme` règle le thème de la scène. Par exemple, `dark` maintient un aspect nocturne même en thème clair. La scène hérite de la langue et du sens d’écriture de la page. La pause, l’image fixe en mode de réduction des animations et l’arrêt hors écran fonctionnent comme pour les autres effets.

## Pause et réduction des animations

Pendant l’animation, le bouton « Suspendre l’animation de fond » apparaît en bas à droite de la bannière (à gauche pour les langues écrites de droite à gauche). Il laisse le texte et l’image visibles, même sur téléphone. Un second appui relance l’animation. Le navigateur mémorise ce choix pour tout le site.

Le bouton occupe la marge inférieure de la bannière. Avec `padding=2xl`, sa hauteur reste inchangée. Avec `lg` ou `xl`, la marge inférieure d’une bannière animée passe à 52 px sur écran étroit et à 56 px dès 960 px de large.

Si le lecteur a activé la réduction des animations dans son système, l’effet affiche une image fixe et le bouton disparaît.

Les libellés du bouton proviennent de `effects.pause` et `effects.play` dans
`lang.json`. Les versions russe et anglaise sont intégrées. Pour une autre langue, renseignez ces entrées comme indiqué dans la [référence des libellés d’interface](/fr/reference/lang-json/).

## Écran étroit

En dessous de 704 px, la bannière passe à une seule colonne et le texte en occupe toute la largeur. Comme l’animation se retrouverait derrière le titre, le texte et les boutons, elle est masquée et mise en pause. La bannière conserve son fond initial, sans bouton de pause. Au-delà de 704 px, l’effet réapparaît.

## Quand l’effet ne s’affiche pas

Le site reste statique. C’est le navigateur du lecteur qui charge l’effet depuis le catalogue. La bannière conserve son aspect sans animation dans les cas suivants :

- le navigateur ne peut pas télécharger les fichiers du catalogue, par exemple hors connexion ;
- le fichier de l’effet ne correspond pas à l’empreinte inscrite dans le catalogue ;
- l’effet ne possède pas de variante pour le thème demandé ;
- le site a été généré avec une version de SIMAI Framework antérieure à `ui-08c07b3e938a`, qui ne prend pas en charge les effets. Docara est livré avec une version compatible.

Les outils de développement du navigateur indiquent la cause. Sur la section de la bannière, `data-sf-effect-state` vaut `refused` ou `failed`. L’attribut `data-sf-effect-reason` précise la raison, par exemple `fetch-failed` ou
`integrity`.

## Content-Security-Policy

Docara ne définit pas l’en-tête Content-Security-Policy. Si votre hébergeur en ajoute un, configurez les autorisations nécessaires à l’effet.

| Directive | Autorisation | Rôle |
| --- | --- | --- |
| `connect-src` | Adresse du catalogue, par exemple `https://cdn.jsdelivr.net` | Le Framework télécharge la liste et les fichiers de l’effet, puis vérifie leurs empreintes. |
| `script-src` | `blob:` | Le navigateur exécute le fichier vérifié depuis sa mémoire, sans second téléchargement. |
| `script-src` | Scripts intégrés à la page (`'unsafe-inline'` ou leurs empreintes) | Le court script `<script data-docara-effects>` transmet au Framework l’adresse du catalogue. |

Si ces autorisations manquent, le navigateur bloque l’effet et la bannière s’affiche sans animation.

## Erreurs de génération

Un effet mal configuré interrompt la génération. Pour chaque code, le catalogue indique la cause et la correction dans les rubriques
[erreurs de contenu](/fr/reference/errors/content/) et
[erreurs de configuration du site](/fr/reference/errors/site/).

| Code | Cause |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` ne correspond ni à un identifiant d’effet ni à une adresse de fichier `effect.json`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`, `effect_settings` ou `effect_data` est renseigné sans `effect`. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` ne contient pas un objet JSON. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | Le fichier indiqué dans `effect_data` est absent du répertoire du site. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | Le fichier indiqué dans `effect_data` contient du JSON invalide ou dépasse 1 Mio. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` ne désigne pas un fichier `.json` interne au site, utilise un lien ou sort du répertoire avec `..`. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | La bannière possède à la fois un effet et une image de fond. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | La valeur de `effect_theme` est différente de `auto`, `dark` ou `light`. |
| `EFFECTS_CATALOGUE_REQUIRED` | La page utilise un effet et `effects.catalogue` manque dans `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | L’adresse de l’effet est extérieure au catalogue configuré. Docara accepte uniquement les effets du catalogue. |
| `EFFECTS_CATALOGUE_INVALID` | L’adresse du catalogue ne commence pas par `https://`, ne se termine pas par `/` ou contient des caractères interdits. |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` ne désigne pas un fichier `.json` ou `index_sha256` ne contient pas exactement 64 caractères hexadécimaux. |
