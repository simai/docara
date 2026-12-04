---
description: Funciones de accesibilidad de Docara, responsabilidades del autor y comprobación de imágenes, enlaces, encabezados y tablas.
tags: [accessibility, a11y, screen-reader, keyboard]
---

# Accesibilidad

El sitio debe ser accesible para quienes solo usan el teclado, un lector de pantalla o letras grandes, y para quienes desactivan las animaciones. Docara se ocupa de buena parte del trabajo. El resto depende de cómo se escriba el contenido.

## Funciones que ofrece Docara

- **Estructura.** La cabecera, la navegación, el texto principal, el índice lateral y el pie usan `header`, `nav`, `main`, `aside` y `footer`. Cada menú tiene nombre propio. El lector de pantalla permite saltar entre estas regiones.
- **Saltar al contenido.** El primer enlace aparece al pulsar Tab y lleva el foco directamente al texto, después de la cabecera y el menú.
- **Página actual.** Tanto el menú como la ruta de navegación identifican la página actual mediante `aria-current`.
- **Idioma.** La página indica el idioma y la dirección de escritura con `lang` y `dir`, que permiten al lector de pantalla elegir la pronunciación.
- **Teclado.** Los menús, las pestañas, los bloques desplegables, los ajustes de lectura y los botones de copia se manejan con el teclado y muestran el foco. Consulta la sección de accesibilidad de cada componente.
- **Movimiento reducido.** Si el sistema del lector solicita menos movimiento, Docara desactiva las animaciones y el desplazamiento suave y muestra un fotograma fijo del efecto de fondo de la portada.
- **Tamaño del texto y tema.** Los [ajustes de lectura](/es/settings/reader-preferences/) permiten ampliar la letra y elegir un tema claro u oscuro. El tamaño varía en porcentajes para respetar las preferencias del navegador.

## Responsabilidades del autor

| Elemento | Recomendación |
| --- | --- |
| Descripción de imágenes | Indica entre corchetes qué se muestra y para qué sirve: `![Proceso de compilación: Markdown, validación y sitio terminado](scheme.webp)`. En imágenes decorativas deja vacía la descripción: `![](…)`. |
| Texto de los enlaces | Explica el destino, por ejemplo “Abrir el inicio rápido”. Evita “aquí” o “más”. |
| Encabezados | Usa un solo `#` por página. Continúa con `##` y `###` sin saltarte niveles. Los lectores de pantalla crean un índice con ellos. |
| Tablas | Pon los nombres de las columnas en la primera fila. No uses tablas para distribuir el texto en columnas. |
| Color | Acompaña el color con texto o un icono. “El botón rojo” no orienta a quien no distingue los colores. |
| Audio y vídeo | Añade subtítulos o una transcripción cercana. |
| Etiquetas de componentes | Completa `label` en ejemplos y elementos incrustados y `title` en diagramas. Así se identifica el marco para los lectores de pantalla. |

## Cómo comprobarlo

**Informe de calidad.** `docara qa report` comprueba imágenes sin descripción, enlaces con texto como “aquí”, orden de los encabezados, tablas sin cabecera y declaración del idioma. Consulta los códigos en [Errores de calidad de la documentación](/es/reference/errors/quality/#accesibilidad).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
```

**Prueba manual.** Recorre la página solo con el teclado: Tab, Mayús+Tab, Intro, espacio y las flechas en pestañas y menús. Comprueba que el foco sea visible y que puedas acceder a todas las áreas. Activa un lector de pantalla, como VoiceOver en macOS o iOS, NVDA en Windows o TalkBack en Android, y escucha el principio de la página. Prueba ambos temas y un tamaño de letra grande.

La revisión manual permite detectar cosas que no se pueden comprobar automáticamente, como si la descripción de una imagen es clara o si el orden de lectura es correcto.

## Véase también

- [Calidad de la documentación](/es/authoring/documentation-quality/)
- [Panel de lectura](/es/settings/reader-preferences/)
- [Figura](/es/components/images-and-files/figure/): descripción y pie de imagen
- [Códigos del informe de calidad](/es/reference/errors/quality/)
