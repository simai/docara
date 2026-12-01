---
description: "Presentaciones docs y landing, anchura, espaciado, barras de desplazamiento y las cinco regiones del diseño: header, sidebar, main, outline y footer."
tags: [diseño, layout, regiones, preset, presentación, anchura]
---

# Regiones del diseño

El diseño define la estructura de la página: presentación, anchura de la cuadrícula, barras de desplazamiento y regiones que forman la página. Todo se declara como datos JSON que se validan con un esquema antes de la representación.

## Dos tipos de página

Un mismo formato de contenido admite dos presentaciones (`preset`):

| Presentación | Cuándo utilizarla | Qué ve el lector |
| --- | --- | --- |
| `docs` | Guía, referencia o base de conocimientos | Menú, ruta de navegación, índice y enlaces a páginas contiguas |
| `landing` | Portada promocional o página de entrada centrada en un tema | El contenido sin el menú de documentación |

Ambas presentaciones utilizan el mismo Markdown, JSON, archivo de bloqueo de Framework y reglas de seguridad. Define `preset` en `docara.json`, `section.json` o `<page>.page.json`.

## Crear una página de documentación

Crea `content/guides/install.md` y, a su lado, `content/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "Instalación",
  "description": "Cómo instalar el proyecto desde cero.",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Compila y comprueba que la página aparece en el menú, que el árbol muestra su ruta expandida, que la ruta de navegación enlaza con el resumen de la sección y que el índice incluye sus encabezados H2/H3.

## Crear una página de presentación

Crea `content/landing.md` y su archivo de configuración:

```json
{
  "schema": "docara.page.v1",
  "title": "Presentación",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

El contenido se escribe en Markdown y los bloques de presentación definen su composición:

- [hero](/es/components/layout/hero/) crea una cabecera a todo lo ancho.
- [grid](/es/components/layout/grid/) y [card](/es/components/layout/card/) forman una fila de características sin un componente especializado.
- [figure](/es/components/images-and-files/figure/) o [media](/es/components/images-and-files/media/) presentan una captura del producto.
- [logos](/es/components/images-and-files/logos/) muestra los logotipos de participantes o clientes.
- [alert](/es/components/blocks/alert/) sin título y con un [button](/es/components/inline/button/) cierra la página con una acción concreta.

Los encabezados, textos y bloques de código habituales se mantienen en el contenedor interior. Solo los bloques registrados como de anchura completa pueden ocupar toda la región de presentación. No es necesario añadir márgenes negativos, clases CSS ni dimensiones para los medios.

Encontrarás bloques de ventajas, muestras de resultados y llamadas a la acción en [Bloques de presentación](/es/components/layout/landing-blocks/). [Abre la portada de esta documentación](/es/).

## Probar ambos ejemplos

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abre `/guides/install/` y `/landing/` por HTTP. Luego pulsa `Ctrl+C`.

## Anchura, espaciado y barras de desplazamiento

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` selecciona un diseño registrado. Actualmente está disponible `docara.docs`. No se especifican nombres de plantilla, archivos o clases.
- `layout.container.max` admite enteros de `1..8`. Docara lo convierte en la clase `max-container-N` de SIMAI Framework. La anchura real se toma del token de Framework sin duplicar su valor en el CSS de Docara. `7` es adecuado para la mayoría de sitios. Un valor menor estrecha la cuadrícula y uno mayor la amplía. La cabecera, la cuadrícula de documentación, el pie y el contenido interior de los bloques de anchura completa comparten la misma alineación.
- `layout.content.gap` controla el espacio entre bloques contiguos mediante la escala `gap-0..gap-8` de SIMAI Framework. En documentación convencional, utiliza `0` para conservar el flujo de bloques: los márgenes verticales de encabezados, párrafos, listas y otros elementos se colapsan según las reglas de CSS y conservan su ritmo. Usa `1..8` cuando quieras distribuir los bloques en una pila vertical más holgada, por ejemplo en una página de presentación.
- `layout.scrollbar.preset` controla las barras de desplazamiento del menú izquierdo y del índice.

El árbol lateral y el índice utilizan el componente `sf-scrollbar` de la versión fijada de SIMAI Framework. Docara no dibuja sus propias barras.

| Modo | Comportamiento |
| --- | --- |
| `overlay` | Predeterminado. Barra delgada superpuesta que aparece al desplazarse, se ensancha bajo el puntero y se oculta tras una pausa. |
| `persistent` | La misma barra compacta permanece visible. |
| `standard` | Usa la barra del navegador y del sistema operativo. |
| `hidden` | Oculta la barra visualmente, pero el contenido sigue permitiendo el desplazamiento. |

Si falta `layout.scrollbar`, se usa `overlay`. Se puede heredar la opción en una sección o sustituirla para una página. Framework controla el color, el grosor, la reacción al puntero, el arrastre, el temporizador de ocultación, el teclado y la dirección `ltr/rtl`. El CSS del proyecto no sobrescribe estos comportamientos.

Consulta [Identidad visual y tema](/es/settings/branding-and-theme/#tema-densidad-desenfoque-y-redondeo) para los temas, desenfoque y redondeo.

## Cinco regiones

El diseño `docara.docs` tiene cinco regiones con nombre:

| Región | Contenido predeterminado | Obligatoria |
| --- | --- | :---: |
| `header` | Marca y enlace a la portada | — |
| `sidebar` | Menú de varios niveles | — |
| `main` | Markdown de la página actual | ✓ |
| `outline` | Índice de la página con enlaces a encabezados H2–H6 | — |
| `footer` | Vacío | — |

`sidebar` y `outline` se representan con elementos semánticos `aside`. `outline` es el identificador estable de la región derecha, denominada «Índice» en la interfaz. No hay una región independiente llamada `aside`.

## Activar y desactivar regiones

Para desactivar el menú izquierdo y el índice derecho en una página, añade a su archivo de configuración:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

El HTML conserva la cabecera y el contenido principal y omite los dos `aside` y el botón móvil del menú. [Ver el ejemplo, el resultado y sus fuentes exactas](/es/examples/regions-disabled/).

Puedes colocar la configuración en:

- `docara.json` para todo el sitio.
- `section.json` para una sección y sus descendientes.
- `<page>.page.json` para la página Markdown contigua.

Los niveles posteriores solo modifican las regiones indicadas explícitamente.

En los [ejemplos para desarrolladores](/es/development/examples/) puedes comparar regiones activas, composiciones de interfaz, herencia, ambos tipos de página y componentes Smart. Se compilan con el mismo generador que el sitio.

## Composición de una región

La forma ampliada utiliza la misma secuencia que los paquetes comerciales de SIMAI:

```text
Page -> Region -> Section -> Block -> Smart
```

Por ejemplo, la navegación izquierda predeterminada se declara así:

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

Las secciones estándar solo contienen un ID estable de la instancia y una referencia a la sección registrada. La definición `resources/sections/docara.navigation.json` contiene los espacios, el bloque `shell.smart`, el componente Smart, `maximum_depth` y la vinculación de datos. No hace falta copiarlos en cada página:

| Región | Sección | Componente Smart | Datos |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

Una sección es una receta registrada para llenar una región. Un componente Smart es un elemento de interfaz independiente, con su manifiesto, propiedades, vistas, plantillas, recursos y estado de preparación. Por eso la sección se llama `docara.header` y el componente de marca `docara.brand`. Del mismo modo, la sección `docara.outline` contiene el componente de índice `docara.toc`.

La compilación rechaza otras combinaciones para una sección estándar.

## Composición personalizada

Utiliza la sección registrada `docara.shell` para crear una composición. Admite ID de bloque estables, utilidades verificadas de SIMAI Framework y dos tipos de invocación:

- `shell.element`: un elemento semántico seguro con texto y, para `a`, un `href` local.
- `shell.smart`: un componente Smart registrado cuyas propiedades se validan contra su manifiesto exacto. Si usa datos de la interfaz, `bind` debe proceder del registro tipado `BindingRegistry` y ajustarse a la capacidad de la región.

Pie de página mínimo:

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                      "text": "Docara: documentación como código.",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

Docara añade el espaciado entre el contenido de la sección y los bordes de la columna. En la columna izquierda, el texto se alinea con los elementos del menú y en la derecha, con el índice, sin superponerse a los separadores. Una línea separa el pie, que tiene sus propios espacios superior e inferior. Las utilidades solo deben organizar los elementos dentro de la sección.

En vez de introducir una cadena HTML, el autor elige una etiqueta admitida, texto, un enlace local y utilidades del conjunto exacto de Framework. No se admiten PHP, Blade, HTML sin procesar, manejadores de eventos, URL JavaScript, cadenas style/class, devoluciones de llamada ni rutas de plantilla.

`resources/framework/view-utilities.json` enumera las clases admitidas, por ejemplo `bg-surface-page` para el fondo y `border-bottom-1 border-bottom-solid` para el borde inferior. Framework ya no incluye `surface-0`, `bg-surface-0` ni `border-bottom`, pero Docara aún los acepta, emite sus equivalentes actuales y registra las sustituciones en `deprecated_utilities` del plan de página. Usa los nombres actuales en archivos nuevos.

La navegación dispone de tres vistas registradas: `header`, `tree` y `compact`. Pertenecen al mismo `docara.navigation` y pasan por la misma pasarela. Ejemplo de bloque dentro de una sección compatible:

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

La vinculación de datos proporciona `items`, `label`, `expand_label`, `collapse_label` y `contains_current_label`. No se definen manualmente.

Ejemplos con sus fuentes:

- [Cabecera con identidad visual](/es/examples/region-header/).
- [Barra lateral con un bloque adicional](/es/examples/region-sidebar/).
- [Área lateral con índice y aviso](/es/examples/region-aside/).
- [Pie con elementos seguros](/es/examples/region-footer/).

### Datos del conjunto de componentes en el pie

La documentación de un conjunto de componentes, por ejemplo SIMAI View, muestra en el pie de cada página el nombre y la versión del conjunto, el SIMAI Framework requerido, la licencia, el código fuente y el historial de versiones. El bloque `shell.set-passport` genera estos datos en cada compilación a partir de `set.json` y del registro del paquete fijados en `simai-framework.lock.json`. Al actualizar el conjunto, la información se actualiza automáticamente.

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/ru/guide/history/"
}
```

- `package`: nombre del conjunto en `package_projections` del archivo de bloqueo. El paquete debe contener un `set.json`.
- `history`: enlace opcional al historial de versiones, con una ruta desde la raíz del sitio.

Si `set.json` aún no incluye número de versión, se muestra el identificador corto de la compilación del paquete, como «SIMAI View, compilación 4d70706». El enlace al código lleva al repositorio de GitHub indicado en la descripción del conjunto. Es el único enlace externo que Docara añade automáticamente al pie. Este bloque solo se usa en `footer`. Los textos se configuran con las claves `set.*` de `lang.json`. Consulta la [referencia de lang.json](/es/reference/lang-json/).

## Cómo se genera el marcado

Los diseños y las secciones hacen referencia a árboles de vistas seguros y registrados:

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

Los árboles de vistas se guardan en `resources/views/*.json`. Admiten un conjunto limitado de etiquetas semánticas, atributos seguros y las utilidades exactas de SIMAI Framework. Una clase o etiqueta desconocida o una región o espacio duplicado detienen la compilación. Los elementos finales de presentación complejos solo pueden usar Blade mediante el registro interno de Docara. Los archivos de autor nunca proporcionan rutas a Blade.

## Regiones obligatorias

`main` es obligatoria para `docara.docs`. El valor `layout.regions.main.enabled: false` detiene la compilación con `DECLARATIVE_REQUIRED_REGION_DISABLED`.

Si necesitas una estructura fundamentalmente distinta, registra otro diseño que tenga su propio contrato.

## Herencia y procedencia de los valores

`sections` es un array: un array posterior reemplaza por completo el heredado. Cambiar solo `enabled` conserva la lista de secciones heredada. Los ID de secciones y bloques deben ser únicos, y se mantiene el orden determinista del array. El [ejemplo con tres niveles y restablecimiento](/es/examples/composition-inheritance/) muestra el resultado de `docara.json → section.json → page.page.json`.

El resultado y el archivo que define cada valor se encuentran en:

```text
build_<environment>.docara/resolved-page-plans.json
```

Consulta `configuration.layout.regions` y los punteros correspondientes, como `/layout/regions/sidebar/enabled`, en `provenance`.

:::ui.alert
{"type":"info","title":"Las regiones se definen mediante datos","supporting-text":"El compilador recibe el contrato de diseño resuelto y ya no selecciona por código la cabecera, la barra lateral ni el índice."}
:::

Consulta las secciones, espacios y bloques compatibles en [Composición de la interfaz](/es/development/composition/). Antes de representar la página se rechazan las regiones desconocidas, las secciones o bloques incompatibles, las utilidades no admitidas del árbol de vistas y las rutas inseguras.

## Véase también

- [Herencia de regiones](/es/settings/levels-and-inheritance/#regiones-del-diseño)
- [Componentes Smart](/es/development/smart-components/): cómo funcionan la cabecera, el menú y el índice.
- [Ejemplo de cabecera, menú e índice](/es/examples/regions-composed/)
