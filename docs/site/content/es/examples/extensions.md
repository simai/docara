---
description: "Añade un componente interactivo propio sin modificar Docara: guarda su definición, plantilla, script y estilos en el directorio smart/ del sitio."
---

# Componente personalizado del proyecto

Si los bloques existentes no cubren tus necesidades, puedes añadir componentes propios. Este sitio incluye tres: un generador de comandos de instalación, una calculadora de planes y un grupo de enlaces en el pie de página. Se encuentran en el directorio `smart/` del sitio y no requieren cambios en Docara.

::::example {src="/es/project-demos/" label="Resultado"}
### Markdown de la página

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### Vista base (view/default.json)

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

Selecciona otro sistema o versión en la demostración. El comando de instalación se actualiza al instante. Pulsa «Copiar» para copiarlo.

## Cómo funciona

1. Cada componente tiene un directorio en `smart/` cuyo nombre sigue el formato `project.nombre`.
2. `manifest.json` describe el componente, sus parámetros (`props`), las ranuras para elementos anidados (`slots`) y los archivos de estilos y scripts.
3. La vista combina elementos de SIMAI Framework: listas desplegables `ui.dropdown`, campos `ui.input` y casillas `ui.checkbox`. La pestaña de código muestra la vista base. Las etiquetas en español están en `view/es.json`, que la página selecciona con `"view":"es"`.
4. `template/default.php` contiene el marcado que Docara genera durante la compilación. El script de `assets/` añade la interacción en el navegador.

En la página se utiliza la misma sintaxis que para los componentes de SIMAI Framework:

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## Qué puedes cambiar

| Archivo | Qué puedes cambiar |
|---|---|
| `manifest.json` | Los parámetros del componente y los elementos secundarios permitidos |
| `view/es.json` | Los elementos que lo componen y sus etiquetas |
| `template/default.php` | El marcado que envuelve los elementos |
| `assets/*.css`, `assets/*.js` | La apariencia y el comportamiento en el navegador |

Los componentes del ejemplo no envían datos por la red. El generador prepara el comando y la calculadora obtiene el total en el navegador.

## Véase también

- [Componentes de SIMAI Framework](/es/components/simai-framework/smart-ui/)
- [Pie de página](../region-footer/)
