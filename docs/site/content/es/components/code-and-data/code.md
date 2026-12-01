---
description: Bloques de código en Docara con lenguaje y nombre de archivo, resaltado de sintaxis, números de línea, cambios, foco, terminal, copia y ajuste de líneas.
---

# Código

Docara presenta como código el contenido delimitado por tres comillas invertidas, ya sea HTML, PHP, JSON, un comando, una configuración o texto plano. El bloque conserva los espacios y saltos de línea, resalta la sintaxis y permite copiar el contenido sin ejecutarlo.

## Ejemplo

:::example {label="Bloque de código"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## Sintaxis

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo 'Listo';
```
~~~

- Escribe el lenguaje justo después de las comillas invertidas iniciales para seleccionar el resaltado y mostrarlo en la cabecera. Si lo omites, se usa la etiqueta `Code`.
- Escribe los parámetros entre llaves después del lenguaje, en cualquier orden. Un parámetro sin valor, como `numbers`, activa su opción.
- La primera línea del bloque es la número 1. Un número que exceda la longitud del bloque o un intervalo invertido detiene la compilación con `MARKDOWN_CODE_RANGE_INVALID`.

La sintaxis se parece a la de otras herramientas. Como en MkDocs Material, los parámetros siguen al nombre del lenguaje, pero se escriben entre llaves. Como en VitePress, los cambios se marcan con un comentario `[!code ++]` y la forma abreviada `` ```js{1,4-6} `` resalta líneas.

El bloque utiliza el resaltado de código de SIMAI Framework (`sf-highlight`).

## Variantes

### Resaltado y números de línea

`highlight` resalta líneas y `numbers` las numera. Puedes empezar en cualquier
número, por ejemplo, el de la línea original del archivo: `numbers=42`.

:::example {label="Líneas numeradas y resaltadas"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo 'Listo';
```
````
:::

### Cambios en el código

Para mostrar líneas añadidas y eliminadas, termina la línea con una marca de comentario válida en su lenguaje: `// [!code ++]`,
`# [!code --]` o `<!-- [!code ++] -->`. Docara quita la marca del
código visible.

| Marca | Significado |
| --- | --- |
| `[!code ++]` | Línea añadida |
| `[!code --]` | Línea eliminada |
| `[!code focus]` | Línea destacada |
| `[!code highlight]` | Línea resaltada |

:::example {label="Una línea añadida y otra eliminada"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

Para mostrar la propia marca como texto, escribe dos signos de exclamación:
`[!!code ++]` se muestra como `[!code ++]`. En los bloques `markdown` las marcas se
conservan para que el ejemplo de marcado aparezca tal cual.

### Foco

`focus` destaca las líneas indicadas y atenúa el resto. Al pasar
el puntero sobre el bloque o enfocarlo con el teclado, todas vuelven a mostrarse con la misma intensidad.

:::example {label="Una línea destacada"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### Terminal

`layout=terminal` da al bloque el aspecto de una terminal. Una línea que
empieza por `$ ` representa un comando: el signo `$` se muestra aparte y se excluye de la copia. Las demás líneas representan la salida.

:::example {label="Comandos y salida de la terminal"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## Estados

### Ajuste de líneas largas

Por defecto, las líneas largas se desplazan dentro del bloque sin ensanchar la página. El botón de ajuste de líneas cambia su presentación, conservando el texto, la sangría y el contenido copiado. El navegador recuerda la elección para todos los bloques de código de la página.

Para desactivar el botón en el sitio, la sección o la página, usa `code.wrap`:

```json
{
  "code": {
    "wrap": false
  }
}
```

### Copiar código

El botón «Copiar» copia solo el código que necesitas:

- Excluye los números de línea, los signos «+» y «−» y las marcas `[!code …]`.
- Excluye las líneas eliminadas para copiar el código resultante del cambio.
- En la terminal copia únicamente los comandos, sin el signo `$` ni la salida.

## Accesibilidad

- Usa Tab para enfocar los botones de copia y ajuste de líneas. El foco de teclado es visible.
- Las líneas añadidas llevan un «+» y un fondo verde; las eliminadas, un «−» y un fondo rojo. El lector de pantalla anuncia «añadido» o «eliminado» antes de la línea. Puedes cambiar estos textos en `lang.json` con las claves `code.added` y `code.removed`.
- Evita incluir contraseñas, tokens u otros secretos en los ejemplos. Si hay que ejecutar el código, explica por separado el entorno y el resultado esperado.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `title` | Cadena | — | Etiqueta sobre el código, por ejemplo, el nombre del archivo. Si se omite, se muestra el lenguaje. |
| `highlight` | Cadena | — | Líneas que se resaltan, como números e intervalos separados por comas, por ejemplo `1,4-6`. |
| `numbers` | Cadena | `false` | Muestra los números de línea. Usa `true` o el número de la primera línea. |
| `focus` | Cadena | — | Líneas destacadas; las demás se atenúan. Usa la misma sintaxis que `highlight`. |
| `layout` | `default`, `terminal` | `default` | `terminal` muestra una terminal con el indicador `$` delante de los comandos. |

<!-- docara:component-parameters:end -->

## Véase también

- [Código desde un archivo](../code-from-file/): fragmentos de archivos con los mismos parámetros.
- [Código en Markdown](/es/authoring/markdown/#código)
- [Ejemplo interactivo](../../blocks/example/)
