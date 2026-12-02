---
description: Comprendre les vérifications internes de Docara, signaler une erreur du moteur et reconnaître les contrôles réussis dans la sortie des commandes.
tags: [erreur, erreur-interne, signalement, validate, doctor]
---

# Erreurs internes

Docara vérifie la cohérence de ses propres descriptions de composants, de ses modèles et des données intermédiaires de génération. Si une vérification interne échoue, la cause est indépendante du contenu et des paramètres de votre projet.

## Marche à suivre

1. Relancez une génération complète avec `docara build <environnement>`. Une génération précédente interrompue peut être à l’origine de l’erreur.
2. Vérifiez que l’installation de Docara est complète et que ses fichiers n’ont pas été modifiés à la main. `composer install` restaure les fichiers du paquet à partir de `composer.lock`.
3. Si l’erreur persiste, signalez-la dans le [dépôt Docara](https://github.com/simai/docara/issues). Joignez le code, la sortie de `docara doctor --json` et, si possible, la page où la génération s’est arrêtée. Retirez les mots de passe et les jetons.

Évitez de modifier les fichiers générés pour contourner l’erreur. La génération suivante remplacera vos modifications.

## Codes des vérifications internes

### Analyse de la page

Ces vérifications portent sur la représentation intermédiaire que Docara construit avant le rendu.

| Code | Vérification |
| --- | --- |
| `DOCUMENT_AST_EMPTY`, `DOCUMENT_AST_INVALID`, `DOCUMENT_IR_EMPTY`, `DOCUMENT_INPUT_INVALID` | L’analyse de la page produit une structure valide et non vide. |
| `DOCUMENT_IR_SOURCE_LOCATION_INVALID`, `DOCUMENT_IR_SOURCE_NODE_TYPE_INVALID`, `DOCUMENT_SOURCE_SPAN_INVALID` | Chaque bloc possède un emplacement précis dans le fichier source. |
| `DOCUMENT_HEADING_INVALID`, `DOCUMENT_LINK_INVALID`, `DOCUMENT_MARKDOWN_NODE_INVALID` | L’analyse préserve les titres, les liens et le Markdown ordinaire. |
| `DOCUMENT_IR_COMPONENT_NODE_INVALID`, `DOCUMENT_IR_COMPONENT_BLOCK_NODE_INVALID`, `DOCUMENT_IR_CONTAINER_NODE_INVALID`, `DOCUMENT_COMPONENT_RENDERER_NODE_INVALID`, `DOCUMENT_COMPONENT_BLOCK_RENDERER_NODE_INVALID` | Le moteur de rendu reçoit les blocs et les composants sous la forme attendue. |
| `DOCUMENT_SMART_CALL_NODE_INVALID`, `DOCUMENT_SMART_COMPONENT_NODE_INVALID`, `DOCUMENT_SMART_COMPONENT_ORDINAL_INVALID`, `DOCUMENT_SMART_VIEW_INVALID` | Les appels de composants Smart sont numérotés et transmis intégralement au moteur de rendu. |
| `DOCUMENT_CONTAINER_CONTRACT_MISSING`, `DOCUMENT_CONTAINER_ORDER_INVALID`, `DOCUMENT_CONTAINER_SLOT_INVALID`, `DOCUMENT_CONTAINER_DEPTH_SEMANTICS_INVALID`, `DOCUMENT_CONTAINER_RENDERER_INVALID`, `DOCUMENT_CONTAINER_RENDERER_UNSUPPORTED`, `DOCUMENT_CONTAINER_CHILD_ARTIFACTS_REQUIRED` | L’imbrication des bandes, des grilles et des cartes est entièrement décrite. |
| `DOCUMENT_IR_RENDERER_UNKNOWN`, `DOCUMENT_IR_RENDERER_DUPLICATE` | Chaque type de bloc possède exactement un mode de rendu. |
| `DOCUMENT_OUTLINE_PARSE_FAILED`, `DOCUMENT_OUTLINE_SERIALIZE_FAILED` | Le sommaire est construit à partir de la page générée. |

### Rendu de la page

| Code | Vérification |
| --- | --- |
| `PAGE_BUILDER_FAILED` | Ce code signale une erreur de rendu. La cause initiale figure après les deux-points dans le message. Si elle contient un autre code, recherchez-le dans ce catalogue. |
| `PAGE_BUILDER_DOCUMENT_ARTIFACT_REQUIRED`, `PAGE_BUILDER_DOCUMENT_IR_REQUIRED`, `RENDER_ARTIFACT_HTML_REQUIRED` | Chaque page dispose d’un document analysé et de son rendu HTML. |
| `RESOLVED_BLOCK_PLAN_INVALID`, `RESOLVED_RENDER_PLAN_INVALID`, `RESOLVED_SMART_PLAN_INVALID`, `COMPOSITION_RECIPE_PAGE_RESULT_INVALID` | Le plan de rendu de la page est complet. |
| `DECLARATIVE_BLOCK_RENDERER_UNSUPPORTED`, `DECLARATIVE_DOCUMENT_ELEMENT_INVALID`, `DECLARATIVE_DOCUMENT_MARKDOWN_INVALID`, `DECLARATIVE_DOCUMENT_NODES_REQUIRED`, `DECLARATIVE_DOCUMENT_NODE_INVALID`, `DECLARATIVE_DOCUMENT_NODE_RESOLVERS_REQUIRED`, `DECLARATIVE_DOCUMENT_NODE_RESOLVER_DUPLICATED`, `DECLARATIVE_DOCUMENT_RENDERERS_REQUIRED`, `DECLARATIVE_DOCUMENT_RENDERER_DUPLICATED`, `DECLARATIVE_DOCUMENT_SMART_INVALID`, `DECLARATIVE_REGION_SMART_INVALID` | Le modèle de page a reçu toutes les parties du document et des régions. |
| `LAYOUT_DESCRIPTOR_INVALID`, `LAYOUT_REGION_INVALID`, `NAVIGATION_SCOPE_INVALID` | La description de la mise en page concorde avec ses régions et sa navigation. |
| `SURFACE_SEMANTIC_FRAME_INVALID`, `SURFACE_SEMANTIC_PADDING_INVALID`, `SURFACE_SEMANTIC_TONE_INVALID`, `SURFACE_PADDING_2XL_REQUIRES_CONTAINER` | Les styles de la bande et de la bannière d’accueil utilisent des valeurs validées. |
| `MARKDOWN_HERO_EFFECT_ANCHOR_MISSING` | Une bannière d’accueil avec effet d’arrière-plan réserve un emplacement à cet effet. |
| `SMART_INVOCATION_INVALID`, `SMART_TEMPLATE_CONTEXT_INVALID`, `SMART_CONTEXT_BRANDING_INVALID` | Le modèle de composant Smart a reçu toutes ses données. |

### Descriptions intégrées à Docara

| Code | Vérification |
| --- | --- |
| `TYPED_COMPONENT_SOURCE_INVALID`, `TYPED_COMPONENT_DEFINITION_INVALID`, `TYPED_COMPONENT_DEFINITION_MISMATCH`, `TYPED_COMPONENT_DUPLICATE`, `TYPED_COMPONENT_RENDERER_UNKNOWN` | Les descriptions des blocs Docara sont présentes, uniques et conformes au code de rendu. |
| `CONTENT_COMPONENT_REGISTRY_EMPTY`, `CONTENT_COMPONENT_DEFINITION_INVALID`, `CONTENT_COMPONENT_TEMPLATE_INVALID`, `CONTENT_COMPONENT_ALIAS_INVALID`, `CONTENT_COMPONENT_ALIAS_MISMATCH`, `CONTENT_COMPONENT_PROP_CONTRACT_INVALID`, `CONTENT_COMPONENT_SLOT_CONTRACT_INVALID`, `CONTENT_COMPONENT_NORMALIZATION_INVALID` | Les descriptions des composants en ligne sont valides. |
| `SCHEMA_INVALID`, `SCHEMA_NOT_FOUND` | Les schémas de configuration sont inclus dans le paquet et lisibles. |
| `NATIVE_MARKDOWN_PROFILE_INVALID` | Les constructions Markdown prises en charge correspondent aux extensions activées. |
| `DOCARA_AI_CONTRACT_INVALID`, `DOCARA_AI_CONTRACT_MISSING` | La description des capacités destinées aux agents IA est incluse dans le paquet. |
| `SDK_RESULT_CONTRACT_INVALID` | La sortie de la commande avec `--json` respecte son schéma. |
| `TARGET_SITE_JSON_FORBIDDEN`, `TARGET_PUBLIC_INPUT_FORBIDDEN`, `TARGET_COMPOSITION_KIND_INVALID`, `TARGET_CONFIG_PROSE_FORBIDDEN`, `TARGET_COMPONENT_PROSE_FORBIDDEN` | Les fichiers du paquet sont exclus des données d’entrée du site et les paramètres des composants ne contiennent pas le texte des pages. |

### Génération de l’interface du site et des catalogues

| Vérification | Codes |
| --- | --- |
| Le catalogue de composants est complet. Chaque composant indique son responsable, sa source, ses variantes vérifiées et ses limitations réelles. | `COMPONENT_CATALOG_DUPLICATE_ID`, `COMPONENT_CATALOG_ENTRY_INVALID`, `COMPONENT_CATALOG_FAMILY_CONTRACT_INVALID`, `COMPONENT_CATALOG_GAP_INCOMPLETE`, `COMPONENT_CATALOG_GAP_OWNER_REQUIRED`, `COMPONENT_CATALOG_HASH_MISMATCH`, `COMPONENT_CATALOG_ID_INVALID`, `COMPONENT_CATALOG_MANIFEST_REFERENCE_MISMATCH`, `COMPONENT_CATALOG_METADATA_INVALID`, `COMPONENT_CATALOG_ORDER_INVALID`, `COMPONENT_CATALOG_OVERCLAIM_FORBIDDEN`, `COMPONENT_CATALOG_PATH_INVALID`, `COMPONENT_CATALOG_PROVENANCE_UNSAFE`, `COMPONENT_CATALOG_PROVIDER_REVISION_MISMATCH`, `COMPONENT_CATALOG_PUBLIC_SLUG_INVALID`, `COMPONENT_CATALOG_REFERENCE_MISSING`, `COMPONENT_CATALOG_REQUIREMENT_EXECUTABLE_FORBIDDEN`, `COMPONENT_CATALOG_SMART_ADMISSION_MISMATCH`, `COMPONENT_CATALOG_SMART_CONSTRAINTS_INVALID`, `COMPONENT_CATALOG_SMART_METADATA_INVALID`, `COMPONENT_CATALOG_SMART_METADATA_PROVENANCE_FORBIDDEN`, `COMPONENT_CATALOG_SMART_METADATA_WIDENS_MANIFEST`, `COMPONENT_CATALOG_SMART_POLICY_MISMATCH`, `COMPONENT_CATALOG_SMART_PROP_ENUM_INVALID`, `COMPONENT_CATALOG_SMART_PROP_INVALID`, `COMPONENT_CATALOG_SMART_PROP_RULE_INVALID`, `COMPONENT_CATALOG_SMART_PROP_TYPE_UNSUPPORTED`, `COMPONENT_CATALOG_SMART_PROVENANCE_MISMATCH`, `COMPONENT_CATALOG_SOURCE_INVALID`, `COMPONENT_CATALOG_SUPPORTED_EVIDENCE_REQUIRED`, `COMPONENT_CATALOG_UNSUPPORTED_DEMO_FORBIDDEN`, `COMPONENT_CATALOG_VARIANT_COVERAGE_MISMATCH`, `COMPONENT_CATALOG_VARIANT_COVERAGE_REQUIRED`, `COMPONENT_SOURCE_METADATA_HASH_MISMATCH`, `COMPONENT_SOURCE_METADATA_INVALID`, `COMPONENT_SOURCE_METADATA_MISSING`, `COMPONENT_SOURCE_METADATA_ORDER_INVALID`, `COMPONENT_SOURCE_METADATA_REFERENCE_MISSING` |
| Les modèles de l’interface du site, leurs données et le chargement des styles. | `DECLARATIVE_BLADE_CACHE_UNAVAILABLE`, `DECLARATIVE_BLADE_COMPILE_FAILED`, `DECLARATIVE_DEFINITION_INVALID`, `DECLARATIVE_DEFINITION_MISSING`, `DECLARATIVE_DOCUMENT_NODE_CONTRACT_INVALID`, `DECLARATIVE_DOCUMENT_NODE_UNSUPPORTED`, `DECLARATIVE_DOCUMENT_RENDERER_UNSUPPORTED`, `DECLARATIVE_GENERATED_ASSET_INVALID`, `DECLARATIVE_GENERATED_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_MOBILE_TOC_HEADING_CONTRACT_INVALID`, `DECLARATIVE_NAVIGATION_NODE_INVALID`, `DECLARATIVE_OUTLINE_ITEM_INVALID`, `DECLARATIVE_PORTABLE_TEMPLATE_CONTEXT_INVALID`, `DECLARATIVE_PRIMARY_ASSET_BASE_INVALID`, `DECLARATIVE_PRIMARY_COPY_REQUIRED`, `DECLARATIVE_PRIMARY_INPUT_REQUIRED`, `DECLARATIVE_PRIMARY_REGIONS_REQUIRED`, `DECLARATIVE_PUBLISHER_ASSET_INVALID`, `DECLARATIVE_PUBLISHER_ASSET_MISSING`, `DECLARATIVE_PUBLISHER_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_RENDERED_CONTENT_PARITY_FAILED`, `DECLARATIVE_SHELL_ASSET_MISSING`, `DECLARATIVE_SHELL_STYLESHEET_LINKS_INVALID`, `DECLARATIVE_SMART_ASSET_INVALID`, `DECLARATIVE_SMART_ASSET_MISSING`, `DECLARATIVE_SMART_ASSET_PUBLICATION_FAILED`, `DECLARATIVE_SMART_PROVIDER_UNAVAILABLE`, `DECLARATIVE_TEMPLATE_CONTEXT_INVALID`, `DECLARATIVE_TEMPLATE_EMPTY`, `DECLARATIVE_TEMPLATE_NOT_ALLOWED`, `DECLARATIVE_TEMPLATE_UNSAFE`, `DECLARATIVE_THEME_ASSET_INVALID`, `DECLARATIVE_VIEW_IDENTITY_INVALID`, `DECLARATIVE_VIEW_REGION_UNRESOLVED`, `DECLARATIVE_VIEW_SLOT_UNRESOLVED`, `DECLARATIVE_VIEW_UTILITY_REGISTRY_INVALID`, `DECLARATIVE_VIEW_UTILITY_REGISTRY_MISSING`, `PORTABLE_LOCAL_ASSET_RECEIPT_INVALID` |
| Le registre des composants Smart et leurs modes de rendu. | `SMART_CONTEXT_ADAPTER_DUPLICATE`, `SMART_CONTEXT_ADAPTER_UNKNOWN`, `SMART_PROVIDER_ADAPTER_INVALID`, `SMART_PROVIDER_DESCRIPTOR_MISMATCH`, `SMART_PROVIDER_DUPLICATE`, `SMART_PROVIDER_RESOLVER_DUPLICATE`, `SMART_REGISTRY_ASSET_NOT_FOUND`, `SMART_REGISTRY_DUPLICATE_ALIAS`, `SMART_REGISTRY_DUPLICATE_ASSET`, `SMART_REGISTRY_DUPLICATE_COMPONENT`, `SMART_REGISTRY_KEY_MISMATCH`, `SMART_REGISTRY_TEMPLATE_NOT_FOUND`, `SMART_RENDER_STRATEGY_DUPLICATE`, `SMART_RENDER_STRATEGY_UNKNOWN`, `SMART_TEMPLATE_ABI_UNKNOWN` |
| Le registre des liaisons de données et des descriptions de design intégrées. | `BINDING_ALIAS_COLLISION`, `BINDING_DESCRIPTOR_INVALID`, `BINDING_DUPLICATE`, `BINDING_NAMESPACE_COLLISION`, `BINDING_NAMESPACE_FORBIDDEN`, `BINDING_NAMESPACE_INVALID`, `BINDING_PROVENANCE_INVALID`, `BINDING_PROVIDER_DUPLICATE`, `BINDING_RESOLVER_OUTPUT_FORBIDDEN`, `DESIGN_PROVIDER_DUPLICATE`, `DESIGN_PROVIDER_INVALID`, `DESIGN_PROVIDER_NAMESPACE_INVALID` |
| Une seconde vérification porte sur les icônes, badges, boutons, touches et alertes. En général, un code `MARKDOWN_…` du [catalogue des erreurs de contenu](/fr/reference/errors/content/) apparaît en premier. Sont également vérifiés la langue du contenu, le catalogue des paramètres et les préférences de lecture. | `CONTENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `CONTENT_COMPONENT_BLOCK_HEADING_REQUIRED`, `CONTENT_COMPONENT_DOCUMENT_BODY_REQUIRED`, `CONTENT_COMPONENT_INLINE_BODY_FORBIDDEN`, `CONTENT_COMPONENT_SLOT_REQUIRED`, `CONTENT_COMPONENT_UNKNOWN`, `CONTENT_LANGUAGE_ROOT_INVALID`, `PUBLIC_SCHEMA_DESCRIPTIONS_INVALID`, `PUBLIC_SCHEMA_REFERENCE_INVALID`, `PUBLIC_SCHEMA_REFERENCE_UNKNOWN`, `READER_PREFERENCE_DUPLICATE`, `READER_PREFERENCE_UNKNOWN` |

## Contrôles réussis

`docara doctor` et `docara validate` énumèrent également les contrôles réussis, y compris avec `--json`. Le statut `pass` indique qu’aucune correction n’est nécessaire.

| Code | Élément validé |
| --- | --- |
| `PROJECT_CONFIG_VALID` | Les paramètres du projet. |
| `SCHEMA_CATALOG_VALID` | Le catalogue des schémas de configuration. |
| `SMART_REGISTRY_VALID`, `DESIGN_REGISTRY_VALID`, `BINDING_REGISTRY_VALID` | Les listes de composants Smart, de descriptions de design et de liaisons. Le nombre d’éléments figure à côté de chacune. |
| `DESIGN_ARTIFACT_VALID` | Une description de design. |
| `PAGE_MARKDOWN_VALID` | Le Markdown d’une page. |
| `DOCUMENTATION_SOURCES_VALID`, `DOCUMENTATION_SOURCE_VALID` | Les sources de suivi de la documentation, ensemble ou individuellement. |
| `PROJECT_REGISTRIES_VALID` | L’ensemble des registres du projet, avec le nombre de composants et de descriptions de design. |
| `COMPOSITION_EXPANDED`, `SAFE_VIEW_TREE_VALIDATED` | La structure de la page est assemblée à partir des régions. Les balises et les attributs de son arbre ont été vérifiés. |
| `AUTHOR_EXECUTABLE_SURFACES` | Le statut `absent` indique que les paramètres de la page ne contiennent ni modèle ni code. |

## Voir aussi

- [Codes d’erreur](/fr/reference/errors/)
- [Dépannage](/fr/troubleshooting/)
