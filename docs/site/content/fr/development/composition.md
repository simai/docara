---
description: "Comment Docara assemble l’interface : la mise en page définit les régions, les sections les remplissent de blocs et les composants Smart en assurent le rendu."
tags: [composition, conception, mise-en-page, section, bloc, atlas, aperçu]
---

# Composition de l’interface

Docara assemble l’interface sur trois niveaux. La mise en page définit les régions, une section remplit une région de blocs, puis un composant Smart ou une vue dessine l’élément final. Ces choix proviennent de descriptions vérifiées dans des registres, sans second moteur de modèles.

## Trois niveaux

1. La **mise en page** définit la géométrie de la page et les noms de ses régions.
2. La **section** occupe une région compatible et dispose des blocs dans des emplacements (slots).
3. Le **bloc**, le composant Smart ou la vue reçoit des données vérifiées. Il produit le HTML final via les registres communs et `SmartComponentGateway`.

Le Markdown de la page est analysé séparément dans un document typé en mémoire (Document IR). Le nombre de deux-points dans une délimitation `:::` ne détermine pas le niveau de composition.

Les paramètres vérifiés et le Markdown analysé forment une recette commune (Composition Recipe). Le constructeur standard de SIMAI Framework la transforme en Composition Document, l’arbre final de la page. Docara en extrait les données d’entrée de ses moteurs de rendu et produit le HTML. Les fichiers sources restent inchangés.

## Du fichier à la page

Chaque étape est décrite dans un fichier enregistré :

| Étape | Fichier ou emplacement | Rôle |
| --- | --- | --- |
| Mise en page | `resources/layouts/docara.docs.json` | régions, caractère obligatoire et largeur du conteneur |
| Arbre de mise en page | `resources/views/layout.docara.docs.json` | éléments autorisés et position des régions |
| Région | `header`, `sidebar`, `main`, `outline`, `footer` dans la description de la mise en page | point d’insertion, sans branche de code par ID de composant |
| Section | `resources/sections/docara.article.json`, `docara.header.json`, `docara.navigation.json`, `docara.outline.json`, `docara.shell.json` | régions compatibles et blocs autorisés |
| Arbre de section | `resources/views/section.docara.article.json`, `section.docara.header.json`, `section.docara.shell.json` | slots autorisés |
| Bloc | `resources/blocks/content.document.json`, `content.markdown.json`, `content.smart.json`, `shell.element.json`, `shell.smart.json` | schéma des données du bloc et fonctionnalité associée |
| Composant Smart | paquet Docara, SIMAI Framework ou projet | paramètres, vues, préréglages, slots, ressources et hydratation dans le navigateur |
| Vue | vue, préréglage ou modèle enregistré | HTML final, ressources et provenance |
| Présentation commune | `src/PortableSite/SurfacePresentation.php` | enveloppe commune à Surface, Hero, Showcase et Promo |

Voici le parcours d’une page de documentation ordinaire :

```text
Source Markdown
  -> Document IR typé
  -> Layout docara.docs
  -> région main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> Composition Recipe générée
  -> Framework resolveRecipe
  -> Composition Document
  -> projection pour le moteur de rendu Docara
  -> SmartComponentGateway en présence d’une feuille Smart
  -> vue enregistrée
  -> DeclarativePageRenderer : insertion des régions dans le View Tree
  -> résultat du PageBuilder
```

## Qui vérifie la compatibilité ?

Pour chaque conteneur, l’Atlas indique les règles d’imbrication : `allowed_children`, `slots`, `min_children`, `max_children`, `order`, `max_depth` et `depth_semantics`. Avec `relative_subtree_root_level_1`, chaque conteneur compte sa propre racine comme le niveau 1.

Le registre rejette avant l’enregistrement toute catégorie de nœud, balise, attribut, classe utilitaire, région ou slot inconnu dans l’arbre de balisage (View Tree). Les paramètres du projet choisissent uniquement des identifiants admis. Ils ne peuvent désigner de classe, de rappel, de code PHP ou de chemin de modèle.

### Une présentation commune conserve les responsabilités

Surface est un conteneur pour le contenu de l’auteur. Hero, Showcase et Promo sont des blocs typés indépendants avec leur propre fonction. Leurs descriptions déterminent responsable, états, paramètres et provenance. Une même présentation Surface immuable assemble leur enveloppe extérieure, c’est-à-dire la largeur, le conteneur et le fond. Ces blocs ne peuvent pas être imbriqués dans une nouvelle Surface. L’application conserve la responsabilité du document entier et du `<head>`. `DeclarativePageRenderer` place les régions dans l’arbre de mise en page.

## Atlas du projet

L’Atlas répertorie tout ce que vous pouvez placer sur une page : mises en page, sections, blocs, vues, liaisons et préréglages. `docara atlas --json` le calcule à partir des registres admis `DesignRegistry`, `SmartRegistry` et `BindingRegistry`. La compilation en consigne l’empreinte dans son rapport. L’Atlas est une vue calculée des registres et ne se modifie pas comme un fichier source. Voici son contenu actuel :

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## Éléments de l’interface commune

