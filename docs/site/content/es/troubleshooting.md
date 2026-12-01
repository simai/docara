# Solución de problemas

Localiza el síntoma, corrige el Markdown o el JSON de origen y vuelve a compilar. Los archivos de `build_local` y `build_production` se reemplazan en la siguiente compilación.

Si la compilación u otro comando muestra un código entre corchetes, por ejemplo
`[FRONT_MATTER_KEY_UNKNOWN]`, búscalo en la
[referencia de códigos de error](/es/reference/errors/) para conocer la causa y la solución.

## Composer no encuentra la versión 3.x

El mensaje `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` indica que Composer solo encuentra la rama 2.x. Docara 3.x está en Packagist. Suele ocurrir porque la caché de metadatos de Composer está obsoleta o porque `repositories` en `composer.json` apunta al repositorio anterior. Elimina esa entrada, vacía la caché y repite la instalación:

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer solicita una extensión de PHP

Un mensaje como `simai/docara requires ext-intl * -> it is missing from your system` indica que falta una extensión de PHP. Docara utiliza `ctype`,
`dom`, `intl`, `json`, `libxml` y `mbstring`. Instala la extensión para la
versión que muestra `php -v` y comprueba que aparece en `php -m`.

## `init` no permite crear el proyecto

`Initialization requires an empty target directory` significa que el directorio
ya contiene archivos. `init` acepta un directorio vacío o uno que solo contenga
`composer.json`, `composer.lock` y `vendor/` tras ejecutar `composer require`. También admite
`.git/`, `.gitignore`, `.gitattributes` y `.DS_Store`. Crea el proyecto en otro directorio o traslada los archivos ajenos.

`Detected an existing Docara project` indica que el proyecto ya existe. Para
actualizar los archivos internos, usa `docara update`. Para cambiar de versión, usa `docara upgrade`. Consulta [Actualizar Docara](/es/build/update/).

## La compilación no encuentra Node.js

El código `COMPOSITION_RECIPE_RUNTIME_REQUIRED` indica que no se encuentra `node`. La compilación ejecuta el código de composición de páginas de SIMAI Framework con Node.js 20 o posterior. Instala Node.js o indica su ruta:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Solo la máquina de compilación necesita Node.js. El sitio publicado sirve archivos estáticos.

## La validación del JSON detiene la compilación

Localiza en el mensaje el nombre del archivo, el puntero JSON y el código
`SCHEMA_VALIDATION_FAILED`.

1. Comprueba las comas, las comillas y el tipo del valor.
2. Busca el campo en la [referencia de esquemas](/es/reference/schemas/).
3. Elimina los campos desconocidos en lugar de guardarlos para más adelante.
4. Vuelve a ejecutar `php vendor/bin/docara build local`.

Si has cambiado una sección, comprueba el `section.json` más cercano. Para los ajustes de una página, comprueba el archivo `<page>.page.json` que la acompaña.

El código `SECTION_DESCRIPTOR_LEGACY_NAME` indica que se encontró el nombre antiguo
`_section.json`. Cambia el nombre del archivo indicado en el error a `section.json`.
Conserva solo `section.json`, el único nombre admitido. Consulta los demás [códigos generales](/es/reference/errors/#códigos-generales) de validación de archivos.

## La página se abre sin estilos

Abre la vista previa por HTTP en lugar de cargar el HTML mediante `file://`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

En la pestaña Red del navegador, comprueba que se cargan los archivos CSS y JS de Core de la revisión fijada y los archivos locales de `_docara/framework`. Si configuras la raíz de documentos en ServBay u otro servidor, selecciona `build_local` o `build_production`, no el directorio de origen del proyecto.

## Después de un cambio sigue apareciendo la versión anterior

`--no-build` muestra deliberadamente un resultado ya generado. Detén la vista previa
con `Ctrl+C` y ejecuta `serve` sin esa opción:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Si Docara pide confirmar la limpieza del directorio de destino y rechazas la operación, la vista previa no se inicia. Así se evita mostrar una compilación anterior sin advertencia.

## Una ruta anidada o un componente devuelve un error 404

Para la vista previa local, usa `docara serve`. Su enrutador de solo lectura admite direcciones legibles e identificadores que contienen puntos, por ejemplo
`/components/blocks/alert/`.

En un servidor externo, configura la resolución habitual de los directorios a `index.html`. Evita reescribir las URL hacia PHP o dirigir las solicitudes a los archivos Markdown de origen.

## Se rechaza un componente

Busca su identificador exacto en la [referencia de componentes](/es/components/):

- Un componente `supported` incluye una invocación funcional y un ejemplo interactivo.
- Una entrada no disponible indica la causa, una alternativa segura y la condición de admisión.
- Elimina las propiedades desconocidas.
- `FRAMEWORK_PROP_MANAGED` indica que Docara calcula el campo.
- No intentes eludir `FRAMEWORK_COMPONENT_UNSUPPORTED` con un elemento personalizado de nombre similar.

Consulta [Componentes y parámetros](/es/reference/errors/content/#componentes-y-sus-parámetros) para ver todos los códigos relativos a componentes y sus parámetros.

La sintaxis exacta de cada componente compatible figura en su página generada. Las antiguas rutas mantenidas manualmente pueden estar desactualizadas.

## La búsqueda no encuentra una página

Comprueba los valores efectivos tras aplicar la herencia:

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Vuelve a compilar el sitio después de modificarlo. `search.enabled` habilita la búsqueda compartida, mientras que `search.indexed: false` excluye una página concreta del índice.

## `verify-static` detecta un enlace roto

Corrige el enlace en el Markdown de origen y vuelve a compilar para producción:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

En el contenido, utiliza la ruta final `/section/page/` en lugar del archivo
`page.md`. Para un enlace con `#fragment`, comprueba el `id` real del encabezado después
de compilar. La página [Verificación de la compilación](/es/reference/errors/verify-static/) explica cada marcador `@...` del informe.

## La página mezcla estilos de distintos temas

Evita añadir las clases `theme-light` o `theme-dark` al Markdown. Elige el tema en las preferencias de lectura, restablece la selección y prueba el modo `system`. La interfaz debe usar los tokens de SIMAI Framework en lugar de colores fijos.

## El puerto de la vista previa está ocupado

Detén el proceso anterior con `Ctrl+C` o selecciona otro puerto:

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

Para trasladar un sitio existente, sigue el [procedimiento de migración](/es/migration/).
