---
description: Logotipo, nombre, subtítulo, icono del sitio y crédito «Hecho con Docara». Colores derivados de un color principal, temas claro y oscuro, desenfoque y redondeo.
tags: [logo, logotipo, favicon, identidad, tema, color, colores]
---

# Identidad visual y tema

La identidad visual incluye el logotipo, el nombre visible, un subtítulo opcional y el icono del sitio. Estos archivos pertenecen al proyecto y se conservan al actualizar Docara. El componente Smart `docara.brand` genera la marca de la cabecera, sin necesidad de incluir HTML, rutas de plantillas ni clases CSS en la configuración. El tema define los colores del sitio y su presentación clara u oscura.

## Archivos de identidad visual

Guarda las imágenes en el directorio `assets` de la raíz:

```text
assets/
  logo.svg
  favicon.ico
```

Utiliza rutas relativas sin `..`, barras invertidas ni `/` inicial. Se requieren archivos reales, no enlaces simbólicos. En SVG, define `viewBox` para que la imagen pueda cambiar de tamaño en pantallas estrechas.

Se admiten SVG, PNG, JPG, WebP e ICO de hasta 2 MiB. Antes de limpiar la compilación anterior se rechazan los enlaces simbólicos, las rutas a directorios reservados o de salida y los logotipos oscuros sin uno principal. El icono del sitio admite SVG, PNG e ICO.

## Configuración en docara.json

Este es un archivo de sitio mínimo completo con identidad visual:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "content_root": "content/ru",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ru",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` es el nombre del producto y el nombre accesible del enlace a la portada. Es obligatorio incluso si solo se muestra el logotipo. Un mismo `branding.logo` sirve para los temas claro y oscuro. Añade `logo_dark` únicamente si dispones de una imagen específica para fondos oscuros.

`branding.mode` controla la disposición de los elementos:

| Valor | Qué se muestra | Cuándo utilizarlo |
| --- | --- | --- |
| `compact` | Logotipo y nombre en una línea | Opción recomendada para documentación |
| `full` | Logotipo, nombre y subtítulo opcional | Cuando el subtítulo aporta información |
| `logo` | Solo el logotipo | Para marcas reconocibles; `title` sigue disponible para lectores de pantalla |
| `text` | Nombre y subtítulo opcional sin logotipo | Cuando no hay símbolo gráfico |

El modo `logo` muestra solo la imagen en la cabecera. `title` proporciona el nombre accesible del enlace a la portada. Como se representa con `<img>`, puedes indicar una imagen especial para el tema oscuro en `logo_dark`.

Un logotipo ancho con texto puede no caber en un teléfono junto a la búsqueda, los idiomas y las preferencias. En modo `logo`, define en `branding.logo_icon` un símbolo sin texto, por ejemplo la marca cuadrada del producto. Por debajo de 456 px sustituirá al logotipo en ambos temas. Sin `logo_icon`, el logotipo se reduce sin superponerse a los botones. Por debajo de 360 px, el enlace al repositorio sale de la cabecera para dejar espacio a los demás botones.

`branding.label` permite una segunda línea breve, como «Documentación» o «API». Solo aparece en `full` y `text`. Úsala cuando aporte información. `branding.size` admite `small`, `medium` o `large` y dimensiona todo el grupo según la escala de SIMAI Framework: logotipos de 24, 32 o 40 px de alto, con anchura proporcional. Un nombre largo permanece en una línea y se trunca con puntos suspensivos sin desplazar los botones de la cabecera.

Ejemplo con el logotipo como único elemento visible:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` es una región del diseño. Por defecto contiene la sección del sistema `docara.header`, que invoca el componente Smart `docara.brand`. Este recibe el objeto `branding` ya validado; el JSON del autor no necesita HTML del logotipo ni una ruta de plantilla.

## Selector de idioma

En sitios multilingües, el selector de idioma aparece en la cabecera y, en teléfonos, en el panel lateral. Su contenido se configura en `docara.json` con `header.language.trigger`:

| Valor | Contenido del botón |
| --- | --- |
| `code` | Icono, código del idioma actual y flecha. Predeterminado. |
| `icon` | Solo el icono en un botón cuadrado, como el botón de preferencias. |
| `name` | Icono y nombre del idioma en su propia lengua, como «Español» o «English», con aspecto de enlace. |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

`code` e `icon` tienen anchura fija para evitar que la cabecera se desplace durante la carga. `name` ocupa la anchura del nombre. En una cabecera estrecha, `code` se reduce al código; `icon` y `name` conservan su contenido.

## Identidad de una sección

Puedes cambiar el subtítulo de un directorio y sus descendientes en `content/api/section.json`:

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API Reference",
    "mode": "full"
  }
}
```

