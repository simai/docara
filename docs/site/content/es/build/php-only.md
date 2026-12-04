---
description: "Cómo compilar un sitio estático: contenido del directorio de salida, carga de estilos y scripts, transformación de páginas y reproducibilidad."
tags: [compilación, build, sitio-estático, reproducibilidad, caché]
---

# Compilar el sitio

Para compilar se necesitan PHP 8.2+, Composer y Node.js 20+. PHP lee Markdown y los ajustes, Node.js ejecuta el entorno Composition Recipe y Docara escribe las páginas HTML. El paquete de Docara incluye una versión fijada de SIMAI Framework. No hace falta instalar una copia aparte.

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

Si `node` no está en `PATH`, define `DOCARA_NODE_BINARY=/path/to/node`. El sitio no necesita dependencias npm.

El primer argumento indica el entorno. El valor predeterminado es `local`. El resultado se escribe en `build_<environment>`, un subdirectorio directo de la raíz del sitio.

El compilador solo permite limpiar un directorio seguro llamado `build` o `build_*`. Un enlace simbólico, una ruta que salga de la raíz o un solapamiento con los archivos de entrada detienen la compilación antes de borrar la salida anterior.

El alojamiento del sitio terminado no necesita PHP, Composer ni Node.js: el servidor entrega HTML, CSS y JavaScript. Un sitio convencional tampoco necesita código PHP propio.

## Transformar las páginas generadas

`page_transforms` permite ejecutar comandos que procesan el sitio generado antes de que Docara lo mida, por ejemplo para resaltar código al compilar. Cada comando se ejecuta en la raíz del proyecto, recibe como último argumento la carpeta del sitio y modifica sus páginas directamente:

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

Los comandos se ejecutan en orden después de escribir las páginas y antes de generar el informe de rendimiento y el registro de compilación. Así `verify-static` comprueba las páginas tal como se publicarán. Un código distinto de cero detiene la compilación con `PORTABLE_PAGE_TRANSFORM_FAILED`. Si editas manualmente una página después de compilar, seguirá sin superar la verificación.

## Contenido del directorio generado

El directorio contiene el HTML de las páginas, copias de los recursos de contenido y los recursos internos de Framework. Docara guarda al lado los registros que describen la compilación y que no se publican:

```text
build_production/                       se publica completo
  index.html
  404.html                              página para direcciones inexistentes
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css      estilos compartidos del primer renderizado, varios por página
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/                registros internos de compilación
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

Puedes copiar `build_production/` al alojamiento tal cual. Los archivos internos están en `build_production.docara/` y los leen `verify-static`, la recompilación de una página con `build --page`, `preview` e `inspect`. Docara 3.0.0 guardaba estos registros en `.docara/` dentro de la salida. Los directorios antiguos siguen admitiendo verificación, pero al recompilar se guardan fuera.

`_docara/vendor/` solo contiene recursos utilizados por las páginas generadas. Se publica Mermaid si hay algún diagrama, KaTeX y sus fuentes si hay alguna fórmula, las variantes Rounded y Sharp si las solicita el marcado, un script de ejemplo o el CSS del sitio, y `utility.full.css` si alguna página lo enlaza. Cada biblioteca se publica con su licencia. El subconjunto de iconos, el catálogo Outlined y la fuente Outlined completa se publican siempre porque los componentes Smart pueden elegir otros iconos en el navegador. `verify-static` recalcula la selección a partir de las páginas y devuelve `@vendor-asset-selection` si falta un archivo o difiere del distribuido con el paquete.

El catálogo `_docara/vendor/docara/icon-catalog/` contiene copias estáticas de todos los iconos Material Symbols para cada familia (`outlined`, `rounded`, `sharp`), peso (`light`, `regular`, `medium`) y relleno. Cada copia ocupa unos 0,3 MB. El navegador descarga solo las combinaciones requeridas por los iconos de la página. Una página convencional usa el subconjunto Outlined. Una que utilice Rounded, Sharp, otros pesos o rellenos recibe una copia por combinación en lugar de toda la fuente de 3,5–5,3 MB. La fuente completa solo se carga cuando se solicita otro peso (por ejemplo `bold`), `grade` o tamaño óptico.

Cualquier servidor web estático puede servir el HTML. `base_url` debe coincidir con el prefijo de publicación: `/` en la raíz del dominio o una ruta segura como `/project/docs/` para un subdirectorio.

Los archivos de búsqueda solo se generan si alguna página tiene `search.enabled: true`. El índice se crea antes de limpiar el destino, se valida mediante JSON Schema y contiene únicamente las URL de las páginas publicadas, su idioma, títulos, descripciones, ruta de navegación y texto visible. El navegador lo carga bajo demanda. El índice y el motor de búsqueda tienen parámetros de versión SHA-256 independientes.

La verificación obtiene `base_url` de `resolved-page-plans.json`. Antes de buscar un archivo dentro del directorio de compilación, elimina el prefijo de despliegue si coincide exactamente. Rechaza las rutas absolutas similares o ajenas.

El verificador exige el esquema exacto del manifiesto, una lista de páginas no vacía y una correspondencia exacta entre su `output`, los registros de redirección y todos los archivos HTML. Rechaza salidas ausentes, duplicadas, adicionales, enlaces simbólicos y enlaces físicos. Se prohíbe el elemento HTML `<base>` para que las referencias relativas `href`/`src` entre comillas se resuelvan igual en el verificador y el navegador.

`404.html` es la página de error con la interfaz del sitio. Aparece en `resolved-page-plans.json` con `"not_found": true`. Sus direcciones parten de la raíz y se excluye del índice de búsqueda, `sitemap.xml`, `llms.txt` y `_docara/page-metadata.json`. Consulta [Alojar el sitio](/es/build/hosting/#página-404) para configurarla y activarla en el servidor.

Si `redirects_file` no está vacío, el registro `redirects.json` guarda el SHA-256 del origen, el idioma, la versión de la documentación, `base_url`, las URL de origen y destino y la salida de cada redirección. El HTML correspondiente incluye un enlace canónico, `noindex`, meta refresh y un enlace visible al mismo destino interno.

Los enlaces locales con `#fragment` se comparan con los `id` reales del HTML, tanto en Unicode como con codificación porcentual. Los marcadores principales son:

