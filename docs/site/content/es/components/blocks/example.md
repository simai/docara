---
description: "Muestra un ejemplo interactivo junto a su código fuente, comprueba su comportamiento en distintos tamaños de pantalla y copia la llamada."
---

# Ejemplo interactivo

El bloque reúne el resultado y el código fuente. Puedes cambiar de pestaña, probar distintos anchos de pantalla y copiar la llamada exacta.

## Ejemplo

:::example
```markdown
:badge[Listo]{variant=main scheme=success size=1/2}
```
:::

## Sintaxis

~~~markdown
:::example {label="Título del resultado"}
```markdown
:badge[Listo]{variant=main scheme=success}
```
:::
~~~

- Incluye el código fuente en un bloque `markdown` o en un bloque `html` con `css` y `javascript` opcionales.
- `label` añade un pie bajo el ejemplo, como el de una imagen. El texto es pequeño, usa un color tenue y se ajusta en varias líneas. La primera pestaña siempre se llama «Ejemplo» (cadena `examples.example` de `lang.json`), así que también se ven las pestañas de código. Si omites `label`, no aparece el pie.
- Para usar un ejemplo compartido del proyecto, referencia `id="…"` en lugar de incluir el código fuente. Elige solo uno de los dos métodos.
- Para mostrar una página completa y los archivos utilizados para compilarla, especifica su dirección en `src`. Consulta «Ejemplo de página completa».

## Variantes

### HTML, CSS y JavaScript

Para una interfaz pequeña e independiente, combina HTML con CSS y JavaScript opcionales. Se ejecuta en un marco aislado, sin acceso a la página de documentación.

:::example {label="Ejemplo interactivo"}
```html
<button class="example-button" type="button">Pulsa aquí</button>
<output class="example-result">Listo</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'Completado';
});
```
:::

### Registro del ejemplo

Puedes mostrar bajo el ejemplo sus eventos y su consola. Al pulsar un botón, el lector ve los mensajes sin abrir las herramientas de desarrollo. El registro pertenece al marco y está desactivado de forma predeterminada.

:::example {label="Enlaces" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/es/start/"><span class="sf-button-text-container">Guía</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#parámetros"><span class="sf-button-text-container">Referencia</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">Escribir</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">No es un enlace</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('El navegador no abre el esquema ftp:');
  } else {
    console.log('Navegación cancelada:', href);
  }
});
```
:::

Activa el registro mediante estos parámetros:

~~~markdown
:::example {label="Enlaces" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('Navegación cancelada:', href);
```
:::
~~~

- `log` contiene los nombres de eventos separados por espacios, por ejemplo, `log="click sf-button-press"`. Docara escucha en la raíz del ejemplo antes de sus propios controladores y registra incluso los eventos cuya propagación se detiene. Cada entrada muestra la hora, el nombre y hasta cuatro campos de `event.detail`; los valores largos se abrevian con puntos suspensivos. Si el evento no aporta datos propios, como `click`, se muestran el elemento y su texto.
- `log_console=true` añade la pestaña «Consola», con las llamadas `console.log`, `console.info`, `console.warn` y `console.error` del ejemplo y sus errores no controlados. Las advertencias y los errores se resaltan con color. Este parámetro activa el registro incluso sin `log`.
- `log_open=false` muestra el registro contraído al principio.
- Añade una entrada desde el código con `docara.example.log('submit', { plan: 'pro' })`. Pasa un nombre y, opcionalmente, los datos. Esta llamada está disponible en todos los ejemplos con registro.

Las entradas más recientes aparecen arriba. El contador de la pestaña indica el número de entradas y conserva las últimas 200. El botón de la papelera vacía la pestaña abierta y la flecha contrae el registro. El registro está disponible en marcos aislados, ejemplos integrados y vistas previas adaptables.

Los ejemplos integrados también admiten un registro, que puedes mostrar contraído inicialmente:

