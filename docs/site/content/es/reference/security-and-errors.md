---
description: "Seguridad de la compilación. Consulta qué rutas, archivos y datos rechaza Docara, por qué se interrumpe la compilación y dónde encontrar los códigos de error."
---

# Seguridad

La compilación de Docara se detiene ante cualquier duda (fail closed). Si el JSON no es válido, un componente recibe un parámetro desconocido o una ruta lleva a un destino inseguro, Docara interrumpe el proceso.

Si solo conoces el síntoma, empieza por [Solución de problemas](/es/troubleshooting/). Aquí se detallan los límites y los códigos de error.

## Límites básicos

- Todas las rutas de la configuración son relativas y permanecen dentro de la raíz del sitio.
- Docara rechaza los enlaces simbólicos en lugar de la raíz, del directorio de contenido, del archivo de bloqueo o del directorio de salida.
- Docara elimina el HTML sin procesar y prohíbe los enlaces inseguros.
- Los nombres `_docara` y `.docara` están reservados.
- Docara comprueba que dos páginas no compartan dirección antes de limpiar la compilación anterior.
- Las redirecciones solo admiten direcciones internas en `source` y `target`, sin parámetros de consulta ni fragmentos. Antes de limpiar la compilación anterior, Docara rechaza las colisiones, las redirecciones al mismo origen, las cadenas, los ciclos y los destinos inexistentes.
- Cada página debe estar en el `content_root` de exactamente un idioma declarado y su etiqueta de idioma debe figurar en `locales`.
- Los valores simples de los parámetros de componentes se escapan al generar el HTML.
- Antes de limpiar el directorio de salida, Docara valida el índice de búsqueda contra el esquema. La búsqueda del navegador solo admite direcciones del mismo sitio dentro de `base_url` y muestra los resultados como texto, sin interpretarlos como HTML.
- Tanto el HTML de la página como el JSON de búsqueda siguen siendo públicos si activas `navigation.hidden` o usas `search.indexed: false`. Mantén los secretos fuera de los archivos fuente y del sitio compilado.
- Docara verifica los enlaces a fragmentos junto con los archivos. Si hay un `id` de HTML duplicado, un fragmento inexistente o una codificación porcentual incorrecta, falla la verificación de la compilación.

## Elementos prohibidos en el proyecto y la configuración

Docara admite identificadores y datos, pero no ejecuta manejadores proporcionados por el proyecto. La compilación se detiene si detecta:

- una ruta que sale de la raíz mediante `..`, una ruta absoluta o la inclusión de un archivo externo a los directorios permitidos;
- un enlace simbólico o físico que sale de los directorios permitidos, o nombres cuya única diferencia son las mayúsculas y minúsculas;
- un nombre de clase, una función de devolución de llamada, una plantilla PHP o una ruta del sistema de archivos en el Markdown o la configuración;
- HTML o CSS sin procesar, o contenido externo incrustado fuera de la lista explícita de orígenes permitidos o del marco aislado;
- dos propietarios del mismo espacio de nombres o archivo, o la sustitución implícita de un componente de un paquete;
- que los comandos `scaffold`, `qa` o `preview` escriban en archivos del paquete, en el archivo de bloqueo o en directorios generados o externos;
- un plan de cambios obsoleto o cuyo hash no coincida.

En caso de error, no se modifica ningún byte fuera de la raíz del proyecto que se ha verificado. Los mensajes indican la ruta relativa, el puntero al campo y la ubicación en el archivo. Omiten los secretos y las rutas absolutas de tu equipo.

## Límites de la documentación

La documentación describe el proceso local verificado. No garantiza la compatibilidad con todos los componentes de SIMAI Framework, el funcionamiento completamente sin conexión ni la búsqueda inteligente.

## Códigos de error

La [referencia de códigos de error](/es/reference/errors/) recoge la causa y la solución de cada error:

- [Páginas y Markdown](/es/reference/errors/content/): front matter, bloques, componentes, enlaces e imágenes.
- [Configuración del sitio](/es/reference/errors/site/): redirecciones, idiomas, `lang.json`, búsqueda, efectos y página 404.
- [Actualizar Docara](/es/reference/errors/upgrade/).
- [Verificar la compilación](/es/reference/errors/verify-static/): diagnósticos de `verify-static`, como `@missing-fragment` y `@duplicate-html-id`.

El código exacto facilita el diagnóstico. Corrige el archivo fuente, vuelve a compilar y [verifica el resultado](/es/build/verify/). Evita editar a mano el directorio `build_*`.