| Marcador | Causa |
| --- | --- |
| `@duplicate-html-id` | Un `id` aparece varias veces en la misma página. |
| `@missing-fragment` | Un enlace local apunta a un ancla inexistente. |
| `@unsafe-fragment-encoding` | El fragmento tiene una codificación porcentual incorrecta o contiene UTF-8 no válido. |

Cualquiera de estos marcadores hace fallar la verificación del artefacto.

El archivo de bloqueo actual publica localmente los recursos de SIMAI Framework necesarios para Docara: Core, las utilidades utilizadas, los fragmentos webpack y de idioma necesarios, Inter, Material Symbols y los recursos Smart admitidos. Las páginas no dependen de una CDN en tiempo de ejecución.

Antes del primer renderizado, el planificador de recursos de producción de SIMAI Framework analiza el HTML con las mismas reglas de `distr/rule/rule.json` que utiliza el Loader dinámico. Resuelve las dependencias e incluye exactamente el CSS de la página y los estilos de disposición de Docara en el orden de la cascada.

El CSS se publica en varios archivos compartidos `docara-shell.<sha256>.css` con nombres derivados del contenido. Tras compilar todas las páginas, Docara agrupa sus fuentes CSS para que varias páginas puedan usar cada archivo: un archivo para la parte común del sitio, otros para combinaciones frecuentes de componentes y archivos pequeños para las poco frecuentes. Cada página carga exclusivamente el CSS necesario, de cuatro a seis archivos de media en lugar de unos cincuenta. El navegador los reutiliza entre páginas. El tamaño total no supera el doble de la suma de las fuentes CSS distintas del sitio.

La cascada se conserva. Cada archivo concatena los bytes exactos de sus fuentes. Dos fuentes solo se reordenan si hacerlo no puede afectar a ninguna declaración: no comparten propiedades en una misma capa de la cascada (las abreviaturas, propiedades lógicas y físicas y alias con prefijo se consideran la misma propiedad) ni reglas con nombres coincidentes como `@keyframes`, `@property` o `@font-face`. El `core.css` de Framework, que se carga antes, fija el orden de capas. Lo que el análisis no reconoce conserva su posición. Los módulos JavaScript necesarios se cargan en orden de dependencias antes de Core. `window.SF_PRELOADED` enumera solo los recursos publicados. Así el Loader evita cargarlos de nuevo después del primer renderizado y se ocupa del contenido añadido más tarde.

Docara es el primer consumidor de este mecanismo compartido de compilación. No mantiene su propia lista independiente de componentes de Framework. Los proyectos sin planificación de producción siguen usando la carga dinámica mediante `sfPath`, `sfSmartPath`, `core.css` y `core.js`. Si el HTML final no permite detectar un recurso del primer renderizado, puedes declararlo con el atributo opcional `data-sf-require`.

