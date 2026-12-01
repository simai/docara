---
description: Docara genera la ruta de navegación, el índice y los enlaces a otras páginas a partir de la estructura del proyecto y de los encabezados del artículo.
tags: [ruta-de-navegación, índice, anclas, navegación]
---

# Navegación de lectura

La navegación de lectura indica dónde se encuentra una página, qué contiene y adónde ir después. Docara la genera automáticamente con la estructura del proyecto Markdown y los encabezados del artículo.

## Elementos de la página

El ajuste predefinido `docs` admite estas opciones:

| Campo | Valor predeterminado | Función |
| --- | --- | --- |
| `reading.breadcrumbs` | `true` | Muestra la ruta desde la portada hasta la página actual. |
| `reading.toc` | `true` | Muestra el índice a partir de los encabezados del artículo. |
| `reading.mobile_toc` | `"auto"` | Controla el botón del índice en pantallas pequeñas: `auto`, `always` o `never`. |
| `reading.toc_depth` | `3` | Incluye los encabezados desde H2 hasta el nivel indicado. Admite valores de 2 a 6. |
| `reading.previous_next` | `true` | Muestra las páginas contiguas según el orden del árbol. |

El componente `sf-contents` de SIMAI Framework presenta el índice. En pantallas anchas aparece en una columna a la derecha y señala la sección que estás leyendo. Por debajo de 1152 px, el modo `auto` muestra sobre el artículo un botón con la sección actual. Solo aparece si hay cuatro entradas o más, o si existe algún encabezado anidado H3–H6. Así, una página breve y sin subsecciones conserva espacio para el contenido inicial.

Los enlaces Anterior y Siguiente que hay bajo el artículo son dos tarjetas del componente `sf-pager` de SIMAI Framework.

El modo `always` mantiene el botón móvil mientras el índice tenga entradas. `never` lo oculta con independencia de la longitud de la página. Estas opciones no afectan al índice fijo de escritorio.

Cuando la ruta supera los tres niveles, Docara deja visibles la raíz y la página actual. Un botón con puntos suspensivos despliega los niveles intermedios sin cambiar de página. Antes de cargar JavaScript o cuando está desactivado, se muestra la ruta completa generada en el servidor. En pantallas estrechas tiene su propio desplazamiento horizontal.

La ruta plegable utiliza el componente base `breadcrumbs` de SIMAI Framework. Docara no guarda otra copia de la ruta ni crea un componente independiente: el árbol de secciones, las rutas y los enlaces entre páginas comparten la misma fuente.

El ajuste `landing` omite la ruta de navegación, el índice y los enlaces anterior/siguiente, propios de la lectura de documentación.

## Configuración del sitio y de una sección

Por lo general basta con activar la navegación una vez en `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

Una sección puede cambiar solo el campo que necesite y heredar los demás:

```json
{
  "schema": "docara.section.v1",
  "reading": { "toc_depth": 4 }
}
```

## Configuración de una página

Para conservar los enlaces estables a los encabezados y ocultar todos los elementos auxiliares, añade lo siguiente a `<page>.page.json`:

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "breadcrumbs": false,
    "toc": false,
    "previous_next": false
  }
}
```

Docara seguirá asignando a los encabezados un `id` determinista. Si su texto y su orden no cambian, los enlaces a secciones del artículo funcionarán incluso con el índice oculto. Al cambiar un título también cambia su ancla automática: comprueba los enlaces entrantes que apunten a ella.

## Cómo se generan las anclas

Todos los encabezados H1–H6 reciben un ancla Unicode determinista. El texto pasa a minúsculas y los espacios y signos de puntuación se convierten en guiones:

```text
## Instalación y configuración
→ #instalación-y-configuración
```

Si un título se repite, Docara añade los sufijos `-1`, `-2`, etc. Si no contiene letras ni cifras, se utiliza `section` como base. Solo los encabezados H2–H6 dentro del límite `toc_depth` aparecen en el índice. H1 sigue siendo el título de la página.

En Markdown puedes enlazar a la sección generada con un enlace local normal:

```markdown
[Ir a la configuración](#instalación-y-configuración)
```

La verificación estática rechaza las referencias a fragmentos inexistentes y las páginas con un `id` HTML repetido.

## Orden de las páginas

La ruta de navegación y los enlaces entre páginas usan la misma estructura canónica:

1. La estructura de directorios determina la jerarquía.
2. `navigation.order` fija el orden de las páginas hermanas.
3. En caso de empate, se usa la ruta estable del archivo de origen.
4. Las páginas de otros idiomas o con el ajuste `landing` no se consideran contiguas al documento.
5. Una página oculta sigue formando parte de la ruta, pero no es un destino de los enlaces anterior/siguiente.

`navigation.hidden: true` solo oculta la página del menú global. Si tiene descendientes visibles, la rama se conserva como grupo sin enlace ficticio. La estructura compartida permite que la ruta de la página oculta siga siendo correcta y que los enlaces lleven a las páginas visibles más cercanas.

La portada no muestra una ruta con un solo elemento. Una página que solo tiene H1 tampoco muestra un índice vacío, aunque H1 sí recibe un ancla.

## Cuándo desactivar un elemento

- Desactiva `toc` si la página es breve y solo contiene un encabezado.
- Usa `mobile_toc: "never"` si no necesitas el índice móvil ni siquiera en páginas largas, o `"always"` para que esté siempre disponible.
- Reduce `toc_depth` si los detalles técnicos sobrecargan la columna derecha.
- Desactiva `previous_next` en una página de referencia independiente que no tenga un orden de lectura concreto.
- Desactiva `breadcrumbs` solo si la propia página ya deja clara su ubicación. El árbol lateral seguirá disponible.

Los cambios en `reading` a nivel de sitio o sección requieren una compilación completa. Puedes comprobar los valores efectivos y sus orígenes en el [plan de página generado](/es/reference/schemas/#plan-de-página-resultante).

## Véase también

- [Menú y secciones](/es/authoring/navigation/): orden de las páginas en el árbol.
- [Preferencias de lectura](/es/settings/reader-preferences/): los botones Modo de lectura y Ocultar el índice.
- [Campo reading](/es/reference/section-and-page/)
