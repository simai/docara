---
description: "Arquitectura de Docara: qué contiene el paquete, cómo se compila un sitio y qué archivos son las fuentes de datos."
---

# Arquitectura

El paquete `simai/docara` reúne la interfaz de línea de comandos, los esquemas JSON, la herencia de la configuración, la conversión de Markdown en HTML, la integración con SIMAI Framework, las plantillas de proyectos nuevos y la compilación estática.

Un directorio es un proyecto Docara si contiene un archivo `docara.json` con el esquema `docara.site.v1`.

## Etapas de compilación

:::steps
1. Cargar y validar el sitio, las secciones, las páginas y el archivo de bloqueo de Framework.
2. Resolver la herencia y determinar la procedencia de los valores de cada página.
3. Compilar una sola vez el Markdown y las llamadas a componentes inteligentes en una representación tipada en memoria, `DocumentIr`.
4. Preparar la página, las regiones, las secciones y los bloques a partir de la configuración validada. Convertir esta estructura en una receta, entregarla al constructor estándar de SIMAI Framework y obtener un documento de composición. A partir de este documento validado se reconstruye la entrada del renderizador PHP.
5. Construir las rutas y la topología canónica.
6. Derivar de esa topología el menú visible, la ruta de navegación y los enlaces a las páginas anterior y siguiente.
7. Renderizar el contenido mediante el registro único de componentes y el punto de entrada común de los componentes inteligentes. Renderizar las regiones del diseño mediante las plantillas registradas y modelos de vista inmutables.
8. Generar el índice, el menú, la ruta de navegación, el índice de la página, las páginas vecinas, la búsqueda y el catálogo de componentes legible por máquinas a partir de los resultados de PageBuilder.
9. Ensamblar un documento candidato completo con la plantilla de publicación registrada y entregarlo al planificador de recursos de Framework.
10. A partir del registro de Loader, identificar las dependencias exactas de CSS, JS y del primer fotograma. Volver a ensamblar el documento con ese plan y comprobar su estabilidad frente al HTML final.
11. Escribir el HTML, el CSS con su hash de contenido en el nombre, los registros de compilación de Framework para cada página, el índice de búsqueda y los demás planes.
12. Sustituir el `build_*` actual en una sola transacción cuando todas las etapas hayan terminado correctamente.

:::

## Menú e índice de la página

La estructura canónica del sitio incluye todas las páginas, incluso las ocultas. El menú se deriva de esa estructura: omite las páginas ocultas, pero conserva las ramas secundarias visibles. Las rutas de navegación y los enlaces a las páginas vecinas se derivan de la misma estructura, por lo que mantienen un orden coherente.

El índice se extrae del HTML seguro que produce Markdown antes de sustituir los componentes inteligentes. Cada encabezado H1–H6 recibe un `id` único. El componente `docara.toc` muestra los encabezados H2–H6 hasta la profundidad indicada por `reading.toc_depth`. En la configuración, `outline` es el nombre permanente de la región derecha del diseño.

## Fuentes de datos y resultados derivados

- `resources/component-catalog/native`, `typed`, `smart` y `requirements` contienen los registros de capacidades que mantienen los responsables de cada componente.
- La versión exacta del archivo de bloqueo de Framework y los manifiestos de los componentes determinan qué componentes inteligentes se admiten.
- `EffectiveComponentCatalogBuilder` crea un catálogo único que se puede verificar.
- Las páginas de los componentes se escriben en Markdown. Su lista se construye a partir de los metadatos de los resultados de PageBuilder, sin un generador de páginas independiente.
- `_docara/component-catalog.json`, el HTML y el registro de diagnóstico son resultados derivados.

La ficha técnica de cada componente contiene un identificador permanente, un contrato y un estado. El texto de cada página reside en un archivo Markdown por idioma. Las etiquetas de interfaz que se repiten están en el `lang.json` del idioma, por ejemplo `content/es/lang.json`. Ni los datos de prueba del paquete ni las traducciones a otros idiomas definen el contenido de la página.

## Documento de página

Todas las páginas pasan por el mismo PageBuilder y por el constructor de recetas de composición de SIMAI Framework. Primero se obtiene un `DocumentIr` tipado que representa el Markdown leído. El documento de composición representa la página ya ensamblada con sus regiones, secciones y bloques. El constructor de diseños solo acepta el resultado tipado de PageBuilder: no se puede omitir ese paso pasando HTML sin procesar o una página generada.

Los archivos son la fuente de datos. Las bases de datos, la edición desde el navegador, los roles y las aprobaciones quedan fuera del alcance de Docara.

`resources/publisher/templates/page.php` es la plantilla exterior del documento HTML. Los elementos de la interfaz común se encuentran en las plantillas registradas en `resources/publisher/components`; las plantillas, descripciones, estilos y scripts de los componentes inteligentes de Docara están en `resources/smart`. El directorio `resources/portable` contiene la cuadrícula compartida y el comportamiento del documento completo. El compilador no contiene HTML, CSS ni código de navegador.

## Requisitos de compilación

Se necesitan PHP 8.2 o posterior y Node.js 20 o posterior. El paquete de Docara incluye la distribución fijada de SIMAI Framework y el entorno de ejecución de las recetas. Node.js ejecuta el resolutor compartido de recetas una vez por compilación; el autor no necesita un proyecto de frontend aparte. El sitio resultante es estático y se publica sin PHP ni Node.js.

Si `node` no está en `PATH`, indica la ruta de Node.js:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

La variable opcional `DOCARA_SIMAI_UI_ROOT` (o `SIMAI_UI_ROOT`) permite compilar con otra distribución de Framework que implemente la misma especificación de recetas. Una compilación normal no la necesita.

El informe registra para cada página las huellas de la receta y del documento final. Si falla una comprobación, se descarta la compilación candidata y se conserva la anterior. Los [dos ejemplos de página](/es/development/examples/) muestran una receta explícita que elige la cabecera según un ajuste. En las páginas normales la receta se crea automáticamente.
