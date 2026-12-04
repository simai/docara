---
description: Indica una tecla o combinación para que el lector la distinga del texto y el código de una instrucción.
---

# Entrada de teclado

Este componente distingue las teclas de las palabras y el código de una instrucción.

## Ejemplo

:::example {label="Tecla"}
```markdown
Pulsa :kbd[Esc] para cerrar la ventana.
```
:::

## Sintaxis

```markdown
:kbd[Ctrl]
```

- Entre corchetes, indica la etiqueta tal como aparece en el teclado. Se usa texto plano: no se interpreta HTML y los signos `<` y `>` se muestran literalmente.
- Una tecla vacía (`:kbd[]`) detiene la compilación con `CONTENT_COMPONENT_SLOT_REQUIRED`.

## Variantes

### Combinaciones

Escribe cada tecla por separado e inserta el signo `+` como texto entre ellas. Las teclas unidas mediante `+` se representan como una combinación de SIMAI Framework, una junto a otra sin mostrar `+`. Si las separas con palabras como «después», se muestran individualmente para indicar que se pulsan en orden.

:::example {label="Combinación de teclas"}
```markdown
Abre la búsqueda con :kbd[⌘] + :kbd[K] y después pulsa :kbd[Enter].
```
:::

## Accesibilidad

- El componente de tecla de SIMAI Framework genera un elemento `<kbd class="sf-kbd">`. Si contiene un solo carácter (`⌘` o `K`), se muestra cuadrado. Una combinación contiene varias teclas dentro de `<kbd class="sf-kbd--group">`. El signo `+` permanece en el marcado como `.sf-kbd-join`. Los lectores de pantalla lo reconocen como entrada de teclado.
- Escribe la palabra o el símbolo que aparece en el teclado: `Esc`, `Enter`, `⌘`.
- Para comandos de menú, nombres de archivo o código, usa texto normal o comillas invertidas.

## Parámetros

<!-- docara:component-parameters:start -->

No admite parámetros.

<!-- docara:component-parameters:end -->

Si añades parámetros, por ejemplo `:kbd[Esc]{size=1}`, la compilación se detiene con `CONTENT_COMPONENT_PROP_UNKNOWN`.

## Véase también

- [Insignia](../badge/)
- [Código](../../code-and-data/code/)
