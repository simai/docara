---
title: SDK para desarrolladores y agentes de IA
description: Cómo buscar, crear, validar y previsualizar componentes y diseños de proyecto con los comandos de Docara, manualmente o con un agente de IA.
tags: [development, sdk, smart, design, mcp, ai, safety]
---

# SDK para desarrolladores y agentes de IA

El SDK reúne comandos que permiten añadir componentes o diseños propios a un proyecto sin modificar Docara. Las comprobaciones y las vistas previas usan los mismos registros y el mismo constructor de páginas que la compilación normal. Lo que supera la validación del SDK también puede compilarse en el sitio.

## Recorrido rápido

Ejecuta los comandos desde la raíz del proyecto:

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/es/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/es/project-demos/ --json
```

Un agente de IA debe empezar por `capabilities`. El comando describe las operaciones, parámetros y esquemas disponibles en la versión instalada de Docara. El agente debe trabajar con esa información y evitar suposiciones basadas en otros proyectos o versiones posteriores.

El tutorial [Tu primer componente de proyecto](/es/start/first-component/) explica cada paso con un ejemplo.

## Paso a paso

La interfaz de línea de comandos, la salida `--json` y el servidor MCP opcional usan los mismos servicios de Docara y aplican las mismas reglas de validación.

### 1. Consultar los recursos disponibles

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

Estos comandos son de solo lectura. La respuesta indica la operación, el objeto, el código de resultado, el responsable, la ruta del archivo y la ubicación de la que procede el valor, además de una recomendación.

### 2. Preparar el plan y previsualizar el resultado

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/es/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/es/project-demos/ --json
```

`--dry-run` muestra las rutas y el contenido de los archivos que se crearían, las huellas de los archivos actuales y el identificador `plan_id`, sin escribir nada. La vista previa genera un fragmento con el mismo código que la compilación, pero en un directorio independiente, fuera del sitio publicado.

Para obtener el identificador del plan desde un script, usa `--json`:

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. Aplicar el plan

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

Solo se aplica el plan de la simulación. Antes de escribir, Docara vuelve a comprobar las huellas. El comando se detiene sin realizar cambios si:

- La configuración o los archivos han cambiado desde la simulación.
- Un archivo ya existe, incluso si el nombre se distingue solo por mayúsculas o minúsculas.
- Una ruta sale del directorio del proyecto mediante `..` o un enlace.
- La escritura afecta a los archivos de Docara, al archivo de bloqueo, a la salida de la compilación o a un directorio ajeno al proyecto.

### Si se rechaza una operación

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

Corrige la causa en los archivos del proyecto, repite la consulta y la simulación, y obtén un plan nuevo. Conserva intactos el plan anterior, el informe y el registro de compilación. Consulta los códigos y sus soluciones en [Errores de las herramientas de desarrollo](/es/reference/errors/developer/).

## Objetos que se pueden inspeccionar

`list`, `inspect` y `schema` admiten componentes (`smart`), diseños (`layout`), vistas (`view`), secciones (`section`), bloques (`block`), proveedores (`provider`), datos de prueba (`fixture`), estados (`state`) y esquemas (`schema`). El texto y `--json` representan el mismo resultado `docara.operation_result.v1`. Cada diagnóstico incluye un código estable, el nivel, el responsable, el origen del valor, su ubicación en el archivo y una recomendación.

`schema smart --json` devuelve sin cambios el esquema de `manifest.json` mantenido por SIMAI Framework. Docara aplica además las reglas de admisión `docara.smart_admission.v1` sobre el mismo formato. Puedes validar directamente el `manifest.json` creado por el generador con ese esquema.

`inspect smart` describe de manera uniforme los componentes de Framework, de Docara y del proyecto. El formato es `sf.smart_artifact_abi`, versión `1.0.0`. Los campos `provider_adapter` y `template_abi` indican cómo se conectó el componente al proveedor. El nombre anterior, `sf5.smart.artifact.v1`, se conserva como alias de compatibilidad (`storage_compatibility_alias`).

## Dónde puede escribir el SDK

`scaffold` solo crea archivos nuevos en `smart/` o `design/`. No sobrescribe componentes existentes ni escribe en `src/`, `resources/`, `content/`, `assets/`, el archivo de bloqueo, los resultados de compilación u otros repositorios. Rechaza los intentos de salir del directorio mediante `..`, los enlaces simbólicos o duros, los espacios de nombres repetidos y los planes obsoletos.

El generador de componentes utiliza el formato de componentes inteligentes de SIMAI Framework 5. El generador de diseños crea un diseño con su vista, una sección con su vista y un bloque, conectados entre sí. Estos archivos pasan la validación desde el principio y pueden seleccionarse en el JSON de la página; luego puedes adaptarlos respetando los esquemas.

## Comprobación visual

```bash
docara qa smart ui.dropdown --page=/es/project-demos/ --dry-run --json
```

El comando crea una vista previa independiente y un plan de capturas para pantallas anchas y estrechas, temas claro y oscuro y escritura de izquierda a derecha y de derecha a izquierda. El plan especifica si se captura el componente, una región o el diseño completo.

Sigue estos tres pasos:

1. Un ejecutor de navegador, herramienta opcional de desarrollo, captura un borrador de referencia.
2. `docara qa --finalize-reference=<id-del-borrador>` comprueba las capturas y aprueba la referencia. Su identificador abarca la página, los escenarios, las rutas de las capturas y la huella de cada imagen.
3. El ejecutor captura el estado actual y `docara qa --verify=<id-del-plan>` lo compara con la referencia.

La comprobación exige capturas para todos los escenarios. No deben aparecer errores de accesibilidad o consola, desplazamiento horizontal ni diferencias con la referencia. Docara verifica el informe recalculando las diferencias a partir de las propias capturas.

En `test layout` y `qa layout`, la página de `--page` debe utilizar realmente ese diseño. De lo contrario, el comando se detiene con `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` o `QA_LAYOUT_CONTEXT_MISMATCH`, sin sustituirla por una página parecida.

## MCP para agentes de IA

El servidor MCP local se ejecuta por separado:

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

Ofrece las mismas operaciones: `capabilities`, `doctor`, `list`, `inspect`, `schema`, planificación, `validate`, `test` y `qa`. Delega la validación y el renderizado en los servicios de Docara. Por defecto solo permite lecturas. Para que un agente aplique un plan, revísalo y reinicia el servidor con `--allow-writes`. Las escrituras siguen limitadas al directorio del proyecto y al `plan_id` exacto. El servidor MCP se ejecuta solo en el equipo de desarrollo; el sitio publicado no lo requiere.

## Cuándo compilar el sitio completo

Si modificas una página existente, puedes comprobarla compilando solo esa página. Cuando añadas, cambies de nombre o elimines una página, o modifiques los ajustes comunes, `lang.json` o los registros, compila todo el sitio para actualizar a la vez el menú, la búsqueda y los registros de compilación.
