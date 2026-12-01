---
title: "Componentes ui.* de SIMAI Framework"
description: "Componentes Smart ui.* de SIMAI Framework. Conoce el botón, la alerta, la insignia, la etiqueta, la información emergente, el avatar, la barra de progreso, la tarjeta con enlace y el botón de copia. Aprende a habilitarlos en el archivo de bloqueo y a usarlos en Markdown."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# Componentes ui.* de SIMAI Framework

Los componentes Smart `ui.*` son elementos de interfaz de SIMAI Framework listos para usar, como botones, alertas o campos de entrada. En Markdown se insertan mediante el bloque
`:::ui.nombre` con parámetros en JSON. Al compilar, Docara compara los parámetros con la descripción
del componente. En el navegador, el componente funciona igual que en otros productos que usan SIMAI Framework.

Diferencias entre los componentes de Docara y los componentes Smart:

- Los componentes de Docara, como la [alerta](/es/components/blocks/alert/) `:::alert`, se escriben en Markdown y sirven para la mayoría de las páginas.
- Un componente Smart acepta los parámetros definidos por Framework. Úsalo cuando necesites el propio elemento de Framework, como un botón con estado de carga o una alerta con título y texto explicativo.

## Cómo habilita el sitio los componentes

El sitio solo puede usar los componentes Smart que aparecen en el archivo
`simai-framework.lock.json` junto a `docara.json`, en la sección `manifests`. Para
cada componente se fijan el proveedor, la versión exacta, la suma de comprobación de su descripción y las restricciones aplicables a un sitio estático:

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init` crea el archivo. Las actualizaciones de Docara lo conservan. Al compilar, Docara compara las sumas de comprobación con las descripciones de los componentes incluidos. Si falta un componente en el archivo de bloqueo o su descripción no coincide, la compilación se detiene. El archivo de bloqueo de este sitio permite
`ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`,
`ui.progress-bar`, `ui.reference-link` y `ui.button-copy`,
los mismos componentes que recibe un proyecto nuevo. Consulta los campos en la referencia del [archivo de bloqueo de Framework](/es/reference/framework-lock/).

## Botón ui.button

```markdown
:::ui.button
{"preset":"primary","text":"Continuar","aria-label":"Continuar con la configuración"}
:::
```

Resultado:

:::ui.button
{"preset":"primary","text":"Continuar","aria-label":"Continuar con la configuración"}
:::

`preset` elige un estilo predefinido entre `primary`, `secondary`, `tonal_on_surface`,
`outline`, `outline_on_surface`, `link`, `link_on_surface` y `on_surface`.
Otros parámetros:

| Parámetro | Valor |
| --- | --- |
| `text` | Texto del botón, hasta 120 caracteres |
| `aria-label` | Etiqueta para lectores de pantalla, hasta 120 caracteres |
| `size` | `1/3`, `1/2`, `1`, `2` o `3` |
| `loading` | `true` muestra el botón en estado de carga |
| `disabled` | `true` deshabilita el botón |
| `native-type` | `button`, `submit` o `reset` |

:::ui.button
{"preset":"outline","text":"Guardando","loading":true,"disabled":true,"native-type":"button","aria-label":"Guardando los cambios"}
:::

`ui.button` es un botón para ejecutar acciones en la interfaz. Para ir
a otra página, usa un [enlace con aspecto de botón](/es/components/inline/button/)
`:button[...]` o un bloque [cta](/es/components/layout/landing-blocks/#cta-boton-de-accion).

## Alerta ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"La compilación valida los parámetros","supporting-text":"Un parámetro o valor desconocido detendrá la compilación antes de publicar.","closable":false,"aria-label":"La compilación valida los parámetros"}
:::
```

Resultado:

:::ui.alert
{"type":"info","variant":"default","title":"La compilación valida los parámetros","supporting-text":"Un parámetro o valor desconocido detendrá la compilación antes de publicar.","closable":false,"aria-label":"La compilación valida los parámetros"}
:::

| Parámetro | Valor |
| --- | --- |
| `type` | `clear`, `info`, `warning` o `danger` |
| `variant` | `default`, `flat` o `outlined` |
| `title` | Título, hasta 160 caracteres |
| `supporting-text` | Texto explicativo, hasta 500 caracteres |
| `closable` | Solo `false`. La alerta de un sitio estático no se puede cerrar |
| `aria-label` | Etiqueta para lectores de pantalla |

