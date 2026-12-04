---
description: "El menú de preferencias de la cabecera: tema, tamaño de letra, anchura, densidad, modo de lectura e índice. Configuración en docara.json y almacenamiento de las preferencias."
tags: [preferencias, lectura, tema, letra, modo-de-lectura]
---

# Preferencias de lectura

El botón de engranaje a la derecha de la cabecera abre las preferencias. El componente Smart `docara.preferences` construye el menú mediante `sf-settings` de SIMAI Framework, que se abre debajo del botón y por encima de la página.

Por defecto hay cuatro opciones: Tema, Tamaño de letra, Anchura de página y Densidad. Si el sitio ofrece varios colores, aparece Color después de Tema. Cada fila muestra el valor actual bajo su nombre. Al abrirla, las opciones aparecen en el mismo menú con el valor seleccionado resaltado y una flecha para volver. Al elegir una opción, se aplica de inmediato y el menú regresa a la lista con el valor actualizado. No hace falta guardar.

Al abrir el menú con el teclado, el foco pasa a la primera fila. Las flechas arriba y abajo recorren las filas. Intro o Espacio abren las opciones del ajuste. Escape vuelve a la lista desde las opciones; desde la lista cierra el menú y devuelve el foco al botón. También se cierra al pulsar de nuevo el engranaje o al hacer clic fuera.

## Presentación de las preferencias

Elige la presentación con `reader_preferences.view`:

| Valor | Presentación |
| --- | --- |
| `menu` | Menú de SIMAI Framework (`sf-settings`) debajo del engranaje. Cada fila muestra el valor actual y abre las opciones en el propio menú. **Predeterminado.** |
| `side-panel` | Panel de preferencias a la derecha que ocupa toda la altura y oscurece la página de fondo. |

El panel lateral utiliza el mismo `sf-settings` en modo panel. Cada ajuste muestra su nombre y todas sus opciones en filas, con la elegida resaltada. En la parte inferior aparece Restablecer. Las flechas seleccionan un valor dentro del ajuste y `Tab` pasa al siguiente. `sf-modal` gestiona el diálogo, el foco y el cierre con `Escape`.

## Tema

Hay tres opciones:

- **Usar el del sistema** sigue la preferencia del dispositivo.
- **Claro** mantiene el tema claro.
- **Oscuro** mantiene el tema oscuro.

## Color

La fila solo aparece si el autor define opciones en `theme.choices`. Consulta [Colores disponibles para el lector](/es/settings/branding-and-theme/#colores-disponibles-para-el-lector). **Color del sitio** es el color principal del autor; los demás son alternativas. La elección cambia botones, enlaces, fondos y bordes tanto en claro como en oscuro.

## Tamaño de letra

**Pequeño**, **Normal** y **Grande** ajustan toda la interfaz: cabecera, menú lateral, índice, ruta de navegación y texto. El cuerpo de 16 px pasa a 14 o 18 px, y los menús, espacios y controles se ajustan en la misma proporción.

Docara ajusta la fuente raíz al 87,5 % o al 112,5 %. SIMAI Framework expresa en `rem` la tipografía, los espacios, los controles y la anchura de los contenedores. Así todo cambia de escala de manera coherente, como con el tamaño de letra del navegador. Los porcentajes respetan la preferencia base del lector. Los ejemplos en marcos aislados reciben el tamaño raíz de la página durante su preparación.

## Anchura de página

**Normal** utiliza la anchura de cuadrícula definida en `layout.container.max`. **Ancha** aplica el mayor tamaño de contenedor de SIMAI Framework a la cabecera, la cuadrícula y el pie, equivalente a `layout.container.max: 8` (`112rem`). También elimina el límite de longitud de línea para párrafos y listas. En pantallas grandes o con un zoom reducido, el contenedor no supera ese tamaño. Si el sitio ya usa `max: 8`, solo cambia la longitud de línea.

## Densidad

**Normal** conserva los tamaños estándar de SIMAI Framework. **Compacta** reduce todos los componentes un nivel, incluidos botones, campos, menús, tablas y sus espacios internos. Así cabe más contenido, algo útil para páginas con muchos datos.

El autor define el valor inicial mediante `settings.density`. Consulta [Identidad visual y tema](/es/settings/branding-and-theme/#tema-densidad-desenfoque-y-redondeo).

## Índice y modo de lectura

A la derecha de la ruta de navegación hay dos botones: primero Modo de lectura y después el del índice, junto a la columna que controla.

- **Ocultar el índice de la página** (icono `dock_to_left`) retira la columna derecha y amplía el espacio para el texto. Otra pulsación la restaura. El botón solo aparece donde se muestra la columna. En pantallas estrechas, un botón independiente encima del texto abre el índice.
- **Modo de lectura** deja visible solo el texto y oculta la cabecera, el menú izquierdo, el índice y el pie. En la esquina superior derecha aparece un botón de salida circular (`radius-rounded` de Framework) que recibe el foco. También puedes salir con `Escape`. Al salir, el foco vuelve al botón Modo de lectura.

El botón del índice solo aparece en páginas con entradas en el índice. Si no hay encabezados, no aparece. La página 404 tampoco ofrece el botón para iniciar el modo de lectura: ocultaría la cabecera con la búsqueda, especialmente útil en esa página. Si llegas con el modo ya activado, el botón de salida sigue disponible.

Ambos botones conservan sus etiquetas y exponen el estado mediante `aria-pressed`. El estado se mantiene en todo el sitio al navegar, recargar o abrir otras pestañas.

## Valores predeterminados

El autor define el tema mediante `settings.theme`, que se hereda y se puede sobrescribir en `section.json` o `<page>.page.json`. Consulta [Identidad visual y tema](/es/settings/branding-and-theme/#tema-densidad-desenfoque-y-redondeo). La preferencia local del lector tiene prioridad. Restablecer, en el panel lateral, elimina las preferencias personales y reaplica los valores de la página actual. El tamaño y la anchura predeterminados son Normal. Para la densidad se utiliza `settings.density`.

`modal_blur` y `ui_radius` corresponden al autor. Se aplican antes del primer renderizado y no aparecen entre las preferencias del lector.

## Elegir los campos visibles

Las preferencias disponibles solo se configuran a nivel de sitio, en `docara.json`:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.color", "appearance.font_size", "appearance.content_width", "appearance.density"]
      }
    ]
  }
}
```

Si no existe `reader_preferences`, se usa esta misma configuración. Tema, color (si hay `theme.choices`), tamaño de letra, anchura y densidad son campos integrados y se muestran incluso cuando el sitio especifica sus campos. Los campos declarados conservan el grupo y el orden definidos por el autor. Los integrados que no figuren en la lista se añaden al final de su grupo. Para ocultar uno, inclúyelo en `hidden_fields`:

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "hidden_fields": ["appearance.content_width"],
    "groups": [{"id": "appearance", "fields": ["appearance.theme"]}]
  }
}
```

