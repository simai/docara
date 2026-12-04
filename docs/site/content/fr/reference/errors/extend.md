---
description: Comprendre et corriger les erreurs de menu, de régions, de composition de l’interface, de composants du projet, de mises en page et de recettes.
tags: [erreur, mise-en-page, régions, smart, design, recette, liaison]
---

# Erreurs de mise en page et d’extension

Ces diagnostics concernent la structure de la page : menu, régions, sections personnalisées de l’interface, composants du projet dans `smart/`, mises en page et sections dans `design/`, et recettes de composition. Pour comprendre leur fonctionnement, consultez [Mise en page et régions](/fr/settings/layout-and-regions/) et [Composition de l’interface](/fr/development/composition/).

## Menu et mise en page

| Code | Cause et solution |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | Le menu dépasse quatre niveaux. Remontez les pages situées au-delà du quatrième niveau ou regroupez des sections. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | `layout.container.max` doit être un entier de 1 à 8. La valeur `7` convient à la plupart des sites. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | `layout.content.gap` doit être un entier de 0 à 8. Utilisez `0` pour un article ordinaire ou une valeur allant jusqu’à 8 pour une page de destination. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | La région principale `main` est désactivée. Supprimez `layout.regions.main.enabled: false`. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | `layout.key` désigne une mise en page non enregistrée. Indiquez `docara.docs` ou une mise en page du projet définie dans `design/layouts/`. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | Un logo sombre est défini sans logo principal, ou le mode `logo` est sélectionné sans fichier de logo. Indiquez le logo principal dans `brand`. |

## Composition personnalisée d’une région

Les régions `layout.regions.<région>.sections` sont constituées de sections et de blocs.

