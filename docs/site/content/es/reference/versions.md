---
description: "Cómo se numeran las versiones de Docara, qué cambia en las versiones major, minor y patch, dónde consultar el historial, cómo reconocer nombres obsoletos y cómo actualizar."
tags: [versiones, historial-de-cambios, changelog, actualización, obsolescencia]
---

# Versiones y cambios

Docara sigue las reglas del [versionado semántico](https://semver.org/lang/es/). El formato es `major.minor.patch`, por ejemplo, `3.10.0`.

| Parte del número | Qué cambia | ¿Hay que modificar el proyecto? |
| --- | --- | --- |
| patch: `3.10.0` → `3.10.1` | Correcciones de errores | No |
| minor: `3.9` → `3.10` | Se añaden componentes, parámetros y comandos. Los nombres antiguos siguen funcionando con una advertencia. | No. Conviene resolver las advertencias antes de la siguiente versión minor. |
| major: `2.x` → `3.0` | Cambios incompatibles con proyectos anteriores | Sí. Sigue las instrucciones de migración. |

Los códigos de error se mantienen entre versiones. Una solución que encuentres por su código sigue siendo válida después de actualizar.

## Historial de cambios

El archivo [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) del repositorio de Docara recoge en inglés los cambios de cada versión bajo «Added» (novedades), «Changed» (cambios), «Fixed» (correcciones) y «Deprecated» (elementos obsoletos). El mismo texto aparece en la descripción de la versión en [Releases](https://github.com/simai/docara/releases). La sección «Unreleased», al principio del historial, reúne los cambios previstos para la siguiente versión.

Para saber qué versión utiliza tu proyecto, consulta `composer.lock` o ejecuta:

```bash
composer show simai/docara
```

## Nombres obsoletos

Cuando se sustituye el nombre de un parámetro o uno de sus valores, el anterior sigue funcionando hasta la siguiente versión minor. La compilación continúa e indica en una línea cuántos nombres obsoletos quedan. El comando `docara validate page <ruta>` señala cada aparición, la sustitución y el código `MARKDOWN_PARAMETER_DEPRECATED`. Consulta [Nombres de parámetros obsoletos](/es/start/component-model/#nombres-de-parámetros-obsoletos).

Antes de pasar a la siguiente versión minor, comprueba que no queden advertencias:

```bash
php vendor/bin/docara build production
```

## Cómo actualizar

Dentro de una misma versión major, `docara upgrade` selecciona la nueva versión, compila y verifica el sitio en una copia del proyecto y modifica los archivos solo si supera las comprobaciones. El paso a otra versión major es manual. Consulta ambos procedimientos en [Actualizar Docara](/es/build/update/).

## Véase también

- [Actualizar Docara](/es/build/update/)
- [Códigos de error](/es/reference/errors/)
- [Comandos](/es/reference/cli/)
