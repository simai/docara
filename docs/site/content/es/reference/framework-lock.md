---
description: "Consulta las revisiones exactas de Core y Smart, los manifiestos, la política del proyecto consumidor, los hashes y los recursos que fija simai-framework.lock.json."
---

# Archivo de bloqueo de SIMAI Framework

`simai-framework.lock.json` (Framework lock) reúne las revisiones exactas de Core y Smart, la identidad del registro, los manifiestos, la política del consumidor, los hashes y la relación de recursos que se distribuyen. Además de los artefactos Smart y la tipografía, fija el paquete local de ejecución de Core: el JavaScript de arranque, los fragmentos de webpack y de idioma necesarios, Material Symbols, los recursos de componentes admitidos y las utilidades que usa Docara.

## Por qué existe un archivo de bloqueo independiente

El JSON de presentación determina el aspecto de la página. La admisión de componentes Smart depende de una entrada inmutable e independiente que define lo que está disponible en tiempo de ejecución. Puedes validarla y compararla entre compilaciones.

Las referencias variables como `main`, `master` y `latest` están prohibidas. Antes de publicar, Docara comprueba con SHA-256 los archivos que va a distribuir. El manifiesto del paquete de ejecución registra cada ruta relativa a la distribución y un inventario general ordenado por ruta. Las rutas se conservan relativas a `distr` porque Core resuelve los fragmentos de carga diferida y las utilidades a partir de `window.sfPath`.

## Qué comprobar

1. El esquema del archivo es `docara.framework_lock.v1`.
2. Cada revisión es inmutable.
3. El manifiesto suministrado y la revisión del proveedor coinciden con el archivo de bloqueo.
4. El plan de recursos incluye únicamente las dependencias permitidas y los contratos que autorizan omisiones.
5. La compilación y `verify-static` se completan con exactamente las mismas entradas.

La compilación de Docara prescinde de jsDelivr, Google Fonts y otros servidores externos de recursos. Publica Inter, Material Symbols, Core, las utilidades y los recursos Smart admitidos en `_docara/vendor` y `_docara/framework`. Los enlaces externos incluidos en el contenido siguen siendo enlaces normales, sin convertirse en dependencias de ejecución.

Para admitir un componente se necesitan un contrato de autoría completo, un manifiesto, sus dependencias, un renderizador en el entorno anfitrión, compatibilidad con los requisitos de accesibilidad, pruebas y una política de uso del consumidor. La mera presencia del nombre o del archivo de ejecución no basta.

Consulta la identidad exacta del sitio en `simai-framework.lock.json`, `build_<environment>.docara/resolved-page-plans.json` y `_docara/component-catalog.json`. Estos archivos generados reflejan cada compilación. Evita duplicar manualmente los commits, identificadores de pares y listas de componentes.

SIMAI Framework mantiene tanto los componentes Smart como los componentes de comportamiento de Core. Por ejemplo, `sf-scrollbar` proporciona los modos `overlay`, `persistent`, `standard` y `hidden`. Docara elige uno mediante `layout.scrollbar.preset`, sin copiar la implementación de la barra.

## Campos del archivo

`docara init` genera el archivo al crear el proyecto. Normalmente no requiere edición manual: la compilación verifica los hashes de los archivos fijados. Las tablas indican qué se fija.

### Versión y compilación de SIMAI Framework

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### Archivos y recursos

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### Iconos y fuentes

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### Descripciones de componentes

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Verificación de componentes Smart

Consulta qué admite la instalación con `docara atlas --json` y `docara inspect smart <id> --json`. La identidad neutral es `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`. El alias de compatibilidad del almacenamiento, el adaptador del proveedor y la ABI de la plantilla se indican por separado.

El grupo de controles de formulario admitido comprende `ui.input`, `ui.dropdown` y `ui.checkbox`. Un desplegable con opciones depende de la versión exacta fijada de `ui.list-item`, que solo admite texto. La admisión no se extiende a iconos, avatares ni etiquetas asociados.

Antes de publicar un componente Smart, se comprueban su esquema, el responsable de la distribución, el espacio de nombres, la plantilla, los recursos, la hidratación y los hashes.

## Almacenamiento alternativo en el navegador

Si la versión fijada de Core usa almacenamiento del navegador, la capa de integración puede proporcionar un respaldo limitado en memoria para la página actual. Los datos no persisten y no se introduce una implementación aparte de SIMAI Framework.

## Alcance

El archivo de bloqueo acredita el contrato de uso limitado de una compilación concreta. La presencia de archivos en el paquete local no autoriza a usar cualquier componente de SIMAI Framework directamente. Tampoco certifica que el ecosistema esté listo para producción o para un lanzamiento público, ni concede derechos para redistribuir otros archivos de origen.

## Véase también

- [Esquemas JSON](/es/reference/schemas/)
- [Actualizar Docara](/es/build/update/): cómo cambia la versión fijada.
- [Componentes Smart](/es/development/smart-components/): admisión de componentes mediante el archivo de bloqueo.
