---
description: Cómo actualizar Docara con upgrade, verificar la versión candidata, revertir sin conexión, usar el comando de bajo nivel update y migrar manualmente de 2.x a 3.0.
tags: [actualización, upgrade, update, reversión, rollback, migración-3]
---

# Actualizar Docara

Para una actualización convencional, ejecuta un único comando desde el proyecto. Docara no se actualiza en segundo plano ni accede a la red al compilar o servir una vista previa.

## Actualización habitual

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara realiza automáticamente los siguientes pasos:

1. Comprueba el entorno Composer local del proyecto, PHP, la propiedad de los archivos, el archivo de bloqueo de Framework y las transacciones pendientes.
2. Selecciona la versión estable de parche o menor más alta dentro de la versión mayor actual y las restricciones de `composer.json`.
3. Prepara una versión candidata independiente en `.docara/upgrades/<id>/`.
4. En una copia aislada del proyecto, utiliza la candidata para ejecutar `doctor`, `validate project`, la sincronización del motor, la compilación de producción y `verify-static`.
5. Vuelve a comprobar los hashes de todas las entradas.
6. Sustituye las dependencias, el motor y la compilación verificada solo después de superar las comprobaciones.

Si falla algún paso, se restauran localmente los originales de `composer.lock`, `vendor/`, el motor y la última compilación verificada. Markdown, ejemplos, recursos, ajustes, traducciones, fuentes de Smart y de diseño y el archivo de bloqueo de Framework se conservan.

## Comprobar y preparar un plan exacto

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to` solo acepta una versión estable exacta `X.Y.Z`. Se rechazan ramas, `dev`, `latest`, intervalos y versiones preliminares. El destino debe pertenecer a la versión mayor actual y satisfacer la restricción del proyecto en Composer. Cambiar `composer.json`, `composer.lock`, el motor, el contenido, los ejemplos, los recursos, los ajustes, el archivo de bloqueo de Framework o la compilación verificada anterior invalida el plan.

## Revertir sin conexión

```bash
php vendor/bin/docara upgrade --rollback=latest
# O indica el rollback_id exacto que devolvió apply
php vendor/bin/docara upgrade --rollback=<id>
```

Antes de aplicar la actualización se guardan localmente ambas versiones de las dependencias. Así, la reversión no depende de Packagist ni de otro servicio externo. Si el entorno de ejecución ha cambiado desde la actualización, la reversión automática se detiene para proteger el trabajo posterior.

## Nueva versión mayor

`upgrade` solo actualiza dentro de la versión mayor actual. Si pides otra, por ejemplo `upgrade --to=3.0.0` en un proyecto con Docara 2.x, devuelve `MAJOR_UPGRADE_REQUIRED`. Sigue los pasos de [Migración de 2.x a 3.0](#migración-de-2-x-a-3-0).

## Proyectos antiguos sin manifiesto de propiedad

El motor anterior no se elimina ni se traslada automáticamente. Si el proyecto ya contiene documentación pero carece de `.docara/engine`, crea una vez el entorno de ejecución local del proyecto y adopta expresamente el motor gestionado por el paquete:

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

Antes de ejecutar `--apply`, revisa las operaciones de la simulación. La adopción solo crea el `.docara/engine` que gestiona el paquete y conserva Markdown, ajustes, ejemplos y recursos. Si ejecutas `upgrade` antes, Docara devuelve `UPGRADE_ENGINE_ADOPTION_REQUIRED` e indica estos mismos pasos. Después podrás utilizar `upgrade` para las actualizaciones compatibles.

## Comando de bajo nivel `update`

El comando `update` sincroniza exclusivamente `.docara/engine`, gestionado por el paquete, desde la versión exacta ya elegida y según un manifiesto verificable de propiedad:

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

Sin opción de acción, `update` ejecuta `--verify`. No inicia Composer ni modifica su archivo de bloqueo. Evita editar a mano `.docara`, `vendor/` o `build_production`. Un plan inmutable vinculado a su hash conecta `--dry-run` con `--apply`.

`init --update` está deshabilitado. Devuelve un error e indica el orden correcto: `update --verify`, después `--dry-run` y, por último, `--apply` explícito.

## Migración de 2.x a 3.0

Docara 3.0 es una nueva versión mayor. Migra manualmente el proyecto 2.x siguiendo los pasos siguientes, que conservan su Markdown, ajustes, traducciones y recursos.

### Qué ha cambiado

#### El paquete incluye Framework

Docara 3.0 incorpora una versión fijada de SIMAI Framework del repositorio público `simai/ui` (Core desde `distr/` y Smart desde `distr/smart/` del mismo commit), junto con el entorno de ejecución de Composition Recipe. Las parejas son `ui-82fc0ba882ba` en 3.0.0–3.0.5, `ui-25beeb814ae8` en 3.1.0–3.5.0, `ui-32c7a64e4575` en 3.6.0–3.9.1, `ui-7153f7a9c092` en 3.10.0–3.11.1, `ui-c3015f76bcc2` en 3.12.0–3.12.2, `ui-2a671352d67b` en 3.13.0–3.13.1, `ui-b4a77681f0a7` en 3.14.0–3.14.2, `ui-7fb26d395af2` en 3.14.3, `ui-141822273efe` en 3.15.0–3.17.0, `ui-dc9fc39aeb26` en 3.18.0–3.19.0, `ui-73df5d1b4d4c` en 3.20.0, `ui-da57c86bfa12` en 3.21.0–3.22.0 y `ui-23a7f858ed53` en las versiones posteriores. Ya no se necesita una copia separada de Framework para compilar. Puedes quitar `DOCARA_SIMAI_UI_ROOT` y `SIMAI_UI_ROOT` del entorno de compilación y de CI. Estas variables opcionales solo sirven para compilar con otra distribución que implemente la misma especificación de Recipe.

La máquina de compilación sigue necesitando Node.js 20+ para ejecutar Recipe. Si `node` no está en `PATH`, configura `DOCARA_NODE_BINARY`. El sitio generado sigue siendo estático.

#### Archivo de bloqueo de Framework del proyecto

- El `simai-framework.lock.json` de Docara 2.18 funciona sin cambios con la distribución incluida.
- Si el archivo de bloqueo indica una revisión más antigua de Smart, se usa la copia portátil heredada de Smart. Para usar la distribución del paquete, sustituye el archivo por `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.

