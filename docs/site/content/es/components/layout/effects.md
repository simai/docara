---
description: "Efectos de fondo de la sección de bienvenida. Configura el catálogo en docara.json, elige el efecto y su tema y conoce la pausa, el movimiento reducido, Content-Security-Policy y los errores."
tags: [animación, animaciones, efecto, efectos, effects, fondo]
---

# Efectos de fondo

Un efecto de fondo es una animación detrás del texto de la [sección de bienvenida](/es/components/layout/hero/), como un cielo estrellado, una cuadrícula u olas. El efecto sustituye a la imagen de fondo, así que puedes usarlo en todos los idiomas del sitio. El texto sigue siendo texto de la página y se puede seleccionar, traducir y buscar.

SIMAI Framework dibuja los efectos del catálogo de SIMAI. Docara indica qué efecto debe usar la sección de bienvenida y comprueba su configuración al compilar.

## Cómo añadir un efecto

### 1. Conecta el catálogo

Configura el catálogo una sola vez para todo el sitio en `docara.json`:

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` es la dirección del catálogo. Fíjala a un commit concreto. Si usas una rama
(`@main`), los efectos del sitio pueden cambiar sin previo aviso. Este sitio usa la dirección del ejemplo anterior.

Hay dos campos opcionales:

| Campo | Función |
| --- | --- |
| `index` | Ruta de la lista de efectos dentro del catálogo. El valor predeterminado es `catalogue/index.json`. |
| `index_sha256` | Suma de comprobación SHA-256 de la lista. Si la indicas, el navegador solo ejecutará los efectos cuando la lista coincida con esa suma. |

### 2. Elige un efecto

En [effects.simai.io](https://effects.simai.io/) puedes ver todos los efectos del catálogo, probar sus opciones y copiar la configuración. Docara no descarga el catálogo al compilar. Ese sitio contiene la lista completa y actualizada.

Anota el identificador del efecto. Consta de letras latinas minúsculas, dígitos y guiones, por ejemplo `constellation-net` o `aurora-curtain`.

### 3. Indica el efecto en la sección de bienvenida

:::example {label="Constelaciones"}
```markdown
:::hero {layout=centered effect=constellation-net}
# Documentación fácil de leer

El efecto se dibuja detrás del texto sin dificultar la lectura.
:::
```
:::

La [página de inicio](/es/) de este sitio se abre con el efecto «Figuras de Chladni» (`chladni`) y una sección de bienvenida con espaciado amplio (`padding=2xl`). Puedes usar un efecto con cualquier variante de la sección. Elige entre `effect` y la imagen de fondo (
`media=background`.

## Parámetros

| Parámetro | Valor |
| --- | --- |
| `effect` | Identificador de 2 a 41 caracteres del efecto en el catálogo, o dirección `https` de su archivo `effect.json` dentro del catálogo. |
| `effect_theme` | Versión clara u oscura del efecto. `auto` sigue el tema de la página de forma predeterminada. También puedes elegir `dark` o `light`. |
| `effect_settings` | Opciones del efecto como objeto JSON entre comillas simples, por ejemplo `'{"speed": 80}'`. En effects.simai.io puedes ver las opciones de cada efecto. |
| `effect_data` | Ruta desde la carpeta del sitio hasta el archivo `.json` que contiene los datos que el efecto lee de la página, por ejemplo `data/registry-graph.json`. |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# Sección de bienvenida oscura

El efecto siempre se muestra en su versión oscura y el texto se muestra en un color claro.
:::
```

### Tema del efecto

Con `effect_theme=auto`, el efecto cambia de tema cuando el lector cambia el tema de la página. Con `dark` o `light`, el efecto mantiene el mismo tema y el texto de la sección se adapta. Mientras se carga el efecto, la sección ya tiene el fondo y el color de texto del tema para que se pueda leer desde el principio.

Si el efecto carece de la versión correspondiente, por ejemplo, si solo tiene una versión oscura y la página usa el tema claro, la sección aparece sin efecto.

### Datos del efecto