Une même interface commune entoure les pages de type `docs`, `site` et `landing`. Les variantes changent la présentation enregistrée tout en suivant le même parcours de rendu.

| Élément | Responsable | Fonctionnalité ou présentation | Remplaçable par le projet |
| --- | --- | --- | --- |
| Logo et nom | `docara.brand` via la liaison `docara.branding` | `full`, `compact`, `logo`, `text` | via une fonctionnalité de marque admise |
| Menu de l’en-tête | `docara.navigation` | `header` | oui |
| Arbre des sections dans la barre latérale | `docara.navigation` | `tree` | oui |
| Menu compact sur téléphone | `docara.navigation` | `compact` | oui |
| Sommaire | `docara.toc` | liaison `docara.outline` | oui |
| Recherche | composant Smart de recherche enregistré | fonction de recherche de l’interface commune | oui |
| Fil d’Ariane | composant Smart enregistré | aides à la lecture | oui |
| Liens « Précédent » et « Suivant » | composant Smart enregistré | aides à la lecture | oui |
| Préférences de lecture | `docara.preferences` | panneau latéral | oui |
| Pied de page | composant Smart du paquet ou du projet | fonctionnalité de pied de page | oui |
| Document entier : `<head>`, adresse canonique, métadonnées et liste des ressources | `PageBuilder` et application | responsabilité de l’application | non |

`header`, `tree` et `compact` sont trois vues du même composant `docara.navigation`. `BindingRegistry` sélectionne la vue d’après la fonctionnalité et la description du fournisseur. `SmartComponentGateway`, le moteur de rendu, `DeclarativePageRenderer` et `PageBuilder` restent les mêmes. Si `view` est absent, le comportement par défaut est conservé.

Une contribution du projet ne peut remplacer ni l’adresse canonique, ni les métadonnées de langue, ni le rapport de compilation, ni la provenance de la recherche et du menu, ni un fragment arbitraire de `<head>`. Ces éléments relèvent de l’application. Ainsi, `verify-static` peut vérifier le site et les compilations complètes et partielles donnent le même résultat.

## Liaisons de données de l’interface commune

Le bloc `shell.smart` peut choisir dans `bind` uniquement une liaison enregistrée. Celle-ci relie les données de la page à un composant Smart déjà enregistré. Une fonction PHP ou un chemin de modèle ne sont pas des liaisons. Le registre intégré contient trois entrées :

| ID | Fonctionnalités | Composant Smart |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`, `shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

Ces commandes affichent la description d’une liaison et sa provenance :

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

La région et la section déclarent les fonctionnalités compatibles. Avant le rendu, la compilation rejette une liaison inconnue, une fonctionnalité incompatible, des paramètres qui appartiennent à la liaison ou une tentative de substitution d’un ID du paquet. Le JSON du projet ne peut désigner ni classe, ni fonction, ni chemin vers un fichier PHP, un modèle ou un autre fichier.

## Mises en page et blocs propres au projet

Le projet peut ajouter dans `design/` une mise en page, une section, un bloc et un arbre de balisage sûr. Cela ne demande aucune modification du moteur. L’enchaînement reste le même :

```text
Layout → Region → Section → Slot → Block → composant Smart ou élément sûr
```

Un registre `DesignRegistry` unique lit toutes les définitions. Les identifiants intégrés appartiennent au paquet. Les identifiants du projet relèvent de l’espace de noms déclaré dans `docara.json` :

```json
{"smart":{"namespace":"project"}}
```

Un ID du projet doit commencer par `project.`. Il ne peut remplacer une entrée `docara.*`, `content.*`, `shell.*` ou `ui.*`. Les doublons, liens symboliques, sorties du répertoire racine et définitions inconnues arrêtent la compilation.

### Fichiers

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

La mise en page définit l’arbre de balisage sûr, les régions, leurs valeurs par défaut et la position du document :

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

La section déclare les régions, slots et blocs compatibles. Le bloc choisit un type de moteur de rendu sûr déjà enregistré. Le JSON n’accepte ni PHP, ni chemin de modèle, ni fonction, ni HTML ou CSS arbitraire.

Pour utiliser la mise en page du projet, réinitialisez la branche héritée :

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## Contribution du projet à l’interface commune

Un élément d’interface fourni par le projet se compose de fichiers de données sous `design/` ou `smart/` et d’une référence à une liaison admise. Vous n’avez pas à modifier `src/` dans le moteur. Procédez dans cet ordre :

1. Choisissez votre espace de noms dans `docara.json`.
2. Créez les fichiers avec `docara scaffold` : lancez d’abord `--dry-run`, puis `--apply` avec l’empreinte du plan.
3. Vérifiez la description, le schéma, l’espace de noms et les fonctionnalités.
4. Contrôlez avec `docara atlas --json` que l’élément porte `owner=project` et `support=project`.
5. Examinez le résultat dans une prévisualisation séparée sur une page réelle.
6. Construisez ensuite l’ensemble du site.

