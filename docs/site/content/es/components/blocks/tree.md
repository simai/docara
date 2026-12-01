---
description: Muestra el árbol de directorios y archivos del proyecto con niveles de anidación visibles y carpetas plegables.
---

# Árbol de archivos

El árbol muestra cómo se organizan los directorios y archivos. Úsalo para indicar dónde se encuentra un archivo y qué hay a su alrededor.

## Ejemplo

:::example {label="Árbol de archivos"}
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## Sintaxis

```markdown
:::tree
- carpeta
  - archivo anidado
- archivo
:::
```

- El bloque contiene una lista Markdown sin numerar. Aplica dos espacios de sangría por nivel de anidación.
- Los elementos con una sublista son carpetas; los demás son archivos. La etiqueta puede contener código: `` `index.md` ``.

El bloque utiliza el árbol de SIMAI Framework (`sf-tree`).

## Variantes

### Contraer carpetas

Por defecto, las carpetas se pueden contraer. `interactive=false` crea una lista anidada estática con todas las carpetas abiertas, sin controles interactivos. Un icono identifica cada archivo o carpeta, y el siguiente nivel se alinea bajo el nombre de su carpeta superior.

:::example {label="Árbol estático"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## Estados

### Carpetas abiertas

Todas las carpetas aparecen abiertas al cargar la página, incluso sin scripts. Una carpeta contraída muestra un icono de carpeta cerrada.

## Accesibilidad

- El árbol usa `tree`. Tab lleva el foco al árbol; las flechas arriba y abajo recorren las filas. La flecha derecha expande una carpeta y la izquierda la contrae. Inicio y Fin llevan a la primera y la última fila.
- También puedes contraer una carpeta haciendo clic en su icono.
- El árbol estático es una lista anidada. No recibe foco y el lector de pantalla anuncia los niveles de la lista.
- Usa el árbol para explicar la estructura. Para navegar entre páginas, utiliza el menú lateral del sitio.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | Permite contraer carpetas con el ratón o el teclado. Con `false` el árbol permanece expandido. |

<!-- docara:component-parameters:end -->

## Véase también

- [Archivos del proyecto](/es/start/project-files/): árbol de un proyecto Docara.
- [Listas y citas](/es/authoring/markdown/#listas-y-citas)
- [Código](../../code-and-data/code/)
