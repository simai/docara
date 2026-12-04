---
description: "Causas y soluciones de errores en menús, regiones de diseño, composición de la estructura del sitio, componentes del proyecto, diseños de design/ y recetas de composición."
tags: [error, diseño, regiones, smart, design, receta, vinculación]
---

# Errores de presentación y extensiones

Estos errores afectan a la estructura de la página: menú, regiones de diseño, secciones personalizadas, componentes de `smart/`, diseños y secciones de `design/`, y recetas de composición. Consulta [Regiones del diseño](/es/settings/layout-and-regions/) y [Composición de la interfaz](/es/development/composition/).

## Menú y diseño

| Código | Causa y solución |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | El menú tiene más de cuatro niveles. **Cómo resolverlo:** Sube las páginas que sobrepasen el cuarto nivel o combina secciones. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | El valor de `layout.container.max` no es un entero entre 1 y 8. **Cómo resolverlo:** Elige un entero de 1 a 8. El valor `7` es adecuado para la mayoría de los sitios. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | El valor de `layout.content.gap` no es un entero entre 0 y 8. **Cómo resolverlo:** Utiliza `0` para un artículo convencional o un valor de hasta 8 para una página de presentación. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | Se ha desactivado la región principal `main`. **Cómo resolverlo:** Retira `layout.regions.main.enabled: false`. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | El diseño indicado en `layout.key` no está registrado. **Cómo resolverlo:** Utiliza `docara.docs` o un diseño del proyecto incluido en `design/layouts/`. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | Se ha definido un logotipo oscuro sin logotipo principal o se ha elegido el modo `logo` sin archivo de logotipo. **Cómo resolverlo:** Indica el logotipo principal en la sección `brand`. |

## Composición personalizada de una región

Las regiones se componen de secciones y bloques mediante `layout.regions.<region>.sections`.

