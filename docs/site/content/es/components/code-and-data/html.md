---
description: "Muestra un fragmento HTML de confianza en un marco aislado, sin acceso a la página de documentación y con los scripts desactivados."
---

# HTML aislado

El bloque muestra HTML en un marco aislado que no puede acceder a la página de documentación ni ejecutar scripts. Úsalo cuando Markdown no permita expresar el contenido.

## Ejemplo

:::example {label="HTML aislado"}
````markdown
:::html
```html
<article>
  <h2>Fragmento independiente</h2>
  <p>Este marcado se muestra aparte de la interfaz de documentación.</p>
</article>
```
:::
````
:::

## Sintaxis

~~~markdown
:::html
```html
<p>Fragmento estático de confianza.</p>
```
:::
~~~

- El bloque requiere exactamente un bloque de código con el lenguaje `html`. Si falta o hay más de uno, la compilación se detiene con `MARKDOWN_HTML_FENCE_REQUIRED`.
- Los estilos del sitio no se aplican dentro del marco. El fragmento mantiene sus propios estilos.

## Variantes

El bloque no admite parámetros de estilo.

## Estados

### Aislamiento

Docara coloca el marcado en un documento independiente dentro de un marco `iframe` con el atributo `sandbox` vacío. El navegador aplica estas restricciones:

- Los scripts no se ejecutan y los formularios no se envían.
- El fragmento no puede acceder a la página de documentación, sus estilos ni los datos del lector.
- El marco no puede abrir ventanas ni navegar a otra página.

El marco solo se carga cuando se acerca al área visible.

## Accesibilidad

- El lector de pantalla anuncia el marco con el nombre «Ejemplo de HTML», definido por la clave `blocks.html` en `lang.json`. Si el fragmento es necesario para entender el tema, descríbelo también en el texto.
- Dentro del marco se aplican las reglas habituales de HTML. Incluye títulos, textos alternativos de imágenes y etiquetas de campos en el propio fragmento.
- Usa Markdown para el texto, los enlaces, las imágenes y los componentes, de modo que estén disponibles para la búsqueda, el índice y los lectores de pantalla.

## Parámetros

<!-- docara:component-parameters:start -->

No admite parámetros.

<!-- docara:component-parameters:end -->

## Véase también

- [Contenido incrustado](../../images-and-files/embed/)
- [Ejemplo interactivo](../../blocks/example/)
- [Seguridad](/es/reference/security-and-errors/)
