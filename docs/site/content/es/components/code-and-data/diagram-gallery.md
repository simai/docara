---
description: "Galería de los 22 tipos de diagramas Mermaid que admite Docara, con resultados interactivos, código fuente y ejemplos de documentación."
tags: [mermaid, esquemas, diagramas, flowchart, gantt]
---

# Galería de diagramas

Esta galería reúne los tipos de diagramas que representa Mermaid 11.16 en Docara. Cada uno incluye una breve explicación, el diagrama y el código fuente en la pestaña «Markdown». Copia el código en tu página y adapta las etiquetas.

Consulta los parámetros y las recomendaciones sobre etiquetas en [Diagrama](/es/components/code-and-data/diagram/).

## Procesos y comportamiento

### Diagrama de flujo

`flowchart` muestra los pasos y las bifurcaciones de un proceso: en qué orden se ejecutan y a dónde
lleva cada decisión.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Publicación de una página de documentación"}
flowchart LR
  draft[Borrador en Markdown] --> build(Compilación del sitio)
  build --> check{¿Verificación correcta?}
  check -->|sí| publish[Publicación]
  check -->|no| fix[Corrección de errores]
  fix --> build
  publish --> reader([El lector ve la página])
:::
```
:::

### Diagrama de secuencia

`sequenceDiagram` muestra quién envía solicitudes y respuestas, a quién y en qué orden.
Es útil para documentar una API.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Obtener una lista de páginas mediante la API"}
sequenceDiagram
  autonumber
  participant app as Aplicación
  participant api as API
  participant db as Base de datos
  app->>api: GET /v1/pages?section=components
  api->>api: Verificar token
  alt token válido
    api->>db: Seleccionar páginas de la sección
    db-->>api: 30 registros
    api-->>app: 200 OK y lista de páginas
  else token caducado
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### Diagrama de estados

`stateDiagram-v2` muestra los posibles estados de un objeto y qué hace
que pase de uno a otro.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Ciclo de vida de una página"}
stateDiagram-v2
  state "En revisión" as review
  state "Obsoleta" as outdated
  [*] --> Borrador
  Borrador --> review: envío a revisión
  review --> Borrador: hay observaciones
  review --> Publicada: aprobada
  Publicada --> outdated: nueva versión
  outdated --> Borrador: actualización en curso
  outdated --> [*]: página eliminada
:::
```
:::

### Recorrido del usuario

`journey` muestra las etapas que atraviesa una persona y su experiencia en cada una,
puntuada del 1 al 5.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Cómo encuentra una respuesta el lector"}
journey
  title Cómo encuentra una respuesta el lector
  section Búsqueda
    Busca en Internet: 3: Lector
    Abre una página: 4: Lector
  section Lectura
    Encuentra un ejemplo: 5: Lector
    Copia el código fuente: 5: Lector
  section Aplicación
    Lo inserta en su sitio: 4: Lector, Autor
    Escribe al soporte: 2: Lector, Soporte
:::
```
:::

## Estructura y datos

### Diagrama de clases

`classDiagram` muestra las clases del código, sus campos, métodos y relaciones.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Modelo de páginas y componentes"}
classDiagram
  class Section["Sección"] {
    +string title
    +pages() list~Page~
  }
  class Page["Página"] {
    +string slug
    +string title
    +render() string
  }
  class Component["Componente"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["Diagrama"]
  class Example["Ejemplo"]
  Section "1" o-- "*" Page : contiene
  Page ..> Component : usa
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### Modelo de datos

`erDiagram` muestra las entidades, sus campos y cuántos registros de una entidad
se relacionan con otra.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Modelo de datos de un sitio de documentación"}
erDiagram
  SITE["Sitio"] {
    string base_url "dirección del sitio"
    string locale "idioma predeterminado"
  }
  SECTION["Sección"] {
    string title "nombre en el menú"
  }
  PAGE["Página"] {
    string slug PK "ruta de la página"
    string title "título"
    int order "posición en el menú"
  }
  TAG["Etiqueta"]
  EXAMPLE["Ejemplo"]
  SITE ||--|{ SECTION : "se divide en"
  SECTION ||--o{ PAGE : "contiene"
  PAGE }o--o{ TAG : "tiene"
  PAGE ||--o{ EXAMPLE : "muestra"
:::
```
:::

