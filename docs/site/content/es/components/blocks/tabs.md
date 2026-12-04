---
description: Presenta alternativas equivalentes en pestañas que se pueden seleccionar con el ratón o el teclado.
---

# Pestañas

Agrupa alternativas equivalentes, como comandos para distintos sistemas, métodos de instalación o código en distintos lenguajes. El lector puede cambiar de opción sin salir de la página.

## Ejemplo

:::example {label="Pestañas"}
````markdown
:::tabs {sync=install default="Archivo"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### Archivo

Descarga el archivo y descomprímelo en un directorio vacío.

### Resultado

El sitio generado aparecerá en el directorio de compilación.
:::
````
:::

## Sintaxis

```markdown
:::tabs
### Etiqueta de la primera pestaña

Contenido de la primera pestaña.

### Etiqueta de la segunda pestaña

Contenido de la segunda pestaña.
:::
```

- Cada pestaña comienza con un título `###` que se convierte en su etiqueta. Usa una o dos palabras.
- Incluye al menos dos pestañas, cada una con contenido Markdown: texto, listas, enlaces o código.

El bloque utiliza las pestañas Smart de SIMAI Framework (`sf-tabs`, variante subrayada). Los títulos se convierten en pestañas y el contenido de cada título en su panel.

## Pestaña abierta inicialmente

Por defecto se abre la primera pestaña. Para abrir otra, usa `default` con su etiqueta o su nombre (etiqueta en minúsculas, con espacios y signos sustituidos por guiones):

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

Si ese nombre no corresponde a ninguna pestaña, la compilación se detiene con
`MARKDOWN_TABS_DEFAULT_NOT_FOUND` y muestra los nombres disponibles.

## Pestañas vinculadas

`sync` asigna un nombre al grupo. Los bloques con el mismo nombre cambian de pestaña a la vez y recuerdan la elección entre páginas. Por ejemplo, si el lector elige Linux al principio de la guía, seguirá viendo Linux al avanzar.

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- Usa letras latinas minúsculas, números y guiones, hasta 32 caracteres.
- La vinculación se basa en el nombre de cada pestaña, independientemente de su posición. Los grupos pueden tener opciones distintas y sincronizan las que coinciden.
- La selección se guarda en el navegador (`localStorage`). Si no hay ninguna guardada, se abre la pestaña indicada en el marcado.

## Variantes

El estilo predeterminado es subrayado (`variant=underline`). `variant=pills` usa un selector redondeado de SIMAI Framework, útil para alternar entre demostraciones en la portada o en una página de presentación.

Una pestaña puede contener un ejemplo, código, una figura o una alerta. Abre el bloque de pestañas con cuatro signos de dos puntos (`::::tabs`) y ciérralo con `::::` para evitar que el cierre `:::` del bloque interior cierre el exterior. Los ejemplos de una pestaña oculta se cargan al abrirla.

::::tabs {variant=pills}
### Botón

:::example {label=Botón}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Guardar</span></button>
```
:::

### Texto

:::example {label=Texto}
```markdown
**Listo.** El sitio se ha compilado y verificado.
```
:::
::::

Código fuente de este bloque:

~~~markdown
::::tabs {variant=pills}
### Botón

:::example {label=Botón}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">Guardar</span></button>
```
:::

### Texto

:::example {label=Texto}
```markdown
**Listo.** El sitio se ha compilado y verificado.
```
:::
::::
~~~

## Estados

### Pestaña seleccionada

Al cargar la página se abre la primera pestaña o la indicada con `default`. Los grupos vinculados recuperan la elección guardada. El contenido se ve antes de que se carguen los scripts; coloca la información principal en la primera pestaña.

## Accesibilidad

- El grupo es una lista de pestañas (`tablist`). Tab enfoca la pestaña seleccionada; las flechas izquierda y derecha cambian de pestaña, e Inicio y Fin seleccionan la primera y la última.
- Cada pestaña está asociada con su panel y el lector de pantalla anuncia cuál está seleccionada.
- Si los scripts están desactivados, los paneles se muestran uno detrás de otro, cada uno con su etiqueta.
- Evita repartir las etapas de un procedimiento entre pestañas: solo se vería una cada vez. Para una secuencia, usa el bloque de [pasos](../steps/).

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `sync` | Cadena | — | Nombre del grupo. Los bloques que lo comparten cambian de pestaña a la vez y recuerdan la elección entre páginas. |
| `default` | Cadena | — | Pestaña que se abre al cargar: usa la etiqueta o su nombre en minúsculas, con los signos sustituidos por guiones. |
| `variant` | `underline`, `pills` | `underline` | Apariencia de las pestañas: subrayadas o con selector redondeado. |

<!-- docara:component-parameters:end -->

## Véase también

- [Pasos](../steps/) para procedimientos en orden.
- [Código](../../code-and-data/code/) para insertar bloques de código en pestañas.
- [Ejemplo interactivo](../example/) para presentar el resultado junto a su código.
