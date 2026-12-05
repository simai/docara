---
description: "Referencia de comandos de Docara para compilar, verificar, previsualizar y actualizar sitios, y para trabajar con el SDK. Ejecuta php vendor/bin/docara desde el directorio del sitio."
---

# Comandos de la CLI

Ejecuta `php vendor/bin/docara` desde el directorio del sitio que contiene `docara.json` y `simai-framework.lock.json`. Tanto `docara` sin argumentos como `docara list` sin tipo enumeran los comandos disponibles. `docara --version` muestra la versión instalada. Esta página omite las opciones generales de Symfony Console, como `--help`, `--quiet` y `--verbose`.

En los comandos del SDK para desarrolladores y agentes de IA, la opción `--json` devuelve un resultado legible por máquinas y un código de salida estable.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

Crea un proyecto en un directorio vacío o en uno que solo contenga los archivos locales verificados `composer.json`, `composer.lock` y `vendor/` con `simai/docara`. La ruta puede ser absoluta o relativa. Por defecto se usa el directorio actual.

- `--template` (`-t`): selecciona `minimal` (predeterminada, con inicio, autoría de páginas y componentes), `showcase` (catálogo de componentes, página de presentación, guías anidadas y ejemplos Smart del proyecto) o `set` (sitio de un conjunto de componentes de SIMAI Framework con introducción, instalación, componentes, demostraciones y cambios).
- `--lang` (`-l`): idioma del contenido inicial, `en` (predeterminado) o `ru`. La plantilla `showcase` solo admite `--lang=ru`. Si se combina con `--lang=en`, el comando falla sin escribir archivos.
- `--set`: con `--template=set`, indica el identificador que figura en el `set.json` del conjunto, por ejemplo, `view`. Su valor predeterminado es `my-set`. La plantilla lo incluye en la línea de instalación y en los títulos. Debe empezar por una letra y contener únicamente letras latinas minúsculas, dígitos o guiones. Si es incorrecto, el comando falla sin escribir archivos.
- `--update` (`-u`): opción de protección. El comando termina con error sin crear archivos e indica la secuencia explícita de actualización: `update --verify`, `--dry-run` y, por último, `--apply`.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

El entorno predeterminado es `local`, y el directorio de resultados es `build_<environment>`. Para el resultado de publicación, utiliza `build production`. La compilación es atómica: en caso de error, el resultado anterior se conserva.

`--page` actualiza rápidamente una página existente después de la primera compilación completa:

```bash
php vendor/bin/docara build production --page=/es/components/inline/badge/
```

Docara verifica los registros aceptados de la compilación completa, selecciona la ruta antes de compilar las demás páginas y genera su HTML con el mismo PageBuilder. La navegación y la búsqueda se conservan de la compilación completa. Si añades, eliminas o renombras páginas, o cambias el menú, `docara.json` o el archivo de bloqueo de SIMAI Framework, ejecuta una compilación completa sin `--page`.

Si en `docara.json` se especifica `site_url`, la compilación también genera `sitemap.xml`, `robots.txt` y `llms.txt`, enlaces absolutos `canonical`/`hreflang` y etiquetas Open Graph; véase [«Dirección del sitio y sistemas de búsqueda»](/es/settings/site-address/).

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

Sin argumento, verifica `build_production`. Lee los registros del directorio contiguo `<directory>.docara/`. Puedes indicar otro con `--receipts`, por ejemplo para verificar una copia ya desplegada en un servidor. El comando lee el directorio estático, los registros y el manifiesto sin ejecutar el PHP del proyecto. Devuelve JSON con `html_pages`, `local_references_checked` y la lista `broken`. Consulta [Verifica el resultado estático](/es/build/verify/).

Para el sitio con `site_url`, la verificación también lee `sitemap.xml`, `robots.txt` y `llms.txt`: los archivos son correctos, cada dirección está bajo `site_url`, cada enlace del sitemap dirige a una página compilada y indexable, y cada página indexable está presente en el sitemap. Los errores se muestran con `reference: "@discovery-files"`.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

