---
description: Muestra las páginas de la compilación que enlazan al contenido actual. La lista se genera a partir de los enlaces internos.
---

# Enlaces entrantes

El bloque muestra las páginas de la misma compilación que enlazan al contenido actual. Se genera automáticamente a partir de los enlaces internos. Colócalo al final del artículo, después del texto principal.

## Ejemplo

:::example {label="Enlaces entrantes"}
```markdown
:::backlinks
:::
```
:::

## Sintaxis

```markdown
:::backlinks {limit=10}
:::
```

- Deja vacío el bloque: Docara añade el contenido durante la compilación.
- Solo se tienen en cuenta los enlaces internos entre páginas de la misma compilación. Se excluyen los enlaces externos y los del menú.

## Variantes

### Longitud de la lista

`limit` limita el número de enlaces, de `1` a `50`. Si se supera el límite,
se muestran los primeros en un orden estable entre compilaciones.

:::example {label="Hasta dos enlaces"}
```markdown
:::backlinks {limit=2}
:::
```
:::

## Estados

### Sin enlaces

Si ninguna página enlaza a esta, el bloque muestra un breve mensaje.

## Accesibilidad

- El bloque es una sección con el título «Enlaces a esta página» y una lista de enlaces. Los lectores de pantalla pueden acceder a ella desde el título.
- Cada enlace tiene como nombre el título de su página de destino.
- El bloque complementa la navegación del artículo. Incluye los enlaces importantes en el texto o en «Véase también».

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `limit` | Entero | `5` | Número de enlaces entrantes que se muestran. |

<!-- docara:component-parameters:end -->

## Véase también

- [Enlaces e imágenes](/es/authoring/markdown/#enlaces-e-imágenes)
- [Menú y secciones](/es/authoring/navigation/)