| Code | Cause et solution |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | Une région de `layout.regions` n’existe pas dans la mise en page. Utilisez `header`, `sidebar`, `main`, `outline` ou `footer`. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | La région, la section ou le bloc est mal décrit : la description n’est pas un objet, il manque `id` ou `section`, ou un champ est inconnu. Comparez-la à l’exemple de [composition personnalisée](/fr/settings/layout-and-regions/#composition-personnalisée). |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | Une région dépasse huit sections ou une section dépasse douze blocs. Regroupez ou supprimez les éléments en trop. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | Deux éléments ont le même `id`. Donnez un identifiant distinct à chaque section et à chaque bloc. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | La page remplit elle-même la région `main`. Retirez `sections` de `main`. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | La région ne prend pas en charge cette section. Consultez `docara atlas --json` pour choisir une région compatible. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | Ce bloc est interdit dans la section ou l’emplacement choisi, ou ses données ne conviennent pas à son type. Utilisez `shell.element` ou `shell.smart` et comparez les champs à l’exemple. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | L’élément `shell.element` utilise `href` ailleurs que sur un lien, pointe hors du site ou possède un libellé accessible vide. Réservez `href` à l’élément `a`, donnez une adresse à partir de la racine du site et renseignez le libellé. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | Le bloc `shell.set-passport` est mal décrit, placé hors du pied de page ou associé à un paquet qui n’est pas un jeu de composants dans `simai-framework.lock.json`. Le fichier `set.json` peut aussi être illisible ou dépourvu de nom. Placez le bloc dans `footer`, indiquez dans `package` le nom du jeu verrouillé et dans `history` une adresse partant de la racine du site. Si `set.json` est en cause, réintégrez le paquet du jeu. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | Une classe de `utilities` est absente de la version verrouillée de SIMAI Framework. Choisissez une classe dans la [référence des utilitaires](https://ui.simai.io/). |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | Un champ de `layout` ressemble à un gabarit ou à du code : son nom contient par exemple `template`, `html`, `script`, `style`, `php` ou `path`, ou sa valeur contient `<script`, `<style`, `<?php` ou `javascript:`. La configuration peut uniquement sélectionner des éléments enregistrés. Retirez le champ et définissez votre balisage dans une section de `design/`. |

## Liaisons de données de l’interface

| Code | Cause et solution |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | `bind` désigne une liaison inconnue ou incompatible avec la région. Choisissez une liaison répertoriée pour cette région dans `docara atlas --json`. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | La liaison ne peut alimenter ce composant ou cette vue. Sélectionnez le composant et la vue indiqués par la liaison. |
| `BINDING_OWNED_PROP_COLLISION` | Une propriété alimentée par la liaison a aussi été définie manuellement. Retirez-la de `props`. |

## Composants du projet

Les composants du projet résident dans `smart/<nom>/`. Pour en préparer un, utilisez `docara scaffold smart <nom> --dry-run`.

| Code | Cause et solution |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | Les espaces de noms `ui` et `docara` sont réservés aux composants intégrés. Définissez un autre nom dans `smart.namespace`, par exemple `project`. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | Le nom du composant ne commence pas par l’espace de noms du projet ou empiète sur un autre espace. Nommez le dossier `smart/<espace>.<nom>/`, par exemple `smart/project.notice/`. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | Le fichier `manifest.json` ou le fichier de vue contient du JSON invalide ou omet un champ, par exemple l’exemple de paramètres destiné à l’atlas. Exécutez `docara validate smart <nom>` et corrigez le champ indiqué. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | Le dossier `template/` du composant ne contient aucun gabarit `.php` ou `.blade.php`. Ajoutez-en un, par exemple `template/default.php`. |
| `SMART_PROVIDER_ASSET_INVALID` | Dans la section `assets` de `manifest.json`, le chemin du style ou du script n’est pas une chaîne ou le fichier est introuvable. Placez le fichier dans le dossier du composant et indiquez son chemin sous forme de chaîne. |
| `SMART_PROVIDER_ALIASES_INVALID` | Les alias dans `extensions.docara.aliases` sont mal définis. Utilisez un objet tel que `{"autre.nom": "motif"}` et donnez un motif non vide. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | Le dossier du composant contient un lien symbolique ou un chemin sort de `smart/`. Utilisez des fichiers ordinaires à la place des liens. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | La page ou la commande désigne un composant inconnu, souvent à cause d’une faute après `:::`. Reprenez le nom indiqué par `docara list smart`. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | Le préréglage du composant composite est inconnu ou son nom n’est pas une chaîne. Reprenez un nom indiqué par `docara inspect smart <nom> --json`. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | Les paramètres du composant composite ne correspondent pas à sa description ou celle-ci est endommagée. Comparez les paramètres à la sortie de `docara inspect smart <nom> --json`. |

## Mises en page et sections du projet

Les mises en page, vues, sections et blocs personnalisés résident respectivement dans `design/layouts/`, `design/views/`, `design/sections/` et `design/blocks/`.

| Code | Cause et solution |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | Les espaces de noms `docara`, `content`, `shell` et `ui` sont réservés. Utilisez celui du projet. |
| `DESIGN_ARTIFACT_JSON_INVALID` | Un fichier de `design/` contient du JSON invalide. Corrigez sa syntaxe. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | Le nom du fichier ou son `id` est incorrect. Nommez les vues `layout.<espace>.<nom>` ou `section.<espace>.<nom>`. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | La description utilise un espace de noms appartenant à un autre projet. Remplacez-le par celui de votre projet. |
| `DESIGN_ARTIFACT_DUPLICATE` | Deux descriptions ont le même `id`. Renommez-en une. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | Le répertoire `design/` ou l’un de ses sous-répertoires est absent ou symbolique, ou un fichier est mal placé. Utilisez des répertoires ordinaires sous `design/` : `layouts`, `views`, `sections` et `blocks`. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | Aucune mise en page par défaut n’est déclarée, ou plusieurs le sont. Désignez-en exactement une. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | La mise en page désigne une vue inexistante, ou la vue omet ou répète une région. Vérifiez la référence et placez chaque région exactement une fois dans la vue. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | La section désigne une vue ou un bloc introuvable, ses emplacements diffèrent de ceux de la vue ou elle ne convient pas à la région. Vérifiez-la avec `docara validate section <id>`. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | L’arborescence de la vue est mal formée, utilise une balise ou un attribut interdit ou répète un emplacement. Consultez les balises et attributs autorisés avec `docara schema view --json`. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | La définition indiquée n’est pas enregistrée. Reprenez un `id` indiqué par `docara list layout` ou par la commande correspondante pour `view`, `section` ou `block`. |

## Recettes de composition

Une recette de composition, déclarée par `composition_recipe` dans l’en-tête de la page, assemble la page à partir d’éléments existants.

| Code | Cause et solution |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | Une page avec recette contient également du texte. Déplacez le texte visible vers les sources de la recette et conservez uniquement la configuration entre les lignes `---` dans le fichier de la page. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | La recette modifie le plan de la page alors qu’elle doit le reproduire, ou la description est incomplète. Régénérez tout le site. Si le problème persiste, signalez-le. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | Une autre génération traite la même recette. Attendez sa fin avant de réessayer. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | Le résultat enregistré de la recette est endommagé, a été modifié manuellement ou n’a pas pu être écrit. Supprimez le répertoire `.docara/composition-recipe/` à la racine du projet, puis régénérez tout le site. |

## Voir aussi

- [Mise en page et régions](/fr/settings/layout-and-regions/)
- [Composition de l’interface](/fr/development/composition/)
- [Composants Smart](/fr/development/smart-components/)
- [Codes d’erreur](/fr/reference/errors/)