La compilation s’arrête dans les cas suivants :

- Un ID du projet entre en collision avec un ID du paquet ou de SIMAI Framework.
- Les paramètres tentent de remplacer les valeurs fournies par la liaison.
- Une fonctionnalité, une région ou un slot entre en conflit avec un élément déjà affecté.
- Un chemin sort de la racine, passe par un lien symbolique ou physique, se distingue d’un autre chemin uniquement par la casse ou désigne un fichier arbitraire.
- Une contribution tente de modifier le document entier ou son `<head>`.

Le modèle de projet contient un exemple de pied de page. La section et le bloc du projet admettent uniquement le composant enregistré `project.footer-links` dans la région `footer`. Ni la configuration ni le Markdown ne désignent le chemin d’un fichier PHP ou d’un modèle. Le fournisseur habituel de composants Smart du projet trouve le composant, sa vue et ses ressources.

Le pied de page contribue à l’interface commune, tandis que `project.install-builder` et `project.product-configurator` alimentent le contenu de la page. Tous trois utilisent les mêmes registres et `SmartComponentGateway`. Éléments de projet de ce site :

:::atlas_index {support=project}
:::

## Prévisualisation

La prévisualisation utilise le moteur de rendu habituel. `PreviewKernel` lance le `PortableSiteBuilder` avec le même parseur Markdown, le même `DesignRegistry`, `SmartComponentGateway`, le moteur de rendu, le constructeur de ressources, `DeclarativePageRenderer` et `PageBuilder`. Il extrait ensuite la partie demandée de la page terminée.

### Composition complète

:::internal_preview {size=tall title="Composition des régions"}
[Ouvrir le résultat](/fr/demonstrator-results/regions-composed/)
:::

### Type docs

:::internal_preview {size=tall title="Page de documentation"}
[Ouvrir le résultat](/fr/demonstrator-results/preset-docs/)
:::

### Type landing

:::internal_preview {size=tall title="Page de présentation"}
[Ouvrir le résultat](/fr/demonstrator-results/preset-landing/)
:::

### Commandes

La commande `docara preview smart|region|layout|page` construit la partie sélectionnée dans `.docara-preview/output/<target>/` :

```bash
docara preview page --page=/fr/components/blocks/alert/
docara preview layout --page=/fr/components/blocks/alert/
docara preview region --page=/fr/components/blocks/alert/ --selector=main
docara preview smart --page=/fr/components/blocks/alert/ --selector=ui.alert
```

Pour automatiser l’opération, ajoutez `--json`. Avec `--watch`, Docara surveille toutes les dépendances réelles de la page choisie : libellés de sa langue, mise en page, section, bloc, composant Smart, modèle et ressources effectivement utilisés du paquet et du projet.

```bash
docara preview region --page=/fr/components/blocks/alert/ --selector=main --watch
```

Le dossier de sortie contient trois fichiers :

- `artifact.html` – le fragment demandé ;
- `index.html` – la même page que dans la compilation normale pour la vérification dans le navigateur ;
- `preview.json` – les ressources, leur provenance, les dépendances et les empreintes.

Les fichiers CSS et JavaScript locaux, les fichiers de SIMAI Framework et les ressources nécessaires de la page sont publiés à côté. Ouvrez donc `index.html` en HTTP depuis `.docara-preview/output/<target>/`. Le rapport de la compilation normale et les autres pages n’y sont pas copiés. La prévisualisation n’écrase pas les répertoires `build_*`.

Une modification d’un composant Smart sans rapport avec la cible ne déclenche aucune reconstruction. La modification, l’ajout ou la suppression d’un fichier dans un élément effectivement utilisé du paquet ou du projet déclenche une reconstruction de la page. L’indication `target_only=true` découle de ce comportement et du résultat observé.

### Pourquoi la prévisualisation ne peut pas être publiée

La sortie isolée sous `.docara-preview/` ne constitue pas une compilation de publication. Son rapport porte `build.purpose=preview`. Par conséquent, `verify-static` la rejette avec `PREVIEW_BUILD_PURPOSE_FORBIDDEN`. La protection repose sur le rapport lui-même. Pour publier, lancez une compilation complète ordinaire.

## Vérification

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

N’ajoutez pas les ID du projet au PHP du moteur ou aux énumérations des schémas. Un nouveau moteur de rendu exécutable ou une nouvelle API nécessite une extension de la plateforme au-delà du JSON du projet.

## Voir aussi

- [Régions de mise en page](/fr/settings/layout-and-regions/) – configurer les régions en tant qu’auteur du site
- [Composants Smart](/fr/development/smart-components/) – descriptions, fournisseurs et passerelle
- [Architecture](/fr/development/architecture/) – du Markdown au HTML
- [SDK pour les développeurs et les agents IA](/fr/development/developer-sdk/) – commandes `inspect`, `schema`, `scaffold` et `preview`
- [Glossaire](/fr/reference/glossary/)
- [Exemples pour les développeurs](/fr/development/examples/)
