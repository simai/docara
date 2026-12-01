---
description: Plantillas minimal, showcase y set del comando init, archivos que crean, requisitos del entorno de compilación y comprobación de la instalación.
tags: [init, plantilla, proyecto-inicial]
---

# Plantillas y entorno de desarrollo

El comando `init` del [inicio rápido](/es/start/quick-start/) crea el proyecto a partir de una plantilla. Aquí puedes elegir una, consultar qué archivos genera y preparar el entorno de compilación.

## Elegir una plantilla

`init` acepta dos opciones principales: `--template` (`-t`) selecciona la plantilla y `--lang` (`-l`) el idioma de su contenido. La opción predeterminada es `--template=minimal --lang=en`, un pequeño sitio funcional en inglés. Elige la plantilla en la primera ejecución de `init` ([paso 1 del inicio rápido](/es/start/quick-start/#1-crea-un-proyecto)). Si el proyecto ya existe, `init` se detiene.

```bash
# Sitio pequeño en inglés (opción predeterminada)
php vendor/bin/docara init .

# El mismo sitio en ruso
php vendor/bin/docara init . --lang=ru

# Catálogo de componentes, página de presentación, guías anidadas y ejemplos Smart
php vendor/bin/docara init . --template=showcase --lang=ru

# Sitio del conjunto de componentes de SIMAI Framework con identificador «view»
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| Plantilla | Contenido | Idiomas |
| --- | --- | --- |
| `minimal` | Página de inicio, página de redacción (Markdown, código, tablas y `:::example`) y página de componentes (alerta, botón y componente JSON `:::ui.button`) | `en`, `ru` |
| `showcase` | Catálogo de componentes, página de presentación, guías anidadas y ejemplos Smart del proyecto | `ru` |
| `set` | Sitio de un conjunto de componentes de SIMAI Framework: resumen, integración, componentes, demostraciones y cambios | `en`, `ru` |

La plantilla `showcase` solo está disponible en ruso. Con `--template=showcase --lang=en`, el comando devuelve un mensaje de error sin escribir archivos.

## Sitio de un conjunto de componentes

La plantilla `set` genera la documentación de un conjunto de componentes de SIMAI Framework. El menú incluye estas cinco secciones en el orden indicado:

| Sección | Página | Qué personalizar |
| --- | --- | --- |
| Resumen | `index.md` | La tabla de componentes y la licencia |
| Integración | `connection.md` | La tabla de versiones; el fragmento de integración ya contiene el identificador del conjunto |
| Componentes | `components/` | Una página por componente en lugar del ejemplo `first-component.md` |
| Demostraciones | `demos/` | Las páginas con pantallas hechas con los componentes |
| Cambios | `changes.md` | Una sección por versión del conjunto |

`--set` es el identificador que figura en el archivo `set.json` del conjunto, por ejemplo, `view`. La plantilla lo coloca en `data-sf-sets`, en `SF_BOOT_CONFIG` y en los títulos. Si lo omites, se usa `my-set`. Si contiene mayúsculas o espacios, `init` lo rechaza sin escribir archivos. En lugar de los cuatro directorios habituales por tipo de página, `docara.authoring.json` asigna un tipo a cada sección: el resumen es una página de presentación, los componentes y los cambios son páginas de referencia, y la integración y las demostraciones son artículos.

Si el paquete del conjunto está fijado en `simai-framework.lock.json`, el bloque `shell.set-passport` de la región `footer` añade los datos de la versión al pie de cada página. Consulta [Datos del conjunto de componentes en el pie de página](/es/settings/layout-and-regions/#datos-del-conjunto-de-componentes-en-el-pie-de-página).

## Entorno de compilación

Docara incluye una distribución fijada de SIMAI Framework y el entorno de ejecución de Composition Recipe. No necesitas una copia independiente de Framework ni variables de entorno para localizarla.

Node.js debe estar disponible mediante el comando `node`. Si está instalado en otra ubicación, define `export DOCARA_NODE_BINARY=/ruta/a/node` en el entorno de compilación, incluidas las comprobaciones automáticas y las actualizaciones de Docara.

Para verificar la instalación sin compilar, usa dos comandos: `capabilities` muestra la versión y las funciones disponibles, y `doctor` comprueba el estado de los contratos del proyecto.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## Actualización

Actualiza Docara con `php vendor/bin/docara upgrade`. Para volver a la última versión verificada, ejecuta `php vendor/bin/docara upgrade --rollback=latest`. Encontrarás el procedimiento y sus comprobaciones en [Actualizar Docara](/es/build/update/).

## Archivos que crea la plantilla

La plantilla `minimal` con `--lang=ru` crea estos archivos:

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

Con `--lang=en`, el contenido se guarda en `content/en/`. El sitio es monolingüe y las rutas no llevan prefijo de idioma: `/`, `/writing/` y `/components/`.

Los cuatro directorios organizan la documentación por tipo de página: tutorial, guía práctica, referencia y explicación. Cada uno contiene un ejemplo breve que puedes sustituir por tu propio contenido. `docara.authoring.json` activa la validación de los tipos de página. `AGENTS.md` describe las mismas convenciones para los agentes de IA. Consulta [Perfiles de página](/es/authoring/page-profiles/).

## Véase también

- [Archivos del proyecto](/es/start/project-files/): finalidad de cada archivo y directorio
- [Comandos de la CLI](/es/reference/cli/): todas las opciones de `init`, `capabilities` y `doctor`
