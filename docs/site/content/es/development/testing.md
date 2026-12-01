---
description: Qué pruebas ejecutar antes de entregar un cambio en Docara y qué verificar en la documentación compilada.
---

# Pruebas

Antes de entregar un cambio, empieza por las pruebas específicas y termina con las del proyecto completo.

## Compilación de sitios

Pruebas del análisis de Markdown, el menú, el índice de la página, el catálogo de componentes y la compilación del sitio:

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

## Repositorio completo

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

Comprueba las referencias generadas mediante los comandos específicos con `--check`:

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

Verifica también el análisis de los archivos JSON, la creación y compilación de un proyecto desde cero, que dos compilaciones den el mismo resultado, los enlaces en fuentes y páginas compiladas, y la ausencia de versiones flotantes (`main`, `latest`). Revisa en el navegador tanto la documentación como la página de presentación, con temas claro y oscuro y pantallas anchas y estrechas.

Ejecuta las baterías de pruebas largas de una en una: algunas pruebas antiguas comparten directorio temporal.

## Documentación

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

La documentación compilada debe cumplir estas condiciones:

- Un único H1 en cada página escrita por un autor.
- Exactamente un archivo Markdown por dirección pública. Ninguna página puede generarse sin ese archivo.
- Todos los enlaces locales funcionan.
- Todos los registros de compilación contienen `main_source=pagebuilder_document_ir`, y cada página produce el mismo HTML al compilarse sola o con todo el sitio.

El catálogo de componentes legible por máquinas se deriva de la compilación y no crea páginas públicas.

### Peso y carga de las páginas

El registro `build_production.docara/performance.json` detalla por página los estilos, las fuentes y los scripts de carga inmediata, el número de solicitudes, el tamaño y los archivos compartidos más grandes. `verify-static` recalcula los datos y rechaza tamaños o hashes desactualizados. Los umbrales se definen en `verify-page-weight.php`; consulta [Peso de la página](/es/build/verify/#peso-de-las-páginas). Ajústalos a partir de mediciones de tu proyecto: una referencia, una página de presentación y un sitio sencillo tienen necesidades distintas.

### Contexto de lectura

Incluye casos negativos: profundidades de encabezado 1 y 7, valores `id` duplicados en el HTML, un enlace a un ancla inexistente y una dirección mal codificada. En el navegador comprueba el índice derecho en pantalla ancha, el índice desplegable en tabletas y teléfonos, los enlaces normales, la visibilidad del foco y los botones “Anterior” y “Siguiente” sin desplazamiento horizontal.

## Véase también

- [Primeros pasos en el desarrollo](/es/development/getting-started/)
- [Arquitectura](/es/development/architecture/)
- [Verificar la compilación](/es/build/verify/)
