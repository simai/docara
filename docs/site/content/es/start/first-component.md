---
description: Crea un componente de proyecto con scaffold, dale estilo con las clases de SIMAI Framework e insértalo en una página en 20 minutos.
tags: [tutorial, componente-de-proyecto, smart, scaffold]
profile: tutorial
---

# Tutorial: tu primer componente de proyecto

Cuando los bloques existentes no bastan, puedes crear un componente para tu proyecto. En unos 20 minutos crearás una tarjeta de aviso con título y texto, le darás estilo con las clases de SIMAI Framework y la añadirás a la página de inicio.

El tutorial consta de seis pasos:

1. Declara el espacio de nombres de los componentes del proyecto.
2. Genera el plan de creación del componente.
3. Aplica el plan.
4. Da estilo a la plantilla.
5. Inserta el componente en la página.
6. Compila el sitio y comprueba el resultado.

Necesitas el proyecto del [inicio rápido](/es/start/quick-start/). Puedes crearlo con `php vendor/bin/docara init . --lang=en`.

## 1. Declara el espacio de nombres

Los componentes del proyecto comparten un prefijo que los distingue de los integrados. Añade el campo `smart` a `docara.json`:

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

Conserva los demás campos del archivo. Los nombres `ui` y `docara` están reservados para componentes integrados.

## 2. Genera el plan

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

El comando muestra los archivos que se crearán sin escribirlos y devuelve el identificador del plan en el campo `plan_id`:

```text
"plan_id": "3fe97af5…"
```

## 3. Aplica el plan

Pasa el identificador completo:

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

Se crean tres archivos:

```text
smart/project.notice-card/
  manifest.json          descripción, parámetros, finalidad y accesibilidad
  view/default.json      vista predeterminada
  template/default.php   plantilla que genera el HTML
```

El archivo `manifest.json` ya declara dos parámetros obligatorios, `title` y `text`. Comprueba el componente generado:

```bash
php vendor/bin/docara validate smart project.notice-card
```

Todas las comprobaciones deben indicar `PASS`.

## 4. Da estilo a la plantilla

La plantilla recibe sus parámetros en `$props` y genera HTML. Sustituye el contenido de `smart/project.notice-card/template/default.php` por:

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` escapa el texto e impide que los parámetros introduzcan marcado ajeno. Conserva esta función.
- Las clases `flex`, `p-2`, `radius-surface`, `border` y `bg-surface-page` son utilidades de SIMAI Framework. Docara carga sus estilos y adapta los colores al tema claro u oscuro.

## 5. Inserta el componente en la página

Añade estas líneas al final de `content/en/index.md`:

```markdown
:::project.notice-card
{"title":"Nueva versión","text":"Hemos actualizado el servicio: ahora la búsqueda es más rápida."}
:::
```

Escribe los parámetros en JSON entre las líneas `:::`.

## 6. Compila y verifica

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abre `http://127.0.0.1:8000/` y desplázate hasta el final de la página de inicio. Verás una tarjeta con borde, el título «Nueva versión» y el texto debajo. Pulsa `Ctrl+C` para detener la vista previa.

Comprueba ahora la validación de parámetros. Elimina `"text"` de la llamada y vuelve a compilar. La compilación se detendrá:

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

El mensaje indica el parámetro y la línea de la página. Restablece `"text"`.

## Solución de problemas

| Mensaje | Qué hacer |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | El nombre del componente debe empezar por el espacio de nombres definido en `docara.json`. Revisa el paso 1 y usa `project.<nombre>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | El valor pasado a `--apply` está incompleto. Copia el `plan_id` entero. |
| `SCAFFOLD_TARGET_EXISTS` | El componente ya existe. Elige otro nombre. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Comprueba la ortografía del nombre en la página. El componente indicado no existe en `smart/`. |

Consulta los demás códigos en [Errores de las herramientas de desarrollo](/es/reference/errors/developer/) y [Errores de estilos y extensiones](/es/reference/errors/extend/#componentes-del-proyecto).

## Siguientes pasos

- [Componentes Smart](/es/development/smart-components/) explica cómo organizar los estilos y scripts de `assets/`, las vistas y los preajustes de un componente de proyecto.
- El [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/) describe todo el proceso, desde generar el plan hasta verificar el resultado.
- Puedes insertar el componente en una [franja de contenido con estilo](/es/components/layout/surface/) si declaras que admite la inserción.
