---
description: "Códigos de calidad de docara qa report sobre cobertura, vigencia, facilidad de localización, legibilidad, accesibilidad y enlaces. Causas y soluciones."
tags: [calidad, puntuación, errores]
---

# Errores de calidad de la documentación

Estos códigos proceden de [`docara qa report`](/es/authoring/documentation-quality/). Aparecen bajo cada página en `quality-report.json` y en «Fix first». Los hallazgos no detienen la compilación. Una advertencia («warning») indica una dificultad probable para el lector; un consejo («advice») sugiere revisar la página. Cada comprobación fallida resta 25 puntos por advertencia o 10 por consejo en el grupo correspondiente de esa página.

## Cobertura

| Código | Nivel | Causa y solución |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | A la página le falta un elemento requerido por su perfil, como los pasos numerados. Si se ha deducido el perfil, el nivel es «advice». **Cómo resolverlo:** Añade el elemento o elige el perfil correcto. Consulta los detalles con `docara validate page <ruta>`. |
| `QUALITY_TEMPLATE_MISMATCH` | warning | La página no sigue su plantilla de `docara.authoring.json`: falta una sección obligatoria, sobra una sección, el orden es incorrecto, falta un ejemplo interactivo o se ha editado a mano una sección generada. **Cómo resolverlo:** Ajusta las secciones a la plantilla, indica en `template_omit` las que omitas de forma intencionada o vuelve a ejecutar el generador de la sección. Consulta los detalles con `docara validate page <ruta>` y en [Plantillas de página](/es/authoring/page-templates/). |
| `QUALITY_DESCRIPTION_MISSING` | warning | Falta `description` tanto en el front matter como en `<page>.page.json`. La descripción que la compilación deduce del primer párrafo no cuenta. **Cómo resolverlo:** Escribe una frase que indique qué encontrará el lector en la página. |
| `QUALITY_DESCRIPTION_LENGTH` | advice | La descripción tiene menos de 40 o más de 160 caracteres. **Cómo resolverlo:** Escribe una frase dentro de ese intervalo. |
| `QUALITY_PAGE_STUB` | warning | La página tiene menos de 80 palabras fuera de los bloques de código. **Cómo resolverlo:** Completa la página, intégrala en otra o márcala con `draft: true`. |
| `QUALITY_PLACEHOLDER_LEFT` | warning | Quedan instrucciones de la plantilla de `docara scaffold page` en el contenido. Se ignoran los bloques de código. **Cómo resolverlo:** Sustituye las instrucciones por el contenido real. |
| `QUALITY_DRAFT_LINKED` | warning | La página enlaza con un borrador marcado `draft: true` y ausente del sitio. **Cómo resolverlo:** Publica el borrador o retira el enlace. |

## Vigencia

| Código | Nivel | Causa y solución |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | La fuente supervisada de la página ha cambiado desde la última revisión. Esta comprobación requiere el [seguimiento de la documentación](/es/authoring/documentation-tracking/). **Cómo resolverlo:** Actualiza la página y confirma la revisión mediante `docara documentation plan` y `apply`. |

## Facilidad de localización

| Código | Nivel | Causa y solución |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | Ningún menú del sitio lleva a esta página. **Cómo resolverlo:** Inclúyela en un menú o enlázala desde la página de su sección. |
| `QUALITY_NOT_IN_SEARCH` | advice | La búsqueda está activa, pero la página no figura en el índice. **Cómo resolverlo:** Retira `search.indexed: false` o, si es una página auxiliar, exclúyela de la evaluación con `quality.exclude`. |
| `QUALITY_ORPHAN_PAGE` | warning | No hay enlaces hacia esta página desde el texto de otras páginas. Los enlaces del menú no cuentan. El inicio de cada idioma está exento. **Cómo resolverlo:** Añade un enlace en una página que se lea antes. |
| `QUALITY_NO_RELATED_LINKS` | advice | El texto no incluye enlaces a otras páginas del sitio ni una sección de enlaces relacionados. **Cómo resolverlo:** Añade enlaces en el texto o una sección «Véase también». |
| `QUALITY_TOPIC_UNCLEAR` | advice | La página no tiene etiquetas y ni la descripción ni el primer párrafo contienen palabras del título de al menos cuatro letras, ni siquiera con otra flexión. **Cómo resolverlo:** Añade `tags` o menciona el tema del título en la descripción. |

## Legibilidad

