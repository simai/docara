---
description: Cómo definir secciones y su orden en docara.authoring.json, validarlas y crear páginas con una plantilla y con secciones generadas.
---

# Plantillas de página

Una plantilla establece las secciones `##` de las páginas de una clase, su orden y cuáles son obligatorias. El lector encuentra la misma información en el mismo lugar en cada página de referencia, y tanto los autores como los asistentes de IA pueden seguir la misma estructura.

Un [perfil](/es/authoring/page-profiles/) identifica el tipo de página, por ejemplo una referencia, y comprueba rasgos generales como la presencia de listas o tablas. La plantilla identifica cada sección por su título. Puede tener asociado un perfil, que las páginas creadas con ella también reciben.

Las plantillas son opcionales. Si ninguna página utiliza una, Docara no añade comprobaciones.

## Ejemplo

Esta plantilla define las páginas de componentes y una regla la aplica a todas las páginas de `components/`:

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "Página de un componente en la referencia.",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "Ejemplo", "required": true, "example": true},
        {"id": "markup", "heading": "Marcado", "required": true,
         "hint": "Marcado mínimo válido y partes obligatorias."},
        {"id": "variants", "heading": "Variantes", "example_per_subsection": true},
        {"id": "accessibility", "heading": "Accesibilidad", "required": true},
        {"id": "classes", "heading": "Clases", "required": true, "generated": true},
        {"id": "see-also", "heading": "Véase también"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

La página empieza con un encabezado `#` y una introducción breve, seguidos de `## Ejemplo`, `## Marcado` y las demás secciones. Se pueden omitir “Variantes” y “Véase también”; el resto son obligatorias.

## Campos de una plantilla

| Campo | Función |
| --- | --- |
| `templates` | Plantillas del proyecto. La clave es el ID de la plantilla: letras latinas minúsculas, dígitos, `_` y `-`. |
| `description` | Finalidad de la plantilla. Ayuda al asistente de IA a elegirla. |
| `profile` | Perfil de las páginas creadas con la plantilla. Tiene prioridad el perfil indicado en los metadatos o en una regla con `profile`. |
| `other_sections` | `true` permite secciones `##` ajenas a la plantilla. El valor predeterminado es `false`: una sección adicional genera un aviso. |
| `sections` | Secciones ordenadas. |
| `sections[].id` | Identificador estable de la sección, utilizado en `template_omit`. |
| `sections[].heading` | Texto del encabezado `##`. Una cadena para todos los idiomas o un objeto por idioma, por ejemplo `{"es": "Ejemplo", "en": "Example"}`. |
| `sections[].required` | Si es `true`, la sección es obligatoria. |
| `sections[].example` | Si es `true`, la sección debe contener un `:::example` interactivo. |
| `sections[].example_per_subsection` | Si es `true`, cada encabezado `###` de la sección debe incluir un ejemplo interactivo para la variante o estado correspondiente. |
| `sections[].generated` | Si es `true`, un programa del proyecto escribe la sección; consulta [Secciones generadas](#secciones-generadas). |
| `sections[].hint` | Orientación para redactar la sección, añadida como comentario al crear la página. |

## Cómo se asigna una plantilla

Se aplica la primera coincidencia en este orden:

1. El campo `template` en los metadatos de la página.
2. Una regla en `rules` con `template` cuya ruta coincida con la página.

Si una página coincide con varias reglas que asignan plantillas distintas, la comprobación se detiene con `AUTHORING_RULE_CONFLICT`. Una regla puede indicar tanto `profile` como `template`.

```markdown
---
template: component
---

# Botón
```

Si una página omite intencionadamente una sección, por ejemplo porque el componente no tiene clases propias, incluye su ID en `template_omit`:

```markdown
---
template_omit: [classes]
---
```

## Qué comprueba docara validate page

`docara validate page` compara las secciones `##` con la plantilla y comunica cada diferencia con un código propio. No cuenta encabezados dentro de bloques de código y admite un ancla `{#id}` al final de un encabezado.

| Código | Problema |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | Falta una sección obligatoria. |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | La plantilla no incluye la sección y `other_sections` está desactivado. |
| `PAGE_TEMPLATE_SECTION_ORDER` | El orden de las secciones no coincide. |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | Una sección con `example` carece de ejemplo interactivo. |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | Un encabezado `###` en una sección con `example_per_subsection` carece de ejemplo interactivo. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | Una sección generada tiene texto fuera de su región generada. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | No hay encabezados para el idioma de la página. Es orientativo: se omite la comprobación en ese idioma. |

Al igual que los avisos de los perfiles, no detienen la compilación. En `docara qa report` se agrupan como `QUALITY_TEMPLATE_MISMATCH` y reducen la puntuación de integridad.

```bash
php vendor/bin/docara validate page /es/components/inline/button/ --json
```

## Crear una página a partir de una plantilla

`docara scaffold page --template` crea la página con todas las secciones de la plantilla en el orden correcto:

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="Insignia"
```

La nueva página contiene:

- `template`, el perfil de la plantilla y `draft: true` en los metadatos.
- Texto orientativo en la introducción y en cada sección.
- El contenido de `hint` como comentario HTML invisible en el sitio.
- Una región generada vacía en cada sección generada.
- Una indicación para añadir un ejemplo interactivo donde sea obligatorio.

Sustituye las indicaciones, añade los ejemplos y elimina `draft: true`. El informe `docara qa report` detecta las indicaciones que se hayan quedado en la página. Al crearla, elige una plantilla o una [fuente de documentación](/es/authoring/documentation-tracking/); no se pueden combinar.

## Secciones generadas

Las escribe un programa del proyecto, por ejemplo al extraer una tabla de clases del CSS o una referencia de API de un manifiesto. Para modificarlas, cambia la fuente o el programa generador.

El programa escribe el contenido entre dos marcadores, cada uno en su propia línea:

```markdown
## Clases

<!-- docara:generated -->
| Clase | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

Si el programa escribe toda la sección, el encabezado también puede ir entre los marcadores. Los marcadores funcionan en cualquier página, use o no una plantilla. Una región generada no afecta a la vigencia de la traducción: el programa debe regenerarla en cada idioma. Un marcador sin pareja interrumpe la comprobación con `PAGE_TEMPLATE_GENERATED_REGION_INVALID`.

## Errores del archivo

| Código | Causa y solución |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | Una regla, los metadatos o `--template` nombran una plantilla ausente de `templates`. Corrige el ID o añade la plantilla. |
| `AUTHORING_TEMPLATE_INVALID` | Dos secciones comparten ID o título, o una sección generada exige un ejemplo interactivo. Usa títulos e ID distintos; los ejemplos de secciones generadas los escribe el programa. |
| `AUTHORING_RULE_INVALID` | A la regla le faltan `profile` y `template`. Añade uno de ellos o elimina la regla. |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | Un ID de `template_omit` no existe en la plantilla asignada. Usa identificadores de sus secciones. |

## Véase también

- [Perfiles de página](/es/authoring/page-profiles/): tipos de página y configuración de `docara.authoring.json`
- [Metadatos de página](/es/authoring/markdown/#metadatos-de-la-página): `template` y `template_omit`
- [Calidad de la documentación](/es/authoring/documentation-quality/): puntuación de 0 a 100