Incluir el mismo campo en un grupo y en `hidden_fields` hace fallar la compilación.

`enabled: false` elimina el botón, el componente Smart y sus recursos. La compilación rechaza campos o grupos desconocidos, duplicados, vistas incompatibles o valores que superen los límites del esquema. Los campos retirados `appearance.modal_blur` y `appearance.ui_radius` constituyen una excepción: se omiten si siguen en una configuración antigua. Esta rama no se admite en `section.json` ni en los archivos de página: las preferencias disponibles son las mismas en todo el sitio.

El panel admite el teclado, mantiene el foco en su interior, lo devuelve al botón al cerrarse, se cierra con `Escape` y respeta la preferencia de movimiento reducido.

Para añadir un ajuste se utiliza el registro de definiciones. Cada definición declara el identificador, grupo, valores admitidos, tipo de control, efecto seguro, momento de aplicación y claves de traducción. `docara.json` selecciona los campos registrados que se muestran y no contiene código ejecutable.

## Almacenamiento y privacidad

Docara guarda un único documento JSON versionado en `localStorage`:

```json
{
  "schema": 1,
  "values": {
    "appearance.theme": "dark",
    "appearance.font_size": "large",
    "appearance.content_width": "wide"
  }
}
```

La clave depende del `base_url` del sitio y tiene el formato `docara.preferences.<site-hash>.v1`. Solo se guardan los valores que difieren de los definidos por el autor. La próxima vez que se abre una página, se eliminan los campos que el sitio ya no ofrece. El estado del índice y del modo de lectura se guarda aparte en `docara.reading.<site-hash>.v1`. No se utilizan cuentas, servidores, analítica ni cookies.

Un script en `<head>` restaura el tema, tamaño, anchura y estado de los botones antes del primer renderizado, para evitar un destello con el diseño equivocado. Si no se permite el almacenamiento persistente, la selección funciona hasta recargar la página y el menú avisa de ello. Los cambios en otras pestañas se sincronizan mediante el evento `storage` del navegador.

Las preferencias del lector residen únicamente en su navegador. No modifican archivos fuente ni registros de compilación, ni constituyen una fuente de configuración del proyecto.

## Véase también

- [Identidad visual y tema](/es/settings/branding-and-theme/): tema predeterminado del sitio.
- [Navegación de lectura](/es/settings/reading/): índice y ruta de navegación.
- [Campo reader_preferences](/es/reference/docara-json/#menú-lectura-y-búsqueda)
