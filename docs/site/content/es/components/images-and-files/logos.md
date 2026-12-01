---
description: "Presenta productos, socios o participantes en una cuadrícula de texto, enlaces y logotipos."
---

# Logotipos y participantes

Muestra una fila compacta de productos, socios o participantes. Cada elemento puede ser texto, un enlace o una imagen.

## Ejemplo

:::example {label="Logotipos"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## Sintaxis

```markdown
:::logos
- Primer participante
- [Segundo participante](https://example.com/)
- ![Tercer participante](../../../assets/logo.svg)
:::
```

- Incluye una única lista de viñetas, sin listas anidadas ni texto adicional.
- Se admiten de dos a doce elementos. Cada uno debe ser un párrafo breve de texto, un enlace o una imagen.
- Consulta los errores de este bloque en [Bloques de las páginas de presentación](/es/reference/errors/content/#bloques-de-las-páginas-de-presentación).

## Variantes

### Tono

`tone=muted` atenúa los logotipos para dar prioridad al contenido
principal. Las etiquetas siguen siendo visibles.

:::example {label="Fila atenuada"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [Documentación](../../)
:::
```
:::

### Columnas

El número de columnas se ajusta automáticamente: dos en teléfonos, tres en tabletas y seis en pantallas grandes.

## Accesibilidad

- La fila es una lista y los lectores de pantalla anuncian cuántos elementos contiene.
- Incluye el nombre del producto o participante en el texto alternativo: `![SIMAI](…)`. De lo contrario, quien use un lector de pantalla no podrá identificar el logotipo.
- Usa un logotipo por elemento. Coloca las descripciones largas en el texto cercano.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted` atenúa los logotipos para dar prioridad al contenido principal. |

<!-- docara:component-parameters:end -->

## Véase también

- [Bloques de las páginas de presentación](../../layout/landing-blocks/)
- [Sección de bienvenida](../../layout/hero/)
- [Figura](../figure/)
