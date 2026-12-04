---
description: Quién mantiene los componentes inteligentes de ui.*, docara.* y del proyecto, y cómo declararlos, validarlos e incorporarlos al sitio.
---

# Componentes inteligentes

Un componente inteligente es un elemento de interfaz portátil. La compilación valida su descripción (`manifest.json`), vistas, plantilla y archivos de estilos y scripts. Todos siguen el mismo recorrido:

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

Docara consulta el registro de proveedores para encontrar al responsable del espacio de nombres. Después, el punto de entrada compartido (`SmartComponentGateway`) comprueba la descripción, la vista, el preajuste, los parámetros, la plantilla y los archivos. El nombre del componente no determina una rama de renderizado. Un valor desconocido o inseguro detiene la compilación.

## Responsables de los componentes

| Espacio de nombres | Proveedor | Uso |
| --- | --- | --- |
| `ui.*` | La versión fijada de SIMAI Framework (`simai-framework.lock.json`) | Componentes inteligentes de SIMAI Framework |
| `docara.*` | El paquete Docara (`docara.package`) | Interfaz común y navegación del sitio |
| Espacio de nombres del proyecto | `project.<namespace>` | Componentes propios del sitio |

`ui.alert`, `ui.button`, `docara.brand`, `docara.navigation`, `docara.toc` y `docara.preferences` usan el mismo punto de entrada. Los nombres anteriores `docara.header` y `docara.outline` están declarados como alias en las descripciones de componentes.

## Un componente de proyecto

Declara un único espacio de nombres en `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

Los componentes residen exclusivamente en `smart/`. Ni la configuración ni el Markdown pueden especificar una clase PHP, una función o la ruta a una plantilla.

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json` sigue el formato de componentes inteligentes de SIMAI Framework. La plantilla `docara init --template=showcase --lang=ru` incluye ejemplos completos, entre ellos `project.notice`; la plantilla mínima no incluye la carpeta `smart/`. El tutorial [Tu primer componente de proyecto](/es/start/first-component/) explica cómo crear uno. Así se invoca desde Markdown:

```markdown
:::project.notice
{"title":"Componente del proyecto","text":"Generado con el proceso compartido."}
:::
```

Añadir un componente `project.*` no requiere modificar el código de Docara. La compilación se detiene ante nombres duplicados o espacios de nombres ajenos, enlaces simbólicos en la carpeta, rutas que salen mediante `..` o vistas, preajustes, parámetros, plantillas o archivos desconocidos.

### Ejemplos de la plantilla inicial

Tras ejecutar `docara init --template=showcase`, la página `/ru/project-demos/` muestra dos componentes de proyecto. La plantilla de demostración está escrita en ruso:

- `project.install-builder` compone y copia un comando de Composer a partir de los campos `ui.input` y `ui.checkbox`.
- `project.product-configurator` calcula un precio de ejemplo en el navegador. Cada opción de `ui.dropdown` en la ranura `options` es un componente hijo `ui.list-item` con `type=text`.

La vista `default` de ambos componentes está en inglés. La página de la plantilla los invoca con `"view":"ru"` para obtener los textos en ruso de `view/ru.json`.

Los ejemplos se ejecutan sin contactar con un servidor, hacer pedidos, cobrar ni ejecutar comandos. También admiten los alias `project.install_builder` y `project.product_configurator`, aunque los nombres principales llevan guion. Los cuatro componentes de Framework pasan por el registro y el punto de entrada comunes. Antes de renderizar el HTML, se comprueban su descripción, su plantilla, sus archivos y su comportamiento en el navegador con la versión fijada.

Aquí `ui.list-item` solo se admite como opción de texto dentro de `ui.dropdown`. No se admiten iconos, avatares, insignias ni un `ui.list-item` independiente. Tampoco se pueden sustituir las opciones por un arreglo `items`, marcado propio o una copia del componente de Framework.

### Selección de la vista

