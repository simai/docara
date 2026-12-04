---
description: Destaca un consejo, una advertencia o un error para que quien lea la página lo vea.
---

# Alerta

Una alerta destaca información importante, como un consejo, un resultado, una advertencia o un error.

## Ejemplo

:::example {label="Alerta"}
```markdown
:::alert {type=info}
#### Información útil

Continúa con el procedimiento habitual.
:::
```
:::

## Sintaxis

```markdown
:::alert {type=warning}
#### Título breve que describa la situación

Explica qué ha ocurrido y qué hacer a continuación.
:::
```

- La primera línea es un título de nivel `##` a `#####` que resume la situación.
- Debajo va una explicación o el siguiente paso. Si la alerta está vacía, la compilación se detiene.
- Puedes omitir el título en un aviso breve de una o dos líneas, por ejemplo, un anuncio para toda la página.

La alerta utiliza el componente `sf-alert` de SIMAI Framework.

## Variantes

### Tipo

`type` indica el significado del mensaje y determina su color e icono.

:::example {label="Tipos de alerta"}
```markdown
:::alert {type=clear}
#### Nota

Este mensaje no requiere ninguna acción.
:::

:::alert {type=info}
#### Información útil

Continúa con el procedimiento habitual.
:::

:::alert {type=success}
#### Listo

La compilación ha superado la verificación.
:::

:::alert {type=warning}
#### Atención

Comprueba los parámetros antes de publicar.
:::

:::alert {type=danger}
#### Es necesario corregir un error

La configuración no ha superado la verificación.
:::
```
:::

### Sin título

Para un aviso breve que afecte a toda la página, como la versión de la documentación, una fecha de caducidad o un cambio importante, omite el título y coloca el aviso al principio.

:::example {label="Alerta sin título"}
```markdown
:::alert {type=warning variant=flat}
Esta versión ya no recibe actualizaciones de seguridad.
:::
```
:::

Antes se usaba el bloque `:::banner`. Este sigue compilándose, pero `docara validate page` recomienda sustituirlo por una alerta sin título (`MARKDOWN_PARAMETER_DEPRECATED`).

### Estilo

`variant` modifica el énfasis visual sin alterar el significado.

:::example {label="Estilos de alerta"}
```markdown
:::alert {type=info variant=default}
#### Con relleno

Adecuado para la mayoría de las alertas.
:::

:::alert {type=info variant=flat}
#### Sin sombra

Para un mensaje discreto.
:::

:::alert {type=info variant=outlined}
#### Con borde

Para destacar el mensaje con menos peso visual.
:::
```
:::

## Accesibilidad

- Una alerta es una región `status` cuyo nombre viene del título. Los lectores de pantalla la anuncian como un bloque independiente. Una alerta de tipo `danger` sin título utiliza `alert` y se anuncia inmediatamente.
- El icono y el título también comunican el significado del color. Describe la situación con palabras, por ejemplo, «Atención» o «Es necesario corregir un error».
- Evita encadenar varias alertas: el lector puede dejar de prestarles atención.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | Significado del mensaje: `clear` para una nota neutral, `info` para información, `success` para éxito, `warning` para una advertencia y `danger` para un peligro o error. |
| `variant` | `default`, `flat`, `outlined` | `default` | Estilo: `default` con relleno, `flat` sin sombra y `outlined` con borde. |

<!-- docara:component-parameters:end -->

## Véase también

- [Bloque desplegable](../details/) para detalles adicionales.
- [Componentes ui.* de SIMAI Framework](../../simai-framework/smart-ui/): la alerta `ui.alert`.
