---
description: Schémas JSON des fichiers de configuration et des fichiers internes de Docara, correspondance entre fichiers et schémas, et contrôles supplémentaires à la génération.
---

# Schémas JSON

Les fichiers de configuration et les fichiers internes de Docara sont décrits par des schémas JSON. Docara utilise JSON Schema Draft 2020-12 et rejette les champs inconnus, les valeurs de type incorrect et les chemins dangereux.

| Identifiant du schéma | Fichier | Rôle |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | Configuration du site |
| `docara.section.v1` | `section.json` | Paramètres hérités d’une section |
| `docara.page.v1` | `<page>.page.json` | Configuration d’une page |
| `docara.redirects.v1` | Fichier indiqué par `redirects_file` | Redirections internes |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | Rapport des redirections publiées avec la langue, le sens d’écriture et les libellés de chaque destination. Le vérificateur accepte aussi les rapports v1 des versions antérieures. |
| `docara.component_call.v1` | Appel de composant normalisé | Forme de l’identifiant et des paramètres. L’autorisation du composant détermine quels appels sont possibles. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | Versions verrouillées de l’environnement d’exécution, des descriptions de composants et des ressources |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | Entrée dans les sources du paquet | Une fiche du catalogue de composants |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | Définition d’un composant typé |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | Catalogue des composants pour une génération précise |
| `docara.search_index.v1` | `_docara/search-index.json` | Index de recherche local |
| `docara.lang.v1` | `content/<locale>/lang.json` | Libellés partagés de l’interface dans une langue donnée |
| `docara.translation_lock.v1` | `translations.lock.json` | Empreintes des traductions acceptées, niveau de vérification et exclusions |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | Rapport déterministe sur les pages et clés de chaque langue |
| `docara.documentation_source.v1` | JSON des sources du projet ou fournisseur intégré | Contrat public de ce que décrit la documentation |
| `docara.documentation_lock.v1` | `documentation.lock.json` | Correspondances validées entre pages, exemples et empreintes de l’API source |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | Rapport sur la mise à jour de la documentation par rapport au code source |
| `docara.authoring.v1` | `docara.authoring.json` | [Profils de page](/fr/authoring/page-profiles/) utilisés par `docara validate page` |

Un autre fichier du projet, `page-weight.json`, fixe les budgets de poids des pages pour le script `verify-page-weight.php`. Il n’a pas de schéma Docara. Son usage est décrit dans [Vérifier le site généré](/fr/build/verify/). Pour les formats de `redirects.json` et de `lang.json`, consultez respectivement [Redirections](/fr/authoring/redirects/) et [Libellés de l’interface](/fr/reference/lang-json/).

## Exemples vérifiés

Configuration minimale valide d’un site :

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

Configuration invalide comportant un champ inconnu :

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

Le deuxième exemple illustre l’erreur attendue. Ne le copiez pas dans votre projet.

## Champs et niveaux de configuration

Le guide [Site, section et page](/fr/settings/levels-and-inheritance/) présente les champs disponibles à chaque niveau, leur héritage et leurs valeurs intégrées. Les fiches [docara.json](/fr/reference/docara-json/) et [section.json et page.json](/fr/reference/section-and-page/) détaillent les types et les règles de validation de chaque champ.

Une branche de présentation doit contenir au moins un champ. Docara rejette `{}` et `[]`. Pour la réinitialiser explicitement, indiquez `{"$reset": true}`. Vous pouvez ajouter de nouvelles clés dans la même branche. Les valeurs du projet initial, comme l’activation de la recherche, proviennent du fichier `docara.json` fourni.

## Catalogue de composants du site généré

Le catalogue lisible par machine réunit le Markdown ordinaire, les composants typés de Docara et les composants Smart autorisés par la version verrouillée du framework. Certaines entrées signalent des besoins auxquels aucun composant disponible ne répond encore. Elles ne fournissent aucune syntaxe d’appel.

La racine du catalogue contient les informations immuables sur la version du framework et son fournisseur, les entrées triées, `content_sha256` et une courte liste des fonctionnalités hors périmètre. Les entrées sources et les exemples de référence détaillent les paramètres, états, limites et exemples. Vous les trouverez dans la [référence des composants](/fr/components/).

Docara génère `_docara/component-catalog.json`. Ne modifiez pas ce fichier à la main. Ni le catalogue généré, ni le Markdown, ni le JSON de présentation ne permettent d’élargir la liste des composants Smart autorisés.

## Plan d’une page après génération

Avant d’écrire le HTML, Docara prépare pour chaque page un plan résolu qui permet d’expliquer le résultat.

Le rapport `build_<environment>.docara/resolved-page-plans.json` se trouve à côté du répertoire de sortie. Il contient un tableau des pages comportant les données suivantes.

| Champ | Signification |
| --- | --- |
| `resolved_page_plan.configuration` | Configuration après application de l’héritage |
| `trace` | Fichiers d’entrée avec leur rôle, leur schéma et leur empreinte SHA-256 |
| `provenance` | Fichier à l’origine de chaque valeur |
| `canonical_hash` | Empreinte du plan canonique |
| `component_runtime` | Appels de composants et plan des ressources |
| `output`, `url` | Emplacement du fichier et adresse publique |
| `declarative.plan.schema` | Version du plan complet `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | Structure validée de la mise en page |
| `declarative.plan.regions.*[].slots` | Emplacements nommés de la section |
| `declarative.plan.regions.*[].blocks` | Appels des blocs avec leur identifiant stable, leur emplacement et leur composant Smart |
| `declarative.plan.diagnostics` | Résultat de la composition et de la validation de l’arbre de vue |

Le plan généré sert au diagnostic et à l’intégration. Pour changer la page, modifiez le Markdown ou le JSON source, puis relancez la génération.

Les valeurs finales de `/reading/breadcrumbs`, `/reading/toc`, `/reading/toc_depth` et `/reading/previous_next` figurent dans `configuration`, et leur origine dans `provenance`. Le fil d’Ariane, le sommaire et les liens vers les pages voisines sont calculés de manière déterministe à partir du contenu et de la structure canonique du site. Le plan ne les stocke pas comme des paramètres modifiables.

## Contrôles supplémentaires

Le schéma valide la structure d’un fichier. Lors de la génération, Docara vérifie également les éléments suivants.

- Les chemins existent et restent dans leurs répertoires autorisés.
- Les liens symboliques et les noms de répertoires de sortie réservés respectent les contraintes.
- Les fichiers de l’identité visuelle ont le type, la taille et l’empreinte attendus.
- Le verrouillage du framework est cohérent et les références de version sont immuables.
- Les descriptions de composants, leurs paramètres, leurs dépendances et la répartition des ressources sont cohérents.
- Chaque page appartient à une langue déclarée. Docara contrôle les balises BCP 47, l’absence de chevauchement des répertoires linguistiques et de cycles entre langues de repli, le réglage `locales.missing_page_policy` et la valeur distincte de `documentation_version`.
- Les destinations des redirections existent, les adresses restent dans `base_url` et il n’y a ni collision, ni chaîne, ni cycle.
- Deux pages ne peuvent pas écrire dans le même fichier.

Un fichier JSON conforme au schéma peut donc encore faire échouer la génération si une ressource externe ou une règle de génération ne répond pas aux critères.
