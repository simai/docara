---
description: Cómo escribir una página Docara en Markdown con metadatos, encabezados, énfasis, listas, citas, enlaces, imágenes, tablas, código y notas al pie.
tags: [markdown, markup, front-matter, table, links, footnotes]
---

# Markdown

Una página de Docara es un archivo Markdown normal. Empieza con un solo encabezado H1 y continúa con H2–H6, párrafos, listas, enlaces, imágenes, citas, código, tablas y notas al pie. Recurre a un componente cuando Markdown no sea suficiente.

```markdown
# Instalación

Explica en pocas palabras qué conseguirá el lector con esta página.

## Pasos

1. Instala el paquete.
2. Inicializa el sitio.

| Comando | Resultado |
| --- | --- |
| `docara build production` | Directorio estático para producción |
```

## Metadatos de la página

Antes del H1 puedes incluir un bloque de metadatos (front matter) entre líneas `---`:

```markdown
---
title: Instalación
description: Prepara tu primer sitio Docara.
tags: [start, install]
draft: false
translation_key: guide.install
---

# Instalación
```

Solo se admiten estas claves. Una clave desconocida detiene la compilación con [`FRONT_MATTER_KEY_UNKNOWN`](/es/reference/errors/content/#encabezado-de-la-página-front-matter):

- `title` y `description`: título y descripción.
- `tags`: lista en una línea, por ejemplo `tags: [deploy, publishing]`. La [búsqueda](/es/settings/search/#sinónimos-mediante-etiquetas) encuentra la página por sus etiquetas.
- `draft`: `true` o `false`. Un borrador no se publica ni se puede compilar como página pública mediante `--page`.
- `noindex`: `true` o `false`. Con `true` se publica la página, pero se añade `<meta name="robots" content="noindex">` y se excluye de `sitemap.xml` y `llms.txt` (consulta [Dirección del sitio](/es/settings/site-address/)). La búsqueda interna se configura por separado con `"search": {"indexed": false}` en `<route>.page.json`.
- `translation_key`: clave estable que vincula las traducciones de una página.
- `profile`: [perfil de validación](/es/authoring/page-profiles/) integrado: `landing`, `article`, `tutorial`, `how_to`, `reference` o `explanation`.
- `template`: [plantilla de página](/es/authoring/page-templates/) de `docara.authoring.json`, que indica las secciones y su orden.
- `template_omit`: secciones de la plantilla que se omiten intencionadamente, en una lista de una sola línea como `template_omit: [classes]`.
- `composition_recipe`: ruta, relativa al proyecto, del descriptor JSON de una receta de composición. Consulta [Receta de composición: cabecera expandida](/es/demonstrator-recipes/expanded/).
- `sources`: archivos de código que describe la página, en una lista de una sola línea como `sources: [ui-source:src/smart/settings/index.js]`. Los usa la fuente `page_sources`; consulta [Vigencia de la documentación](/es/authoring/documentation-tracking/#archivos-que-describe-una-página).

Los metadatos no admiten diseños, HTML ni campos arbitrarios. Los errores indican el archivo fuente, la línea y la columna. Los demás ajustes van en el archivo contiguo `<page>.page.json`. Consulta [Sitio, sección y página](/es/settings/levels-and-inheritance/).

## Encabezados y texto

Los encabezados dividen el artículo en secciones. Usa Markdown estándar para resaltar palabras sin escribir HTML a mano.

:::example {label="Encabezados y énfasis"}
```markdown
## Configuración del proyecto

Define primero los **parámetros obligatorios** y después añade *aclaraciones útiles*. Puedes tachar temporalmente una ~~recomendación obsoleta~~ o ==resaltar el texto que busca el lector==.
```
:::

| Sintaxis | Uso |
| --- | --- |
| `#` | Título de la página, una sola vez |
| `##` | Sección principal |
| `###` | Subsección |
| `####`–`######` | Niveles adicionales para casos puntuales |

Elige el nivel según la estructura del documento. El tema controla el tamaño de la letra; no saltes niveles para ajustar su aspecto.

```markdown
**texto importante**
*énfasis*
~~expresión obsoleta~~
==lo que busca el lector==
`parameter_name`
```

Usa negrita para un resultado clave, cursiva para un énfasis breve, tachado para una formulación obsoleta y código en línea para comandos, nombres de archivo o valores. Los dos signos de igualdad destacan una palabra como un rotulador, por ejemplo para señalar una coincidencia en un ejemplo. Evita sustituir el Markdown por HTML arbitrario.

Dentro de una línea, por ejemplo una leyenda bajo un título, separa los elementos breves con un punto `•` rodeado de espacios. Así se convierte en un separador centrado, algo más pequeño y tenue que el texto, que los lectores de pantalla omiten.

:::example {label="Separador en una línea"}
```markdown
`appearance` • valor predeterminado: `default` • [referencia](#encabezados-y-texto)
```
:::

Un punto sin espacios a ambos lados o dentro de un fragmento de código permanece como texto normal.

Los encabezados reciben anclas deterministas. En [Contexto de lectura](/es/settings/reading/#cómo-se-generan-las-anclas) se explica cómo se forman. Cambiar el título modifica la dirección del fragmento; vuelve a ejecutar `verify-static` después de editarlo.

## Listas y citas

Usa listas para conjuntos de elementos o secuencias de acciones. Una cita distingue las palabras exactas de una fuente del texto del autor.

:::example {label="Lista y cita"}
```markdown
1. Comprueba la configuración.
2. Compila la documentación.
3. Abre la página generada.

> Una buena documentación ayuda a completar la tarea.
```
:::

Cuando el orden no importe, usa una lista con viñetas:

- Una explicación breve del propósito.
- Los parámetros permitidos.
- Las limitaciones que conviene conocer.

Para una secuencia, usa una lista numerada:

1. Prepara el Markdown.
2. Ejecuta la compilación.
3. Comprueba los enlaces y el aspecto de la página.

Los elementos anidados permiten separar los detalles. Úsalos con moderación para mantener una estructura legible.

Puedes atribuir una cita:

> Define primero la tarea del lector y explica después cómo funciona el sistema.
{author="Autor del artículo" source="Título de la publicación" href="https://example.com/source"}

```markdown
> Define primero la tarea del lector y explica después cómo funciona el sistema.
{author="Autor del artículo" source="Título de la publicación" href="https://example.com/source"}
```

`author` identifica al autor, `source` a la publicación y `href` añade un enlace seguro. Si desconoces algún dato, omítelo. Una cita sin atribución es más útil que una fuente inventada.

## Listas de tareas y definiciones

Una lista de tareas indica qué está hecho. Una lista de definiciones explica los términos de la página de forma que puedan consultarse por separado.

:::example {label="Lista de tareas y definiciones"}
```markdown
- [x] Describir la tarea del lector
- [ ] Probar el ejemplo en el navegador

Receta
: Plan de construcción de una página que Docara escribe automáticamente.

Documento de composición
: Página terminada con sus regiones, secciones y bloques.
```
:::

Un elemento con `[x]` aparece marcado y uno con `[ ]`, sin marcar. Las casillas de la página compilada indican un estado y no se pueden activar. Este formato es útil para instrucciones de lanzamiento o planes de trabajo. Edita la página para marcar una tarea.

Para definir un término, escríbelo en su propia línea y empieza la siguiente con dos puntos y un espacio. Puedes encadenar términos y dar varias definiciones a un mismo término.

Si el término es un enlace, obtienes una lista de enlaces con los títulos en sus propias líneas y las descripciones debajo en un color tenue. El índice de [Primeros pasos](/es/start/) usa este formato.

```markdown
[Inicio rápido](/es/start/quick-start/)
: Cuatro pasos para pasar de un directorio vacío a un sitio accesible por HTTP.
```

## Enlaces e imágenes

Los enlaces llevan al lector al siguiente paso útil. Las imágenes complementan la explicación con una ilustración clara y una descripción accesible.

:::example {label="Enlace e imagen"}
```markdown
[Abrir el catálogo de componentes](/es/components/)

![Marca de Docara](../../assets/docara-mark.svg)
```
:::

Utiliza un texto que explique adónde lleva el enlace:

- [Leer el inicio rápido](/es/start/quick-start/).
- [Abrir la página de enlaces entrantes](/es/components/blocks/backlinks/).
- [Ver el repositorio de Docara](https://github.com/simai/docara).

Evita los enlaces con textos genéricos como “haz clic aquí”. Usa rutas desde la raíz del sitio para sus páginas y rutas relativas a los archivos del proyecto para imágenes. El generador añade `base_url` cuando corresponde y rechaza protocolos inseguros.

![Marca de Docara en un marco 16:9](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| Parámetro | Valores | Uso |
| --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | Proporción del área de la imagen |
| `fit` | `cover`, `contain` | Recortar para llenar el área o mostrar la imagen completa |

```markdown
![Página con una ilustración](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

El texto alternativo debe explicar la finalidad de la imagen. Una imagen decorativa no sustituye a un encabezado ni a una instrucción. Usa el componente [Figura](/es/components/images-and-files/figure/) si necesitas una leyenda y proporciones definidas.

## Tablas

Las tablas permiten comparar varios elementos por las mismas propiedades. En pantallas estrechas se desplazan dentro de su propia área.

:::example {label="Tabla"}
```markdown
| Archivo | Función |
| --- | --- |
| `docara.json` | Configuración del sitio |
| `section.json` | Configuración de sección |
| `.page.json` | Configuración de una página |
```
:::

Usa tablas para parámetros, compatibilidad y comparaciones breves. Si las celdas contienen varios párrafos largos o listas anidadas, suele ser preferible dividir el contenido en secciones.

| Función | Compilación completa | Compilación de una página | Resultado |
| --- | --- | --- | --- |
| Markdown | Todas las páginas seleccionadas | Una ruta | HTML |
| Verificación de enlaces | Todo el sitio | Contexto completo guardado | 0 enlaces rotos |
| Navegación | Orden común | El mismo orden | Los mismos enlaces |

La primera fila define los encabezados de columna y la segunda los separadores. Es una tabla Markdown normal; para una vista de datos interactiva compleja se requiere otro contrato.

## Código

Un bloque entre tres acentos graves se muestra como `<pre><code>` estático y legible. La versión fijada de SIMAI Framework añade una cabecera con el lenguaje, un botón de copia accesible, resaltado de sintaxis y desplazamiento para líneas largas. Al copiar se obtiene solo el código. Si falta el diccionario de un lenguaje, el código sigue siendo texto legible y seguro. Después del lenguaje puedes especificar entre llaves el archivo, la numeración y el resaltado de líneas, el enfoque o el marco de terminal: `` ```php {title="app.php" highlight="2-3" numbers} ``. Consulta todas las opciones y cómo incluir un fragmento de proyecto en [Código](/es/components/code-and-data/code/) y [Código desde un archivo](/es/components/code-and-data/code-from-file/).

En un bloque de código normal las directivas se muestran como texto seguro. Así se puede enseñar la llamada a un componente:

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## Notas al pie y fuentes

Una nota al pie permite añadir una aclaración verificable o una fuente sin interrumpir el texto principal. El lector puede ir a la nota y volver al lugar de la referencia.

:::example {label="Nota al pie"}
```markdown
Docara genera documentación a partir de Markdown.[^source]

[^source]: Guía del proyecto, versión actual y dirección de publicación.
```
:::

Usa una etiqueta breve y estable entre `[^` y `]`, por ejemplo `source`, `api` o un número. Una etiqueta vincula una referencia del texto con su definición.

| Parte | Función |
| --- | --- |
| `[^source]` | Referencia en el texto principal |
| `[^source]: ...` | Texto de la nota o descripción de la fuente |
| Dirección de publicación | Permite comprobar la afirmación |

La nota al pie complementa una explicación que debe entenderse por sí sola. Si una afirmación depende de una fuente externa, proporciona autor, título, versión o fecha y una dirección accesible.

## Cuándo usar un componente

El HTML sin procesar se elimina. Si el Markdown normal no basta:

1. Abre el [catálogo de componentes](/es/components/).
2. Elige una entrada con estado `supported`.
3. Copia la llamada exacta desde la página del componente.
4. Vuelve a compilar y comprueba el sitio.

Para una franja con estilo, usa [Surface](/es/components/layout/surface/); para la portada, [Hero](/es/components/layout/hero/). Hero, Showcase y Promo ya usan la presentación común de Surface. No los anides en un Surface ni añadas CSS, rutas a plantillas o fondos independientes.

Obtén los parámetros del catálogo de componentes de la compilación actual y consulta la explicación de su página. Evita copiarlos de una página antigua o de otro proyecto. El modelo general se describe en [Cómo funcionan los componentes](/es/start/component-model/).

## Comprobación

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` detecta enlaces a páginas o anclas inexistentes, valores `id` duplicados en HTML y fragmentos de URL mal codificados.

## Véase también

- [Menú y secciones](/es/authoring/navigation/): cómo se incorpora una página al menú
- [Catálogo de componentes](/es/components/)
- [Códigos de error de página](/es/reference/errors/content/)
