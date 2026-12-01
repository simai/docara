---
description: Cómo se construye la interfaz de Docara con regiones definidas en un diseño, secciones que distribuyen bloques y componentes inteligentes que dibujan los elementos.
tags: [composition, design, layout, section, block, atlas, preview]
---

# Composición de la interfaz

Docara ensambla la interfaz en tres niveles. El diseño define las regiones, la sección distribuye bloques dentro de una región y un componente inteligente o una vista dibuja el elemento final. Los tres niveles usan descripciones verificadas en los registros y comparten el motor de plantillas.

## Tres niveles

1. El **diseño** define la geometría de la página y los nombres de sus regiones.
2. La **sección** ocupa una región compatible y distribuye bloques en ranuras.
3. El **bloque**, componente inteligente o vista recibe datos validados. Genera el HTML final a través de los registros compartidos y `SmartComponentGateway`.

El Markdown de la página se analiza por separado y se representa en memoria como documento tipado (Document IR). La longitud del delimitador `:::` no determina el nivel de composición.

A partir de la configuración validada y del Markdown analizado se crea una receta común (Composition Recipe). El constructor estándar de SIMAI Framework la convierte en un documento de composición (Composition Document), el árbol de la página terminada. Docara reconstruye a partir del árbol la entrada de los renderizadores y produce el HTML. Los archivos de autor se conservan intactos.

## Del archivo a la página

Cada paso se describe en un archivo registrado:

| Paso | Archivo o ubicación | Función |
| --- | --- | --- |
| Diseño | `resources/layouts/docara.docs.json` | Regiones, obligatoriedad y ancho del contenedor |
| Árbol del diseño | `resources/views/layout.docara.docs.json` | Elementos admitidos y posición de las regiones |
| Región | `header`, `sidebar`, `main`, `outline`, `footer` en la descripción del diseño | Punto de inserción independiente del ID del componente |
| Sección | `resources/sections/docara.article.json`, `docara.header.json`, `docara.navigation.json`, `docara.outline.json`, `docara.shell.json` | Regiones compatibles y bloques admitidos |
| Árbol de la sección | `resources/views/section.docara.article.json`, `section.docara.header.json`, `section.docara.shell.json` | Ranuras admitidas |
| Bloque | `resources/blocks/content.document.json`, `content.markdown.json`, `content.smart.json`, `shell.element.json`, `shell.smart.json` | Esquema de los datos y capacidad del bloque |
| Componente inteligente | Del paquete Docara, de SIMAI Framework o del proyecto | Parámetros, vistas, preajustes, ranuras, recursos e hidratación en el navegador |
| Vista | Vista, preajuste o plantilla registrados | HTML final, recursos y procedencia |
| Presentación común | `src/PortableSite/SurfacePresentation.php` | Marco exterior compartido por Surface, Hero, Showcase y Promo |

Una página de documentación normal sigue este recorrido:

```text
Fuente Markdown
  -> Document IR tipado
  -> Diseño docara.docs
  -> Región main
  -> Sección docara.article
  -> Ranura content
  -> Bloque content.document
  -> Composition Recipe generada
  -> Framework resolveRecipe
  -> Composition Document
  -> Proyección para los renderizadores de Docara
  -> SmartComponentGateway si hay un componente inteligente terminal
  -> Vista registrada
  -> DeclarativePageRenderer: regiones en el árbol de vistas del diseño
  -> Resultado de PageBuilder
```

## Quién comprueba la compatibilidad

Para cada contenedor, Atlas muestra las reglas de anidación: `allowed_children`, `slots`, `min_children`, `max_children`, `order`, `max_depth` y `depth_semantics`. El valor `relative_subtree_root_level_1` indica que cada contenedor cuenta su propia raíz como nivel 1.

Antes de registrar un árbol de vistas (View Tree), el registro rechaza cualquier tipo de nodo, etiqueta, atributo, utilidad, región o ranura desconocidos. La configuración del proyecto solo selecciona identificadores admitidos. No puede especificar clases, funciones de retorno, código PHP ni rutas a plantillas.

### Responsables de una presentación compartida

Surface contiene contenido de autor. Hero, Showcase y Promo son bloques tipados con semántica propia. Su responsable, estados, parámetros y procedencia se determinan a partir de sus respectivas descripciones. Una presentación Surface inmutable construye el marco exterior compartido: ancho, contenedor y fondo. No anides estos bloques en otro Surface. La página completa y `<head>` siguen bajo el control de la aplicación, y `DeclarativePageRenderer` coloca las regiones en el árbol del diseño.

## Atlas del proyecto

Atlas enumera todo lo que se puede colocar en la página: diseños, secciones, bloques, vistas, vinculaciones y preajustes. La salida de `docara atlas --json` se deriva exclusivamente de los registros admitidos `DesignRegistry`, `SmartRegistry` y `BindingRegistry`. La compilación guarda su huella en el registro de resultados. Atlas es una vista calculada y no se edita como fuente. Este es su contenido actual, generado automáticamente:

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## Partes de la interfaz común

