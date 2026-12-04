---
description: Cómo definir perfiles en docara.authoring.json, validar e inferir el tipo de página, crear una página por tipo y usar AGENTS.md.
---

# Perfiles de página

Un perfil indica el tipo de página, por ejemplo guía práctica, referencia o página de presentación. `docara validate page` comprueba que incluya las partes necesarias, como pasos numerados en una guía, y propone preguntas para la revisión editorial. La comprobación no modifica Markdown, no llama a servicios de IA ni detiene la compilación.

Los perfiles son opcionales. Si no hay `docara.authoring.json` ni `profile` en los metadatos de las páginas, no se realiza la comprobación ni se añade información a la salida. Los proyectos creados con `docara init` incluyen este archivo, una estructura inicial de páginas por tipo y un archivo `AGENTS.md` para asistentes de IA.

## Archivo docara.authoring.json

Se coloca en la raíz del proyecto, junto a `docara.json`:

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| Campo | Función |
| --- | --- |
| `schema` | Tipo de archivo: siempre `docara.authoring.v1`. |
| `default_profile` | Perfil para páginas que no cumplen ninguna regla. Si se omite, Docara infiere el perfil; consulta [Si no se especifica un perfil](#si-no-se-especifica-un-perfil). |
| `infer_profiles` | Con `false` se desactiva la inferencia. El valor predeterminado es `true`. |
| `rules` | Reglas que asignan perfiles según la ruta. |
| `rules[].match` | Ruta del archivo relativa al directorio del idioma, por ejemplo `reference/cli.md`. `*` representa parte de un nombre dentro de un directorio, `**` cualquier número de directorios y `?` un carácter. |
| `rules[].profile` | Perfil que reciben las páginas coincidentes. |
| `rules[].template` | Plantilla para las páginas coincidentes; consulta [Plantillas de página](/es/authoring/page-templates/). La regla necesita `profile`, `template` o ambos. |
| `templates` | Plantillas que determinan las secciones y su orden; consulta [Plantillas de página](/es/authoring/page-templates/). |
| `audiences` | Grupos de lectores, por ejemplo `["reader", "author"]`. Por ahora se comprueba solo el formato; no cambia el resultado. |

Si una página cumple dos reglas con perfiles distintos, la comprobación se detiene con `AUTHORING_RULE_CONFLICT`. Acota las rutas para que cada página tenga un solo perfil.

## Perfil en los metadatos de la página

Se puede definir el perfil en los metadatos iniciales de una página. Tiene prioridad sobre las reglas de `docara.authoring.json`:

```markdown
---
profile: how_to
---

# Cómo publicar el sitio
```

## Perfiles y comprobaciones

| Perfil | Finalidad | Contenido obligatorio |
| --- | --- | --- |
| `landing` | Entrada a una sección y llamada a la acción | Un encabezado `#`, una introducción, al menos dos secciones `##` y un enlace o bloque |
| `article` | Exposición continua de un tema | Un encabezado `#`, una introducción y al menos una sección `##` |
| `tutorial` | Aprendizaje con un ejemplo completo | Un encabezado `#` y una lista numerada de al menos dos pasos |
| `how_to` | Resolución de una tarea concreta | Un encabezado `#` y una lista numerada de al menos dos pasos |
| `reference` | Datos exactos para consulta | Un encabezado `#`, una introducción y una tabla, lista, fragmento de código o bloque |
| `explanation` | Motivos, diseño y límites | Un encabezado `#`, una introducción y al menos una sección `##` |

Si falta una parte, `docara validate page` devuelve un código `PAGE_PROFILE_<PART>_MISSING`, por ejemplo `PAGE_PROFILE_ORDERED_STEPS_MISSING`. Cada página comprobada recibe también `PAGE_EDITORIAL_REVIEW_REQUIRED`: preguntas de contenido que debe contestar el editor.

```bash
php vendor/bin/docara validate page /es/start/ --json
```

Después de `docara build`, se imprime una línea con la puntuación de calidad y el número de páginas que requieren atención; el sitio se genera de todas formas. Consulta el informe detallado con `docara qa report`, descrito en [Calidad de la documentación](/es/authoring/documentation-quality/).

## Si no se especifica un perfil

Si ni los metadatos, ni las reglas, ni `default_profile` asignan un perfil, Docara lo infiere de la ruta y del texto. Las reglas se aplican en este orden hasta encontrar la primera coincidencia:

| Indicio | Perfil |
| --- | --- |
| Archivo `index.md` en cualquier directorio | `landing` |
| Directorio o archivo llamado `tutorial`, `getting-started`, `quickstart` o `learn` | `tutorial` |
| Directorio o archivo llamado `how-to` o `howto` | `how_to` |
| Directorio o archivo llamado `reference`, `api` o `glossary` | `reference` |
| Directorio o archivo llamado `explanation`, `concepts` o `architecture` | `explanation` |
| Al menos tres pasos numerados | `how_to` |
| Tablas, listas y definiciones ocupan al menos el 60 % de las líneas de texto | `reference` |
| Cualquier otro caso | `article` |

El perfil inferido es una sugerencia. `docara validate page` muestra el motivo con `PAGE_PROFILE_INFERRED` y marca las partes ausentes como `advisory`. La compilación no las cuenta ni se detiene. Si la inferencia es correcta, añade `profile:` a los metadatos. Para desactivarla, añade `"infer_profiles": false` a `docara.authoring.json`.

Solo se infieren perfiles en proyectos con `docara.authoring.json`. Los sitios anteriores que carecen del archivo se compilan como antes.

## Crear una página de un tipo concreto

`docara scaffold page` crea una página del tipo solicitado, con metadatos, espacio para `description` y sus secciones correspondientes.

```bash
php vendor/bin/docara scaffold page --type=how_to --title="Cómo rotar las claves"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="Instalación"
```

Si se omite la dirección, la página se guarda en la carpeta de su tipo si existe (`getting-started/`, `how-to/`, `reference/` o `explanation/`) y el nombre de archivo se deriva del título. El texto de la plantilla se escribe en el idioma principal si es inglés o ruso, y en inglés para los demás idiomas. Se crea con `draft: true`: sustituye los textos de orientación y elimina esa línea para que la página aparezca en el sitio. Igual que para los componentes inteligentes, `--dry-run` solo prepara un plan.

## Instrucciones para asistentes de IA

`docara init` crea `AGENTS.md` en la raíz del proyecto. Muchos asistentes de programación lo leen. Describe el proyecto, los tipos de página, sus partes obligatorias, las reglas de redacción, el comando para crear páginas y las comprobaciones previas a la entrega. Puedes editarlo.

Si ya existe `AGENTS.md`, `init` lo conserva y escribe sus instrucciones en `docs/AGENTS.docara.md`. Añade un enlace a ese archivo desde tu propio `AGENTS.md`.

También puedes consultar el estándar mediante el campo `documentation_standard` de `docara capabilities --json` o la herramienta MCP `docara_authoring_standard`.

## Errores del archivo

| Código | Causa y solución |
| --- | --- |
| `AUTHORING_JSON_INVALID` | El JSON no es válido. Corrige la sintaxis. |
| `AUTHORING_SCHEMA_INVALID` | El contenido no es un objeto. Empieza con `{"schema": "docara.authoring.v1", ...}`. |
| `SCHEMA_VALIDATION_FAILED` | Hay un campo desconocido, un perfil incorrecto o una ruta `match` que empieza por `/` o incluye `..`. Contrasta el archivo con la tabla anterior. |
| `AUTHORING_FILE_UNSAFE` | El archivo es un enlace simbólico o duro. Sustitúyelo por un archivo normal. |
| `AUTHORING_RULE_CONFLICT` | Coinciden reglas con perfiles distintos. Acota las rutas de `match`. |
| `AUTHORING_PROFILE_UNKNOWN` | El perfil es desconocido. Usa uno de los seis perfiles admitidos. |

## Véase también

- [Plantillas de página](/es/authoring/page-templates/): secciones exactas para páginas de la misma clase
- [Metadatos de página](/es/authoring/markdown/#metadatos-de-la-página): clave `profile`
- [Plantillas de inicio y entorno](/es/start/templates/): estructura por tipo y `AGENTS.md`
- [Comandos de la CLI](/es/reference/cli/): `scaffold page` y `validate page`
- [Calidad de la documentación](/es/authoring/documentation-quality/): puntuación de 0 a 100 y material para revisión editorial
- [Vigencia de la documentación](/es/authoring/documentation-tracking/)
- [Esquemas JSON](/es/reference/schemas/): esquema `docara.authoring.v1`
- [Códigos de error](/es/reference/errors/)
