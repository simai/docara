# Archivos del proyecto

Un proyecto nuevo contiene tres archivos JSON en el directorio raíz, un directorio con las páginas y un archivo interno donde Docara registra los archivos que administra.

## Estructura del proyecto

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  es/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # composición opcional de esta página
translations.lock.json  # estado aceptado de las traducciones (opcional)
.docara/
  engine/
    ownership.json
```

## Configuración del sitio, las secciones y las páginas

`docara.json` establece la configuración general e indica el archivo `redirects_file`. `redirects.json` relaciona las direcciones internas antiguas con sus destinos. Puedes omitir el campo y el archivo si no necesitas conservar direcciones anteriores. Cada `section.json` se aplica a su directorio y a sus subdirectorios. Créalo solo cuando esa rama necesite ajustes propios.

El archivo opcional `<page>.page.json` permite configurar una sola página. `install.md` se compila sin `install.page.json` y hereda los ajustes del sitio y de las secciones superiores. Usa JSON solo para cambiar la ruta, el diseño, la navegación, la disposición u otro comportamiento de esa página. Define `title`, `description`, `tags`, `draft` y `translation_key` en los metadatos iniciales del Markdown.

Se recomienda una estructura plana: `content/es/guides.md` corresponde a la ruta `/es/guides/`, y el directorio contiguo `content/es/guides/` contiene las páginas hijas y el archivo `section.json`. Docara también admite `content/es/guides/index.md`. Si creas ambas variantes, la compilación se detiene con `PAGE_SOURCE_ROUTE_AMBIGUOUS`.

Usa el mismo nombre, `section.json`, en todos los niveles, sin guion bajo inicial. Si un proyecto antiguo aún contiene `_section.json`, cámbiale el nombre: la compilación se detiene con `SECTION_DESCRIPTOR_LEGACY_NAME` para evitar que se pierda la configuración.

## Qué genera Docara

`build_local` y `build_production` contienen los resultados de las compilaciones. El directorio interno `_docara` también se genera durante la compilación.

`.docara/engine` contiene los archivos que administra el paquete Docara. `ownership.json` enumera esos archivos. Durante una actualización, Docara guarda temporalmente el plan y los paquetes verificados para poder revertirla. Deja estos archivos bajo el control de Docara.

## Archivos que administras tú

`content`, `assets`, los JSON del directorio raíz y `composer.lock` pertenecen al proyecto. Las actualizaciones de Docara los conservan.

- `examples/` contiene el código fuente de los ejemplos interactivos. Un directorio de ejemplo puede compartirse entre varias páginas e idiomas.
- Solo el comando protegido `translations accept` modifica `translations.lock.json`. Consultar el estado de las traducciones o compilar el sitio conserva su contenido.
- El directorio raíz `assets/` es adecuado para logotipos y el icono del sitio. Puedes guardar las imágenes de las páginas junto al Markdown. Configura las rutas de los recursos de marca en `docara.json`. Docara las comprueba antes de limpiar la compilación anterior.

Continúa con: [Configuración del sitio, las secciones y las páginas y su herencia](/es/settings/levels-and-inheritance/).
