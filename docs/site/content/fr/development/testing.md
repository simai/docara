---
description: "Tester une modification de Docara : suites à exécuter avant de la transmettre et vérifications à effectuer dans la documentation générée."
---

# Tests

Avant de transmettre une modification, commencez par les tests ciblés et terminez par les vérifications complètes.

## Construction de sites

Ces tests couvrent l’analyse du Markdown, le menu, le sommaire de la page, le catalogue des composants et la construction du site :

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## Ensemble du dépôt

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

Les références générées ont leurs propres commandes de vérification avec `--check` :

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

Vérifiez aussi l’analyse du JSON, la création et la compilation d’un projet vierge, la reproductibilité entre deux compilations, les liens dans les sources et dans les pages générées, et l’absence de versions flottantes (`main`, `latest`). Examinez dans le navigateur la documentation et la page de présentation, en thème clair et sombre, sur écran large et étroit.

Exécutez les suites longues l’une après l’autre. Certains tests anciens partagent un répertoire temporaire.

## Documentation

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

La documentation générée doit respecter les conditions suivantes :

- Chaque page rédigée possède un seul titre H1.
- Chaque adresse publique correspond à un seul fichier Markdown. Aucune page ne se crée sans ce fichier.
- Tous les liens locaux ont une cible valide.
- Chaque enregistrement du rapport de compilation contient `main_source=pagebuilder_document_ir`. La compilation complète et celle d’une seule page produisent le même HTML.

Le catalogue des composants destiné aux outils est un résultat dérivé de la compilation. Il ne génère aucune page publique.

### Poids et chargement des pages

Le rapport `build_production.docara/performance.json` indique pour chaque page les styles, polices et scripts chargés immédiatement, le nombre de requêtes, le poids et les plus gros fichiers partagés. `verify-static` recalcule ces données et signale toute taille ou empreinte périmée. Le script `verify-page-weight.php` contrôle les seuils de poids (voir [Poids des pages](/fr/build/verify/#poids-des-pages)). Ajustez-les selon les mesures de votre projet : une référence technique, une page de présentation et un site simple ont des besoins différents.

### Aides à la lecture

Testez les erreurs attendues : profondeurs de sommaire 1 et 7, attributs `id` dupliqués dans le HTML, cible d’ancre absente et adresse mal encodée. Dans le navigateur, vérifiez le sommaire à droite sur grand écran, son ouverture sur tablette et téléphone, les liens ordinaires, le contour de focus et les boutons « Précédent » et « Suivant ». Aucun défilement horizontal ne doit être nécessaire.

## Voir aussi

- [Commencer à développer Docara](/fr/development/getting-started/)
- [Architecture](/fr/development/architecture/)
- [Vérifier la compilation](/fr/build/verify/)