:::example {label="Ejemplo integrado" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">Pulsa aquí</span></button>
```
:::

Un ejemplo integrado no ejecuta scripts propios: añadir uno traslada el ejemplo a un marco aislado. En un ejemplo integrado, «Consola» muestra la consola de toda la página. En la vista adaptable, el ejemplo se abre en un marco y el registro muestra solo la consola del ejemplo.

Un nombre de evento no válido o repetido, o más de 16 nombres, detiene la compilación con `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`. Si se usa `log_open` sin
`log` ni `log_console=true`, se obtiene `MARKDOWN_EXAMPLE_LOG_REQUIRED`.
Las etiquetas del registro proceden de `lang.json` (cadenas `examples.log_*`).

### Tema propio del ejemplo

Normalmente, el ejemplo sigue el tema elegido para el sitio y sus controles de tema están desactivados. Para mostrar cómo funciona un selector de tema, añade `theme_switch=true`. El cambio quedará limitado al marco del ejemplo:

:::example {label="Selector de tema" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">El tema cambia solo en este marco.</p>
</div>
```
:::

- El ejemplo se abre siempre en un marco aislado e inicialmente sigue el tema de la página. Sigue los cambios de la página hasta que el lector selecciona un tema en el propio ejemplo.
- Los controles de Framework (`sf-button-group theme-switch`, los botones `sf-theme-button` y `SF.Loader.setTheme()`) funcionan dentro del marco. La página conserva su tema y la preferencia del sitio. La selección del ejemplo es temporal: al recargarlo, vuelve al tema de la página.
- Combinar `preview=inline` y `theme_switch=true` detiene la compilación con `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` porque el selector modificaría el tema del sitio. Un valor no válido produce `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### Ejemplo compartido del proyecto

Para reutilizar un ejemplo en varias páginas o idiomas, guárdalo una sola vez en el directorio raíz `examples/`:

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` es obligatorio; los demás archivos son opcionales. La ruta del directorio se convierte
en el identificador:

```markdown
:::example {id="utilities/animation-duration" label="Resultado"}
:::
```

Docara muestra las pestañas de los archivos existentes y publica los archivos necesarios según `base_url`. Tras cambiar un ejemplo compartido, compila todo el sitio. La compilación parcial se detiene para evitar que otras páginas conserven la versión anterior.

Guarda la traducción junto al archivo base, por ejemplo en `index.es.html`. Si hace falta, añade `index.es.css` e `index.es.js`. Usa el código de idioma declarado en `locales` de `docara.json`. Tanto en la vista previa como en las pestañas de código, Docara selecciona cada archivo según el idioma de la página. Si falta una variante, usa el archivo base correspondiente. Todos los idiomas comparten el mismo `id` y la carpeta `assets/`. El archivo base `index.html` sigue siendo obligatorio. Un código de idioma desconocido detiene la compilación con el error `PROJECT_EXAMPLE_FILE_FORBIDDEN`.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.es.html
      index.css
```

Usa una ruta relativa para los archivos de `assets/`, por ejemplo `assets/photo.svg`. Dentro del marco, la ruta apunta al directorio publicado del ejemplo. En un ejemplo integrado, Docara actualiza las referencias de los atributos, incluso dentro de un valor JSON de un atributo Smart. Por tanto,
las imágenes no requieren `preview=sandbox`. Docara conserva el texto y las rutas de los archivos que no están
en el directorio `assets/` del ejemplo.

### Imágenes en los ejemplos

La documentación de SIMAI sigue la regla D22. Otros sitios pueden aplicarla, aunque Docara no la comprueba ni genera las imágenes. SIMAI usa gráficos SVG planos creados por un mismo script a partir de la paleta estática de la versión fijada de SIMAI Framework (`--sf-<matiz>-<tono>` de `distr/core/css/core.css`). No usa fotografías, imágenes de archivo, servicios externos ni colores elegidos a mano. El mismo archivo sirve para ambos temas.

- **Colecciones.** Hay cinco colecciones de ocho imágenes: lugares, productos, personas sin rasgos faciales, documentos y pantallas, y portadas. Hay también un estudio de color para mostrar filtros, desenfoque y efectos de vidrio.
- **Proporciones.** Se usan 1:1, 4:3, 3:4, 3:2, 2:3 y 16:9. El motivo principal ocupa el tercio central y el lado largo mide 1200 px.
- **Nombres.** Usa `<colección>-<nn>-<proporción>.svg`, por ejemplo `place-03-16x9.svg`. La variante que indica número y proporción en una esquina (`place-03-16x9-label.svg`) se reserva para ejemplos de ordenación, proporciones o recorte, como galerías, carruseles o campos de imagen.
- **Texto alternativo.** `alt` contiene una frase breve del manifiesto en el idioma de la página. Las portadas decorativas llevan `alt` vacío y los avatares llevan el nombre de la persona.

En la documentación de SIMAI, el script, las imágenes y `manifest.json` se guardan en el directorio
`assets/illustrations/` del sitio. Como Docara solo publica el directorio de cada ejemplo,
`node assets/illustrations/generate.mjs sync` copia las imágenes necesarias al directorio
`assets/` de cada ejemplo. La verificación del sitio incluye `sync --check`:
falla si una copia difiere del original, ya no se usa o el ejemplo contiene una imagen de mapa de bits. Tras actualizar las versiones fijadas de Framework, regenera las imágenes con `generate.mjs` sin argumentos.

### Ejemplo de página completa

La cabecera, el menú, las regiones y los ajustes de una sección se aprecian en una página completa. Compílala por separado, indica su dirección en `src` y enumera en el bloque sus archivos fuente. Cada título `###` crea una pestaña que contiene un bloque de [código desde un archivo](../../code-and-data/code-from-file/):

~~~markdown
::::example {src="/es/demonstrator-results/region-header/" label="Resultado"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Markdown de la página

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- Abre el bloque exterior con cuatro signos de dos puntos para que el cierre de los bloques de código interiores use solo tres.
- `src` es una ruta desde la raíz del sitio, sin dominio. No se admiten direcciones externas.
- El bloque solo admite títulos `###` y bloques `:::code`. El código mostrado se lee de los archivos usados para generar la página.
- Dentro del artículo se muestra una vista de escritorio de 1280 px reducida al ancho de la columna. El botón de vista adaptable abre la página a pantalla completa con las dimensiones reales de un escritorio, una tableta o un teléfono.
- La página mostrada funciona de manera independiente. `src` es incompatible con `id`, `preview`, el registro (`log`, `log_console`, `log_open`) y `theme_switch`.

Consulta el ejemplo [Cabecera con un botón de acción](/es/examples/region-header/).

### Modo de visualización

`preview` determina dónde se presenta el resultado:

- `auto` deja que Docara decida al compilar. El Markdown y el HTML seguro sin estilos ni scripts propios se integran en la página. Los demás ejemplos se abren en un marco aislado.
- `inline` integra el resultado en la página. Si el ejemplo necesita aislamiento, la compilación se detiene e indica la causa.
- `sandbox` usa un marco aislado para ejemplos con estilos, scripts o un entorno independiente.

Con `auto`, los ejemplos con utilidades adaptables (`sm:`, `md:`, `lg:`, `cq-md:`…) se abren en un marco. Estas utilidades dependen del ancho de la ventana; un ejemplo integrado solo vería el ancho de la página.

:::example {label="Tarjeta adaptable" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>Tarjeta de producto</strong>
  <span>El precio y el botón cambian de posición en el teléfono.</span>
  <button type="button">Añadir al carrito</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

El modo elegido y el motivo se registran en
`build_<environment>.docara/examples.json` y se pueden consultar con `inspect page`.

### Qué se puede integrar en la página

Un ejemplo integrado se comporta como en una página real: sus menús desplegables y ayudas aparecen sobre la documentación. No hereda los estilos tipográficos de la documentación. Los componentes de Framework necesarios se cargan automáticamente.

En el HTML integrado se permiten los siguientes elementos y atributos:

- Atributos `data-*` excepto `data-docara-*`. El valor no puede empezar por los esquemas `javascript:`, `vbscript:` o `data:`.
- `id` en kebab-case, con al menos un guion y sin el prefijo `docara-`.
- El atributo `slot` con un valor sencillo en kebab-case.
- El elemento `form` sin `action`, `method`, `target`, `enctype` ni `name`. Docara cancela el envío de ese formulario.
- En los elementos Smart `sf-*`, los atributos declarados para esa etiqueta por la versión fijada de Framework.

Quedan fuera del HTML integrado los atributos `on*`, `href`, `src`, `srcdoc`, `style`,
`action`, `formaction`, `form`, `autofocus` y `contenteditable`, así como
los elementos `script`, `style`, `link`, `iframe`, `a`, `img` y cualquier otro que no figure en la lista. Esos ejemplos se muestran en un marco.

El `id` de un ejemplo integrado pertenece al mismo espacio de nombres que el resto de la página. Si coincide con
otro ejemplo o un elemento de la estructura del sitio, la compilación se detiene con
`MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. Cambia el nombre de `id` o establece
`preview=sandbox`.

### Qué no está disponible en el marco

El marco del ejemplo está aislado del sitio: su documento no tiene dirección propia (un origen opaco). Por eso, dentro del marco:

- no hay `localStorage`, `sessionStorage`, cookies ni IndexedDB: usarlos no guarda nada o produce un error;
- `history.replaceState()` y `history.pushState()` con una dirección, aunque sea solo un `#ancla`, producen un error: el ejemplo no cambia la dirección de la página;
- los formularios lanzan el evento `submit`, pero el envío en sí no va a ninguna parte: gestione el evento en el script del ejemplo.

Guarde el estado del ejemplo en memoria, por ejemplo en variables del script. Al recargar la página, el ejemplo empieza de nuevo.

## Estados

### Vista adaptable

El botón de dispositivos en la cabecera abre la vista a pantalla completa. El escritorio usa 1280 px o el ancho disponible si es menor; la tableta, 768 px; el teléfono, 390 px. Cambia el ancho real del marco y se aplican las mismas reglas que en una ventana independiente. En los ejemplos integrados, el marco se carga al abrir esta vista y el resultado anterior permanece visible hasta que está listo. Pulsa el botón de salida o Escape para volver al artículo.

### Ajuste de líneas largas

En las pestañas de código puedes ajustar visualmente las líneas largas. El código original y el texto copiado se conservan. La preferencia se aplica a los ejemplos y bloques de código de la página y se guarda en el navegador.

Puedes desactivar ambos botones para el sitio, la sección o la página:

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

o para un solo bloque mediante `:::example {fullscreen=false wrap=false}`.

### Solo el resultado

La página de inicio y las páginas de presentación suelen mostrar el resultado sin el código.
`sources=false` oculta las pestañas del código y el botón de ajuste de líneas.
El lector ve el resultado, que se sigue generando a partir del código del bloque. El botón de vista adaptable sigue disponible.

:::example {label=Resultado sources=false}
```markdown
**Listo.** El sitio se ha compilado y verificado.
```
:::

Código fuente de este bloque:

~~~markdown
:::example {label=Resultado sources=false}
```markdown
**Listo.** El sitio se ha compilado y verificado.
```
:::
~~~

En un ejemplo de página completa con `sources=false`, puedes omitir la lista de archivos: escribe `:::example {src="/es/start/" sources=false}` y añade `:::` en la línea siguiente.

### A todo el ancho de la página

En una página de presentación (`"preset": "landing"`), `layout=wide` extiende el ejemplo de un extremo al otro de la ventana, como una franja de fondo. En documentación se conserva el ancho de la columna. Usa esta opción para una demostración en la portada. Con `sources=false` solo se muestra el resultado:
`:::example {layout=wide sources=false}`.

### Ejemplo de escritorio

Las cabeceras, barras de menú y composiciones de página suelen diseñarse para pantallas grandes.
`viewport=desktop` presenta el ejemplo a su ancho de diseño de 1280 px, sin
reducirlo. En una columna de más de 512 px, el marco se desplaza horizontalmente, una sombra marca el contenido restante y encima aparece «1280 · 100 % · desplazamiento». En columnas más estrechas, el ejemplo se ajusta al ancho disponible. En la vista por dispositivos se ajusta al dispositivo seleccionado sin desplazamiento.

:::example {viewport=desktop label="Barra del sitio: menú completo en el escritorio"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>Productos</span><span>Documentación</span><span>Precios</span><span>Blog</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">Iniciar sesión</span>
</div>
<p class="m-top-1">En pantallas de menos de 768 px, el menú se contrae en un botón.</p>
```
:::

Estos ejemplos siempre usan un marco aislado. Activa la opción expresamente: Docara no detecta automáticamente los diseños anchos.

### Ejemplo para tableta

`viewport=tablet` hace lo mismo para una tableta: el ejemplo se muestra con 768 px de ancho, como la opción «Tableta» de la vista por dispositivos. En una columna de menos de 768 px pero de más de 512 px, el marco se desplaza en horizontal y sobre el ejemplo aparece «768 · 100 % · desplazamiento». En una columna de 768 px o más, el ejemplo se muestra con 768 px de ancho sin desplazamiento. En una columna de menos de 512 px y en la vista por dispositivos se comporta como un ejemplo de escritorio.

:::example {viewport=tablet label="Tarjeta: en la tableta la foto queda junto al texto"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  Teléfono: la foto encima del texto.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>Foto</strong>
  <span>Tableta: la foto junto al texto, desde 704 px.</span>
</div>
```
:::

Este ejemplo también recibe siempre un marco aislado.

### Desplazamiento dentro del marco

Normalmente el marco del ejemplo crece con su contenido. `scroll=true` junto con `height` funciona al revés: el marco mantiene exactamente `height` píxeles y la página del ejemplo se desplaza dentro, como en una pantalla de esa altura. Así se muestra una página larga, una cabecera fija o un botón «Volver arriba».

:::example {height=320 scroll=true label="Página larga: la cabecera se queda arriba"}
```html
<header class="demo-head">Docara · Guía</header>
<main>
  <h2>Una página larga</h2>
</main>
<button type="button" class="demo-top" hidden>Volver arriba</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `Sección ${index}. Desplace la página dentro del marco: la cabecera se queda arriba.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` es obligatorio: sin él, la compilación se detiene con `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. La altura va de 32 a 4000 px, como sin desplazamiento. La altura recordada para el lector no se aplica a este ejemplo.
- La rueda del ratón desplaza la página del ejemplo mientras aún pueda desplazarse; después se desplaza la documentación.
- El ejemplo siempre se abre en un marco aislado, también un ejemplo en Markdown; `preview=inline` con `scroll=true` detiene la compilación con `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`.
- En la vista por dispositivos el marco ocupa toda la altura de la ventana, y la página del ejemplo sigue desplazándose dentro. `viewport=tablet` y `viewport=desktop` fijan el ancho y se combinan con `scroll=true`; `wrap` solo afecta al código fuente.
- Un ejemplo de página completa (`src`) tiene su propia escala y `scroll` no se combina con él: la compilación se detiene con `MARKDOWN_EXAMPLE_SRC_CONFLICT`.

### Carga

El marco aislado se carga cuando está a 600 px del área visible. Si se encuentra en una pestaña oculta, se carga al abrirla. Los ejemplos situados más abajo no retrasan la carga inicial. El marco recibe el tema, la dirección de escritura, las fuentes y los tokens de color de la página para integrarse visualmente con la documentación.

## Accesibilidad

- Usa las flechas para cambiar de pestaña y Tab para enfocar los botones de copia, ajuste de líneas y vista adaptable.
- El marco y sus pestañas toman su nombre de `label`. Escribe una etiqueta descriptiva.
- El marco desplazable de escritorio puede recibir el foco y tiene un nombre que indica el ancho de 1280 px y el desplazamiento horizontal. Usa las flechas izquierda y derecha para desplazarlo.
- La vista adaptable es un diálogo. El foco permanece en él hasta que se cierra; Escape lo cierra y devuelve el foco al botón.
- El registro es una región denominada «Registro del ejemplo». Las flechas cambian de pestaña, los lectores de pantalla anuncian las entradas como un registro y el botón indica si está expandido.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `id` | Cadena | — | Identificador de un ejemplo compartido del directorio `examples/` del proyecto. |
| `src` | Cadena | — | Dirección de una página compilada de este sitio para mostrarla completa. Sus archivos se enumeran como pestañas dentro del bloque. |
| `label` | Cadena | `Example` | Pie del ejemplo. Si se omite, no hay pie y el marco se denomina «Ejemplo». |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | Modo de visualización: `auto` selecciona según el contenido, `inline` integra el resultado en la página y `sandbox` lo aísla en un marco. |
| `fullscreen` | `true`, `false` | — | Botón para probar el ancho de escritorio, tableta y teléfono. |
| `wrap` | `true`, `false` | — | Botón de ajuste de líneas largas en el código fuente. |
| `sources` | `true`, `false` | `true` | Pestañas de código fuente. `false` muestra solo el resultado. |
| `layout` | `column`, `wide` | `column` | Ancho del ejemplo: `column` usa el ancho de la columna y `wide` ocupa todo el ancho de la ventana en una página de presentación. |
| `viewport` | `column`, `desktop` | `column` | Pantalla prevista: `column` usa la columna de texto y `desktop` simula un escritorio de 1280 px. Este último admite desplazamiento horizontal; en columnas de menos de 512 px se ajusta al ancho disponible. |
| `height` | Entero | — | Altura inicial del marco aislado en píxeles, de 32 a 4000. Evita saltos durante la primera carga. Cuando aparece el resultado, el marco adopta su altura real y el sitio la recuerda en el navegador para las próximas visitas. Reserve la altura aquí y no con `min-height` en el `html` o el `body` del ejemplo: el marco los restablece, porque su altura sigue al contenido. |
| `scroll` | `true`, `false` | `false` | Desplazamiento dentro del marco: con `true` el marco mantiene la altura `height` y la página del ejemplo se desplaza dentro, como en una pantalla de esa altura. Sin `height`, la compilación se detiene con `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. En la vista por dispositivos el marco ocupa toda la altura de la ventana. |
| `log` | Cadena | — | Registro del ejemplo: nombres de eventos separados por espacios que se capturan en la raíz del ejemplo, como `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | Pestaña «Consola» del registro con `console.log`, `info`, `warn` y `error` del ejemplo. Activa el registro incluso sin `log`. |
| `log_open` | `true`, `false` | `true` | Indica si el registro se abre al cargar. Con `false` aparece contraído. |
| `theme_switch` | `true`, `false` | `false` | Tema independiente: con `true` el selector cambia solo el tema del marco del ejemplo. |

<!-- docara:component-parameters:end -->

## Véase también

- [Código](../../code-and-data/code/)
- [Código desde un archivo](../../code-and-data/code-from-file/)
- [Sitio, sección y página](/es/settings/levels-and-inheritance/): herencia de `examples.fullscreen` y `examples.wrap`.
