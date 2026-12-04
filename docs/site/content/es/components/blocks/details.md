---
description: Oculta una explicación adicional en un bloque desplegable para mantener breves las instrucciones principales.
---

# Bloque desplegable

Un bloque desplegable oculta una explicación hasta que el lector decide abrirla. Úsalo para los detalles o las preguntas frecuentes y deja las instrucciones principales visibles en la página.

## Ejemplo

:::example {label="Bloque desplegable"}
```markdown
:::details
## ¿Qué ocurre después de compilar?

Docara genera un sitio estático que se puede abrir sin un entorno de ejecución en el servidor.
:::
```
:::

## Sintaxis

```markdown
:::details
## Pregunta breve

Respuesta o explicación con párrafos, listas o código.
:::
```

- La primera línea es un título de nivel `##`, `###` o `####`. Se usa como texto del botón y no aparece en el índice de la página.
- Incluye contenido después del título. Si falta alguno de los dos, la compilación se detiene.

El bloque utiliza el acordeón de SIMAI Framework (`sf-accordion`).

## Variantes

### Estilo

`layout` selecciona el estilo visual y conserva la función del bloque.

:::example {label="Estilos del bloque"}
```markdown
:::details
## Con borde fino

Estilo predeterminado, adecuado para la mayoría de los casos.
:::

:::details {layout=surface}
## Con relleno

Para destacar un bloque independiente.
:::

:::details {layout=lines}
## Entre líneas

Para una serie de preguntas.
:::

:::details {layout=lines}
## Otra pregunta

Las líneas separan los bloques contiguos.
:::
```
:::

## Estados

### Abierto al cargar

El bloque suele aparecer cerrado. `open=true` lo abre al cargar la página. Úsalo cuando convenga mostrar de inmediato una explicación adicional.

:::example {label="Bloque abierto"}
```markdown
:::details {open=true}
## Abierto al principio

El contenido está visible desde el principio y se puede contraer.
:::
```
:::

## Accesibilidad

- La etiqueta del bloque es un botón. Usa Tab para enfocarlo y Entrar o la barra espaciadora para abrirlo o cerrarlo.
- El botón indica a los lectores de pantalla si el bloque está abierto o cerrado (`aria-expanded`) y está asociado con su contenido.
- La búsqueda del navegador encuentra el texto de un bloque cerrado y lo abre automáticamente.
- Deja visibles los pasos obligatorios, los errores y las advertencias para que todos puedan verlos.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `open` | `true`, `false` | `false` | Abre el bloque al cargar la página. |
| `layout` | `outline`, `surface`, `lines` | `outline` | Estilo: `outline` con borde fino, `surface` con relleno y `lines` como sección entre líneas. El nombre anterior `view` se acepta con una advertencia. |

<!-- docara:component-parameters:end -->

## Véase también

- [Enlaces entrantes](../backlinks/): páginas que enlazan a esta.
- [Alerta](../alert/): información que debe estar siempre visible.
- [Pestañas](../tabs/): alternativas equivalentes.