Empaqueta una compilación de portal (con la sección `portal` en `docara.json`) desde `build_<environment>`. Genera el archivo `<product>-<version>-portal.tar.gz`, su `.sha256` y el registro `simai.io.portal-artifact`. Sin argumento lee `build_production`; si omites `--output`, escribe en `build_<environment>.portal/`. Antes de escribir comprueba el idioma, título y descripción de cada página, su `canonical` bajo `site_url`, el enlace al inicio del portal y que se use un único par de versiones de SIMAI Framework. Consulta [Compilación para un portal](/es/build/portal/).

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

Compila el entorno seleccionado y arranca el servidor PHP incorporado. `--host` especifica la dirección (por defecto `localhost`), `--port` (`-p`) el puerto (por defecto `8000`). Con `--no-build` el servidor inicia el directorio ya compilado y verificado sin realizar una nueva compilación. El servidor permanece activo hasta que se presione `Ctrl+C`.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

Devuelve la versión y revisión exactas de Docara, la versión de `docara.ai_contract`, los comandos instalados y sus parámetros, esquemas, tipos del SDK, registros, funciones de seguimiento y opciones de actualización y reversión. Consulta la aplicación y el registro de esquemas reales, de modo que no requiere una lista de comandos separada para la IA. Usa `--json` para obtener JSON.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

Verifica los contratos vigentes del proyecto: configuración, registros de componentes Smart, artefactos de diseño y vinculaciones, y catálogo de esquemas. Muestra sus huellas. Usa `--json` para obtener JSON.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

Al ejecutar `upgrade` de forma explícita, se selecciona y verifica una versión estable patch o minor compatible con la versión major actual y con la restricción de Composer. Antes de aplicar el cambio se ejecutan el diagnóstico, la validación, la sincronización del motor, la compilación de producción y `verify-static`. Si falla, se restauran los archivos de bloqueo, las dependencias, el motor y la compilación verificada anteriores.

- `--check` — verificar si está disponible una actualización compatible;
- `--to` — versión objetivo precisa y estable `X.Y.Z`;
- `--dry-run` — prepara y guarda un plan verificado e inmutable;
- `--apply`: aplica el plan identificado por su SHA-256 si las entradas siguen intactas.
- `--rollback` — recuperar la actualización aplicada por ID o `latest` sin conexión;
- `--json` — el resultado en formato JSON.

