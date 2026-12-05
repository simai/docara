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

## Archivos que describe una página

El proveedor `page_sources` sirve para cualquier código en cualquier lenguaje: la página enumera los archivos que describe y Docara registra el SHA-256 de su contenido al aceptarla. Cuando cambia cualquiera de esos archivos, la página pasa al estado `changed` y el informe indica qué archivos han cambiado.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots`: nombres para las carpetas de código, relativas a la carpeta del sitio (`../ui-source`) o absolutas. Una ruta `root:path` parte de esa carpeta; una ruta sin nombre de raíz parte de la carpeta del sitio.
- `routes`: secciones sin el prefijo de idioma. Una página del idioma de origen incluida en ellas que no tenga `sources` recibe el estado `unbound`. Sin `routes` se vigilan todas las páginas del idioma de origen.
- Solo la página de `source_locale` declara `sources`; las traducciones la siguen mediante el [seguimiento de traducciones](/es/authoring/multilingual-site/).
- `*` y `?` solo se admiten en el último segmento de la ruta: `src/view/*.scss`. Un patrón que no coincide con ningún archivo y un archivo inexistente dan el estado `missing`.
- Las rutas solo pueden ser relativas: una ruta absoluta, `..`, `\` o un enlace simbólico que salga de la raíz detienen la comprobación con un error.
- Los bytes del archivo se calculan tal cual: un comentario o un cambio de formato también dejan la página en `changed`. Enumera los archivos más concretos posibles.

La aceptación sigue el mismo plan; la clave de la página es su dirección:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Excluye una página sin código indicando el motivo:
`--key=/ru/guide/overview/ --exclude-reason="Una visión general sin código" --dry-run`.

### Secciones estrictas

`strict_sections` enumera secciones sin el prefijo de idioma. Una página con el estado `changed` o `missing` en una de esas secciones detiene la compilación con `DOCUMENTATION_STRICT_SECTION_BLOCKED`, y `docara documentation status` termina con un código distinto de cero. Los estados `new`, `unverified` y `unbound` y las páginas fuera de las secciones estrictas permanecen en el informe y no detienen la compilación. Sin `strict_sections` todo es solo un informe.

## Estados

- `current`: se han aceptado la fuente, el Markdown y los ejemplos obligatorios.
- `new` y `changed`: ha aparecido una entidad o ha cambiado su contrato público.
- `missing` y `missing_example`: falta una página o un ejemplo obligatorio.
- `unverified`: se ha modificado una página Markdown o un ejemplo ya aceptado.
- `orphan`: la entidad de origen ha desaparecido.
- `excluded`: se ha documentado por qué no es necesario describir la entidad.
- `unbound`: una página de una sección de `page_sources` no declara `sources`.

En `page_sources`, `changed` significa que ha cambiado al menos uno de los archivos declarados (se enumeran en `changed_sources`), y `missing`, que una ruta no coincide con ningún archivo (se enumeran en `missing_sources`).

Los conflictos entre claves técnicas y las referencias ambiguas se notifican por separado. El estado editorial no los oculta.

## Comparar con una versión de Framework

El bloque opcional `linkage` de una fuente en `documentation_tracking.sources` vincula las páginas con el historial de una versión de SIMAI Framework según el estándar `simai.linkage`. Incluye `inventory`, `since`, `changes`, `journal`, `usage` y `brought_up_on`. El comando `docara documentation linkage` muestra qué páginas describen componentes modificados desde la versión de `since`, con una cita del historial. La compilación escribe el resultado en `build_<environment>.docara/framework-linkage.json` y continúa aunque haya cambios. Consulta las opciones en la [referencia de comandos](/es/reference/cli/).

## Procedimiento seguro para agentes

El agente consulta primero `documentation status` e `inspect source` para la fuente concreta. Después modifica el Markdown y los ejemplos compartidos, ejecuta `validate project`, compila y comprueba el resultado con `verify-static`. La aceptación se prepara por separado con `documentation accept --dry-run`; si cambian las entradas, el plan deja de ser válido. Docara no invoca servicios de IA, no accede a la red ni edita la documentación por sí mismo.

## Véase también

- [Perfiles de página](/es/authoring/page-profiles/): otra comprobación opcional
- [Sitio multilingüe](/es/authoring/multilingual-site/): vigencia de las traducciones
- [Comandos de la CLI](/es/reference/cli/): comandos `documentation`