:::ui.alert
{"type":"warning","variant":"outlined","title":"Comprueba la dirección del catálogo","supporting-text":"Fija las direcciones externas a un commit concreto en lugar de una rama.","closable":false,"aria-label":"Comprueba la dirección del catálogo"}
:::

El archivo de bloqueo de este sitio prohíbe `type=success` y `closable=true` porque el sitio
estático no puede admitirlos. Si se usan, la compilación se detiene con
`FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`. Docara asigna el identificador `id`
automáticamente.

## Insignia ui.badge

Etiqueta breve para mostrar un estado, tipo o número.

```markdown
:::ui.badge
{"text":"Pagado","status":"success"}
:::
```

Resultado:

:::ui.badge
{"text":"Pagado","status":"success"}
:::

| Parámetro | Valor |
| --- | --- |
| `text` | Texto, hasta 80 caracteres |
| `status` | `info`, `success`, `warning` o `error` según la información que comunique la insignia |
| `appearance` | `tonal` (valor predeterminado), `outline` o `main`. `main` solo sirve para un contador con estado `error` |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary` o `on-surface` |
| `size` | `1/3` (valor predeterminado), `1/2` o `1` |
| `line` | `1/2`, `1`, `2` o `text` indica la altura de línea. Evita que la insignia altere la altura de la fila de una tabla o del texto |
| `activity` | Progreso del trabajo. Elige `running`, `waiting`, `done`, `stopped`, `failed`, `paused` o `queued`. La insignia añade automáticamente el icono y la palabra en el idioma de la página |
| `icon`, `icon-position` | Nombre del icono y posición, `start` o `end` |
| `icon-only` | `true` muestra solo el icono y conserva el texto para los lectores de pantalla |
| `tight` | `true` reduce los márgenes para espacios estrechos |
| `aria-label` | Etiqueta para lectores de pantalla, hasta 120 caracteres |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

Para insertar una insignia en una línea de texto, usa la [insignia de Docara](/es/components/inline/badge/) `:badge[...]`.

## Etiqueta ui.tag

Una etiqueta identifica contenido con una palabra breve. La variante `checkbox` funciona como filtro. Púlsala para marcarla o desmarcarla.

```markdown
:::ui.tag
{"text":"Componentes","kind":"checkbox","count":"12"}
:::
```

Resultado:

:::ui.tag
{"text":"Componentes","kind":"checkbox","count":"12"}
:::

| Parámetro | Valor |
| --- | --- |
| `text` | Texto, hasta 80 caracteres |
| `kind` | `default` (valor predeterminado) muestra una etiqueta y `checkbox` un control que se puede activar y desactivar |
| `status` | `info`, `success`, `warning` o `error` |
| `appearance` | `default`, `outline` o `ghost` |
| `size` | `1/3`, `1/2` (valor predeterminado), `1`, `2` o `3` |
| `height` | `low`, `default`, `high` o `highest` |
| `inline` | `true` coloca la etiqueta dentro de la línea de otro elemento |
| `count` | Número después del texto, por ejemplo `12` o `99+` |
| `disabled` | `true` deshabilita la etiqueta |
| `aria-label` | Etiqueta para lectores de pantalla |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

Docara no admite aquí etiquetas con un botón para quitarlas o un menú desplegable, ya que el sitio estático carece de un controlador para esas acciones.

## Información emergente ui.tooltip

El globo de información de Framework puede mostrar un texto breve, una segunda línea y un atajo de teclado. Aquí puedes ver el globo por sí solo, sin el elemento sobre el que suele aparecer.

```markdown
:::ui.tooltip
{"text":"Copiar dirección","shortcut":"mod+c","arrow":"top-center"}
:::
```

Resultado:

:::ui.tooltip
{"text":"Copiar dirección","shortcut":"mod+c","arrow":"top-center"}
:::

| Parámetro | Valor |
| --- | --- |
| `text` | Texto principal, hasta 160 caracteres |
| `supporting-text` | Segunda línea, hasta 300 caracteres |
| `shortcut` | Atajo de teclado, por ejemplo `mod+c` o `shift+/` |
| `appearance` | `dark` (valor predeterminado) o `light` |
| `arrow` | Posición de la flecha, `none` (valor predeterminado), `top-center`, `bottom-center`, `inline-start`, `inline-end`, `bottom-inline-start` o `bottom-inline-end` |

Todas las ayudas emergentes de SIMAI Framework tienen el mismo tamaño. La compilación rechaza el parámetro `size` y se detiene con
`FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"Borrador","supporting-text":"Solo tú puedes ver esta página.","appearance":"light","arrow":"inline-start"}
:::