Se rechazan los cambios de versión major, las referencias variables y los planes obsoletos. Si solicitas otra versión major, el comando devuelve `MAJOR_UPGRADE_REQUIRED`. Consulta [Migrar de 2.x a 3.0](/es/build/update/#migración-de-2-x-a-3-0).

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

Sincroniza el directorio `.docara/engine` del paquete con la versión instalada. Sin una opción de acción ejecuta `--verify`. Solo puedes indicar una acción por ejecución.

- `--verify` verifica la propiedad y indica la presencia de cambios;
- `--dry-run` crea un plan ligado a un hash y muestra las operaciones exactas; `--diff` es un alias.
- `--apply`: solo aplica un plan que siga intacto. Sustituye de forma atómica el estado que gestiona el motor y guarda los datos para revertirlo.
- `--rollback`: verifica primero el manifiesto y los hashes y luego restaura el estado anterior del motor.
- `--adopt`: solo se admite con la simulación para adoptar explícitamente un proyecto que carece de manifiesto de propiedad.
- `--json` proporciona una respuesta legible por máquinas y un código de salida estable.

Nunca modifica `content/**`, `assets/**`, `docara.json`, `section.json`, `.page.json`, los archivos de idioma ni el `composer.lock` que pertenece al proyecto consumidor.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

Sin tipo, muestra la lista de comandos. Con un tipo, enumera los objetos registrados en el SDK: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `fixture`, `state` o `schema`. El tipo `page` enumera los archivos Markdown de las páginas. Usa `--json` para obtener JSON.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

Muestra un objeto registrado, su propietario y su procedencia. Tipos: `page`, `source`, `smart`, `binding`, `layout`, `view`, `section`, `block`, `provider`, `schema`, `fixture` o `state`. Usa `--json` para obtener JSON.

```bash
php vendor/bin/docara inspect page /es/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

Muestra la superficie en formato JSON Schema del SDK actual: `smart`, `layout`, `view`, `section`, `block`, `binding`, `authoring`, `documentation-source`, `documentation-tracking`, `capabilities`, `upgrade-plan`, `upgrade-result`, `upgrade-journal` o el nombre del archivo `*.schema.json`. `--json` devuelve el resultado en formato JSON.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

Verifica el proyecto, la página, el origen de documentación, un componente Smart o un artefacto de diseño mediante los mismos servicios de producción que la compilación. Tipo: `project`, `page`, `source`, `smart`, `layout`, `view`, `section` o `block`. `--json` muestra el resultado en formato JSON.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /es/start/ --json
```

El archivo `docara.authoring.json` opcional asigna a las páginas uno de los perfiles integrados: `landing`, `article`, `tutorial`, `how_to`, `reference` o `explanation`. Sin él, la validación del perfil no se aplica. La validación detecta brechas estructurales medibles y deja un checklist de contenido con estado `review_required`; no activa el modelo de inteligencia artificial ni modifica el Markdown. El formato del archivo y los perfiles se describen en la página [Perfiles de página](/es/authoring/page-profiles/).

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=es] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=es] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

