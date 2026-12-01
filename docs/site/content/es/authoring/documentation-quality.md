---
description: Cómo calcula docara qa report la puntuación de calidad de 0 a 100, qué comprueba y cómo usar el modo estricto en CI y la revisión de contenido.
tags: [quality, score, check, report, ci, ai]
profile: reference
---

# Calidad de la documentación

`docara qa report` comprueba el sitio compilado y puntúa la documentación de 0 a 100. Indica qué páginas requieren atención y qué conviene corregir primero. `docara qa review-packet` prepara las preguntas que requieren criterio editorial: si el contenido es correcto y comprensible y si permite realizar la tarea. Puede responderlas una persona o un asistente de IA.

Ambos comandos funcionan sin conexión y no modifican las páginas. Docara no llama a servicios de IA. Para el mismo sitio la puntuación siempre es la misma.

## Cómo ejecutarlo

Compila el sitio y genera el informe para esa misma compilación:

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| Opción | Función |
| --- | --- |
| `--env` | Compilación que se revisa: `build_<env>/`. La predeterminada es `local`, como en `docara build`. |
| `--top` | Número de resultados en la lista de correcciones prioritarias. El valor predeterminado es 10. |
| `--html` | Guarda también una página HTML con el informe. |
| `--min-score` | Modo estricto: el comando falla por debajo de la puntuación indicada. |
| `--json` | Muestra el resultado como JSON. |

Los informes se guardan junto a la compilación: `build_production.docara/quality-report.json` y, con `--html`, `build_production.docara/quality-report.html`. No se incorporan al sitio publicado.

Ejemplo de salida:

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /es/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

Si el proyecto contiene `docara.authoring.json`, al acabar la compilación `docara build` imprime una línea con la puntuación:

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

Sin ese archivo, la salida no cambia. La puntuación nunca detiene la propia compilación.

## Qué se comprueba

Las comprobaciones se dividen en seis grupos. Cada una tiene un código estable, un nivel y una recomendación. Una advertencia (`warning`) indica un probable obstáculo para el lector; un consejo (`advice`) señala un punto que conviene revisar.

| Grupo | Comprobaciones |
| --- | --- |
| Integridad | La página contiene lo que exige su perfil. Su `description` tiene entre 40 y 160 caracteres. El texto tiene al menos 80 palabras. No quedan indicaciones de `scaffold page` ni enlaces a borradores. |
| Vigencia | Las fuentes rastreadas no han cambiado desde la última revisión. Solo se aplica si está activado el [seguimiento de documentación](/es/authoring/documentation-tracking/). |
| Facilidad de localización | La página aparece en el menú y en la búsqueda y recibe enlaces desde otras páginas. Enlaza a otras páginas o tiene una sección de lecturas relacionadas. Tiene etiquetas, o una palabra del título aparece también en la descripción o en el primer párrafo. |
| Legibilidad | La media no supera 20 palabras por frase y ninguna frase supera 40. La página tiene como máximo 2500 palabras y, si supera las 600, incluye secciones `##`. No se usan encabezados de nivel 5 o 6. En idiomas de escritura no latina, como máximo el 25 % de las palabras están en caracteres latinos. El glosario explica los términos en inglés. |
| Accesibilidad | Las imágenes tienen texto alternativo (`alt`). Los enlaces explican su destino, en lugar de usar “aquí”. La página empieza por un único título `#`, los encabezados siguen su jerarquía, las tablas tienen cabecera y la página declara su idioma. |
| Enlaces | Los enlaces apuntan a páginas y archivos existentes en la compilación, y los destinos contienen las anclas `#…` indicadas. |

Consulta los códigos, causas y soluciones en [Errores de calidad de la documentación](/es/reference/errors/quality/).

El cómputo de palabras excluye bloques de código, ejemplos interactivos y botones. La proporción de caracteres latinos solo se calcula para idiomas con otra escritura, como el ruso, el ucraniano o el chino. Docara reconoce `glossary.md` y dos nombres rusos que significan “glosario” y “diccionario”. Para usar otro nombre, indica su dirección en `quality.glossary`. Se considera término una palabra en minúsculas y caracteres latinos que aparece al menos dos veces. Se excluyen nombres propios como Docara, siglas como JSON y palabras inglesas habituales como source, output o title. El singular y el plural cuentan como un solo término: asset también cubre assets.

Se considera que la página enuncia su tema si al menos una palabra del título de cuatro letras o más aparece en cualquier forma en la descripción o el primer párrafo. Por ejemplo, “Update errors” coincide con “error codes”. Se comparan por separado las partes de palabras compuestas con guion. Si ninguna palabra del título supera tres letras, como en “API”, no se aplica la comprobación.