Los tipos de página `docs`, `site` y `landing` utilizan una misma interfaz común. Cada variante elige una presentación registrada sin cambiar el circuito de renderizado.

| Parte de la interfaz | Responsable | Capacidad o presentación | ¿Puede sustituirla el proyecto? |
| --- | --- | --- | --- |
| Logotipo y nombre | `docara.brand` con la vinculación `docara.branding` | `full`, `compact`, `logo`, `text` | Mediante una capacidad de marca admitida |
| Menú de la cabecera | `docara.navigation` | `header` | Sí |
| Árbol de secciones de la barra lateral | `docara.navigation` | `tree` | Sí |
| Menú compacto para teléfonos | `docara.navigation` | `compact` | Sí |
| Índice de la página | `docara.toc` | Vinculación `docara.outline` | Sí |
| Búsqueda | Componente inteligente de búsqueda registrado | Capacidad de búsqueda en la interfaz común | Sí |
| Ruta de navegación | Componente inteligente registrado | Contexto de lectura | Sí |
| Enlaces Anterior y Siguiente | Componente inteligente registrado | Contexto de lectura | Sí |
| Ajustes de lectura | `docara.preferences` | Panel lateral | Sí |
| Pie de página | Componente inteligente del paquete o proyecto | Capacidad de pie de página | Sí |
| Documento completo: `<head>`, URL canónica, metadatos y lista de recursos | `PageBuilder` y la aplicación | Pertenece a la aplicación | No |

`header`, `tree` y `compact` son tres vistas de `docara.navigation`. `BindingRegistry` elige la adecuada por su capacidad y la descripción del proveedor. `SmartComponentGateway`, el renderizador, `DeclarativePageRenderer` y `PageBuilder` se mantienen. Si se omite `view`, se conserva el comportamiento predeterminado anterior.

Una extensión de proyecto no puede reemplazar la dirección canónica, los metadatos del idioma, el registro de compilación, la procedencia del menú y de la búsqueda, ni fragmentos arbitrarios de `<head>`. Estos datos pertenecen a la aplicación, lo que permite a `verify-static` verificar el sitio y obtener los mismos resultados en compilaciones completas y de una sola página.

## Vinculaciones de datos de la interfaz común

El bloque `shell.smart` solo permite especificar una vinculación registrada en `bind`. Una vinculación asocia los datos de la página con un componente inteligente previamente registrado, sin indicar funciones PHP ni rutas a plantillas. El registro integrado incluye tres vinculaciones:

| ID | Capacidades | Componente inteligente |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`, `shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

Consulta la descripción y procedencia con estos comandos:

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

La región del diseño y la sección declaran sus capacidades compatibles. Antes de renderizar, la compilación rechaza vinculaciones desconocidas, capacidades incompatibles e intentos de especificar parámetros controlados por una vinculación o sustituir un ID del paquete. El JSON del proyecto no admite clases, funciones ni rutas a archivos PHP, plantillas u otros ficheros arbitrarios.

## Diseños y bloques propios

Un proyecto puede añadir su propio diseño, sección, bloque y árbol de marcado seguro en `design/`, sin modificar el motor. El recorrido es el mismo:

```text
Diseño → Región → Sección → Ranura → Bloque → Componente inteligente o elemento seguro
```

