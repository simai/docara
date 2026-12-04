---
description: Cómo genera Docara el menú a partir de archivos y carpetas, ordena u oculta páginas y adapta las secciones y la navegación superior a pantallas estrechas.
tags: [menu, navigation, sections, order, hidden]
---

# Menú y secciones

Docara construye el menú izquierdo a partir de la organización de los archivos Markdown. Al añadir una página, aparece en el menú; al mover un archivo, cambia su posición en el árbol. No hay que mantener una lista aparte.

## Cómo se construye el árbol

Las carpetas y los archivos Markdown determinan la jerarquía, independientemente del `slug` público. Una página de sección y una carpeta del mismo nombre se combinan en un elemento: el enlace abre la introducción y un botón independiente despliega las páginas de la sección.

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

Puedes usar `guides/index.md` en lugar de `guides.md`, pero solo uno de los dos. Las carpetas que no tienen página introductoria se muestran como grupos sin enlace.

El menú admite cuatro niveles de profundidad. Si una página supera ese límite, la compilación se detiene con `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED`. Mueve la página un nivel hacia arriba o combina secciones.

## Orden y visibilidad

Configura el orden y la visibilidad en el archivo `<page>.page.json` contiguo. Para una sección, usa el archivo de la página introductoria, por ejemplo `guides.page.json`:

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order` es un entero no negativo. Cuanto menor es el valor, más arriba queda el elemento entre los del mismo nivel.
- Las páginas sin `order` aparecen después de todas las que tienen orden explícito.
- En caso de empate, el orden lo determina la ruta estable del archivo fuente.
- `navigation.hidden: true` oculta la página en el menú.

Define `order` en todas las páginas de una sección. De lo contrario, el orden dependerá de los nombres de los archivos, que rara vez reflejan el orden de lectura.

Una página oculta sigue disponible por enlace directo como HTML público. Si además quieres excluirla de la búsqueda, establece `search.indexed: false`. Cuando una página oculta tiene descendientes visibles, el menú conserva la rama como grupo sin enlace. Ni `hidden` ni `indexed` restringen el acceso.

## Menú superior del sitio

Define los enlaces principales de la cabecera en el archivo raíz `content/<locale>/section.json`. Cada idioma dispone de sus propias etiquetas y puede tener elementos y orden diferentes:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "Guía",
        "href": "/es/start/",
        "sections": ["/es/start/", "/es/authoring/", "/es/settings/", "/es/build/"]
      },
      {"id": "components", "label": "Componentes", "href": "/es/components/"}
    ]
  }
}
```

`id` es un identificador técnico estable, `label` contiene el texto localizado y `href` admite una ruta interna, un ancla o una dirección HTTPS segura. Se permiten hasta ocho elementos en un solo nivel.