| Código | Causa y solución |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | La región declarada en `layout.regions` no existe en el diseño. **Cómo resolverlo:** Utiliza `header`, `sidebar`, `main`, `outline` o `footer`. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | La descripción de la región, sección o bloque no es un objeto, carece de `id` o `section`, o contiene un campo desconocido. **Cómo resolverlo:** Compárala con el ejemplo de [Composición personalizada de una región](/es/settings/layout-and-regions/#composición-personalizada). |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | Una región contiene más de 8 secciones o una sección contiene más de 12 bloques. **Cómo resolverlo:** Combina o retira los elementos que sobren. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | Dos elementos tienen el mismo `id`. **Cómo resolverlo:** Asigna un `id` distinto a cada sección y bloque. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | El contenido de la página ya ocupa la región `main`, que no admite una lista de secciones. **Cómo resolverlo:** Elimina `sections` de `main`. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | La sección no es compatible con esa región. **Cómo resolverlo:** Consulta la región admitida en `docara atlas --json` y mueve allí la sección. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | La sección o el espacio no admite el bloque, o los datos del bloque no corresponden a su tipo. **Cómo resolverlo:** Utiliza `shell.element` o `shell.smart` y comprueba los campos con el ejemplo. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | La definición de `shell.element` asigna `href` a un elemento que no es un enlace, apunta fuera del sitio o deja vacía la etiqueta accesible. **Cómo resolverlo:** Asigna `href` solo al elemento `a`, escribe una ruta desde la raíz del sitio y completa la etiqueta. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | El bloque `shell.set-passport` está mal definido, aparece fuera del pie de página o identifica un paquete que no figura como conjunto de componentes en `simai-framework.lock.json`. Es posible también que `set.json` sea ilegible o no contenga un nombre. **Cómo resolverlo:** Coloca el bloque en `footer`, indica en `package` el nombre del conjunto según el archivo de bloqueo y en `history` la dirección desde la raíz del sitio. Si el error está en `set.json`, vuelve a incorporar el paquete del conjunto. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | La clase de `utilities` no está disponible en la versión fijada de SIMAI Framework. **Cómo resolverlo:** Consulta las clases en la [referencia de utilidades de SIMAI Framework](https://ui.simai.io/). |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | En la configuración de `layout` hay un campo cuyo nombre sugiere una plantilla o código (`template`, `html`, `script`, `style`, `php`, `path` o similares) o un valor con `<script`, `<style`, `<?php` o `javascript:`. La configuración solo permite seleccionar piezas registradas. **Cómo resolverlo:** Retira el campo y define el marcado personalizado como una sección en `design/`. |

## Vinculaciones de datos de la estructura del sitio

| Código | Causa y solución |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | La vinculación indicada en `bind` es desconocida o incompatible con esta región. **Cómo resolverlo:** Consulta las vinculaciones de la región en `docara atlas --json`. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | La vinculación no puede proporcionar datos a este componente o vista. **Cómo resolverlo:** Selecciona el componente y la vista que figuran en la vinculación. |
| `BINDING_OWNED_PROP_COLLISION` | Un parámetro que debe rellenar la vinculación también se ha indicado manualmente. **Cómo resolverlo:** Elimínalo de `props`. |

## Componentes del proyecto

Los componentes del proyecto se guardan en `smart/<nombre>/`. Puedes generarlos con `docara scaffold smart <nombre> --dry-run`.

| Código | Causa y solución |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | Los espacios de nombres `ui` y `docara` están reservados a los componentes integrados. **Cómo resolverlo:** Elige otro valor para `smart.namespace`, por ejemplo, `project`. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | El nombre del componente no empieza por el espacio de nombres del proyecto o coincide con el de otro propietario. **Cómo resolverlo:** Nombra el directorio `smart/<espacio>.<nombre>/`, por ejemplo, `smart/project.notice/`. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | El archivo `manifest.json` o el archivo de la vista contienen JSON no válido o carecen de campos, como el ejemplo de parámetros para Atlas. **Cómo resolverlo:** Ejecuta `docara validate smart <nombre>` y corrige el campo indicado. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | El directorio `template/` del componente carece de plantillas `.php` o `.blade.php`. **Cómo resolverlo:** Añade una plantilla, por ejemplo, `template/default.php`. |
| `SMART_PROVIDER_ASSET_INVALID` | En el grupo `assets` de `manifest.json`, la ruta a un estilo o script no es una cadena o el archivo no existe. **Cómo resolverlo:** Coloca el archivo en el directorio del componente e indica la ruta como cadena. |
| `SMART_PROVIDER_ALIASES_INVALID` | Los alias de `extensions.docara.aliases` tienen un formato incorrecto. **Cómo resolverlo:** Usa un objeto como `{"otro.nombre": "motivo"}` y explica el motivo sin dejar la cadena vacía. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | Hay un enlace simbólico en el directorio del componente o la ruta sale de `smart/`. **Cómo resolverlo:** Sustituye los enlaces por archivos normales. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Una página o un comando identifica un componente inexistente. Suele haber un error en el nombre que sigue a `:::`. **Cómo resolverlo:** Consulta el nombre en `docara list smart`. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | El ajuste predefinido del componente compuesto no existe o su valor no es una cadena. **Cómo resolverlo:** Consulta el nombre del ajuste en `docara inspect smart <nombre> --json`. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | Los parámetros del componente compuesto difieren de su descripción o la descripción está dañada. **Cómo resolverlo:** Contrasta los parámetros con `docara inspect smart <nombre> --json`. |

## Diseños y secciones del proyecto

Los diseños, vistas, secciones y bloques personalizados se guardan, respectivamente, en `design/layouts/`, `design/views/`, `design/sections/` y `design/blocks/`.

| Código | Causa y solución |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | Los espacios de nombres `docara`, `content`, `shell` y `ui` están reservados. **Cómo resolverlo:** Utiliza el espacio de nombres del proyecto. |
| `DESIGN_ARTIFACT_JSON_INVALID` | Un archivo de `design/` contiene JSON no válido. **Cómo resolverlo:** Corrige la sintaxis. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | El nombre del archivo o su `id` no es válido. **Cómo resolverlo:** Nombra las vistas siguiendo el patrón `layout.<espacio>.<nombre>` o `section.<espacio>.<nombre>`. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | La descripción utiliza el espacio de nombres de otro propietario. **Cómo resolverlo:** Utiliza el espacio de nombres del proyecto. |
| `DESIGN_ARTIFACT_DUPLICATE` | Dos descripciones comparten el mismo `id`. **Cómo resolverlo:** Cambia el nombre de una de ellas. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | Falta `design/` o uno de sus subdirectorios, hay un enlace en su lugar o un archivo está en el subdirectorio equivocado. **Cómo resolverlo:** Coloca los archivos en directorios normales: `design/layouts`, `views`, `sections` o `blocks`, según corresponda. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | No se ha declarado ningún diseño predeterminado o hay varios. **Cómo resolverlo:** Declara exactamente uno. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | El diseño apunta a una vista inexistente, la vista omite regiones del diseño o incluye una más de una vez. **Cómo resolverlo:** Incluye cada región del diseño exactamente una vez en la vista. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | La sección apunta a una vista o bloque inexistente, sus espacios no corresponden a los de la vista o es incompatible con la región indicada. **Cómo resolverlo:** Compruébala con `docara validate section <id>`. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | El árbol de la vista utiliza una etiqueta o atributo no permitido, tiene una estructura incorrecta o inserta dos veces el mismo espacio. **Cómo resolverlo:** Usa las etiquetas y atributos admitidos que muestra `docara schema view --json`. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | La descripción indicada no está registrada. **Cómo resolverlo:** Consulta el `id` con `docara list layout`, `view`, `section` o `block`. |

## Recetas de composición

Una receta de composición, indicada en el campo `composition_recipe` de los metadatos de página, construye la página a partir de elementos existentes.

| Código | Causa y solución |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | Una página con receta contiene texto propio. **Cómo resolverlo:** Traslada el texto visible a las fuentes de la receta. Conserva en el archivo de página únicamente los metadatos delimitados por `---`. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | La receta ha modificado un plan de página que debía reproducir fielmente o la descripción de la página está incompleta. **Cómo resolverlo:** Ejecuta una compilación completa. Si el error se repite, comunícalo. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | Otra compilación está procesando la misma receta. **Cómo resolverlo:** Espera a que termine y vuelve a intentarlo. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | El resultado guardado de la receta está dañado, se ha editado a mano o no se ha podido escribir. **Cómo resolverlo:** Retira el directorio `.docara/composition-recipe/` de la raíz del proyecto y ejecuta una compilación completa. |

## Véase también

- [Regiones del diseño](/es/settings/layout-and-regions/)
- [Composición de la interfaz](/es/development/composition/)
- [Componentes Smart](/es/development/smart-components/)
- [Códigos de error](/es/reference/errors/)
