:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Sitios de documentación con Markdown

Docara convierte archivos Markdown en un sitio estático con menú, búsqueda y varios idiomas. Comprueba los enlaces antes de publicar. Funciona en GitHub Pages y en cualquier servicio de alojamiento estático.

[Empezar](/es/start/quick-start/)

[Documentación](/es/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### Documentación como código

```markdown
# Inicio rápido
Instala el paquete y crea un sitio.

1. composer require simai/docara
2. docara init .
```

El texto se guarda en archivos Markdown junto al proyecto. Al editar un archivo, actualizas su página. GitHub conserva el historial y puedes revisar los cambios mediante solicitudes de incorporación.
:::

:::card
### Un sitio estático listo para publicar

:icon[check_circle]{scheme=success} Compilar el sitio\
:icon[check_circle]{scheme=success} Verificar los enlaces y la búsqueda\
:icon[check_circle]{scheme=success} Publicar en GitHub Pages

Puedes compilar directamente en GitHub y publicar en GitHub Pages o en otro servicio de alojamiento. Solo se sirven archivos, sin un servidor de aplicaciones ni una base de datos. Esto agiliza la entrega y permite usar el alojamiento gratuito de GitHub Pages.
:::

:::card
### Bloques listos para usar

:badge[Pasos]{size=1} :badge[Tarjetas]{size=1} :badge[Pestañas]{size=1} :badge[Diagramas]{size=1} :badge[Tablas]{size=1}
:badge[Avisos]{size=1} :badge[Cabeceras]{size=1} :badge[Columnas]{size=1} :badge[Ejemplos]{size=1}

Combina estos bloques para crear manuales de referencia, guías y páginas de presentación.
:::
::::

## Cómo funciona

::::grid {columns=3 gap=4}
:::card
### 1. Escribe en Markdown

```markdown
## Instalación
Ejecuta en el terminal:
`composer require simai/docara`
```

Cada página es un archivo de la carpeta `docs/`. Los bloques también se escriben en Markdown: `:::steps`,
`:::tabs`, `:::card`.
:::

:::card
### 2. Envía los cambios a GitHub

```bash
git commit -m "Página de instalación"
git push
```

Utiliza `git push` o una solicitud de incorporación, igual que con el código.
:::

:::card
### 3. El sitio se actualiza automáticamente

```text
✓ Compilación   ✓ Verificación   ✓ GitHub Pages
```

GitHub Actions compila el sitio, lo verifica y lo publica en GitHub Pages. Si falla una comprobación, se sigue sirviendo la versión anterior.
:::
::::

:::container {width=full space=7}
Encontrarás un flujo de trabajo de GitHub Actions listo para usar en [Compilar en CI](/es/build/ci/).
:::

## Bloques para crear una página

Los ejemplos son interactivos. Cambia de pestaña para ver el Markdown que genera cada uno.

:::::tabs
### Pasos

::::example
```markdown
:::steps {current=2}
1. Crea el proyecto.
2. Añade páginas.
3. Publica el sitio.
:::
```
::::

### Tarjetas

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

Las páginas son archivos de texto con encabezados y listas.
:::

:::card
#### JSON

Configuración del sitio, las secciones y las páginas.
:::

:::card
#### PHP

Un paquete de Composer se encarga de la compilación y la verificación.
:::
::::
```
::::

### Pestañas

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### Archivo comprimido
Descarga el archivo y descomprímelo en un directorio vacío.
### Resultado
El sitio generado aparecerá en el directorio de compilación.
:::
````
::::

### Código

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'es',
];
````
`````
::::

### Terminal

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### Árbol de archivos

::::example
```markdown
:::tree
- content
  - es
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### Diagrama

::::example
```markdown
:::diagram {title="Publicación de una página de documentación" label="El borrador en Markdown pasa a la compilación. Si supera las comprobaciones, se publica. En caso contrario, se corrigen los errores y se vuelve a compilar."}
flowchart LR
  draft[Borrador en Markdown] --> build(Compilar el sitio)
  build --> check{¿Supera las comprobaciones?}
  check -->|sí| publish[Publicar]
  check -->|no| fix[Corregir errores]
  fix --> build
:::
```
::::

### Bloque desplegable

::::example
```markdown
:::details
#### ¿Qué hago si se detiene la compilación?

Docara indica el código de error, el archivo afectado y qué corregir. Edita el archivo y vuelve a compilar.
:::
```
::::

### Aviso

::::example
```markdown
:::alert {type=info}
#### Información útil

Continúa con el procedimiento habitual.
:::
```
::::
:::::

## Para equipos y proyectos grandes

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [Varios idiomas](/es/authoring/multilingual-site/)

Cada idioma tiene su propia carpeta. Docara detecta qué traducciones se han quedado atrás y puede limitar la publicación a las páginas actualizadas.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [Búsqueda sin servidor](/es/settings/search/)

El índice se genera al compilar el sitio. Las búsquedas se resuelven en el navegador del lector sin enviar consultas a un servidor.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [Preferencias de lectura](/es/settings/reader-preferences/)

Cada lector puede elegir el tema claro u oscuro, el tamaño de letra y la anchura del texto.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [Verificación antes de publicar](/es/build/verify/)

Docara comprueba los enlaces, archivos y búsqueda antes de publicar. Si algo falla, el sitio no se despliega.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Instalación con Composer](/es/build/update/)

Docara es un paquete PHP convencional, `simai/docara`, con la versión fijada en `composer.lock`. Se actualiza con un comando y restaura automáticamente la versión anterior en caso de error.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [Documentación detallada](/es/start/)

Consulta un ejemplo interactivo de cada bloque y las instrucciones para configurar, compilar y publicar el sitio.
:::
::::

## Trabajar con agentes de IA

Puedes usar Docara sin IA. Si escribes con Claude Code o Codex, instala la habilidad de Docara para que el agente conozca sus bloques y las reglas del sitio, y compruebe su trabajo mediante una compilación.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### Traducir páginas

El agente traduce y Docara comprueba que las páginas conserven su estructura y que la traducción siga al día con el original.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### Migrar contenido

El agente convierte un README, una carpeta `docs/` o unas notas en páginas de Docara con navegación y búsqueda.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### Crear páginas a partir de una descripción

Pídele «Añade una página de instalación con una pestaña por sistema operativo». El agente la compondrá con los bloques disponibles.
:::
::::

:::container {width=full space=7}
[Cómo instalar la habilidad](/es/start/ai-agent/). El agente compila y verifica el sitio. Tú decides cuándo publicarlo.
:::

## Preguntas frecuentes

:::details {layout=lines}
### ¿Necesito un servidor y una base de datos?

No. El sitio generado consta de archivos estáticos HTML, CSS y JavaScript. PHP 8.2+, Composer y Node.js 20+ solo se necesitan en la máquina de compilación, ya sea tu ordenador o un entorno de GitHub Actions.
:::

:::details {layout=lines}
### ¿Puedo crear algo más que documentación?

Sí. Los mismos bloques sirven para crear una página de presentación, una página de producto o una sección de ejemplos. La página de inicio dispone de una plantilla `landing`.
:::

:::details {layout=lines}
### ¿Cómo actualizo Docara?

Ejecuta `php vendor/bin/docara upgrade`. Docara compila y verifica el sitio en un directorio aparte con la nueva versión antes de sustituir la anterior. Si algo falla, se conserva la versión existente.
:::

:::details {layout=lines}
### ¿Es obligatorio usar IA?

No. Puedes hacerlo todo editando archivos y ejecutando los comandos habituales. La habilidad para agentes de IA es opcional.
:::

:::details {space=7 layout=lines}
### ¿En qué se diferencia Docara de VitePress y Docusaurus?

Docara se instala con Composer como un paquete PHP, en lugar de usar npm. Incluye búsqueda, verificación de enlaces antes de publicar y seguimiento de las traducciones.
:::

:::surface {width=full tone=muted padding=xl space=0}
## Empieza con una frase o tres comandos

Pide al agente que cree el sitio o instala Docara por tu cuenta. Puedes compilar en tu ordenador y en GitHub Actions.

:button[Encargar al agente]{href=/es/start/ai-agent/} :button[Inicio rápido]{href=/es/start/quick-start/ variant=outline scheme=on-surface}
:::