Para todos los proveedores tiene prioridad la vista explícita (`view`). Si no hay ninguna, el preajuste (`preset`) elige la vista. En ausencia de ambos se usa `default`. Los datos del componente determinan la selección; añadir un componente o variante no requiere condiciones en el código de Docara.

## Plantilla y archivos del componente

La plantilla es un archivo PHP normal. Docara le pasa variables según el formato de componentes inteligentes de SIMAI Framework 5, sin introducir otro lenguaje de plantillas.

| Variable | Contenido |
| --- | --- |
| `$id` | Identificador del nodo, como cadena |
| `$smart` | Nombre completo del componente |
| `$manifest` | Descripción validada del componente, como arreglo |
| `$view` | Vista seleccionada, como arreglo |
| `$preset` | Preajuste seleccionado o arreglo vacío |
| `$props` | Parámetros validados de la llamada, como arreglo |
| `$childrenHtml` | HTML final de los componentes hijos, como cadena |
| `$slot` | Nombre de la ranura o cadena vacía |

Escapa los parámetros antes de mostrarlos, por ejemplo `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`. El objeto `$view` y `SmartTemplateContext` pertenecen únicamente a plantillas antiguas del paquete Docara.

Las plantillas de proyecto se consideran código de confianza del desarrollador. Su ruta procede del directorio del componente y de las entradas del manifiesto y de la vista. Los estilos y scripts también se declaran en `manifest.json`, se contrastan con los archivos y se incluyen en las páginas junto con los demás recursos de la compilación.

Las etiquetas de interfaz proceden de `content/<language>/lang.json` y el texto de las páginas, de Markdown. La descripción del componente y la configuración del proyecto no son fuentes del texto de documentación.

### Formato del componente

SIMAI Framework mantiene el formato `sf.smart_artifact_abi`, versión `1.0.0`, con identificador de compatibilidad `sf-smart-artifact-abi-v1`. El nombre anterior, `sf5.smart.artifact.v1`, solo hace referencia a la antigua disposición de los archivos. La revisión fijada `b3cdff87563ff78e7eddf044048a4b298fc69036` aplica las mismas reglas de vistas, preajustes, ranuras e hidratación en SIMAI Framework 5 y en Docara.

`docara schema smart --json` devuelve el esquema `smart.manifest.schema.json` original de SIMAI Framework; un `manifest.json` generado con el SDK puede validarse directamente con él. Docara comprueba sus requisitos adicionales por separado mediante `docara.smart_admission.v1`. El formato que muestra `inspect smart ... --json` es el mismo para `ui.*`, `docara.*` y los componentes de proyecto. Los campos `provider_adapter` y `template_abi` indican cómo lo conectó el proveedor.

## Validación

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

Empieza con un plan: `docara scaffold smart project.name --dry-run`. Después, aplícalo con `docara scaffold --apply=<plan_id>`. Más información en [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/).

Las compilaciones completas y las de una sola página (`--page`) usan el mismo constructor. Si cambian las direcciones de las páginas, compila todo el sitio. Para modificar el texto de una página existente, basta con recompilarla.

## Incorporar un componente de SIMAI Framework

Esta sección se dirige a quienes desarrollan el propio Docara. Modificar el analizador de Markdown, un esquema o el catálogo no basta para habilitar una nueva llamada `:::ui.*`. Solo la admite la versión exacta registrada en `simai-framework.lock.json`.

