---
description: "Indicadores de verify-static para enlaces y fragmentos rotos, identificadores duplicados, búsqueda, idiomas, redirecciones y archivos de compilación. Causas y soluciones."
---

# Indicadores de verificación de la compilación

El comando `docara verify-static` comprueba la compilación terminada y presenta un informe JSON. Cada problema es una entrada en la lista `broken`:

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page`: página con el error o `@build` si afecta a toda la compilación;
- `reference`: enlace de la página o indicador de verificación que empieza por `@`;
- `target`: destino del enlace, indicador o explicación.

Si la entrada carece de un indicador `@`, se trata de un enlace roto. Falta el archivo que indica `target`. Corrige el enlace en el Markdown original y vuelve a compilar el sitio. Consulta [Verificar el resultado](/es/build/verify/).

Muchos indicadores aparecen porque se ha modificado el directorio de salida después de ejecutar `docara build` o porque se compiló con otra versión de Docara. Vuelve a compilar con la misma versión y evita editar los archivos en `build_*`.

## Enlaces y fragmentos

Estos errores suelen corregirse en el Markdown.

| Indicador | Causa y cómo resolverlo |
| --- | --- |
| `@missing-fragment` | El enlace apunta a un fragmento `#...` inexistente. El nombre aparece después de los dos puntos. **Cómo resolverlo:** Comprueba el `id` del encabezado en la página compilada y corrige el enlace. El fragmento cambia cuando cambia el texto del encabezado. |
| `@duplicate-html-id` | Dos elementos de la página tienen el mismo `id`, normalmente por encabezados idénticos. **Cómo resolverlo:** Cambia el nombre de uno de los encabezados. |
| `@unsafe-fragment-encoding` | La codificación del fragmento no es válida: hay secuencias `%XX` incorrectas o la codificación no es UTF-8. **Cómo resolverlo:** Escribe el fragmento como texto normal o corrige la codificación. |
| `@unsafe-percent-encoding` | La ruta del enlace contiene secuencias `%XX` incorrectas. **Cómo resolverlo:** Corrige la ruta en el enlace. |
| `@unsafe-decoded-path-segment` | Al decodificarse, la ruta contiene `/`, `\` o `..`. **Cómo resolverlo:** Utiliza una ruta normal sin separadores codificados. |
| `@outside-root` | El enlace relativo sale de la raíz del sitio mediante `../`. **Cómo resolverlo:** Utiliza una ruta que parta de la raíz, como `/seccion/pagina/`. |
| `@outside-deployment-base` | El enlace de raíz `/...` queda fuera de `base_url`. **Cómo resolverlo:** Comprueba `base_url` o utiliza una ruta dentro del sitio. |
| `@html-fragment-inventory` | No se ha podido analizar la página para recopilar sus `id`. **Cómo resolverlo:** Vuelve a compilar el sitio. Si se repite el error, comunícalo. |
| `@unreadable` | No se puede leer un archivo HTML de la compilación. **Cómo resolverlo:** Comprueba los permisos de los archivos y vuelve a compilar. |

## Contenido de la compilación

| Indicador | Causa y cómo resolverlo |
| --- | --- |
| `@unsafe-artifact-entry` | La compilación contiene un enlace simbólico, un enlace físico o un archivo especial. **Cómo resolverlo:** Retíralos de `assets/` y del contenido y vuelve a compilar. |
| `@build-receipts-in-output` | El directorio publicado contiene el directorio auxiliar `.docara/`. Debe situarse junto a la compilación. **Cómo resolverlo:** Vuelve a compilar sin copiar `.docara/` en el directorio publicado. |
| `@html-base-element` | La página contiene una etiqueta `<base>`. **Cómo resolverlo:** Retírala. Docara construye los enlaces sin `<base>`. |
| `@page-build-identity` | Los metadatos de idioma o versión de documentación no coinciden con el plan de compilación. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `@resolved-page-plans` | El plan de las páginas compiladas no existe o está dañado. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `@standalone-examples` | Los archivos de los ejemplos aislados no coinciden con la descripción de la compilación. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `@discovery-files` | `sitemap.xml`, `robots.txt` o `llms.txt` difieren del resultado esperado, o un enlace de `llms.txt` apunta a un archivo inexistente. **Cómo resolverlo:** Vuelve a compilar. Si otro script genera archivos incluidos en `discovery.llms_links`, ejecútalo antes de la verificación. |

## Búsqueda, idiomas y redirecciones

| Indicador | Causa y cómo resolverlo |
| --- | --- |
| `@search-artifacts-missing` | La búsqueda está activa, pero faltan sus archivos en `_docara/`. **Cómo resolverlo:** Vuelve a compilar. |
| `@search-artifacts-unexpected` | La búsqueda está desactivada, pero quedan archivos de búsqueda o enlaces a ellos. **Cómo resolverlo:** Compila de nuevo en un directorio limpio. |
| `@search-index-contract` | El índice de búsqueda no coincide con las páginas compiladas. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `@locale-route-contract` | Las redirecciones entre idiomas no coinciden con `locale_routing`. **Cómo resolverlo:** Ejecuta una compilación completa. |
| `@redirect-contract` | Las páginas de redirección no coinciden con `redirects.json`. **Cómo resolverlo:** Ejecuta una compilación completa. |

## SIMAI Framework y catálogo de componentes

| Indicador | Causa y cómo resolverlo |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | Los archivos de SIMAI Framework en `_docara/` no coinciden con los fijados en `simai-framework.lock.json`. **Cómo resolverlo:** Vuelve a compilar sin modificar los archivos de `_docara/`. |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | Se han modificado los estilos de presentación o el tema después de compilar. **Cómo resolverlo:** Vuelve a compilar. |
| `@framework-preload-order`, `@framework-preload-contract` | El orden de precarga de los archivos de SIMAI Framework difiere del esperado. **Cómo resolverlo:** Vuelve a compilar. |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | El catálogo de componentes o la referencia de esquemas del sitio no coincide con el paquete de Docara. **Cómo resolverlo:** Compila con la misma versión de Docara instalada en el proyecto. |

## Código de error en lugar de indicador

| Código | Causa y cómo resolverlo |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | El directorio elegido es una vista previa. **Cómo resolverlo:** Genera la compilación de publicación con `docara build production` y verifica `build_production`. |