Los recursos iniciales incluyen los subconjuntos utilizados de Inter y Material Symbols. El servidor añade a cada bloque de código delimitado una cabecera con el lenguaje y las mismas dimensiones que la barra interactiva de copia que aparecerá después. El contenido se puede leer enseguida, sin un esqueleto global, y el registro posterior de componentes no altera las dimensiones de la interfaz ni de los bloques de código.

Mientras se carga Inter, Framework utiliza una fuente local con métricas compatibles. Conserva las dimensiones naturales del texto y los controles para que la sustitución de fuente no redistribuya la cabecera, el menú ni las columnas. No hace falta fijar la altura de la cabecera, ocultar la página o crear una caché específica del proyecto.

`resolved-page-plans.json` contiene un registro de recursos de Framework para cada salida HTML: archivos de entrada con sus SHA-256, orden del JavaScript, módulos precargados, hash del contenido HTML y nombres públicos del CSS generado en orden de carga. `verify-static` recalcula cada plan con el HTML final y rechaza declaraciones de precarga falsas, CSS modificado, recursos ausentes, registros obsoletos u otro orden de carga. En el modo de producción exacto no se publica `utility.full.css`.

En el alojamiento estático, configura la caché por tipo de recurso:

- Archivos con SHA-256 en el nombre: `Cache-Control: public, max-age=31536000, immutable`.
- HTML: sin `immutable`, con la revalidación habitual mediante `ETag` o `Last-Modified`.

Estos mecanismos no conceden compatibilidad a cualquier componente de origen. La admisión sigue dependiendo del manifiesto, la política del proveedor y el archivo de bloqueo exacto.

Declara la preparación para producción o para una publicación pública solo después de aceptar por separado el artefacto concreto y sus condiciones de distribución.

### Información que proporciona la compilación

El registro `build_production.docara/resolved-page-plans.json` contiene la configuración efectiva de cada página y el origen de los valores. `_docara/component-catalog.json` identifica los componentes disponibles en esa compilación.

## Reproducibilidad

Con el mismo Markdown, JSON, archivo de bloqueo de Framework y versión del generador, dos compilaciones deben producir resultados idénticos byte a byte.

Docara no escribe la fecha actual ni rutas locales absolutas en la salida portátil. `_docara/page-metadata.json` utiliza el historial Git de la revisión de origen si está disponible. En una distribución de Composer sin `.git`, los campos `updated_at`, `revision` y `author` valen `null`. Ni la fecha de extracción ni la de modificación del archivo aparecen en la salida pública. El registro `build_production.docara/resolved-page-plans.json` incluye para cada página:

- Su configuración final.
- La secuencia ordenada de archivos de entrada con SHA-256.
- El origen de cada valor.
- El hash canónico del plan.
- Las invocaciones de componentes normalizadas.
- El plan de recursos exacto.
- La ruta de salida y la URL pública.

Para comprobarlo, compila dos veces en directorios limpios y compara los hashes de los árboles. Cualquier cambio en las entradas o el archivo de bloqueo debe explicar el cambio del plan correspondiente.

Si la búsqueda está activa, el `content_sha256` de `_docara/search-index.json` se calcula a partir de los documentos canónicos y la versión de consulta de `_docara/search.js` a partir de los bytes exactos del motor. Los cambios de contenido y de código de búsqueda invalidan sus cachés por separado y siguen siendo reproducibles.

El CSS de la interfaz permanente se genera a partir de recursos fijados de Framework y `declarative-shell.css`. Se publica en archivos compartidos `docara-shell.<sha256>.css` cuyo nombre identifica sus bytes exactos. Como la agrupación solo depende de las combinaciones de CSS de todas las páginas, entradas idénticas generan archivos idénticos. El registro de la interfaz de Framework guarda para cada página sus fuentes CSS, los archivos cargados y su orden, los módulos precargados y el hash de cada archivo. Todo cambio de contenido genera un nombre nuevo. La recompilación de una página con `build --page` conserva las demás: reutiliza los archivos publicados y añade solo los que necesita la combinación modificada. Una compilación completa vuelve a agrupar todo el sitio.

Si se han configurado redirecciones, `redirects.json` registra de forma similar las entradas canónicas, el SHA-256 del origen normalizado, el idioma, la versión de la documentación y `base_url`. Ni el formato ni el orden de las entradas en el JSON de origen alteran el resultado.

## Véase también

- [Verificar la compilación](/es/build/verify/): qué comprueba `verify-static`.
- [Alojar el sitio](/es/build/hosting/)
- [Vista previa local](/es/build/local-preview/)
