---
description: En 15 minutos, pasa de un proyecto vacío a una página de presentación con una sección de bienvenida, ventajas y una llamada a la acción.
tags: [tutorial, página-de-presentación, bienvenida, landing]
profile: tutorial
---

# Tutorial: tu primera página de presentación

En este tutorial crearás una página de presentación para un servicio ficticio de notas. Incluirá una sección de bienvenida con un título y un botón, tres ventajas y una llamada a la acción. Necesitarás unos 15 minutos.

El tutorial consta de seis pasos:

1. Crea un proyecto.
2. Configura la página de presentación.
3. Añade una sección de bienvenida.
4. Presenta las ventajas.
5. Termina con una llamada a la acción.
6. Compila el sitio y ábrelo en el navegador.

Necesitas PHP 8.2 o posterior, Composer y Node.js 20 o posterior, igual que en el [inicio rápido](/es/start/quick-start/).

## 1. Crea un proyecto

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
```

Se creará un sitio pequeño con la plantilla en inglés con la página de inicio en `content/en/index.md`.

## 2. Configura la página de presentación

La página de presentación utiliza otra estructura: prescinde del menú lateral y muestra bloques que ocupan todo el ancho de la ventana. Crea el archivo de configuración `content/en/product.page.json`:

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "Servicio de notas",
  "description": "Página de presentación del servicio de notas y primeros pasos.",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` selecciona la estructura de una página de presentación.
- `"navigation": { "hidden": true }` oculta la página en el menú lateral de la documentación. Normalmente se accede a ella mediante enlaces.

## 3. Añade la sección de bienvenida

Crea `content/en/product.md` con esta sección:

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# Encuentra tus notas sin buscarlas

El servicio reúne notas del correo, el chat y los documentos, y te las muestra
donde trabajas.

[Empieza gratis](/getting-started/first-page/)
:::
```

La [sección de bienvenida](/es/components/layout/hero/) contiene un único título `#`, una descripción y un enlace que se convierte en botón. `layout=centered` centra el contenido y `padding=2xl` aumenta la altura de la sección.

## 4. Presenta las ventajas

Añade lo siguiente en el mismo archivo:

```markdown
## Qué ofrece el servicio

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **Búsqueda semántica.** Encuentra una nota aunque no recuerdes las palabras exactas.
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **Sincronización.** Accede a las mismas notas desde el teléfono y el ordenador.
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **Privacidad.** Las notas se almacenan cifradas.
:::
```

Cada elemento de la lista del bloque `features` se convierte en una tarjeta con un icono, un título en negrita y un texto. Consulta los nombres de los iconos en [Icono](/es/components/inline/icon/).

## 5. Termina con una llamada a la acción

Añade lo siguiente al final del archivo:

```markdown
## Pruébalo hoy

Los primeros 30 días son gratis. No necesitas tarjeta.

:::cta
[Crear una cuenta](/getting-started/first-page/)
:::
```

El bloque `cta` contiene exactamente un enlace. Escribe el título y la explicación como texto normal antes del bloque.

## 6. Compila y abre la página

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abre `http://127.0.0.1:8000/product/`. Verás la sección de bienvenida con el título «Encuentra tus notas sin buscarlas» y un botón. Más abajo encontrarás las tres tarjetas de ventajas y el botón «Crear una cuenta». Cambia el tema desde el menú del engranaje a la derecha de la cabecera y comprueba la página en los temas claro y oscuro.

Pulsa `Ctrl+C` para detener la vista previa.

## Solución de problemas

| Mensaje | Qué hacer |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | El bloque `cta` debe contener exactamente un enlace. Coloca el título y el texto antes del bloque. |
| `MARKDOWN_BLOCK_UNCLOSED` | Falta una línea `:::` al final de un bloque. Revisa el cierre de cada bloque. |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | Respeta el orden de la sección de bienvenida: primero un solo título `#`, después el texto, los enlaces y la imagen. |

Consulta los demás códigos en la [referencia de errores](/es/reference/errors/content/).

## Siguientes pasos

- Añade una imagen a la sección de bienvenida. Consulta la variante `layout=split` en [Sección de bienvenida](/es/components/layout/hero/).
- Explora otros [bloques para páginas de presentación](/es/components/layout/landing-blocks/).
- Usa la página de presentación como página principal, como en el [inicio de esta documentación](/es/landing/).