## Avatar ui.avatar

El avatar representa a una persona u organización mediante iniciales o un icono y un indicador en una esquina.

```markdown
:::ui.avatar
{"heading":"Ana Serrano","hue":"auto","status":"online"}
:::
```

Resultado:

:::ui.avatar
{"heading":"Ana Serrano","hue":"auto","status":"online"}
:::

| Parámetro | Valor |
| --- | --- |
| `heading` | Nombre que se usa para generar las iniciales y la etiqueta para lectores de pantalla |
| `text` | Iniciales personalizadas en lugar de las derivadas del nombre, hasta 8 caracteres |
| `icon` | Icono en lugar de las iniciales, por ejemplo para un bot o un servicio |
| `size` | `1/4`, `1/3`, `1/2`, `1` (valor predeterminado), `2` o `3` |
| `shape` | `circle` (valor predeterminado) para una persona, `square` para una organización, un proyecto o un grupo |
| `hue` | Color de las iniciales. `auto` lo elige a partir del nombre. También puedes indicar un color como `red`, `teal` o `indigo` |
| `status` | Indicador en la esquina. Se admiten `online`, `away`, `offline`, `company`, `verified` y `none` |
| `badge-count`, `badge-dot` | Contador o punto sobre el avatar |
| `line` | `1/2`, `1` o `2` establece la altura de línea cuando el avatar aparece junto al texto |
| `aria-label` | Etiqueta para lectores de pantalla |

:::ui.avatar
{"heading":"Equipo de documentación","shape":"square","hue":"indigo","status":"verified"}
:::

## Barra de progreso ui.progress-bar

La barra de progreso indica qué parte de una tarea se ha completado o cuánto se ha usado de una capacidad conocida, como el espacio en disco.

```markdown
:::ui.progress-bar
{"value":40,"label":"Carga","text-position":"top"}
:::
```

Resultado:

:::ui.progress-bar
{"value":40,"label":"Carga","text-position":"top"}
:::

| Parámetro | Valor |
| --- | --- |
| `value` | Porcentaje completado, de 0 a 100 |
| `label` | Etiqueta que describe la tarea |
| `value-text` | Texto personalizado del valor para lectores de pantalla, por ejemplo «3 de 8 archivos» |
| `text-position` | Posición del porcentaje. `none` es el valor predeterminado, `top` lo coloca sobre la barra y `inline-end` al final de la línea |
| `status` | Color. Si se deja vacío, se usa el color principal del tema. También se admiten `neutral`, `info`, `success`, `warning` o `error` |
| `warning-at`, `error-at` | Umbrales en porcentaje a partir de los cuales la barra indica automáticamente una advertencia o un error |
| `indeterminate` | La tarea está en curso y aún se desconoce su alcance. Un segmento se mueve a lo largo de la barra |
| `paused` | La tarea está en pausa |
| `meter` | Mide el uso de una capacidad, como una cuota o el espacio en disco |
| `inline` | Barra breve al final de la línea, por ejemplo en una celda de tabla. Combínala con `meter` |
| `size` | `1/3`, `1/2`, `1` (valor predeterminado), `2` o `3` |
| `aria-label` | Etiqueta para lectores de pantalla |