Un solo `DesignRegistry` lee todas las definiciones. Los ID integrados pertenecen al paquete; los ID del proyecto, al espacio de nombres declarado en `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

En este ejemplo, los ID de proyecto deben empezar por `project.`. No pueden sustituir identificadores `docara.*`, `content.*`, `shell.*` ni `ui.*`. Los duplicados, enlaces simbólicos, rutas que salen de la raíz y definiciones desconocidas detienen la compilación.

### Archivos

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

El diseño define el árbol de marcado seguro, las regiones y sus valores predeterminados, así como la ubicación del documento:

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

La sección declara las regiones, ranuras y bloques admitidos. El bloque elige un tipo seguro de renderizador ya registrado. El JSON no permite código PHP, rutas a plantillas, funciones ni HTML o CSS arbitrarios.

Para seleccionar el diseño del proyecto, restablece la rama heredada:

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## Extender la interfaz común desde el proyecto

Para incorporar una parte de la interfaz, añade archivos de datos a los directorios permitidos `design/` o `smart/` y referencia el ID de una vinculación admitida. No necesitas cambiar `src/` del motor. Sigue este orden:

1. Elige el espacio de nombres en `docara.json`.
2. Genera los archivos con `docara scaffold`: primero `--dry-run` y después `--apply` con la huella del plan.
3. Verifica la descripción, el esquema, el espacio de nombres y las capacidades.
4. Comprueba con `docara atlas --json` que el elemento tiene `owner=project` y `support=project`.
5. Inspecciona el resultado en una vista previa independiente de una página real.
6. Compila entonces el sitio completo.

La compilación se detiene si:

- Un ID del proyecto coincide con uno del paquete o de SIMAI Framework.
- La configuración intenta sobrescribir parámetros controlados por la vinculación.
- Una capacidad, región o ranura entra en conflicto con otra ya ocupada.
- Una ruta sale de la raíz, atraviesa un enlace simbólico o duro, coincide con otra sin distinguir mayúsculas o apunta a un archivo arbitrario.
- La extensión intenta modificar el documento completo o `<head>`.

La plantilla inicial incluye un ejemplo de pie de página. La sección y el bloque del proyecto solo admiten el componente registrado `project.footer-links` en la región `footer`. La configuración y el Markdown no eligen el archivo PHP ni la plantilla. El proveedor habitual de componentes de proyecto localiza el componente, su vista y sus recursos.

El pie forma parte de la interfaz común. `project.install-builder` y `project.product-configurator` se usan dentro del contenido. Los tres pasan por los mismos registros y por `SmartComponentGateway`. Elementos del proyecto utilizados en este sitio:

:::atlas_index {support=project}
:::

## Vista previa

`PreviewKernel` utiliza el `PortableSiteBuilder` normal, con el mismo análisis de Markdown, `DesignRegistry`, `SmartComponentGateway`, renderizador, constructor de recursos, `DeclarativePageRenderer` y `PageBuilder`. Extrae el fragmento necesario de la página terminada, sin un renderizador propio.

### Composición completa

:::internal_preview {size=tall title="Composición de regiones"}
[Ver el resultado](/es/demonstrator-results/regions-composed/)
:::

### Tipo de página docs

:::internal_preview {size=tall title="Página de documentación"}
[Ver el resultado](/es/demonstrator-results/preset-docs/)
:::

### Tipo de página landing

:::internal_preview {size=tall title="Página de presentación"}
[Ver el resultado](/es/demonstrator-results/preset-landing/)
:::

### Comandos

`docara preview smart|region|layout|page` genera la parte indicada en `.docara-preview/output/<target>/`:

```bash
docara preview page --page=/es/components/blocks/alert/
docara preview layout --page=/es/components/blocks/alert/
docara preview region --page=/es/components/blocks/alert/ --selector=main
docara preview smart --page=/es/components/blocks/alert/ --selector=ui.alert
```

Añade `--json` para automatizarlo. Con `--watch`, el comando supervisa todas las dependencias de la página seleccionada: los textos de su idioma y los diseños, secciones, bloques, componentes inteligentes, plantillas y recursos del paquete y del proyecto que realmente se utilizan:

```bash
docara preview region --page=/es/components/blocks/alert/ --selector=main --watch
```

El directorio de salida contiene tres archivos:

- `artifact.html`: únicamente el fragmento seleccionado.
- `index.html`: la misma página que en la compilación normal para comprobarla en el navegador.
- `preview.json`: recursos, procedencia, dependencias y hashes.

El CSS, el JS, los archivos de SIMAI Framework y los recursos de página necesarios se publican junto a esos archivos. Abre `index.html` mediante HTTP desde `.docara-preview/output/<target>/`. El registro de la compilación normal y las otras páginas no se copian al directorio. La vista previa no sobrescribe los directorios habituales `build_*`.

Modificar un componente del proyecto ajeno a la página no desencadena su recompilación. En cambio, cambiar, añadir o eliminar un archivo de un elemento del proyecto o paquete utilizado en ella efectúa una sola recompilación de esa página. El valor `target_only=true` se deriva de estas dependencias y del resultado de la recompilación.

### Separación entre vista previa y sitio publicado

El resultado de la vista previa queda aislado en `.docara-preview/`. Su registro contiene `build.purpose=preview`, por lo que `verify-static` lo rechaza con `PREVIEW_BUILD_PURPOSE_FORBIDDEN`. Esta protección depende del propio registro y no de un archivo auxiliar vecino. Para publicar se requiere una compilación completa normal.

## Comprobación

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

No añadas ID del proyecto al código PHP del motor ni a las enumeraciones de los esquemas. Un nuevo renderizador ejecutable o una API requieren una extensión separada de la plataforma.

## Véase también

- [Regiones del diseño](/es/settings/layout-and-regions/): configuración de las regiones por el autor
- [Componentes inteligentes](/es/development/smart-components/): descripciones de componentes, proveedores y pasarela
- [Arquitectura](/es/development/architecture/): recorrido de Markdown a HTML
- [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/): comandos `inspect`, `schema`, `scaffold` y `preview`
- [Glosario](/es/reference/glossary/)
- [Ejemplos para desarrolladores](/es/development/examples/)