#### Componentes `sf-admin-menu` y `sf-table`

Los componentes `sf-admin-menu` y `sf-table` han pasado a la colección comercial de SIMAI y ya no forman parte de la distribución gratuita. Modifica las páginas que los utilicen. Por ejemplo, puedes sustituir `sf-table` por una [tabla Markdown](/es/authoring/markdown/#tablas).

#### Nuevos proyectos y línea de comandos

- `docara init` admite `--template=minimal|showcase` y `--lang=en|ru`. La plantilla predeterminada es `minimal` en inglés: incluye la portada, una página sobre redacción y otra de componentes, con un único idioma y rutas sin prefijo. Crea el catálogo de componentes con `init . --template=showcase --lang=ru`. Consulta [Inicio rápido](/es/start/quick-start/).
- `docara` sin argumentos y `docara list` sin categoría enumeran los comandos. `docara --version` muestra la versión. Consulta la [referencia de la CLI](/es/reference/cli/).

#### Resultado de la compilación

- Los recursos compartidos se publican una sola vez en `<base_url>_docara/`, sin duplicarlos bajo cada prefijo, como `/ru/_docara/`.
- Los textos integrados que Docara genera (encabezados de tablas de esquemas, texto del índice Atlas, título predeterminado de `internal_preview` y etiqueta del ejemplo en la plantilla) siguen el idioma de la página. Si no hay traducción integrada, se usa el inglés.
- El campo `metadata` de las entradas de `_docara/component-catalog.json` contiene `release` (la versión de Docara), `source_url` e `history_url` con enlaces a la etiqueta de publicación. Se han eliminado `revision`, `author` y `changed_at`. Actualiza las herramientas externas que leían esos campos.

#### Requisitos

El `composer.json` del paquete requiere PHP 8.2+ y las extensiones `ctype`, `dom`, `intl`, `json`, `libxml` y `mbstring`. Composer rechazará la instalación de Docara 3.0 si falta alguna.

### Procedimiento de migración

Ejecuta estos pasos desde el directorio del proyecto.

#### 1. Guardar el estado actual

```bash
git status --short
```

Confirma o guarda los cambios pendientes y conserva la última copia verificada de `build_production` para poder restaurarla.

#### 2. Instalar Docara 3.0

```bash
composer require simai/docara:^3.0 -W
```

`-W` permite que Composer actualice también las dependencias de Docara.

#### 3. Sincronizar el motor del proyecto

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` comprueba la propiedad de los archivos, `--dry-run` enumera las operaciones exactas y `--apply` actualiza de forma atómica `.docara/engine` según el plan. El contenido, `docara.json` y los ajustes de páginas y secciones se conservan. Si falta el manifiesto de propiedad, simula la operación con `--adopt`. Consulta [Proyectos antiguos sin manifiesto de propiedad](#proyectos-antiguos-sin-manifiesto-de-propiedad).

#### 4. Comprobar el archivo de bloqueo de Framework

Examina el valor de `runtime.pair_id` en `simai-framework.lock.json`:

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

Los siguientes valores utilizan la distribución incluida en el paquete: `ui-23a7f858ed53` (actual), `ui-da57c86bfa12` (Docara 3.21.0–3.22.0), `ui-73df5d1b4d4c` (Docara 3.20.0), `ui-dc9fc39aeb26` (3.18.0–3.19.0), `ui-141822273efe` (3.15.0–3.17.0), `ui-7fb26d395af2` (3.14.3), `ui-b4a77681f0a7` (3.14.0–3.14.2), `ui-2a671352d67b` (3.13.0–3.13.1), `ui-c3015f76bcc2` (3.12.0–3.12.2), `ui-7153f7a9c092` (3.10.0–3.11.1), `ui-32c7a64e4575` (3.6.0–3.9.1), `ui-25beeb814ae8` (3.1.0–3.5.0), `ui-82fc0ba882ba` (3.0.0–3.0.5) y `ui-4f5e5067afeb-smart-7d932ed51408` (archivo de bloqueo de Docara 2.18). Para cualquier otro valor, sustituye el archivo:

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. Localizar los componentes eliminados

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

Modifica las páginas que encuentres.

#### 6. Retirar las variables de Framework

Elimina `DOCARA_SIMAI_UI_ROOT` y `SIMAI_UI_ROOT` del entorno de compilación y de CI si solo apuntaban a una copia de Framework para compilar.

#### 7. Compilar y verificar

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abre `http://127.0.0.1:8000`. Comprueba la portada, una página anidada, la búsqueda, el cambio de tema y las páginas con componentes. Publica después el directorio siguiendo [Alojar el sitio](/es/build/hosting/) y [Publicar y revertir una versión](/es/build/publish/).

Las siguientes actualizaciones compatibles dentro de 3.x se realizan con `php vendor/bin/docara upgrade`.

## Véase también

- [Publicar y revertir una versión](/es/build/publish/)
- [Códigos de error de actualización](/es/reference/errors/upgrade/)
- [Comando upgrade](/es/reference/cli/)