Algunos efectos representan datos del sitio, como un grafo de componentes de SIMAI Framework. Leen los datos de la página desde un elemento
`<script type="application/json">` cuyo `id` coincide con el nombre
del efecto. Guarda el archivo JSON en la carpeta del sitio e indica su ruta en
`effect_data`:

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Componentes de Framework y sus relaciones

Cada punto representa un componente, y las líneas indican dónde se utiliza.
:::
```

Docara comprueba que el archivo esté en la carpeta del sitio y contenga JSON, y lo inserta después de los botones de la sección como
`<script type="application/json" id="registry-graph">`. El efecto define el formato de los datos,
que Docara no interpreta. Si indicas el efecto mediante una dirección
`effect.json`, el nombre se toma de su carpeta. El archivo admite hasta 1 MiB y se vuelve a leer en cada
compilación.

## Otros efectos

Estos tres efectos del catálogo tienen versiones claras y oscuras. Cambia el tema del sitio para verlas. Cada efecto se anima solo mientras está visible en pantalla. En una pestaña oculta, se detiene el dibujo.

:::example {label="Guías de luz"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# Guías de luz

Los pulsos de luz recorren una cuadrícula hexagonal.
:::
```
:::

:::example {label="Marea de símbolos"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# Marea de símbolos

Una ola de símbolos. La opción `charset` muestra dígitos binarios en lugar de
hexadecimales.
:::
```
:::

:::example {label="Curvas de nivel"}
```markdown
:::hero {layout=compact effect=contour-map}
# Curvas de nivel

Líneas de altitud como las de un mapa topográfico.
:::
```
:::

Consulta todos los efectos del catálogo y su configuración en [effects.simai.io](https://effects.simai.io/).

## Escena de bienvenida a pantalla completa

`layout=stage` convierte la sección de bienvenida en una escena animada que ocupa unas cuatro quintas partes de la ventana:
el 82 % de su altura, con un mínimo de 576 px y un máximo de 832 px. El texto se superpone a la escena. La escena necesita un efecto, por lo que la compilación se detiene si falta `effect`. Esta variante no admite imágenes.

:::example {label="Escena de bienvenida a pantalla completa"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# Documentación fácil de leer
Piezas listas para usar, desde tokens hasta componentes inteligentes. Cárgalas desde una CDN sin npm ni compilación.

[Empieza en 5 minutos](/es/start/quick-start/)
:::
```
:::

La escena tiene varias características propias:

- **La escena responde al lector.** El efecto recibe los movimientos del puntero, los clics, las pulsaciones prolongadas, el desplazamiento con Ctrl y los gestos táctiles. El texto deja pasar estos eventos. Solo los enlaces y botones se pueden pulsar.
- **El texto se lee en cualquier escena.** Un degradado del color de la superficie cubre la zona del texto. En una pantalla ancha aparece a la izquierda (a la derecha en idiomas que se escriben de derecha a izquierda) y en un teléfono, arriba.
- **La escena sigue visible en el teléfono.** El texto aparece en la parte superior, sobre el degradado.
- **El título es más grande.** Usa la escala de títulos destacados de SIMAI Framework, con el tamaño 11 en pantallas anchas y el 9 en teléfonos.
- **Puedes saltar la escena con el teclado.** Al pulsar Tab por primera vez, aparece el enlace «Saltar la escena», que lleva al bloque siguiente. La etiqueta se toma de la cadena `effects.skip` del archivo `lang.json`.

`effect_theme` establece el tema de la escena. Por ejemplo, `dark` conserva el aspecto nocturno con ambos temas de la página. La escena hereda el idioma y la dirección de escritura de la página. La pausa, el fotograma estático con movimiento reducido y la detención fuera de la pantalla funcionan igual que en los demás efectos.

## Pausa y movimiento reducido

Mientras se reproduce el efecto, aparece el botón «Detener la animación de fondo» en la esquina inferior derecha de la sección de bienvenida (a la izquierda en idiomas que se escriben de derecha a izquierda). El texto y la imagen quedan visibles incluso en un teléfono. Pulsa de nuevo el botón para reanudar la animación. El navegador recuerda tu elección para todo el sitio.

El botón ocupa el espacio inferior de la sección de bienvenida. Con `padding=2xl`, la altura de la sección se mantiene. Con `lg` y `xl`, el espacio inferior de una sección con efecto aumenta a 52 px en pantallas estrechas y a 56 px a partir de 960 px.

Si el lector ha activado el movimiento reducido en su sistema, el efecto muestra un fotograma estático y se oculta el botón.

Las etiquetas del botón se toman de las cadenas `effects.pause` y `effects.play` del archivo
`lang.json`. El ruso y el inglés ya incluyen estas etiquetas. Para otros idiomas,
defínelas como se describe en [Etiquetas de interfaz en lang.json](/es/reference/lang-json/).

## Pantallas estrechas

En pantallas de menos de 704 px, la sección ocupa una columna y el texto se extiende a todo su ancho. Para evitar que el efecto quede debajo del título, el texto y los botones, la animación se pausa y se oculta junto con el botón de pausa. La sección conserva el fondo inicial. Por encima de 704 px vuelve a verse el efecto.

## Cuándo puede faltar el efecto

El sitio sigue siendo estático. El navegador del lector carga el efecto desde el catálogo. La sección de bienvenida se muestra sin efecto en los siguientes casos:

- El navegador no puede descargar los archivos del catálogo, por ejemplo, si el lector está sin conexión.
- La suma de comprobación del archivo del efecto difiere de la que figura en el catálogo.
- El efecto carece de una versión para el tema elegido.
- El sitio se ha compilado con una versión de SIMAI Framework anterior a `ui-08c07b3e938a`, sin compatibilidad con efectos. Docara incluye una versión compatible.

Puedes consultar el motivo en las herramientas de desarrollo del navegador. El atributo `data-sf-effect-state` de la sección vale `refused` o `failed` y `data-sf-effect-reason` contiene el motivo, por ejemplo `fetch-failed` o
`integrity`.

## Content-Security-Policy

Docara no establece la cabecera Content-Security-Policy. Si tu alojamiento la añade, permite en ella los recursos que necesita el efecto:

| Directiva | Qué debes permitir | Motivo |
| --- | --- | --- |
| `connect-src` | La dirección del catálogo, por ejemplo `https://cdn.jsdelivr.net` | Framework descarga la lista y los archivos del efecto y verifica sus sumas de comprobación |
| `script-src` | `blob:` | El archivo verificado se ejecuta desde la memoria del navegador y se evita una segunda descarga |
| `script-src` | Los scripts integrados en la página (`'unsafe-inline'` o sus hashes) | El script breve `<script data-docara-effects>` proporciona a Framework la dirección del catálogo |

Sin estos permisos, el navegador bloquea el efecto y la sección se muestra sin él.

## Errores de compilación

La compilación se detiene si la configuración del efecto es incorrecta. Consulta las causas y soluciones en [errores de las páginas](/es/reference/errors/content/) y [errores de configuración del sitio](/es/reference/errors/site/).

| Código | Cuándo se produce |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` no es un identificador de efecto ni una dirección `effect.json`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | Se ha indicado `effect_theme`, `effect_settings` o `effect_data` sin `effect`. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` no es un objeto JSON. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | El archivo indicado en `effect_data` no existe en la carpeta del sitio. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | El archivo indicado en `effect_data` no contiene JSON válido o supera 1 MiB. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` debe ser una ruta a un archivo `.json` dentro de la carpeta del sitio. No se admiten enlaces ni rutas que salgan de la carpeta mediante `..`. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | La sección de bienvenida contiene tanto un efecto como una imagen de fondo. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | El valor de `effect_theme` debe ser `auto`, `dark` o `light`. |
| `EFFECTS_CATALOGUE_REQUIRED` | La página usa un efecto y falta `effects.catalogue` en `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | La dirección del efecto está fuera del catálogo configurado. Docara solo compila efectos del catálogo. |
| `EFFECTS_CATALOGUE_INVALID` | La dirección del catálogo no usa `https://`, no termina en `/` o contiene caracteres no permitidos. |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` debe ser una ruta a `.json` y `index_sha256` debe contener 64 caracteres hexadecimales. |
