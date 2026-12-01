---
description: Incluye un diagrama Mermaid en el texto y represéntalo en el navegador con la versión integrada de Mermaid. Admite diagramas de flujo, gráficos y otros tipos de Mermaid.
---

# Diagrama

Este bloque conserva la definición Mermaid en el artículo y la representa como una imagen en el navegador. El código fuente está en la misma página y se revisa junto con la documentación.

## Ejemplo

:::example {label="Diagrama de flujo"}
```markdown
:::diagram {title="Publicación de una página de documentación" label="El borrador en Markdown pasa a la compilación. Si se superan las comprobaciones, se publica la página. Si fallan, se corrigen los errores y se vuelve a compilar."}
flowchart LR
  draft[Borrador en Markdown] --> build(Compilación del sitio)
  build --> check{¿Verificación correcta?}
  check -->|sí| publish[Publicación]
  check -->|no| fix[Corrección de errores]
  fix --> build
:::
```
:::

## Sintaxis

```markdown
:::diagram {title="Título descriptivo del diagrama"}
flowchart LR
  A[Primer paso] --> B[Segundo paso]
:::
```

- Escribe el diagrama en sintaxis Mermaid. La primera línea indica su tipo: `flowchart`, `sequenceDiagram`, `gantt`, etc.
- Usa etiquetas breves para evitar que el diagrama quede demasiado ancho.
- Docara admite los tipos de diagrama de la versión integrada de Mermaid, la 11.16.

## Variantes

### Tipo de diagrama

Hemos comprobado 22 tipos en el navegador. La [galería de diagramas](../diagram-gallery/) incluye ejemplos interactivos de todos ellos.

| Necesidad | Tipos de Mermaid |
| --- | --- |
| Procesos y comportamiento | `flowchart` para pasos y decisiones, `sequenceDiagram` para solicitudes y respuestas, `stateDiagram-v2` para estados y `journey` para recorridos de usuario. |
| Estructura y datos | `classDiagram` para clases, `erDiagram` para modelos de datos, `requirementDiagram` para requisitos, `mindmap` para mapas mentales, `treemap-beta` para proporciones jerárquicas, `block-beta` para bloques en cuadrícula y `packet-beta` para campos de paquetes. |
| Arquitectura | `C4Context` para el contexto del sistema y `architecture-beta` para servicios y grupos. |
| Planes e historial | `gantt` para tareas en el calendario, `timeline` para cronologías, `gitGraph` para ramas de Git y `kanban` para tableros. |
| Gráficos y comparaciones | `pie` para proporciones, `xychart-beta` para barras y líneas, `quadrantChart` para cuadrantes, `sankey-beta` para flujos y `radar-beta` para evaluaciones comparativas. |

Mermaid considera experimentales los tipos terminados en `-beta`. Su sintaxis puede cambiar en versiones posteriores.

:::example {label="Diagrama de secuencia"}
```markdown
:::diagram {title="Consulta a la API"}
sequenceDiagram
  participant app as Aplicación
  participant api as API
  participant db as Base de datos
  app->>api: GET /v1/pages
  api->>db: Seleccionar páginas
  db-->>api: Lista de registros
  api-->>app: 200 OK
:::
```
:::

:::example {label="Diagrama de estados"}
```markdown
:::diagram {title="Ciclo de vida de una página"}
stateDiagram-v2
  state "En revisión" as review
  [*] --> Borrador
  Borrador --> review: envío a revisión
  review --> Borrador: hay observaciones
  review --> Publicada: aprobada
  Publicada --> [*]
:::
```
:::

### Etiquetas en cirílico

- **`sankey-beta` no admite etiquetas en cirílico**, ni siquiera entre comillas. Usa caracteres latinos en las etiquetas de los flujos.
- **`architecture-beta` y `xychart-beta` requieren comillas dobles para las etiquetas en cirílico.** La misma sintaxis sirve para etiquetas en español: `service web(server)["Servidor web"]`, `x-axis ["Inicio", "Iconos"]`.
- **En `erDiagram`, usa un alias para el nombre visible de la entidad** y un identificador en caracteres latinos en las relaciones:

:::example {label="Modelo de datos"}
```markdown
:::diagram {title="Modelo de datos del sitio"}
erDiagram
  SECTION["Sección"] {
    string title "nombre en el menú"
  }
  PAGE["Página"] {
    string slug PK "ruta de la página"
    string title "título"
  }
  SECTION ||--o{ PAGE : "contiene"
:::
```
:::

## Estados

### Cómo se representa el diagrama

Docara incluye el código fuente del diagrama como texto en la página y carga Mermaid desde la distribución local, sin usar una CDN externa. Las páginas sin diagramas no cargan ese archivo. El sitio compilado solo lo incluye si alguna página lo necesita. Mermaid ocupa unos 3,6 MB y se carga una sola vez por página, independientemente del número de diagramas.

### Sin JavaScript o con un error de sintaxis

Si los scripts están desactivados, se muestra el código fuente. Si Mermaid no puede interpretar el diagrama, conserva el código y el bloque recibe el atributo
`data-docara-render-error="diagram"`.

### Limitaciones

- **Los enlaces y los controladores de clic del diagrama están desactivados.** Mermaid se ejecuta en modo de seguridad estricto e ignora `click` y `href`. Añade los enlaces al texto que acompaña al diagrama.
- **ZenUML no está incluido.** Los diagramas `zenuml` no se representan.

## Accesibilidad

- El diagrama es una imagen. El lector de pantalla anuncia `label` o, en su ausencia, el título de `title`. En `label`, explica brevemente qué muestra el diagrama.

```markdown
:::diagram {title="Etapas de compilación" label="El código fuente se convierte en una receta, la receta en un documento de composición y el documento en HTML."}
graph LR
  Origen --> Receta --> Documento --> HTML
:::
```

- Sin `title` se usa un título genérico: equivale a «Esquema» en ruso y a «Diagram» en los demás idiomas. Un `label` vacío detiene la compilación con `MARKDOWN_DIAGRAM_LABEL_EMPTY`.
- Incluye el diagrama directamente en el bloque. Si lo envuelves en ```` ```mermaid ````, la compilación se detiene con `MARKDOWN_DIAGRAM_SOURCE_FENCED`.
- Explica en el texto los pasos y la decisión principal de un diagrama complejo. La imagen complementa la explicación.
- Etiqueta los nodos y las flechas para que el significado sea comprensible sin distinguir los colores.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | Motor que representa el diagrama. Actualmente se admite Mermaid. |
| `title` | Cadena | `Diagram` | Título que aparece sobre el diagrama y le da un nombre accesible. |
| `label` | Cadena | — | Texto alternativo para lectores de pantalla que explica el diagrama. Si se omite, se lee el título de `title`. |

<!-- docara:component-parameters:end -->

## Véase también

- [Galería de diagramas](../diagram-gallery/)
- [Ejemplo interactivo](../../blocks/example/)
- [Fórmula matemática](../math/)
- [Figura](../../images-and-files/figure/)
