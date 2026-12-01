---
description: Cómo preparar una copia de trabajo del motor de Docara, ejecutar las pruebas y compilar su documentación.
---

# Primeros pasos en el desarrollo

Esta guía está dirigida a quienes mantienen el motor de Docara. Para crear un sitio de documentación, consulta el [inicio rápido](/es/start/quick-start/).

## Preparar una copia de trabajo

1. Obtén el repositorio y abre su directorio raíz.
2. Comprueba que tienes PHP 8.2 o posterior.
3. Instala las versiones exactas de las dependencias indicadas en el archivo de bloqueo.

```bash
composer install
composer validate --strict --no-check-publish
```

Las pruebas de compilación requieren Node.js 20 o posterior. La copia de trabajo incluye la distribución fijada de SIMAI Framework, por lo que puedes trabajar sin instalar otra copia del framework. Si Node.js no está en `PATH`, define `DOCARA_NODE_BINARY`. Con la variable opcional `DOCARA_SIMAI_UI_ROOT` puedes usar otra distribución que implemente la misma especificación de recetas. El sitio no requiere una instalación adicional de dependencias con npm.

## Ejecutar las pruebas específicas

Elige las pruebas del subsistema responsable del contrato que modificas. Para Markdown portátil, componentes y salida estática:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

Una vez superadas estas pruebas, ejecuta la batería completa en secuencia:

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## Compilar la documentación

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Abre el sitio mediante HTTP y prueba la tarea modificada con el teclado, en ventanas de 1440, 768 y 390 px y con los temas claro y oscuro. Pulsa `Ctrl+C` para detener la vista previa.

## Preparar el cambio para su aceptación

- Separa la corrección de los cambios del responsable de Framework y de las operaciones de lanzamiento o publicación.
- Añade pruebas positivas y negativas antes de promover el cambio a la siguiente fase.
- Conserva el JSON canónico como referencia al comprobar el HTML generado.
- Compara dos compilaciones limpias para verificar que el resultado sea determinista.
- Entrega el SHA exacto del commit y especifica qué cubren los resultados.

Una prueba superada por sí sola no acredita que todo el sistema esté listo para producción o para su publicación.