### Requisitos

`requirementDiagram` relaciona los requisitos con los elementos que los cumplen y
los verifican.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Requisitos de compilación"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "La compilación funciona sin conexión"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "La página cumple el presupuesto de tamaño"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "comando"
    docref: "docara build"
  }
  element weight_check {
    type: "script"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### Mapa mental

`mindmap` organiza un tema en ramas a partir de un concepto central. Es útil para diseñar una sección
o planificar la documentación.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Estructura de la documentación"}
mindmap
  root((Documentación))
    Primeros pasos
      Instalación
      Primer sitio
    Redacción
      Markdown
      Componentes
      Diagramas
    Configuración
      docara.json
      Navegación
    Compilación
      Comprobaciones
      Publicación
:::
```
:::

### Mapa de árbol

`treemap-beta` representa las proporciones de una jerarquía con rectángulos. Cada
rectángulo tiene un área proporcional al valor que representa.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Secciones de documentación por número de páginas"}
treemap-beta
"Documentación"
    "Componentes": 31
    "Referencia": 15
    "Guías"
        "Primeros pasos": 6
        "Redacción": 8
        "Compilación": 8
        "Configuración": 8
        "Desarrollo": 8
    "Ejemplos": 17
    "Resultados de las demostraciones": 14
:::
```
:::

### Bloques

`block-beta` sitúa bloques en una cuadrícula para representar sus posiciones
relativas.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Diseño de una página de documentación"}
block-beta
  columns 3
  header["Cabecera y búsqueda"]:3
  nav["Menú de sección"] article["Artículo"] toc["Índice"]
  footer["Pie de página"]:3
:::
```
:::

### Paquete

`packet-beta` muestra los campos y bits que componen un paquete o un registro
en formato binario.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Cabecera de un paquete TCP"}
packet-beta
  title Cabecera TCP
  0-15: "Puerto de origen"
  16-31: "Puerto de destino"
  32-63: "Número de secuencia"
  64-95: "Número de confirmación"
  96-99: "Longitud"
  100-103: "Reservado"
  104-111: "Indicadores"
  112-127: "Ventana"
  128-143: "Suma de comprobación"
  144-159: "Puntero urgente"
:::
```
:::

## Arquitectura

### Contexto del sistema

`C4Context` muestra el sistema, sus usuarios y los sistemas externos. Corresponde al primer
nivel del modelo C4.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Contexto de un sistema de documentación"}
C4Context
  title Contexto del sistema de documentación
  Person(author, "Autor", "Escribe páginas en Markdown")
  Person(reader, "Lector", "Busca respuestas en el sitio")
  System(docara, "Docara", "Compila un sitio estático")
  System_Ext(git, "GitHub", "Almacena el código fuente")
  System_Ext(hosting, "Alojamiento", "Sirve las páginas compiladas")
  Rel(author, git, "Envía los cambios")
  Rel(git, docara, "Inicia la compilación")
  Rel(docara, hosting, "Publica el HTML")
  Rel(reader, hosting, "Abre las páginas")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### Arquitectura de servicios

`architecture-beta` representa los servicios y sus grupos con iconos de nube, servidor,
disco y base de datos. Usa comillas dobles en las etiquetas con caracteres acentuados.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Arquitectura de un sitio de documentación"}
architecture-beta
  group site(cloud)["Sitio de documentación"]
  service cdn(internet)["CDN"] in site
  service web(server)["Servidor web"] in site
  service search(disk)["Índice de búsqueda"] in site
  service builds(database)["Almacén de compilaciones"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## Planes e historial

### Diagrama de Gantt

`gantt` representa las tareas sobre un calendario, con sus plazos, dependencias e
hitos.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Plan de publicación"}
gantt
  title Plan de publicación
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section Preparación
    Auditoría de páginas :done, audit, 2026-10-19, 3d
    Galería de diagramas :active, gallery, after audit, 4d
  section Verificación
    Pruebas y compilación :tests, after gallery, 2d
    Aceptación            :crit, accept, after tests, 1d
  section Lanzamiento
    Publicación           :milestone, release, after accept, 0d
:::
```
:::

### Cronología

`timeline` muestra los acontecimientos en orden, por ejemplo, el historial de versiones.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Versiones de Docara 3"}
timeline
  title Versiones de Docara 3
  section Del 14 al 18 de octubre
    3.0 : Distribución de Framework incluida
    3.2 : Sitios más ligeros
  section Del 19 al 21 de octubre
    3.4 : Compilación para el portal
    3.5 : Efectos de fondo
    3.6 : Comprobación del tamaño de las páginas
  section Del 21 al 23 de octubre
    3.7 : Página 404
    3.8 : Referencia de códigos de error
:::
```
:::

### Ramas de Git

`gitGraph` muestra ramas, confirmaciones y fusiones para ilustrar, por ejemplo, el flujo de trabajo
de un cambio.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Desarrollo de un cambio con Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "Galería de diagramas"
  commit id: "Verificación de Mermaid"
  checkout main
  commit id: "Corrección de la búsqueda"
  merge feature/gallery id: "Fusión de la rama"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### Kanban

`kanban` distribuye las tareas en columnas según su estado.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Tablero de tareas de documentación"}
kanban
  todo[Pendiente]
    t1[Descripciones de las páginas de configuración]
    t2[Portada en inglés]
  doing[En curso]
    t3[Galería de diagramas]@{ assigned: 'Autor', priority: 'High' }
  review[En revisión]
    t4[Nuevo logotipo]
  done[Listo]
    t5[Verificación del tamaño de páginas]
:::
```
:::

## Gráficos y comparaciones

### Gráfico circular

`pie` muestra las partes de un total. Resulta útil cuando hay pocas categorías y te interesa su proporción.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Páginas de documentación por tipo"}
pie showData
  title Páginas por tipo
  "Guía" : 38
  "Componente" : 31
  "Ejemplo" : 31
  "Referencia" : 15
:::
```
:::

### Gráfico de ejes

`xychart-beta` representa barras y líneas sobre ejes. Aquí compara el tamaño de las páginas
del sitio con el presupuesto total de 4,5 MB.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Tamaño de las páginas y presupuesto total"}
xychart-beta
  title "Tamaño de las páginas en MB"
  x-axis ["Mediana del sitio", "Iconos", "Diagrama", "Galería"]
  y-axis "Megabytes" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### Diagrama de cuadrantes

`quadrantChart` distribuye los elementos en cuatro grupos según dos ejes. Sirve para
fijar prioridades.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Prioridades de las tareas de documentación"}
quadrantChart
  title Prioridades de las tareas
  x-axis Poco esfuerzo --> Mucho esfuerzo
  y-axis Poco beneficio --> Mucho beneficio
  quadrant-1 Planificar
  quadrant-2 Hacer ahora
  quadrant-3 Cuando haya tiempo
  quadrant-4 Descartar
  Descripciones de páginas: [0.2, 0.8]
  Galería de diagramas: [0.45, 0.7]
  Versión en inglés: [0.85, 0.9]
  Iconos nuevos: [0.3, 0.25]
  Motor de diagramas propio: [0.9, 0.15]
:::
```
:::

### Flujo

`sankey-beta` muestra cómo se distribuye una cantidad entre distintas etapas. El ancho de cada banda
es proporcional al valor. Usa etiquetas en caracteres latinos; el diagrama no admite etiquetas en cirílico.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Flujo de archivos durante la compilación"}
sankey-beta
Documentos Markdown,Compilar,118
Ajustes de contenido,Compilar,118
Archivos de imagen,Compilar,40
Compilar,Documentos HTML,118
Compilar,Buscador,118
Compilar,Recursos,40
:::
```
:::

### Diagrama de radar

`radar-beta` compara varias opciones según un mismo conjunto de criterios.

:::example {label="Diagrama"}
```markdown
:::diagram {engine=mermaid title="Calidad de las secciones de documentación"}
radar-beta
  title Calidad de las secciones
  axis complete["Cobertura"], accuracy["Precisión"], examples["Ejemplos"], navigation["Navegación"], speed["Velocidad"]
  curve components["Componentes"]{5, 4, 5, 4, 3}
  curve settings["Configuración"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## Véase también

- [Diagrama](/es/components/code-and-data/diagram/)
- [Ejemplo interactivo](/es/components/blocks/example/)
- [Fórmula matemática](/es/components/code-and-data/math/)
