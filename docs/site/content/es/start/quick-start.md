---
tags: [instalación, instalar, install, primeros-pasos]
---

# Inicio rápido

En cuatro pasos pasarás de un directorio vacío a un sitio que puedes abrir por HTTP. Para compilarlo necesitas PHP 8.2 o posterior con las extensiones `ctype`, `dom`, `intl`, `json`, `libxml` y `mbstring`, además de Composer y Node.js 20 o posterior. El sitio generado es estático. Estas herramientas solo son necesarias en el equipo o servidor de compilación.

## 1. Crea un proyecto

Instala el paquete estable de Docara en el directorio del nuevo proyecto. Composer lo obtiene de Packagist.

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer registra la versión exacta en `composer.lock`. El ejecutable `vendor/bin/docara` pertenece a ese proyecto. `init` acepta un directorio vacío o uno que solo contenga los elementos verificados de la instalación de `simai/docara`: `composer.json`, `composer.lock` y `vendor/`. También puedes conservar `.git/`, `.gitignore`, `.gitattributes`, `.DS_Store` y tu archivo `AGENTS.md`. `init` los deja intactos.

La ruta puede ser absoluta o relativa al directorio actual. Si omites la ruta, `init` trabaja en el directorio actual. Consulta las demás opciones en [Plantillas y entorno de desarrollo](/es/start/templates/).

## 2. Compila el directorio de producción

```bash
php vendor/bin/docara build production
```

El resultado estará en `build_production`.

## 3. Verifica el sitio estático

```bash
php vendor/bin/docara verify-static build_production
```

Continúa cuando el comando termine correctamente. El verificador comprueba las páginas, los enlaces internos y sus fragmentos, los recursos, la búsqueda, los planes resueltos, el catálogo de componentes y la proyección de Framework.

## 4. Abre el sitio por HTTP

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Cuando aparezca esta línea:

```text
Server started on http://127.0.0.1:8000
```

Abre `http://127.0.0.1:8000` en el navegador. Comprueba que se carga la página de inicio de Docara y que funcionan los enlaces y los estilos. El servidor ocupa la terminal actual. Pulsa `Ctrl+C` cuando termines.

Abre el sitio por HTTP. Si abres `build_production/index.html` mediante `file://`, no podrás verificar las rutas legibles, `base_url`, la búsqueda ni la carga de recursos.

## Edita una página

1. Abre `content/en/index.md` (o `content/ru/index.md` si elegiste la plantilla en ruso).
2. Cambia el título o el texto.
3. Después de una primera compilación completa, ejecuta `php vendor/bin/docara build production --page=/`.
4. Vuelve a ejecutar `verify-static`.
5. Reinicia la vista previa HTTP o ejecuta `serve production` sin `--no-build` para volver a compilar antes de servir el sitio.

Una página Markdown normal no necesita un archivo JSON. Los ajustes del sitio se guardan en `docara.json`. Añade un `section.json` si necesitas ajustes heredables para un directorio, y un archivo contiguo `<page>.page.json` para configurar una sola página. La plantilla incluye estos archivos como ejemplos funcionales; son opcionales.

Usa `--page` para modificar una página Markdown existente que ya tenga asignada su ruta. Si añades, renombras o eliminas archivos `.md`, o cambias rutas, menús, ajustes globales o el archivo de bloqueo de Framework, ejecuta una compilación completa con `php vendor/bin/docara build production`.

La plantilla define `default_locale`, un registro explícito de `locales`, `locale_routing` sin prefijo de idioma y un archivo declarativo `redirects_file`. Para añadir otro idioma, consulta [Sitio multilingüe](/es/authoring/multilingual-site/). Para publicar otra versión de la documentación, crea una variante del sitio y un directorio de salida independientes.

## Qué guardar en Git

Guarda en el repositorio todo lo que crea `init`, incluido `.docara/engine/`. Los comandos `docara update` y `docara upgrade` usan estos archivos para verificar el proyecto. Excluye las dependencias y los resultados de compilación con un `.gitignore` como este:

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

`build_production.docara/`, junto al sitio compilado, contiene los informes que necesita `verify-static`. La regla `/build_*` excluye tanto ese directorio como los archivos de bloqueo `build_*.docara-lock`.

## Lecturas recomendadas

- [Plantillas y entorno de desarrollo](/es/start/templates/): qué archivos crea `init` y cómo comprobar la instalación
- [Archivos del proyecto](/es/start/project-files/)
- [Cómo funcionan los componentes](/es/start/component-model/)
- [Tutorial: tu primera página de presentación](/es/start/first-landing/)
- [Redacción de páginas](/es/authoring/)
- [Configuración del sitio](/es/settings/)
- [Verificación de la compilación](/es/build/verify/)
- [Publicación y reversión](/es/build/publish/)
- [Alojamiento del sitio](/es/build/hosting/)
- [Compilación en CI](/es/build/ci/)
