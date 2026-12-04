---
description: "Présentations docs et landing, largeur, espacements, défilement et cinq régions de la page : header, sidebar, main, outline et footer."
tags: [disposition, layout, régions, preset, présentation, largeur]
---

# Mise en page et régions

La mise en page définit la présentation, la largeur de la grille, les barres de défilement et les régions qui composent la page. Ces éléments sont déclarés en JSON et validés par un schéma avant le rendu.

## Deux présentations

Le même format de contenu prend en charge deux présentations (`preset`) :

| Présentation | Usage | Ce que voit le lecteur |
| --- | --- | --- |
| `docs` | Guide, référence ou base de connaissances | Menu, fil d’Ariane, sommaire et liens vers les pages voisines |
| `landing` | Page d’accueil promotionnelle ou page d’entrée dédiée à un sujet | Le contenu sans le menu de documentation |

Les deux présentations utilisent les mêmes fichiers Markdown, JSON et de verrouillage du Framework, ainsi que les mêmes règles de sécurité. Définissez `preset` dans `docara.json`, `section.json` ou `<page>.page.json`.

## Créer une page de documentation

Créez `content/guides/install.md` et, à côté, `content/guides/install.page.json` :

```json
{
  "schema": "docara.page.v1",
  "title": "Installation",
  "description": "Installer le projet en partant de zéro.",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Compilez et vérifiez que la page apparaît dans le menu, que le chemin menant à cette page est déplié dans l’arbre, que le fil d’Ariane renvoie à la présentation de la section et que le sommaire contient les titres H2/H3.

## Créer une page de présentation

Créez `content/landing.md` et le fichier de configuration correspondant :

```json
{
  "schema": "docara.page.v1",
  "title": "Présentation",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

Écrivez le contenu en Markdown et composez la page avec les blocs de présentation :

- [hero](/fr/components/layout/hero/) crée un bandeau sur toute la largeur.
- [grid](/fr/components/layout/grid/) et [card](/fr/components/layout/card/) présentent une rangée de caractéristiques sans composant spécialisé.
- [figure](/fr/components/images-and-files/figure/) ou [media](/fr/components/images-and-files/media/) présente une capture d’écran du produit.
- [logos](/fr/components/images-and-files/logos/) affiche les logos de participants ou de clients.
- [alert](/fr/components/blocks/alert/) sans titre, avec un [button](/fr/components/inline/button/), termine la page par une action précise.

Les titres, le texte et les blocs de code ordinaires restent dans le conteneur intérieur. Seuls les blocs enregistrés comme pleine largeur peuvent occuper toute la région de présentation. Il est inutile d’ajouter des marges négatives, des classes CSS ou des dimensions aux médias.

Les [blocs pour pages de présentation](/fr/components/layout/landing-blocks/) proposent des listes d’avantages, des aperçus de résultats et des appels à l’action. [Ouvrir l’accueil de cette documentation](/fr/).

## Essayer les deux exemples

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Ouvrez `/guides/install/` et `/landing/` par HTTP. Arrêtez ensuite l’aperçu avec `Ctrl+C`.

## Largeur, espacements et barres de défilement

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` sélectionne une mise en page enregistrée. `docara.docs` est actuellement disponible. La configuration ne désigne ni modèle, ni fichier, ni classe.
- `layout.container.max` accepte les entiers de `1` à `8`. Docara les convertit en classe `max-container-N` de SIMAI Framework. La largeur réelle vient de la variable du Framework, sans valeur dupliquée dans le CSS de Docara. `7` convient à la plupart des sites. Un nombre inférieur resserre la grille, un nombre supérieur l’élargit. L’en-tête, la grille de documentation, le pied de page et le contenu intérieur des blocs pleine largeur partagent le même alignement.
- `layout.content.gap` règle la distance entre blocs voisins sur l’échelle `gap-0..gap-8` de SIMAI Framework. Pour une documentation classique, `0` conserve le flux normal : les marges verticales des titres, paragraphes, listes et autres éléments fusionnent selon les règles CSS. Choisissez une valeur de `1` à `8` pour former une pile verticale plus aérée, par exemple sur une page de présentation.
- `layout.scrollbar.preset` contrôle les barres de défilement du menu de gauche et du sommaire.

L’arborescence latérale et le sommaire utilisent `sf-scrollbar` de la version verrouillée de SIMAI Framework. Docara ne dessine pas ses propres barres.

| Mode | Comportement |
| --- | --- |
| `overlay` | Par défaut. Une barre fine se superpose au contenu pendant le défilement, s’élargit au survol et disparaît après une pause. |
| `persistent` | La même barre compacte reste visible. |
| `standard` | Utilise la barre du navigateur et du système d’exploitation. |
| `hidden` | Masque visuellement la barre, mais laisse défiler le contenu. |

Sans `layout.scrollbar`, `overlay` s’applique. Une section peut hériter de l’option et une page peut la remplacer. Le Framework gère la couleur, l’épaisseur, le survol, le glissement, le délai de masquage, le clavier et la direction `ltr/rtl`. Le CSS du projet ne redéfinit pas ces comportements.

Pour les réglages de thème, de flou et d’arrondi, consultez [Identité visuelle et thème](/fr/settings/branding-and-theme/#thème-densité-flou-et-arrondis).

## Cinq régions

La mise en page `docara.docs` comporte cinq régions nommées :

| Région | Contenu par défaut | Obligatoire |
| --- | --- | :---: |
| `header` | Marque et lien vers l’accueil | — |
| `sidebar` | Menu à plusieurs niveaux | — |
| `main` | Markdown de la page actuelle | ✓ |
| `outline` | Sommaire avec liens vers les titres H2 à H6 | — |
| `footer` | Vide | — |

`sidebar` et `outline` sont rendues sous forme d’éléments sémantiques `aside`. `outline` est l’identifiant stable de la région de droite, appelée « Sommaire » dans l’interface. Il n’existe pas de région distincte nommée `aside`.

## Activer et désactiver des régions

Pour désactiver le menu de gauche et le sommaire de droite sur une page, ajoutez à son fichier de configuration :

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

Le HTML conserve l’en-tête et le contenu principal. Il omet les deux `aside` et le bouton mobile du menu. [Consulter l’exemple, son résultat et les sources correspondantes](/fr/examples/regions-disabled/).

Vous pouvez placer la configuration dans :

- `docara.json` pour tout le site.
- `section.json` pour une section et ses descendants.
- `<page>.page.json` pour la page Markdown voisine.

Les niveaux suivants modifient uniquement les régions définies explicitement.

Les [exemples pour développeurs](/fr/development/examples/) permettent de comparer les régions actives, les compositions d’interface, l’héritage, les deux présentations et les composants Smart. Ils sont compilés avec le même générateur que le site.

## Composition d’une région

La forme développée utilise la même séquence que les paquets commerciaux de SIMAI :

```text
Page -> Region -> Section -> Block -> Smart
```

Par exemple, la navigation de gauche par défaut se déclare ainsi :

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

Une section standard contient seulement un identifiant stable d’instance et une référence à la section enregistrée. `resources/sections/docara.navigation.json` définit les emplacements, le bloc `shell.smart`, le composant Smart, `maximum_depth` et la liaison des données. Ces éléments n’ont pas à être recopiés dans chaque page :

| Région | Section | Composant Smart | Données |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

Une section est une recette enregistrée pour remplir une région. Un composant Smart est un élément d’interface autonome avec manifeste, propriétés, vues, modèles, ressources et état de préparation. La section d’en-tête s’appelle donc `docara.header` et le composant de marque `docara.brand`. De même, la section `docara.outline` contient le composant de sommaire `docara.toc`.

La compilation rejette les autres associations pour une section standard.

## Composition personnalisée

Utilisez la section enregistrée `docara.shell` pour créer une composition. Elle accepte des identifiants de blocs stables, des utilitaires vérifiés de SIMAI Framework et deux types d’appel :

- `shell.element` : élément sémantique autorisé avec du texte et, pour une balise `a`, un `href` local.
- `shell.smart` : composant Smart enregistré dont les propriétés sont validées par rapport au manifeste exact. S’il utilise des données de l’interface, `bind` doit provenir du registre typé `BindingRegistry` et convenir à la région.

Exemple de pied de page minimal :

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara : la documentation dans le dépôt du projet.",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

Docara gère l’espacement entre le contenu de la section et les bords de la colonne. À gauche, le texte s’aligne sur le menu et, à droite, sur le sommaire, sans recouvrir les séparateurs. Le pied de page est séparé par un filet et possède ses propres marges intérieures en haut et en bas. Utilisez les utilitaires uniquement pour disposer les éléments dans la section.

L’auteur choisit une balise admise, du texte, un lien local et des utilitaires de la version exacte du Framework. La configuration n’accepte ni PHP, ni Blade, ni HTML brut, gestionnaires d’événements, URL JavaScript, chaînes `style` ou `class`, fonctions de rappel ou chemins de modèles.

`resources/framework/view-utilities.json` énumère les classes autorisées, par exemple `bg-surface-page` pour le fond et `border-bottom-1 border-bottom-solid` pour la bordure inférieure. Le Framework ne fournit plus `surface-0`, `bg-surface-0` ni `border-bottom`, mais Docara les accepte encore, produit les équivalents actuels et consigne les remplacements dans `deprecated_utilities` du plan de page. Dans de nouveaux fichiers, utilisez les noms actuels.

La navigation propose trois vues enregistrées : `header`, `tree` et `compact`. Elles appartiennent au même `docara.navigation` et passent par la même passerelle. Exemple de bloc dans une section compatible :

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

La liaison fournit `items`, `label`, `expand_label`, `collapse_label` et `contains_current_label`. Ces valeurs ne se renseignent pas à la main.

Exemples avec leurs sources :

- [En-tête avec identité visuelle](/fr/examples/region-header/).
- [Barre latérale avec un bloc supplémentaire](/fr/examples/region-sidebar/).
- [Colonne de droite avec sommaire et message](/fr/examples/region-aside/).
- [Pied de page avec des éléments autorisés](/fr/examples/region-footer/).

### Informations du jeu de composants en pied de page

La documentation d’un jeu de composants, par exemple SIMAI View, affiche au pied de chaque page le nom et la version du jeu, la version requise de SIMAI Framework, la licence, le code source et l’historique des versions. À chaque compilation, `shell.set-passport` produit ces informations à partir de `set.json` et du registre du paquet verrouillé dans `simai-framework.lock.json`. Les informations sont ainsi actualisées lors de la mise à jour du jeu.

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/fr/guide/history/"
}
```

- `package` : nom du jeu dans `package_projections` du fichier de verrouillage. Le paquet doit contenir `set.json`.
- `history` : lien facultatif vers l’historique des versions, avec un chemin depuis la racine du site.

Si `set.json` n’indique pas encore de numéro de version, Docara affiche l’identifiant court de compilation du paquet, par exemple « SIMAI View, révision 4d70706 ». Le lien vers le code mène au dépôt GitHub déclaré dans la description du jeu. C’est le seul lien externe ajouté automatiquement au pied de page. Le bloc est réservé à `footer`. Les libellés se définissent avec les clés `set.*` de `lang.json`. Consultez la [référence de lang.json](/fr/reference/lang-json/).

## Génération du balisage

Les mises en page et les sections font référence à des arbres de vues enregistrés et sûrs :

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

Les arbres de vues sont stockés dans `resources/views/*.json`. Ils acceptent des balises sémantiques limitées, des attributs sûrs et les utilitaires exacts de SIMAI Framework. Une classe ou une balise inconnue, une région ou un emplacement dupliqué arrêtent la compilation. Les éléments de rendu complexes ne peuvent recourir à Blade que par le registre interne de Docara. Les fichiers de contenu ne fournissent jamais de chemin vers Blade.

## Régions obligatoires

`main` est obligatoire dans `docara.docs`. Le réglage `layout.regions.main.enabled: false` provoque `DECLARATIVE_REQUIRED_REGION_DISABLED`.

Si vous avez besoin d’une structure fondamentalement différente, enregistrez une autre mise en page avec son propre contrat.

## Héritage et origine des valeurs

`sections` est un tableau : un nouveau tableau remplace intégralement celui qui est hérité. Modifier seulement `enabled` conserve la liste des sections héritée. Les identifiants de sections et de blocs doivent être uniques. L’ordre du tableau est conservé de manière déterministe. L’[exemple sur trois niveaux avec réinitialisation](/fr/examples/composition-inheritance/) montre le résultat.

Le résultat et le fichier qui définit chaque valeur figurent dans :

```text
build_<environment>.docara/resolved-page-plans.json
```

Consultez `configuration.layout.regions` et les pointeurs correspondants, comme `/layout/regions/sidebar/enabled`, dans `provenance`.

:::ui.alert
{"type":"info","title":"Les régions sont définies par les données","supporting-text":"Le compilateur reçoit le contrat de mise en page résolu. L’en-tête, la barre latérale et le sommaire ne sont plus sélectionnés dans son code."}
:::

Les sections, emplacements et blocs compatibles sont détaillés dans [Composition de l’interface](/fr/development/composition/). Avant le rendu, Docara rejette les régions inconnues, les associations de sections et de blocs incompatibles, les utilitaires non autorisés dans l’arbre de vues et les chemins dangereux.

## Voir aussi

- [Héritage des régions](/fr/settings/levels-and-inheritance/#régions-de-la-page)
- [Composants Smart](/fr/development/smart-components/) : fonctionnement de l’en-tête, du menu et du sommaire.
- [Exemple d’en-tête, de menu et de sommaire](/fr/examples/regions-composed/)