Genera un plan de creación vinculado a su hash. El tipo puede ser `smart`, `design` o `page`. El campo `id` identifica el artefacto o la ruta de página relativa al idioma. Para las páginas, sin `--dry-run` el comando crea directamente el Markdown según la plantilla de su tipo. Si omites `<route>`, deduce la ruta del tipo y el título, por ejemplo, `how-to/rotate-the-keys`. Consulta [Perfiles de página](/es/authoring/page-profiles/#crear-una-página-de-un-tipo-concreto).

- `--locale`: idioma configurado de la página. Por defecto se utiliza el principal del sitio.
- `--title` — título de la página;
- `--type` — tipo de página, lo mismo que `--profile`;
- `--profile` — perfil incorporado de página;
- `--template` — plantilla de `docara.authoring.json`: la página recibe sus secciones en orden, véase [«Plantillas de página»](/es/authoring/page-templates/);
- `--source` — ID del origen configurado de la documentación;
- `--entity`: clave estable de la entidad en la fuente.
- `--dry-run` — crear un plan determinista para verificar;
- `--apply`: vuelve a verificar las entradas y aplica el plan exacto identificado por su SHA-256.
- `--json` — el resultado en formato JSON.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=es --title="Página nueva" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

El generador solo crea archivos Markdown que todavía no existen. Edita las páginas existentes directamente y ejecuta después `validate`, la compilación y `verify-static`. Cuando se indica una fuente, el generador obtiene del contrato el título y la estructura verificable sin inventar API ni ejemplos:

```bash
php vendor/bin/docara scaffold page /es/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=es --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

Acciones: `status`, `accept` o `linkage`. La configuración opcional `documentation_tracking` vincula el Markdown y los ejemplos compartidos con el contrato público del proyecto de origen.

- `--source` — ID del origen configurado de la documentación;
- `--kind` — filtro por tipo de entidad;
- `--status` — filtro de informe por estado;
- `--key`: clave estable de la entidad en la fuente.
- `--route`: ruta pública de la página en el idioma original; no hace falta para una fuente `page_sources`, cuya clave ya es la dirección de la página.
- `--example`: vincula un caso obligatorio con el ejemplo `case=example/id`. Puedes repetir la opción.
- `--review` — `ai_verified` (por defecto) o `human_reviewed`;
- `--exclude-reason`: excluye una entidad de forma intencionada y registra el motivo.
- `--dry-run`: crea un plan de aceptación vinculado a su hash.
- `--apply` — aplicar el plan exacto según SHA-256;
- `--today`: fecha de referencia para comparar con el plazo de los nombres anteriores en `linkage`.
- `--json` — el resultado en formato JSON.

Cuando la fuente incluye `linkage`, la acción `linkage` compara las páginas con la versión de SIMAI Framework según el estándar `simai.linkage`. Identifica las páginas que describen componentes modificados desde `since` e incluye la cita correspondiente del historial. La compilación escribe esos mismos datos en `build_<environment>.docara/framework-linkage.json` y continúa aunque encuentre cambios.

`status`, `validate` y la compilación solo leen las entradas. La compilación genera el registro `build_<environment>.docara/documentation-status.json` y continúa con independencia de los estados editoriales. La excepción es `documentation_tracking.strict_sections`: una página `changed` o `missing` en una sección estricta detiene la compilación, y `status` termina con el código 1. Para modificar `documentation.lock.json` hay que aplicar un plan vinculado a un hash que siga intacto.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/es/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

Acciones: `status` o `accept`.

- `--locale` — idioma objetivo;
- `--status` — filtro del informe por estado; para `accept` — aceptar todo lo que muestra este informe filtrado;
- `--kind` — `page` o `lang` para las claves `lang.json`; `status` sin `--kind` muestra ambos tipos, `accept` sin `--kind` funciona con páginas (`page`).
- `--key` — clave de traducción; repita para aceptar el conjunto de claves;
- `--prefix` — aceptar todas las claves `unverified` y `stale` que comiencen con un prefijo, por ejemplo, la sección `guide/`;
- `--review` — `ai_verified` (por defecto) o `human_reviewed`;
- `--exclude-reason` — excluir intencionalmente un par de localización/clave; siempre requiere una razón sustantiva.
- `--dry-run` — crear un plan de verificación;
- `--apply` — aplica de forma atómica el plan exacto según SHA-256;
- `--check` — para `status`: termina con error si hay un problema que detiene una publicación (una clave duplicada, una página sin su original, una cadena de interfaz sin traducción al inglés); para CI;
- `--json` — el resultado en formato JSON.

Un único `--key` sin `--prefix` ni `--status` crea el plan tradicional para una clave, compatible con `--exclude-reason`. Varias claves, un prefijo o un estado generan un plan de conjunto. La lista `accepted` recoge los elementos `unverified` y `stale` que se van a aceptar. La lista `skipped` recoge los seleccionados en otros estados, que permanecerán intactos. Una selección vacía produce `TRANSLATION_ACCEPT_SELECTION_EMPTY`.

Con `translation_tracking.mode: "publish-current"`, la compilación publica solo las traducciones vigentes e indica qué páginas y textos siguen pendientes. Consulta [Sitio multilingüe](/es/authoring/multilingual-site/).

`status` solo lee las fuentes y el archivo de bloqueo. Con `translation_tracking` activo, la compilación también genera `build_<environment>.docara/translation-status.json`. Los problemas se comunican como advertencias y la compilación continúa. `--apply` modifica únicamente el archivo de bloqueo indicado y solo cuando los hashes de todas las entradas coinciden con los del plan.

## `locale`

```text
php vendor/bin/docara locale add <código> [--default] [--label=<etiqueta>] [--direction=ltr|rtl] [--dry-run] [--json]
```

Acción: `add`. Código — código BCP 47 con código de idioma de dos o tres letras: `en`, `de`, `fr-CA`.

- `--default` — hacer que el idioma sea el principal (`default_locale`); ya debe existir un archivo `content/<código>/index.md` publicado para dicho idioma;
- `--label`: texto en el selector de idioma. Por defecto, es el nombre del idioma escrito en ese mismo idioma.
- `--direction` — `ltr` o `rtl`; por defecto, la dirección del idioma estándar.
- `--dry-run` — mostrar todos los cambios, sin realizar ninguna escritura;
- `--json` — el resultado en formato JSON.

Añade el idioma a `docara.json`, crea `content/<código>/lang.json` y un borrador de la página de inicio si aún no existe, y activa `translation_tracking`. Con `--default`, cambia a direcciones con prefijo y registra en `redirects.json` las redirecciones desde las direcciones antiguas del idioma principal. Los archivos se escriben en una sola operación. Consulta [Sitios multilingües](/es/authoring/multilingual-site/).

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

Muestra un Design Atlas determinista construido a partir de los registros aprobados: artefactos de diseño, componentes Smart con sus presets y bindings junto a sus representaciones. `--json` muestra el resultado en formato JSON.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

Genera una vista previa limitada mediante el mismo proceso que la compilación de producción. Valores de `target`: `smart`, `region`, `layout` o `page`.

- `--page` — ruta pública que define el contexto de producción;
- `--selector` — ID del componente Smart o nombre de la sección para un objetivo específico;
- `--json` — el resultado en formato JSON;
- `--watch`: observa las dependencias del elemento seleccionado mediante PHP, sin otras herramientas.
- `--interval` — intervalo de verificación en milisegundos (por defecto `250`);
- `--max-cycles` — límite de ciclos de observación; `0` — hasta interrupción.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

Comprueba y renderiza con PreviewKernel un ejemplo de referencia declarado para un componente Smart o un diseño. Valores de `kind`: `smart` o `layout`. Con `--page` se indica la ruta pública que proporciona el contexto de producción. Usa `--json` para obtener JSON.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` verifica el sitio compilado `build_<env>/` y asigna una puntuación a la documentación entre 0 y 100. Imprime la puntuación, las puntuaciones por grupos y la lista de elementos a corregir primero, y genera `build_<env>.docara/quality-report.json`. El sitio debe haberse compilado previamente con el mismo comando `build <env>`.

- `--env` — ¿qué compilación verificar? Por defecto, `local`;
- `--top`: número de elementos que se muestran en la lista de correcciones prioritarias («Fix first»). El valor predeterminado es 10.
- `--html` — también registrar el archivo `build_<env>.docara/quality-report.html`; este archivo no se publica;
- `--min-score` — modo estricto: código de salida 1 y `QUALITY_SCORE_BELOW_MINIMUM` si la puntuación es inferior al valor especificado. Sin parámetro se aplica `quality.min_score` de `docara.authoring.json`.

`qa review-packet` escribe en `build_<env>.docara/review-packets/` las preguntas para revisar el contenido de una página si indicas su dirección, o de todo el sitio si la omites. Incluye el texto, el perfil y las fuentes. Las preguntas las responde una persona o un asistente de IA. Consulta [Calidad de la documentación](/es/authoring/documentation-quality/).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /es/start/quick-start/ --env=production
```

Los tipos `smart`, `region` y `layout` permiten planificar o verificar pruebas opcionales de navegador, accesibilidad (a11y) y presentación visual. Utilizan una vista previa aislada generada mediante el mismo proceso que en producción.

- `--page` — ruta pública de la página para pruebas; es obligatorio en conjunto con `--dry-run`;
- `--dry-run` — publicar una vista previa y crear un plan determinista de escenarios. Sin `--dry-run` y con `--page` no vacío (y sin `--verify` ni `--finalize-reference`), el comando devuelve `QA_DRY_RUN_REQUIRED`;
- `--finalize-reference`: valida el borrador guardado de la referencia y vincula su manifiesto al nuevo plan inmutable.
- `--verify` — verificar el informe de QA externo según el plan SHA-256;
- `--json` — el resultado en formato JSON.

## Primer lanzamiento verificable

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
