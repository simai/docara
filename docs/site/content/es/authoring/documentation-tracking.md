---
description: Comprueba si las páginas y los ejemplos siguen vigentes con respecto al contrato público del proyecto. El seguimiento es opcional.
title: Vigencia de la documentación
profile: reference
---

# Vigencia de la documentación

Docara puede indicar qué páginas de referencia y ejemplos coinciden con la API pública actual del proyecto. El seguimiento es opcional: sin `documentation_tracking` el sitio funciona como antes.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Fuentes

El proveedor integrado `simai_framework` obtiene Core, las utilidades y los componentes normales e inteligentes del contrato exacto vinculado por hash al entorno de Framework fijado. Para entornos anteriores sin esta referencia, usa un adaptador compatible con `rule.json` y avisa de que la precisión es limitada. Para otros proyectos, usa `provider: "contract_json"` y un archivo con el esquema `docara.documentation_source.v1`. El contrato registra solo claves estables y comportamiento público; el formato interno del código no cambia la huella.

## Estados

- `current`: se han aceptado la fuente, el Markdown y los ejemplos obligatorios.
- `new` y `changed`: ha aparecido una entidad o ha cambiado su contrato público.
- `missing` y `missing_example`: falta una página o un ejemplo obligatorio.
- `unverified`: se ha modificado una página Markdown o un ejemplo ya aceptado.
- `orphan`: la entidad de origen ha desaparecido.
- `excluded`: se ha documentado por qué no es necesario describir la entidad.

Los conflictos entre claves técnicas y las referencias ambiguas se notifican por separado. El estado editorial no los oculta.

## Comparar con una versión de Framework

El bloque opcional `linkage` de una fuente en `documentation_tracking.sources` vincula las páginas con el historial de una versión de SIMAI Framework según el estándar `simai.linkage`. Incluye `inventory`, `since`, `changes`, `journal`, `usage` y `brought_up_on`. El comando `docara documentation linkage` muestra qué páginas describen componentes modificados desde la versión de `since`, con una cita del historial. La compilación escribe el resultado en `build_<environment>.docara/framework-linkage.json` y continúa aunque haya cambios. Consulta las opciones en la [referencia de comandos](/es/reference/cli/).

## Procedimiento seguro para agentes

El agente consulta primero `documentation status` e `inspect source` para la fuente concreta. Después modifica el Markdown y los ejemplos compartidos, ejecuta `validate project`, compila y comprueba el resultado con `verify-static`. La aceptación se prepara por separado con `documentation accept --dry-run`; si cambian las entradas, el plan deja de ser válido. Docara no invoca servicios de IA, no accede a la red ni edita la documentación por sí mismo.

## Véase también

- [Perfiles de página](/es/authoring/page-profiles/): otra comprobación opcional
- [Sitio multilingüe](/es/authoring/multilingual-site/): vigencia de las traducciones
- [Comandos de la CLI](/es/reference/cli/): comandos `documentation`