Los demás campos se heredan de `docara.json`. Para definir otro conjunto completo, inicia el objeto con `"$reset": true` e indica los campos necesarios. Consulta [Herencia y restablecimiento](/es/settings/levels-and-inheritance/#ejemplos-de-herencia-y-restablecimiento).

## Crédito «Hecho con Docara»

Al pie del menú izquierdo de las páginas que lo tienen, Docara muestra un crédito con su logotipo de 14 px de altura. El texto sigue el idioma de la página, por ejemplo «Made with» en inglés y «Hecho con» en español. Toda la línea enlaza a <https://docara.io/> en la misma pestaña. El lector de pantalla anuncia «Hecho con Docara» y el texto emergente presenta la misma frase.

El logotipo es un SVG integrado: un cuadrado gris con un anillo claro y letras en el color del crédito (`on-surface-variant`). Sirve para ambos temas. Al pasar el puntero, las letras aumentan de contraste y el cuadrado se vuelve rojo.

El crédito permanece fijo en la parte inferior del panel, separado por una línea fina. El menú se desplaza de forma independiente, por lo que el crédito siempre queda visible. En el panel de navegación móvil aparece al final, debajo del árbol de documentación. Las páginas sin menú izquierdo, como las de presentación, lo omiten.

Para eliminar el crédito de todo el sitio, añade lo siguiente a `docara.json`:

```json
{
  "branding": {"credit": false}
}
```

Desaparecerán tanto el crédito como la línea superior. `credit` vale `true` por defecto. Solo se configura a nivel de sitio. Si lo añades a `section.json` o a `*.page.json`, la compilación devuelve `BRANDING_CREDIT_SITE_ONLY`. El lector no puede cambiarlo desde sus preferencias.

## Tema, densidad, desenfoque y redondeo

La rama `settings` se hereda y puede sobrescribirse en `section.json` y `<page>.page.json`. Solo se admiten los siguientes valores:

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme`: `system`, `light` o `dark`. Define el tema de la primera visita. La elección del lector en sus [preferencias](/es/settings/reader-preferences/) tiene prioridad.
- `settings.density`: `normal` o `compact`. El valor predeterminado es `normal`. En modo `compact`, botones, campos, menús, tablas y sus espacios internos se reducen un nivel de la escala de SIMAI Framework, lo que permite mostrar más datos. Docara aplica `data-sf-density="compact"` en la raíz y funciona incluso sin scripts. El lector puede cambiar la densidad en sus [preferencias](/es/settings/reader-preferences/).
- `settings.modal_blur`: `none`, `small`, `medium` o `large`. Controla el desenfoque detrás de los diálogos de búsqueda y preferencias. El valor predeterminado `none` mantiene el oscurecimiento habitual sin desenfoque.
- `settings.ui_radius`: `default`, `medium` o `large`. Controla el token compartido `--sf-radius--ui` de Framework. `default` conserva `--sf-radius-1/3`, `medium` aplica `--sf-radius-1/2` y `large` aplica `--sf-radius-1`. Los componentes usan sus propias variables con este token como valor de respaldo.

Solo el autor configura el desenfoque y el redondeo. No se muestran en las preferencias. Framework genera los estilos y no se permite introducir CSS arbitrario en la configuración.

## Colores del sitio a partir de un color principal

La clave `theme` de `docara.json` define el color principal del que Docara deriva los demás:

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

Docara pasa el color al generador de temas de SIMAI Framework (`SF.ThemePalette`, el mismo cálculo que usa `sf-theme-generator`). Genera cuatro paletas tonales —primaria, secundaria, complementaria y neutra— de 16 tonos cada una: 64 variables `--sf-<paleta>-<tono>` y 80 variantes translúcidas `--sf-<paleta>-<tono>--alfa-<n>`, 144 en total. Los colores de error, advertencia, éxito e información son constantes de Framework. Los colores semánticos (`--sf-primary`, `--sf-surface`, `--sf-outline` y otros) derivan de las paletas, por lo que botones, enlaces, fondos y bordes cambian a la vez en ambos temas. Los ejemplos en marcos reciben los mismos colores con los demás tokens de la página.

- `color`: `#rgb` o `#rrggbb`, sin distinguir mayúsculas. Es obligatorio si no hay `choices`.
- `hue` (0–360) y `chroma` (0–150) son opcionales. Representan el matiz y el croma del generador, igual que los controles de ajuste fino de `sf-theme-generator`. Los valores explícitos prevalecen sobre los interpretados a partir del color. Para reproducir una selección del generador, pasa a `theme` los tres valores: `value` como `color`, `hue` y `chroma`.
- Si omites `theme`, se usan los colores de Framework. La salida es idéntica byte a byte a la compilación sin esta opción.

El tono principal de la paleta puede diferir del color elegido. El generador toma su matiz y croma y construye la paleta con sus propias reglas. Para `#0a7d4f`, el color principal claro (`--sf-primary-40`) es `#006d44`.

Las variantes translúcidas se utilizan en los fondos de contenedores y botones tonales y en los estados de selección o puntero. También siguen el color elegido.

El tema es común a todo el sitio y solo se configura en `docara.json`. `settings.theme` elige entre claro y oscuro, mientras que `theme` define los propios colores.

La compilación publica un archivo `_docara/docara-theme.<sha256>.css` que todas las páginas cargan después de sus estilos iniciales. `resolved-page-plans.json` registra el enlace y los datos de verificación en `build.theme`. `docara verify-static` comprueba que el archivo coincida con el registro, contenga únicamente las variables de tonos y sus variantes translúcidas y esté enlazado en todas las páginas.

### Colores disponibles para el lector

`theme.choices` añade una fila Color a las [preferencias de lectura](/es/settings/reader-preferences/#color). El lector puede elegir Color del sitio u otra opción de la lista. La elección se guarda como las demás preferencias:

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"es": "Bosque", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"es": "Ladrillo", "en": "Brick"}}
    ]
  }
}
```

- `id` admite letras latinas minúsculas, dígitos y guiones y debe empezar por una letra. `site` está reservado para Color del sitio.
- `color`, `hue` y `chroma` tienen el mismo significado que para el color principal.
- `title` es el nombre que se muestra en el menú, de hasta 40 caracteres. Puede ser una cadena o un objeto con el nombre en cada idioma. Si falta el idioma de la página, se usa el primer nombre.
- Se admiten entre una y ocho opciones.

Si se indican alternativas, puedes omitir el color principal y utilizar los colores propios de Framework como Color del sitio. El mismo generador prepara cada opción y la guarda en el CSS del tema bajo `:root[data-docara-color="<id>"]`. La elección aplica ese atributo a la raíz antes del primer renderizado. Sin `choices` no se muestra la fila Color.

Errores:

- `THEME_COLOR_INVALID`: el valor `color` no tiene formato `#rgb` ni `#rrggbb`, como `"green"` o `"#0a7d4"`.
- `THEME_CHOICES_INVALID`: `choices` está vacío o supera ocho elementos; falta `id`, `color` o `title`; algún `id` está duplicado, vale `site` o tiene un formato no válido.
- `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID`: número fuera del intervalo permitido.
- `THEME_FRAMEWORK_UNSUPPORTED`: `simai-framework.lock.json` fija una distribución sin generador de temas. Sustituye el archivo de bloqueo por `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.
- `PORTABLE_INCREMENTAL_THEME_CHANGED`: se intentó recompilar una sola página (`build --page`) tras cambiar el color. Compila el sitio completo, ya que las demás páginas enlazan con el tema anterior.

## Verificación

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Comprueba la cabecera, el icono del sitio y ambos temas. Después, detén la vista previa con `Ctrl+C`. Si falta un recurso o la ruta sale del proyecto, la compilación debe detenerse antes de reemplazar el resultado anterior.

## Véase también

- [Regiones del diseño](/es/settings/layout-and-regions/): la cabecera como región del diseño.
- [Preferencias de lectura](/es/settings/reader-preferences/): elección del tema por parte del lector.
- [Campos branding, settings y theme](/es/reference/docara-json/#apariencia)