| Código | Nivel | Causa y solución |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | Las frases superan las 20 palabras de media. El código en línea cuenta como una palabra. Se excluyen las tablas y los párrafos que enumeran nombres en código, como las listas de iconos. **Cómo resolverlo:** Divide las frases largas y expresa una idea por frase. |
| `QUALITY_SENTENCE_TOO_LONG` | advice | Una frase supera las 40 palabras. Se excluyen las tablas y las listas de nombres en código. **Cómo resolverlo:** Divídela en dos o tres frases. |
| `QUALITY_PAGE_TOO_LONG` | advice | La página supera las 2500 palabras fuera de los bloques de código. **Cómo resolverlo:** Divídela por tareas o temas. |
| `QUALITY_NO_SUBHEADINGS` | advice | La página contiene más de 600 palabras y ninguna sección `##`. **Cómo resolverlo:** Añade secciones que permitan recorrer el contenido de un vistazo. |
| `QUALITY_HEADING_TOO_DEEP` | advice | Hay encabezados de nivel 5 o 6. **Cómo resolverlo:** Limita la jerarquía a cuatro niveles o divide la página. |
| `QUALITY_LATIN_HEAVY` | advice | En una página de un idioma que no utiliza el alfabeto latino, más del 25 % de las palabras fuera del código están escritas en caracteres latinos. **Cómo resolverlo:** Traduce o explica los términos y marca como código los nombres de archivos, campos y comandos. |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | Tres o más términos ingleses aparecen al menos dos veces en el texto sin figurar en el glosario. No cuentan palabras corrientes como source, output o title. La comprobación requiere que el sitio disponga de glosario. **Cómo resolverlo:** Explica los términos en el glosario o utiliza expresiones más claras. |

## Accesibilidad

| Código | Nivel | Causa y solución |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | Una imagen carece de texto alternativo. **Cómo resolverlo:** Describe su contenido, por ejemplo, `![Diagrama de compilación](scheme.png)`. |
| `QUALITY_LINK_TEXT_GENERIC` | warning | El texto de un enlace está vacío o no indica el destino, por ejemplo, «aquí», «más información» o «click here». **Cómo resolverlo:** Nombra el destino: `[Publicar el sitio](/es/build/publish/)`. |
| `QUALITY_HEADING_ORDER` | warning | La página no comienza con un único encabezado `#` o contiene varios encabezados de ese nivel. **Cómo resolverlo:** Deja un único `#` al principio. |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | La jerarquía de encabezados se salta un nivel, por ejemplo, pasa de `##` a `####`. **Cómo resolverlo:** Baja solo un nivel cada vez. |
| `QUALITY_TABLE_HEADER_MISSING` | warning | Una tabla carece de encabezados. **Cómo resolverlo:** Incluye los nombres de las columnas en la primera fila. |
| `QUALITY_LANG_MISSING` | warning | El HTML generado carece del atributo `lang` o su valor difiere del idioma de la página. **Cómo resolverlo:** Comprueba el idioma en `docara.json`. La compilación lo utiliza para generar `lang`. |

## Enlaces

| Código | Nivel | Causa y solución |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | Un enlace del texto apunta a una página o archivo ausente de la compilación o fuera del sitio. **Cómo resolverlo:** Corrige la dirección o restaura la página. |
| `QUALITY_ANCHOR_MISSING` | warning | El fragmento `#…` no existe en la página de destino. **Cómo resolverlo:** Enlaza con un encabezado existente. Cambiar el nombre de un encabezado cambia su fragmento. |

## Errores del propio comando

| Código | Causa y solución |
| --- | --- |
| `QUALITY_BUILD_MISSING` | No hay una compilación completa para verificar: falta `page-metadata.json` en `build_<env>/_docara/`. **Cómo resolverlo:** Ejecuta `docara build <env>` sin `--page` y vuelve a generar el informe con el mismo `--env`. |
| `QUALITY_ENVIRONMENT_INVALID` | El nombre del entorno de `--env` contiene caracteres no permitidos. **Cómo resolverlo:** Utiliza letras, dígitos, `_` y `-`, igual que en `docara build`. |
| `QUALITY_MIN_SCORE_INVALID` | El parámetro `--min-score` no es un entero entre 0 y 100. **Cómo resolverlo:** Indica un entero, por ejemplo, `--min-score=80`. |
| `QUALITY_TOP_INVALID` | El parámetro `--top` no es un entero. **Cómo resolverlo:** Indica un entero, por ejemplo, `--top=15`. |
| `QUALITY_OUTPUT_UNSAFE` | Hay un enlace simbólico o un tipo de entrada incorrecto en el directorio `build_<env>.docara` o en la ruta del informe, o ha fallado la escritura. **Cómo resolverlo:** Retira el enlace y vuelve a compilar. |
| `QUALITY_SCORE_BELOW_MINIMUM` | En modo estricto, la puntuación es inferior a `--min-score` o a `quality.min_score`. El código de salida es 1. **Cómo resolverlo:** Corrige los elementos de «Fix first» o reduce el umbral. |

## Véase también

- [Calidad de la documentación](/es/authoring/documentation-quality/): cómo se calcula la puntuación.
- [Perfiles de página](/es/authoring/page-profiles/).
- [Códigos de error](/es/reference/errors/)
