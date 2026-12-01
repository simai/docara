---
description: "Códigos de error de docara upgrade al seleccionar la versión, verificarla, aplicar el plan y revertir los cambios. Causas y soluciones."
---

# Errores de actualización

El comando `docara upgrade` emite estos códigos. Los archivos del proyecto permanecen intactos hasta que termina la verificación. Si se produce un error al aplicar la actualización, Docara restaura `composer.lock`, `vendor/` y la compilación anterior. Consulta [Actualizar Docara](/es/build/update/).

## Selección de la versión

| Código | Causa y cómo resolverlo |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | Se ha indicado más de una acción: `--check`, `--dry-run`, `--apply` o `--rollback`. **Cómo resolverlo:** Elige una sola. |
| `UPGRADE_TARGET_VERSION_INVALID` | El valor de `--to` es una rama, un intervalo, `latest` o una versión preliminar. Se requiere una versión estable exacta en formato `X.Y.Z`. **Cómo resolverlo:** Indica, por ejemplo, `--to=3.7.0`. |
| `UPGRADE_CURRENT_VERSION_INVALID` | No se reconoce la versión instalada de Docara en `composer.lock`. **Cómo resolverlo:** Ejecuta `composer install` y vuelve a intentarlo. |
| `MAJOR_UPGRADE_REQUIRED` | Se ha solicitado otra versión major, por ejemplo, 3.x para un proyecto en 2.x. El cambio no es automático. **Cómo resolverlo:** Sigue el procedimiento manual de [Migrar de 2.x a 3.0](/es/build/update/#migración-de-2-x-a-3-0). |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | Se ha solicitado una versión anterior a la instalada. **Cómo resolverlo:** Para revertir, utiliza `docara upgrade --rollback=latest`. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | Composer ha seleccionado una versión distinta de la solicitada, normalmente por una restricción en `composer.json`. **Cómo resolverlo:** Revisa la restricción de `simai/docara` en `composer.json`. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | El proyecto es anterior al registro de propiedad del motor (`.docara/engine`). **Cómo resolverlo:** Ejecuta una vez `docara update --dry-run --adopt --json`, revisa el plan, ejecuta `docara update --apply --json` y vuelve a iniciar `upgrade`. |

## Proyecto y Composer

| Código | Causa y cómo resolverlo |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | El directorio del proyecto no existe, es un enlace o carece de un archivo obligatorio como `docara.json`. **Cómo resolverlo:** Ejecuta el comando desde el directorio del sitio. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | Faltan `composer.json`, `composer.lock` y `vendor/` en el proyecto porque Docara se instaló en otra ubicación. **Cómo resolverlo:** Desde el directorio del sitio, ejecuta `composer require simai/docara:^3.0` y vuelve a intentarlo. El motor anterior permanece intacto. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | El directorio `.docara/upgrades` es un enlace simbólico. **Cómo resolverlo:** Elimina el enlace. |
| `UPGRADE_COMPOSER_MISSING` | No se encuentra el comando `composer`. **Cómo resolverlo:** Instala Composer o añádelo a `PATH`. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | El archivo `composer.json` o `composer.lock` está dañado. **Cómo resolverlo:** Restaura el archivo y ejecuta `composer install`. |
| `UPGRADE_COMPOSER_FAILED` | Composer no ha podido instalar la versión por un problema de conexión o un conflicto de dependencias. El mensaje incluye el error de Composer. **Cómo resolverlo:** Corrige la causa que indica Composer y vuelve a intentarlo. |

## Verificación de la versión candidata

Antes de sustituir la versión instalada, Docara compila y verifica el sitio en una copia del proyecto.

| Código | Causa y cómo resolverlo |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | En la versión nueva ha fallado `doctor`, `validate`, la compilación o `verify-static`. El mensaje contiene los detalles. **Cómo resolverlo:** Corrige el problema del proyecto o conserva la versión actual. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | No se ha completado la compilación de la copia del proyecto con la versión nueva. **Cómo resolverlo:** Vuelve a ejecutar `docara upgrade`. |
| `UPGRADE_FAILED` | Error de actualización sin un código específico. **Cómo resolverlo:** Lee el mensaje. Los archivos del proyecto ya se han restaurado. |

## Plan y aplicación

| Código | Causa y cómo resolverlo |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | El identificador que recibe `--apply` difiere del que generó `--dry-run`. **Cómo resolverlo:** Copia `plan_sha256` del resultado de `--dry-run`. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | El plan ha cambiado o no se encuentra. **Cómo resolverlo:** Vuelve a ejecutar `--dry-run`. |
| `UPGRADE_PLAN_STALE` | Los archivos del proyecto han cambiado después de `--dry-run`. **Cómo resolverlo:** Repite `--dry-run` y aplica el plan nuevo. |
| `UPGRADE_INCOMPLETE` | Se interrumpió la actualización anterior. **Cómo resolverlo:** Ejecuta `docara upgrade --rollback=latest` y vuelve a intentarlo. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | Por falta de permisos o de espacio en disco, no se ha podido sustituir o restaurar `vendor/`. **Cómo resolverlo:** Comprueba los permisos del directorio del proyecto y el espacio disponible. Después, ejecuta `composer install`. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | No se han podido escribir o leer los archivos auxiliares de `.docara/upgrades/`. **Cómo resolverlo:** Comprueba los permisos de `.docara/`. |

## Reversión

| Código | Causa y cómo resolverlo |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | El identificador de reversión no es válido. **Cómo resolverlo:** Usa `latest` o el valor `rollback_id` de la salida de `--apply`. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | No hay ninguna actualización que se pueda revertir. **Cómo resolverlo:** El proyecto ya está en la versión anterior. |
| `UPGRADE_ROLLBACK_STALE` | El directorio `vendor/` ha cambiado después de actualizar. Una reversión sobrescribiría esos cambios. **Cómo resolverlo:** Recupera la versión manualmente con `composer require simai/docara:<versión>`. |
