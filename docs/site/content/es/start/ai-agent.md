---
description: Instala la habilidad de Docara para tu agente de IA y úsala para crear un sitio, migrar documentación, editar páginas, comprobar la compilación y preparar la publicación.
tags: [ia, ai, agente, habilidad, skill, claude, codex]
---

# Trabajar con un agente de IA

La habilidad de Docara enseña a un agente de IA a crear un proyecto de documentación, escribir páginas, incorporar componentes y compilar y verificar el sitio. El agente trabaja en la carpeta de tu proyecto y tú le das instrucciones en lenguaje natural. La habilidad es de código abierto, tiene licencia Apache 2.0 y solo necesita Docara.

## Instalación

La habilidad viene incluida en el paquete de Docara: después de `composer require simai/docara` se encuentra en la carpeta `vendor/simai/docara/skills/docara` de tu proyecto. Enlázala desde la raíz del proyecto y la habilidad se actualizará junto con Docara en cada `composer update`:

```bash
# Claude Code, para todos los proyectos
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code, solo para este proyecto
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

También puedes usarla con otros agentes compatibles con el formato [Agent Skills](https://agentskills.io/specification). Consulta la documentación de tu agente para localizar su directorio de habilidades. La compilación requiere las mismas herramientas que si trabajaras sin agente: [PHP, Composer y Node.js](/es/start/templates/).

## Qué tareas puedes encargarle

El agente selecciona la habilidad si el proyecto contiene `docara.json` o si mencionas Docara. Puedes pedirle, por ejemplo:

- «Crea un sitio de documentación para mi biblioteca en inglés y español».
- «Migra la documentación de la carpeta `docs/` a Docara y configura el menú».
- «Añade una página de instalación con una pestaña para cada sistema».
- «Actualiza Docara a la última versión y comprueba que el sitio compile».
- «La compilación falla. Identifica la causa y corrígela».

El agente consulta `docara capabilities --json` para conocer los comandos disponibles en la versión instalada en el proyecto. Al terminar, indica qué ha cambiado y qué comprobaciones ha ejecutado.

## Publicación

El agente compila el sitio, ejecuta `verify-static` y muestra el resultado en una dirección local. La carpeta `build_production/` contiene el sitio listo para [cualquier alojamiento estático](/es/build/publish/). Tú conservas el control de las credenciales, la copia de seguridad y la autorización para publicar en el servidor de producción.

## El archivo AGENTS.md

Al crear el proyecto, `init` añade un archivo `AGENTS.md` con las convenciones para las páginas y los comandos de verificación. Cualquier agente puede usarlo, incluso sin la habilidad. La habilidad añade instrucciones sobre configuración, componentes, actualizaciones y diagnóstico de errores.

## Véase también

- [Inicio rápido](/es/start/quick-start/): los mismos pasos sin un agente.
- [SDK para desarrolladores](/es/development/developer-sdk/): comandos con salida JSON y un servidor MCP para el agente.
- [Calidad de la documentación](/es/authoring/documentation-quality/): cómo revisar el contenido escrito por el agente.
