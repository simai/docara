# Cómo funcionan los componentes

Una página de documentación empieza con Markdown. Usa un componente cuando un fragmento tenga una función propia, parámetros, estado o reglas de composición. Todas las opciones siguen el mismo proceso: Markdown y configuración → Recipe → Composition Document final → HTML. Docara crea la Recipe automáticamente y el compilador común de SIMAI Framework valida la estructura de la página.

Docara usa un `DocumentIr` tipado para leer Markdown. El Composition Document describe la página terminada con sus regiones, secciones y bloques. Consulta las etapas de compilación en [Arquitectura](/es/development/architecture/).

## Cómo elegir

| Necesidad | Qué usar | Referencia |
| --- | --- | --- |
| Título, párrafo, enlace, imagen, lista, cita, código o tabla | Markdown | [Markdown](/es/authoring/markdown/) |
| Etiqueta breve, botón de enlace, icono o tecla dentro de una línea | Componente en línea de Docara | [Catálogo de componentes](/es/components/) |
| Fragmento con significado propio | Componente de bloque de Docara | [Catálogo de componentes](/es/components/) |
| Varios bloques anidados con restricciones | Contenedor de Docara | [Surface](/es/components/layout/surface/) y [cuadrícula](/es/components/layout/grid/) |
| Elemento de interfaz ya validado de SIMAI Framework | Componente Smart de SIMAI Framework | [Componentes de SIMAI Framework](/es/development/smart-components/#incorporar-un-componente-de-simai-framework) |
| Componente específico del proyecto | Componente Smart del proyecto o extensión de la estructura del sitio | [SDK para desarrolladores](/es/development/developer-sdk/) |

## Markdown

Markdown es el formato recomendado. Admite títulos, texto, enlaces, imágenes, listas, citas, código en línea y en bloque, tablas y notas al pie. Si incluyes HTML sin procesar, la compilación se detiene con el error `MARKDOWN_RAW_HTML_FORBIDDEN`. El [catálogo de componentes](/es/components/) enumera las construcciones admitidas y la [guía de Markdown](/es/authoring/markdown/) las explica en detalle.

## Componente en línea de Docara

Un componente en línea forma parte del párrafo:

```markdown
Compilación :badge[lista]{variant=main scheme=success size=1/2}.
Pulsa :kbd[⌘ K] o :button[abre el catálogo]{href=/es/components/ variant=link}.
```

Se admiten `badge`, `button`, `icon` y `kbd`. Docara rechaza los nombres y parámetros desconocidos y los valores inseguros antes de generar HTML.

## Componente de bloque de Docara

Un componente de bloque ocupa su propio espacio en la página:

```markdown
:::alert {type=warning variant=outlined}
#### Atención

Comprueba los parámetros antes de publicar.
:::
```

Docara busca el nombre que sigue a `:::` en el registro de componentes tipados. La página de cada componente describe sus parámetros y sus errores.

## Contenedores y composición

Un contenedor solo acepta los bloques secundarios y las ranuras declarados en su definición. Comprueba `min_children`, `max_children`, el orden y la profundidad de anidación. El número de dos puntos en `::::` ayuda a expresar el nivel de anidación. El tipo de bloque y la validación siguen las mismas reglas.

```markdown
::::grid {columns=2 gap=2}
:::card
### Primer paso

Comprueba la configuración.
:::
:::card
### Segundo paso

Compila la página.
:::
::::
```

Usa [Surface](/es/components/layout/surface/) para crear una franja de contenido. Hero, Showcase y Promo ya tienen el estilo de Surface y no necesitan otro contenedor.

## SIMAI Framework

Docara acepta componentes Smart de una versión exacta fijada una vez que su responsable los aprueba y se validan en varios sistemas anfitriones. Antes de generar HTML, se verifican la descripción del componente, las vistas, los preajustes, las ranuras, las plantillas, los recursos y la activación en el navegador (hidratación). El estado `supported` se aplica a cada componente aprobado explícitamente.

En esta composición, el componente secundario `ui.list-item` ocupa la ranura `options` de `ui.dropdown`. Solo se puede compilar en un sitio cuyo `simai-framework.lock.json` admita ambos componentes. El archivo de este sitio incluye `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link` y `ui.button-copy`, por lo que el ejemplo se muestra como código.

```markdown
::::ui.dropdown {label="Plan"}
:::ui.list-item {slot=options type=text value=team label="Equipo"}
:::
::::
```

## Componentes del proyecto

El proyecto puede guardar sus componentes Smart y sus extensiones de la estructura del sitio en los directorios permitidos. La configuración selecciona identificadores admitidos y rechaza funciones de devolución de llamada, clases PHP y rutas arbitrarias a plantillas o archivos. La simulación (`dry-run`) registra los cambios previstos y los hashes de los archivos de entrada. El plan solo se puede aplicar si tanto él como los archivos siguen intactos.

Flujo de trabajo: [inspect → scaffold → validate → preview → test](/es/development/developer-sdk/).

## Un nombre para cada concepto

Los parámetros con la misma función tienen el mismo nombre en todos los componentes:

| Parámetro | Función |
| --- | --- |
| `type` | Significado: información, éxito, advertencia o peligro |
| `variant` | Estilo visual: con relleno, con contorno o sin borde |
| `scheme` | Color de la paleta de SIMAI Framework |
| `layout` | Disposición de las partes del bloque |
| `size` | Tamaño en la escala común de SIMAI Framework |
| `ratio` | Proporción expresada como `ancho/alto`, por ejemplo, `16/9` |
| `label` | Nombre accesible para lectores de pantalla; puede estar oculto visualmente |
| `title` | Título visible |
| `caption` | Etiqueta |
| `href`, `src` | Dirección del enlace y dirección del archivo |
| `open` | Si el bloque aparece abierto inicialmente |
| `sync` | Grupo de bloques que cambian de estado juntos |
| `tone` | Tono del fondo |

Los nombres `caption` y `sync` están reservados para nuevos componentes.

## Nombres de parámetros obsoletos

Los parámetros comparten ahora un vocabulario común. Los nombres y valores anteriores siguen funcionando y conservan el aspecto de la página. La compilación continúa y muestra una línea con el número de nombres obsoletos que quedan. `docara validate page <dirección>` indica cada aparición, con la línea, el nombre anterior y su sustituto (código `MARKDOWN_PARAMETER_DEPRECATED`). Los nombres anteriores se mantendrán al menos hasta la próxima versión menor.

| Componente | Anterior | Actual |
| --- | --- | --- |
| [Insignia](/es/components/inline/badge/) y [botón de enlace](/es/components/inline/button/) | `type` | `variant` |
| [Bloque desplegable](/es/components/blocks/details/) y [pasos](/es/components/blocks/steps/) | `view` | `layout` |
| [Hero](/es/components/layout/hero/) | `variant` | `layout` |
| [Descarga de archivos](/es/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [Contenido incrustado](/es/components/images-and-files/embed/) | `title` | `label` |
| [Cita con atribución](/es/authoring/markdown/) | `url` | `href` |
| Imagen, [figura](/es/components/images-and-files/figure/), [contenido multimedia](/es/components/images-and-files/media/) y contenido incrustado | `ratio=16x9` | `ratio=16/9` |
| [Logotipos](/es/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

Las figuras, los elementos multimedia y el contenido incrustado admiten las mismas proporciones: `1/1`, `4/3`, `3/2`, `16/9` y `21/9`.

## Cuándo se detiene la compilación

La compilación se detiene si encuentra un componente o parámetro desconocido, un bloque o una ranura no permitidos, una cantidad, un orden o una profundidad de anidación incorrectos, un delimitador `:::` sin cerrar, espacios de nombres en conflicto o un hash que no coincide. También se detiene si una ruta sale del directorio del proyecto mediante `..` o un enlace simbólico, o si se proporciona una ruta ejecutable o no permitida. Las comprobaciones se realizan antes de ejecutar las plantillas y también se aplican en la vista previa.