Comprueba primero que la tarea requiere algo más que Markdown o un bloque de Docara existente; consulta la [introducción a la sección](/es/development/#cómo-desarrollar-funciones). Después:

1. Añade la descripción del componente según el esquema público `sf.smart_artifact_abi` / `smart.manifest.schema.json`, con parámetros, método de renderizado y revisión inmutable de las fuentes.
2. Incorpora la descripción al archivo de bloqueo de SIMAI Framework junto con la revisión del proveedor y el SHA-256.
3. Enumera todos los archivos necesarios, incluidas las dependencias transitivas.
4. Añade a `resources/component-catalog/smart/` los datos específicos sobre su uso en Docara. Deben respetar los límites de la descripción del componente.
5. Añade pruebas de parámetros válidos y no válidos, restricciones, dependencias y fijación de versiones.
6. Comprueba en el navegador el comportamiento, el teclado, los temas, los anchos de pantalla y la accesibilidad.
7. Escribe una página de documentación en Markdown y un caso de prueba independiente. El texto de la página pertenece al Markdown, no al manifiesto ni a `lang.json`.

Cada archivo obligatorio de la descripción debe incluirse en el plan de carga o excluirse con un motivo específico conforme a las reglas de Docara. `verify-static` compara con el archivo de bloqueo la ruta, el tipo y el SHA-256 de cada archivo de Framework publicado, así como el conjunto completo. Antes de limpiar el directorio de compilación se comprueban los contenidos de todos los archivos fijados y la cobertura de las dependencias de los componentes admitidos.

El núcleo de Framework y las utilidades se publican por separado, con la estructura de rutas del `distr` original, para que el núcleo encuentre sus partes sin solicitudes de red. La presencia de un archivo en ese directorio no basta para admitir el componente: se requieren una descripción aceptada y las reglas de Docara. El catálogo legible por máquinas indica que Docara no admite los manejadores de servidor, la vinculación de datos ni la ejecución de acciones de los paquetes comerciales de SIMAI.

### Cómo leer el catálogo de componentes

`authoring.parameters` describe lo que escribe el autor. `required: false` solo indica que se puede omitir el parámetro. Se incluye `default` cuando `atlas.example_props` establece un valor exacto; en otro caso el parámetro está ausente hasta recibir un valor explícito o un preajuste. `preset` es un parámetro opcional aparte. `validation` contiene las reglas de cadenas y números, y `mirrors` indica qué propiedad vinculada se rellena automáticamente, como el nombre accesible. `authoring.constraints` conserva `allowed_combinations` y `requires` de la descripción para que ni desarrolladores ni agentes de IA construyan combinaciones incompatibles.

Los datos del catálogo deben coincidir exactamente con las descripciones admitidas en el archivo de bloqueo. Una ficha sobrante, una descripción ausente, un hash distinto o una revisión flotante detienen la compilación. El esquema `docara.component_call.v1` verifica la forma de una llamada `ui.*`, pero no determina su admisión.

Los datos de Docara no pueden ampliar el grado de preparación, el nombre, la categoría ni los estados de un componente. Un componente admitido debe estar marcado como `safe_to_suggest` y `safe_to_render`. Sus estados figuran en el mismo orden que en la descripción, salvo los de `consumer_policy.excluded_states`. Cada exclusión se asocia a una pareja concreta de propiedad y valor prohibidos que se valida también contra el esquema. El comportamiento se describe conforme a las reglas de Docara, sin copiar toda la descripción de Framework.

Consulta las llamadas, los parámetros y los ejemplos admitidos en la [referencia de componentes](/es/components/).

### Registrar una necesidad pendiente

Si aún faltan el renderizador o las condiciones de admisión, añade un registro no ejecutable a `resources/component-catalog/requirements/` con estado `admission_pending`, `framework_gap` o `deferred`. Indica el responsable, el motivo, la alternativa provisional y el criterio de admisión. La necesidad quedará visible sin habilitar la llamada.

Al resolverla, elimina ese registro en lugar de cambiarlo a `supported`. La capacidad pasa a estar disponible desde su fuente: el perfil de Markdown, la descripción del bloque de Docara o los datos de un componente inteligente admitido en el archivo de bloqueo. Se necesitan un renderizador, pruebas, documentación y datos de prueba. El archivo generado `_docara/component-catalog.json` no es el registro principal de SIMAI Framework ni certifica que un componente esté listo para publicarse. El antiguo esquema de descripción v1 solo se conserva en archivos internos por compatibilidad.