Las páginas con `noindex` quedan fuera de la puntuación porque el sitio las excluye intencionadamente de los buscadores.

## Cálculo de la puntuación

La fórmula es la misma para todos los sitios:

1. Cada grupo empieza con 100 puntos por página. Una advertencia resta 25 puntos y un consejo, 10. Cada comprobación descuenta solo una vez, aunque el problema se repita en la página. El mínimo por grupo es 0.
2. La puntuación de la página es la media ponderada: integridad 25, vigencia 10, facilidad de localización 20, legibilidad 15, accesibilidad 15 y enlaces 15. Si un grupo no procede, por ejemplo vigencia sin seguimiento, se omite y se mantiene la proporción entre los pesos restantes.
3. Las puntuaciones de cada grupo para todo el sitio y del sitio completo son medias aritméticas de las páginas.

Ejemplo: si falta la descripción (advertencia de integridad) y el tema es ambiguo (consejo de localización), la integridad queda en 75 y la localización en 90. Los demás grupos conservan 100. Sin seguimiento, los pesos suman 90 y la puntuación es (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91.

Una página requiere atención si no supera al menos una comprobación de nivel `warning`.

## Qué corregir primero

Para cada problema, el informe calcula cuántos puntos ganaría el sitio si se corrigiera únicamente ese problema. La lista “Fix first” se ordena por ese valor. En caso de empate tienen prioridad las advertencias y después las páginas con más enlaces entrantes.

La sección “Biggest gains by check” indica el aumento que se lograría al corregir el mismo problema en todas las páginas afectadas. Es útil para organizar una revisión amplia.

## Modo estricto en CI

Por defecto, el informe solo aconseja. Para que una puntuación baja interrumpa la comprobación de CI, define un mínimo:

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

También se puede fijar una sola vez en `docara.authoring.json`:

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/es/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| Campo | Función |
| --- | --- |
| `quality.min_score` | Puntuación mínima entre 0 y 100. Por debajo del mínimo, `qa report` sale con código 1 y `QUALITY_SCORE_BELOW_MINIMUM`. La opción `--min-score` tiene prioridad. |
| `quality.glossary` | Dirección del glosario. Indícala si su nombre de archivo no es uno de los predeterminados. |
| `quality.exclude` | Páginas excluidas de la puntuación, como ejemplos internos. Las rutas son relativas a la carpeta del idioma. Como en `rules`, `*` representa parte de un nombre y `**` un número cualquiera de carpetas. |

## Revisión de contenido

Para valorar la exactitud de una página hace falta criterio editorial. `docara qa review-packet` prepara un conjunto de preguntas para una persona o un asistente de IA:

```bash
php vendor/bin/docara qa review-packet /es/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

Si indicas una dirección se revisa una página; si la omites, todo el sitio. En `build_production.docara/review-packets/` se guardan JSON para herramientas y Markdown para lectura. El paquete contiene:

- Cuatro preguntas sobre cada página: si los hechos son correctos según las fuentes, si se entienden, si resuelven la tarea y si funcionan los ejemplos.
- Preguntas propias del perfil, por ejemplo, en una guía práctica, si todos los requisitos previos se explican antes del primer paso.
- El texto, el perfil, el público de `audiences` y las fuentes rastreadas de cada página.
- Los problemas detectados en el último `qa report`.
- El formato de respuesta: pregunta, veredicto (`pass`, `fail` o `unsure`), cita y corrección.

El archivo `AGENTS.md` creado por `docara init` pide a los asistentes de IA que ejecuten `qa report` y `qa review-packet` para cada página modificada. Las mismas operaciones están disponibles mediante las herramientas MCP `docara_qa_report` y `docara_qa_review_packet`.

## Aspectos que quedan fuera del informe

- Enlaces externos: la comprobación funciona sin conexión.
- Exactitud de los hechos y ejemplos: se evalúa en la revisión de contenido.
- Estilo y diseño: se verifican en el navegador con `docara qa smart`, `region` y `layout`; consulta los [comandos de la CLI](/es/reference/cli/#qa).

## Véase también

- [Perfiles de página](/es/authoring/page-profiles/): partes obligatorias de cada tipo
- [Vigencia de la documentación](/es/authoring/documentation-tracking/): fuentes del grupo de vigencia
- [Errores de calidad de la documentación](/es/reference/errors/quality/): todos los códigos
- [Comandos de la CLI](/es/reference/cli/#qa): opciones de `qa report` y `qa review-packet`
- [Verificar la compilación](/es/build/verify/)
