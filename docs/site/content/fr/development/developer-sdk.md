---
title: SDK pour les développeurs et les agents IA
description: "Trouver, créer, vérifier et prévisualiser un composant ou une mise en page du projet à l’aide des commandes Docara, à la main ou avec un agent IA."
tags: [développement, sdk, smart, conception, mcp, ia, sécurité]
---

# SDK pour les développeurs et les agents IA

Le SDK rassemble les commandes permettant à un développeur ou à un agent IA d’ajouter un composant ou une mise en page au projet sans modifier Docara. Les vérifications et les aperçus empruntent les mêmes registres et le même constructeur de pages que la compilation habituelle. Ce que le SDK valide peut donc être construit sur le site.

## Parcours rapide

Exécutez les commandes depuis la racine du projet :

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/fr/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/fr/project-demos/ --json
```

Pour un agent IA, la première commande est `capabilities`. Elle indique les opérations, paramètres et schémas disponibles dans la version de Docara installée. L’agent doit travailler à partir de cette réponse et ne pas présumer des fonctions d’un autre projet ou d’une version plus récente.

Le tutoriel [Votre premier composant de projet](/fr/start/first-component/) propose un exemple complet.

## Pas à pas

La ligne de commande, la sortie `--json` et le serveur MCP facultatif appellent les mêmes services Docara. Les règles de contrôle sont identiques.

### 1. Inventorier l’existant

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

Ces commandes ne font que lire. La réponse indique l’opération, son objet, le code du résultat, le responsable, le chemin du fichier, l’emplacement d’origine de la valeur et une suggestion.

### 2. Préparer le plan et prévisualiser le résultat

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/fr/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/fr/project-demos/ --json
```

L’option `--dry-run` n’écrit rien. Elle affiche les chemins et le contenu des futurs fichiers, les empreintes des fichiers actuels et l’identifiant du plan, `plan_id`. Pour l’aperçu, Docara construit un fragment de page avec le même code que pour la compilation, dans un dossier distinct de la sortie du site.

Dans un script, récupérez l’identifiant du plan avec `--json` :

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. Appliquer le plan

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

Seul le plan présenté lors de la simulation est appliqué. Avant d’écrire, Docara recalcule les empreintes. La commande s’arrête sans modification dans les cas suivants :

- Les paramètres ou les fichiers ont changé depuis la simulation.
- Un fichier existe déjà ou ne diffère d’un fichier existant que par la casse.
- Un chemin sort du répertoire du projet via `..` ou un lien.
- L’écriture touche les fichiers propres à Docara, le fichier de verrouillage, le résultat de compilation ou un dossier extérieur au projet.

### Si une opération est refusée

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

Laissez intacts le plan et les rapports. Corrigez la cause dans les fichiers du projet, reprenez l’inventaire et la simulation, puis utilisez le nouveau plan. Les codes et leurs solutions sont détaillés dans les [erreurs des outils de développement](/fr/reference/errors/developer/).

## Ce que vous pouvez examiner

`list`, `inspect` et `schema` s’appliquent aux composants (`smart`), mises en page (`layout`), vues (`view`), sections (`section`), blocs (`block`), fournisseurs (`provider`), données de test (`fixture`), états (`state`) et schémas (`schema`). Le texte et la sortie `--json` présentent le même résultat `docara.operation_result.v1`. Chaque constat porte un code stable, un niveau, un responsable, la source de la valeur, sa position dans le fichier et une suggestion.

`schema smart --json` renvoie le schéma de `manifest.json` tel que le maintient SIMAI Framework. Docara ajoute ses règles d’admission `docara.smart_admission.v1` sans introduire un second format. Un manifeste produit par la commande de génération peut être vérifié directement contre ce schéma.

`inspect smart` décrit de la même manière les composants de SIMAI Framework, de Docara et du projet. Leur format est `sf.smart_artifact_abi`, version `1.0.0`. Les champs `provider_adapter` et `template_abi` décrivent le mode d’intégration du fournisseur. L’ancien nom `sf5.smart.artifact.v1` subsiste uniquement comme alias de compatibilité (`storage_compatibility_alias`).

## Ce que le SDK peut écrire

`scaffold` crée uniquement de nouveaux fichiers dans `smart/` ou `design/`. Il n’écrase aucun composant et n’écrit ni dans `src/`, `resources/`, `content/`, `assets/`, ni dans le fichier de verrouillage, la sortie de compilation ou un autre dépôt. Les sorties de répertoire via `..`, les liens symboliques ou physiques, les espaces de noms dupliqués et les plans périmés sont refusés.

Le squelette de composant suit le format Smart de SIMAI Framework 5. Le squelette de conception crée une mise en page avec sa vue, une section avec sa vue et un bloc, déjà reliés entre eux. Les fichiers générés passent immédiatement les contrôles et peuvent être sélectionnés dans la configuration JSON d’une page. Vous pouvez ensuite les adapter dans les limites de leurs schémas.

## Vérification visuelle

```bash
docara qa smart ui.dropdown --page=/fr/project-demos/ --dry-run --json
```

La commande produit une prévisualisation isolée et un plan de captures : écran large ou étroit, thèmes clair et sombre, écriture de gauche à droite et de droite à gauche. Le plan précise la cible de chaque capture : composant, région ou mise en page entière.

La comparaison se déroule ensuite en trois étapes :

1. Un outil de pilotage du navigateur, facultatif pour le développement, capture une référence provisoire.
2. `docara qa --finalize-reference=<draft number>` vérifie les captures et valide la référence. Son identifiant couvre la page, les scénarios, les chemins des captures et l’empreinte de chaque image.
3. L’outil capture l’état courant. `docara qa --verify=<plan number>` le compare à la référence.

La vérification exige des captures pour chaque scénario, sans erreur d’accessibilité, erreur de console, défilement horizontal ni différence avec la référence. Docara recalcule les différences à partir des images elles-mêmes.

Pour `test layout` et `qa layout`, la page désignée par `--page` doit réellement utiliser la mise en page testée. Sinon, la commande s’arrête avec `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` ou `QA_LAYOUT_CONTEXT_MISMATCH`.

## MCP pour les agents IA

Le serveur MCP local s’exécute séparément :

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

Il expose les mêmes opérations : `capabilities`, `doctor`, `list`, `inspect`, `schema`, planification, `validate`, `test` et `qa`, sans mécanisme distinct de vérification ou de rendu. Par défaut, il fonctionne en lecture seule. Pour autoriser l’application d’un plan, examinez-le vous-même puis redémarrez le serveur avec `--allow-writes`. L’écriture reste limitée au dossier du projet et au `plan_id` exact. Le serveur MCP ne fonctionne que sur la machine de développement. Le site n’en a pas besoin.

## Quand reconstruire tout le site

Pour vérifier la modification d’une page existante, vous pouvez reconstruire cette page seule. Après la création, le renommage ou la suppression d’une page, ou une modification des paramètres communs, de `lang.json` ou des registres, reconstruisez le site entier afin d’actualiser ensemble menu, recherche et rapports.
