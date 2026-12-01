---
description: Cómo compilar y verificar un sitio Docara con cada cambio. Incluye comandos para cualquier sistema de CI y un flujo de GitHub Actions para GitHub Pages.
tags: [ci, github-actions, github-pages, compilación-automática, verificación]
---

# Compilar en CI

Una compilación automática detecta errores antes de que lleguen al sitio. Cada cambio se compila desde cero, se comprueba y solo entonces se publica. Docara devuelve un código de salida distinto de cero ante cualquier error, de modo que el sistema de CI puede marcar la comprobación como fallida.

## Requisitos del servidor de compilación

- PHP 8.2 o posterior con las extensiones `ctype`, `dom`, `intl`, `json`, `libxml` y `mbstring`;
- Composer;
- Node.js 20 o posterior.

El sitio generado consta de archivos estáticos. El servidor de alojamiento no necesita PHP ni Node.js.

## Comandos para cualquier sistema de CI

Estos pasos funcionan en GitHub Actions, GitLab CI, Jenkins y scripts que se ejecuten en tu servidor. Ejecútalos desde la raíz del proyecto, donde se encuentran `docara.json` y `composer.json`.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| Paso | Qué comprueba |
| --- | --- |
| `composer install` | Instala la versión de Docara fijada en `composer.lock`. |
| `build production` | Compila el sitio y se detiene si hay errores en las páginas o la configuración. |
| `verify-static` | Comprueba enlaces, archivos, búsqueda y datos internos del directorio generado. |
| `qa report --min-score=80` | Falla si la calidad de la documentación obtiene menos de 80 puntos sobre 100. |
| `verify-page-weight.php` | Falla si una página o una imagen supera el tamaño máximo. |

Los dos últimos pasos son opcionales. Puedes guardar la puntuación mínima en `quality.min_score` dentro de `docara.authoring.json`, como se explica en [Calidad de la documentación](/es/authoring/documentation-quality/). Para los límites de tamaño, usa `--config=page-weight.json`. Consulta [Peso de las páginas](/es/build/verify/#peso-de-las-páginas).

Publica únicamente el directorio `build_production` una vez que hayan pasado todos los pasos.

## GitHub Actions y GitHub Pages

Este flujo compila el sitio cada vez que cambia `main` y lo publica en GitHub Pages. La documentación de Docara se compila de la misma manera.

Antes de la primera ejecución, activa **Settings → Pages → Source: GitHub Actions**. Después, guarda este archivo como `.github/workflows/docs.yml`:

```yaml {title=".github/workflows/docs.yml"}
name: Documentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Set the site address
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

Ten en cuenta lo siguiente:

- **Dirección del sitio.** Los sitios de proyecto de GitHub Pages se sirven desde un subdirectorio: `https://<owner>.github.io/<repository>/`. El paso «Set the site address» obtiene la dirección de GitHub y la escribe en `base_url` y `site_url`. El `docara.json` del repositorio puede conservar `"base_url": "/"` para el trabajo local. Con un dominio propio, GitHub devuelve una ruta vacía y el sitio se genera para la raíz. Consulta [Dirección del sitio](/es/settings/site-address/).
- **Solicitudes de incorporación.** En un evento `pull_request` el sitio se compila y se verifica, pero la condición `if` de `deploy` omite la publicación.
- **Versiones fijas de las acciones.** Las acciones se fijan a un commit exacto para que una etiqueta móvil o una versión nueva no alteren el flujo. Actualiza esas revisiones de forma explícita.

## Si falla una comprobación

Docara muestra el código de error entre corchetes. Búscalo en la [referencia de códigos de error](/es/reference/errors/) para conocer la causa y la solución. Para reproducirlo en tu equipo, ejecuta los mismos comandos desde `composer install`.

Problemas frecuentes en CI:

| Síntoma | Causa y solución |
| --- | --- |
| La compilación falla en CI pero funciona en local | Tu equipo usa otra versión de Docara. Guarda `composer.lock` en el repositorio y ejecuta `composer install` en lugar de `composer update`. |
| Las comprobaciones pasan, pero al publicar faltan estilos y los enlaces apuntan a lugares incorrectos | `base_url` no coincide con la dirección pública. `verify-static` comprueba el resultado respecto a su propio `base_url`. Revisa el paso que define la dirección del sitio. |
| `QUALITY_SCORE_BELOW_MINIMUM` | La puntuación de calidad está por debajo del mínimo. Ejecuta `qa report` en local y corrige primero las páginas que el informe marque como prioritarias. |

## Véase también

- [Verificar la compilación](/es/build/verify/)
- [Alojar el sitio](/es/build/hosting/)
- [Publicar y revertir una versión](/es/build/publish/)
- [Dirección del sitio](/es/settings/site-address/)