Para mostrar el icono del repositorio en el extremo derecho de la cabecera, después de búsqueda, idioma y ajustes, añade el campo `repository` con una dirección `https://…` a `header_navigation`:

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "Inicio", "href": "/es/"}]
  }
}
```

Docara muestra el logotipo de GitHub para direcciones de github.com, y un icono genérico de código para el resto. El texto para lectores de pantalla procede de `navigation.repository` en `lang.json`. El icono aparece solo cuando existe `repository`. Elimina el campo para ocultarlo en todo el sitio. Una sección anidada lo hereda; para ocultarlo solo allí, declara `header_navigation` con `"$reset": true` y vuelve a especificar los demás campos sin `repository`.

El campo opcional `sections` agrupa varias secciones de primer nivel bajo un único elemento sin cambiar sus direcciones. En las páginas de cualquiera de ellas el elemento se marca como activo; el panel lateral las reúne conservando un grupo para cada una. Así, la cabecera puede tener dos o tres elementos aunque haya más secciones. Para desactivar el menú en una sección anidada, usa `"header_navigation": {"enabled": false}`. Para sustituir la lista heredada, proporciona un nuevo `items`: las listas se heredan enteras.

Cada elemento del menú superior se marca tanto en su página principal como en las páginas de su sección. Al compilar, Docara escoge un único elemento: el que aparece más arriba en la cadena de secciones de la página actual o, si no hay ninguno, el de prefijo de dirección coincidente más largo. El enlace a la portada solo se activa en la portada. La página actual recibe `aria-current="page"` y la sección actual, `aria-current="true"`. Ambos usan el mismo estilo que la selección del menú izquierdo.

La cabecera del sitio es el componente `sf-header-site` de SIMAI Framework, común a los sitios de SIMAI. En pantallas anchas, el menú superior aparece entre la marca y los botones de búsqueda, idioma, ajustes y repositorio. Por debajo de 1152 px (punto de interrupción `xl`), un botón aparece antes de la marca y los enlaces pasan al panel lateral de navegación. Este empieza con el grupo principal y continúa con el árbol de documentación. Cuando no hay menú superior, el botón aparece por debajo de 960 px (`lg`), al ocultarse el menú izquierdo. En las páginas de presentación sin árbol, el panel contiene solo los enlaces principales. Se cierra con su botón, con Escape, al hacer clic fuera o al elegir un enlace, y conserva la posición de desplazamiento.

## Árbol completo o sección actual

`navigation.scope=section` limita el panel lateral a las páginas de la sección de primer nivel en la que está el lector. `navigation.scope=site` muestra el árbol completo.

Si el sitio tiene menú superior, el valor predeterminado es `section`: el lector elige la sección arriba y ve sus páginas a la izquierda. Incluye las secciones principales en el menú superior. Sin ese menú, el valor predeterminado es `site`. Un `navigation.scope` explícito tiene prioridad.

Si una sección está oculta en el menú del sitio (`navigation.hidden: true` en su `section.json`), por ejemplo una sección de demostraciones, sus páginas muestran el menú completo del sitio. Para que muestren solo sus propias páginas, añade `"scope": "section"` al mismo archivo:

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

El panel lateral ordenará las páginas según `order`, y la sección seguirá oculta en el menú del sitio.

El menú superior, las rutas de navegación, la búsqueda y los enlaces entre páginas siguen utilizando el árbol completo.

## Página actual y pantallas estrechas

El enlace actual recibe `aria-current="page"` y se expanden todos sus antecesores. En pantallas anchas, el árbol queda fijo a la izquierda. En pantallas estrechas, el panel de navegación se abre sobre el artículo sin desplazar el contenido. Se cierra con Escape, con el botón de cierre o al hacer clic sobre el fondo atenuado. El foco vuelve al botón que lo abrió.

La ruta de navegación, el índice de la página y los enlaces Anterior y Siguiente se generan a partir del mismo árbol y mantienen el orden. Consulta [Contexto de lectura](/es/settings/reading/). Las páginas de presentación (`preset: landing`) no los muestran.

El mismo componente inteligente `docara.navigation` dibuja el menú en tres vistas: `header` (menú superior), `tree` (árbol izquierdo) y `compact` (panel móvil). Los ajustes del sitio no eligen una plantilla, clase o método de renderizado para el menú. Para reemplazar o extender la navegación de una región, consulta [Regiones del diseño](/es/settings/layout-and-regions/).

## Después de los cambios

Después de añadir, renombrar o eliminar una página, o de modificar `order`, `hidden` o el menú superior, ejecuta una compilación completa. El menú, la búsqueda, las rutas de navegación y los enlaces entre páginas dependen de datos compartidos por todo el sitio. Si renombras una página, añade una [redirección](/es/authoring/redirects/) desde la dirección anterior.

## Véase también

- [Contexto de lectura](/es/settings/reading/): ruta de navegación y enlaces entre páginas
- [Redirecciones](/es/authoring/redirects/)
- [Campos navigation y header_navigation](/es/reference/section-and-page/)