:::ui.progress-bar
{"value":83,"label":"Disco","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"Preparando","indeterminate":true}
:::

## Tarjeta con enlace ui.reference-link

La tarjeta enlaza con otra página mediante un nombre, una anotación breve y un icono que indica el tipo. Úsala cuando quieras destacar el enlace dentro del texto.

```markdown
:::ui.reference-link
{"label":"Modelo de componentes","href":"/es/start/component-model/","text":"Primeros pasos"}
:::
```

Resultado:

:::ui.reference-link
{"label":"Modelo de componentes","href":"/es/start/component-model/","text":"Primeros pasos"}
:::

| Parámetro | Valor |
| --- | --- |
| `label` | Nombre del enlace |
| `href` | Destino del enlace. Admite una dirección del sitio (`/…`, `./…`, `#…`) o una dirección externa `https://…` |
| `text` | Anotación breve junto al nombre, como la sección, la fuente o el número |
| `appearance` | `card` (valor predeterminado) muestra una tarjeta, `inline` inserta un enlace dentro del texto y `plain` muestra el enlace en una línea propia |
| `icon` | Icono antes del nombre. Si lo omites, aparece una flecha en la tarjeta |
| `target` | `_self` (valor predeterminado) o `_blank` para abrir en una pestaña nueva |
| `state` | Estado de una página no disponible. `missing` indica que se ha eliminado y `forbidden` que falta acceso. El enlace queda inactivo |
| `disabled` | El enlace está deshabilitado |
| `size`, `line` | `1/2`, `1` o `2` fija el tamaño del campo de formulario o la altura de la línea, por ejemplo para una celda de tabla |
| `aria-label` | Etiqueta para lectores de pantalla |

:::ui.reference-link
{"label":"Página anterior","state":"missing"}
:::

## Botón de copia ui.button-copy

El botón copia un valor o el texto de un elemento de la página, muestra brevemente una marca de verificación y anuncia el resultado a los lectores de pantalla.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"Copiar comando"}
:::
```

Resultado:

:::ui.button-copy
{"value":"composer require simai/docara","label":"Copiar comando"}
:::

| Parámetro | Valor |
| --- | --- |
| `value` | Texto que se va a copiar |
| `target` | Alternativa a `value`. Indica el `#id` del elemento del que se toma el texto o el valor del campo. Es incompatible con `value` |
| `text` | Etiqueta visible. Si la omites, el botón solo muestra un icono |
| `label` | Descripción del contenido que se copiará para los lectores de pantalla, por ejemplo «Copiar comando». El valor predeterminado es «Copiar» |
| `size` | `1/3`, `1/2`, `1` (valor predeterminado), `2` o `3` |
| `appearance` | `ghost` (valor predeterminado), `outline`, `tonal` o `plain` para mostrar solo el icono sin fondo |
| `icon`, `success-icon` | Icono inicial (`content_copy`) y después de copiar correctamente (`check`) |
| `success-text`, `error-text` | Mensajes personalizados de confirmación y de error |
| `duration` | Tiempo en milisegundos durante el que se muestra el resultado. El valor predeterminado es 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"Copiar enlace","icon":"link","appearance":"tonal"}
:::

## Otros componentes

- Docara también incluye `ui.input`, `ui.checkbox`, `ui.dropdown` y `ui.list-item` (solo su variante de texto dentro de `ui.dropdown`). Los componentes propios del sitio los usan, por ejemplo, para crear el generador de comandos de instalación. Consulta los [ejemplos de extensiones](/es/examples/extensions/). Puedes usarlos directamente en Markdown si el archivo de bloqueo del sitio los permite.
- Las pestañas de Framework (`sf-tabs`) se incluyen mediante las [pestañas de Docara](/es/components/blocks/tabs/). El uso directo de `ui.tabs` aún no está admitido. Para `ui.dataview`, que tampoco se admite, usa una [tabla de Docara](/es/authoring/markdown/#tablas).

Para ver qué componentes tiene disponibles el sitio, ejecuta
`php vendor/bin/docara atlas --json`. Para consultar un componente concreto, usa
`php vendor/bin/docara inspect smart ui.button --json`. Encontrarás más información sobre el funcionamiento de los
componentes Smart y cómo crear los tuyos en [Componentes Smart de Docara](/es/development/smart-components/).

## Errores

Una invocación incorrecta detiene la compilación. Estos son los errores más frecuentes:

| Código | Causa |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Los parámetros no forman un JSON válido |
| `FRAMEWORK_PROP_UNKNOWN` | El componente no tiene ese parámetro |
| `FRAMEWORK_PROP_ENUM_INVALID` | El valor no está entre los admitidos |
| `FRAMEWORK_PROP_MANAGED` | Docara establece el parámetro automáticamente, por ejemplo `id` |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | El archivo de bloqueo prohíbe el valor para un sitio estático |

Consulta las causas y soluciones de todos los códigos en la referencia de [errores de las páginas](/es/reference/errors/content/).
