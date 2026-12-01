---
description: "Presenta un procedimiento como una lista numerada o una línea de tiempo que indica su estado actual."
---

# Pasos

Este bloque muestra una secuencia breve de acciones ordenadas. Una línea de tiempo permite distinguir los pasos completados, el actual y los pendientes. Para instrucciones sin estado, usa una lista sencilla.

Usa los pasos para procesos que tienen un orden. Para enumerar páginas o tareas que se pueden hacer en cualquier orden, usa una lista normal o una [lista de definiciones](/es/authoring/markdown/#listas-de-comprobación-y-definiciones) con el enlace en el término y la descripción debajo.

## Ejemplo

:::example {label="Pasos"}
```markdown
:::steps {current=2}
1. Crea un proyecto.
2. Añade páginas.
3. Publica el sitio.
:::
```
:::

## Sintaxis

```markdown
:::steps
1. Primera acción.
2. Siguiente acción.
3. Última acción.
:::
```

- Incluye exactamente una lista numerada. Si falta o añades una lista de otro tipo, la compilación se detiene.
- Escribe pasos breves y con una construcción coherente, como «Crea…» y «Añade…». Usa **negrita** para el título de un paso, sin añadir un encabezado `###`.
- Puedes colocar los pasos en una [franja de contenido con estilo](../../layout/surface/) para separarlos del texto principal.

## Variantes

### Estilo

`layout=timeline` muestra los pasos en una línea vertical con indicadores de estado.
`layout=list` muestra una lista numerada compacta sin indicadores.

:::example {label="Lista sin indicadores"}
```markdown
:::steps {layout=list}
1. Prepara el Markdown.
2. Comprueba el JSON.
3. Compila el sitio estático.
:::
```
:::

## Estados

### Paso actual

`current` indica el número del paso actual, empezando por `1`. Los pasos anteriores aparecen
con una marca de completado y los posteriores como pendientes. Indícalo solo cuando el lector esté siguiendo un proceso. Sin `current`, todos los pasos muestran su número y ninguno se resalta.

:::example {label="Tercer paso activo"}
```markdown
:::steps {current=3}
1. La estructura está lista.
2. Se han añadido las páginas.
3. Comprueba el resultado.
:::
```
:::

## Accesibilidad

- Los pasos forman una lista ordenada. Los lectores de pantalla anuncian el número y el texto de cada paso.
- Con `current`, el paso actual recibe `aria-current="step"` para que el lector de pantalla anuncie la posición en el proceso. La marca de completado es visual. Si el estado es importante, indícalo en el texto del paso.
- El marcador y el texto ocupan columnas independientes, por lo que no se solapan al aumentar el tamaño del texto.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `layout` | `timeline`, `list` | `timeline` | `timeline` muestra una línea con indicadores de estado; `list`, una lista numerada. Se admite el nombre anterior `view` con una advertencia. |
| `current` | Entero | — | Número del paso actual. Los pasos anteriores se marcan como completados. Si se omite, ningún paso queda resaltado. |

<!-- docara:component-parameters:end -->

## Véase también

- [Pestañas](../tabs/): alternativas equivalentes.
- [Listas y citas](/es/authoring/markdown/#listas-y-citas)
- [Bloque desplegable](../details/)
