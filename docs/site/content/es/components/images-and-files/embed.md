---
description: "Incrusta un vídeo, un mapa u otro recurso externo con proporciones adaptables y cárgalo solo cuando el lector lo solicite."
---

# Contenido incrustado

Muestra un vídeo, un mapa u otro recurso de confianza en un marco de proporciones fijas. Hasta que el lector lo solicite, el sitio externo no recibe ninguna petición.

## Ejemplo

:::example {label="Vídeo incrustado"}
```markdown
:::embed {provider=video label="Demostración externa"}
[Abrir el contenido incrustado](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## Sintaxis

```markdown
:::embed {provider=map ratio=4/3 label="Mapa interactivo"}
[Abrir el mapa](https://www.openstreetmap.org/export/embed.html)
:::
```

- Incluye un enlace Markdown. La dirección identifica el recurso y el texto del enlace sirve de etiqueta para el botón que lo carga.
- Docara comprueba la dirección al compilar. Si no se admite, detiene la compilación con `MARKDOWN_EMBED_ORIGIN_FORBIDDEN`.

## Variantes

### Proveedor

`provider` determina las direcciones admitidas:

| `provider` | Direcciones admitidas |
| --- | --- |
| `generic` | Solo rutas de este sitio desde la raíz, por ejemplo `/demo/widget/` |
| `video` | Solo `https`: `youtube.com`, `www.youtube.com`, `youtube-nocookie.com`, `www.youtube-nocookie.com` y `player.vimeo.com` |
| `map` | Solo `https`: `openstreetmap.org` y `www.openstreetmap.org` |
| `external` | Cualquier dirección `https`, exclusivamente con `consent=required` |

:::example {label="Mapas y widgets externos"}
```markdown
:::embed {provider=map ratio=4/3 label="Mapa interactivo"}
[Abrir el mapa](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="Widget externo"}
[Abrir el widget externo](https://example.com/)
:::
```
:::

### Proporciones

`ratio` especifica la relación de aspecto del marco. La página reserva el espacio de inmediato
para que el contenido no se desplace al cargarse.

## Estados

### Antes del consentimiento

Con `consent=required` se muestra un botón en lugar del recurso. Al pulsarlo, el marco se carga en ese mismo lugar.

### Carga inmediata

`consent=none` carga el contenido al abrir la página. Solo se permite con
direcciones del propio sitio. El vídeo, el mapa y el widget externo siempre esperan a que el lector lo solicite.

## Accesibilidad

- Antes de cargar el recurso aparece un botón con el texto del enlace. Se puede enfocar con Tab.
- `label` da un nombre accesible al marco. Aunque no se muestre en la página, inclúyelo para que el marco tenga un nombre.
- El marco está aislado. El sitio incrustado no tiene acceso a la página de documentación.

## Parámetros

<!-- docara:component-parameters:start -->

| Parámetro | Valores | Valor predeterminado | Función |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | Recurso incrustado: `generic` para una página, `video` para un vídeo, `map` para un mapa y `external` para un servicio externo. |
| `id` | Cadena | — | Ancla del bloque. Se puede enlazar con `#id`. Usa letras latinas, números, puntos, guiones y guiones bajos. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Relación de aspecto del marco. |
| `label` | Cadena | `Embedded content` | Nombre accesible del recurso. Se admite el nombre anterior `title` con una advertencia. |
| `consent` | `required`, `none` | `required` | `required` espera el consentimiento del lector para cargar el recurso; `none` lo carga de inmediato. |

<!-- docara:component-parameters:end -->

## Véase también

- [HTML aislado](../../code-and-data/html/)
- [Figura](../figure/)
- [Seguridad](/es/reference/security-and-errors/)
