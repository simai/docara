---
description: Qué es Docara, cuándo elegirla, cuáles son sus límites, qué necesitas para compilar un sitio y cómo se compara con VitePress, Docusaurus y MkDocs.
tags: [docara, introducción, comparación, vitepress, docusaurus, mkdocs, requisitos]
---

# Qué es Docara

Docara genera sitios estáticos de documentación. Escribes las páginas en Markdown y la configuración en unos pocos archivos JSON. Docara se encarga de crear los menús, la búsqueda, los índices de página, los enlaces a la página anterior y siguiente, los ejemplos interactivos y una interfaz uniforme con componentes de [SIMAI Framework](https://github.com/simai/ui). El resultado son archivos HTML, CSS y JavaScript que puedes publicar en cualquier alojamiento web.

Docara se distribuye como el paquete de código abierto `simai/docara` para Composer, con licencia Apache 2.0. También permite crear páginas de presentación a partir de los mismos archivos fuente. Puedes elegir entre dos diseños predefinidos: documentación (`docs`) y página de presentación (`landing`).

## Cuándo elegir Docara

- Tu equipo trabaja con PHP y Composer y quiere evitar el mantenimiento de un proceso de compilación independiente para el frontend o de un tema propio.
- Quieres generar todo el sitio a partir de archivos del repositorio y publicarlo como un directorio estático, sin base de datos ni código de servidor.
- Necesitas validaciones estrictas: un campo de configuración desconocido o un parámetro de componente incorrecto detiene la compilación. Antes de publicar, [`verify-static`](/es/build/verify/) detecta enlaces rotos, destinos de ancla inexistentes y archivos que faltan en el directorio generado.
- El sitio tiene varios idiomas, incluidos idiomas que se escriben de derecha a izquierda. Cada idioma tiene sus propias páginas, etiquetas de interfaz y direcciones.
- Quieres que la interfaz sea coherente con la de otros productos que usan SIMAI Framework.

## Limitaciones

- **Sitio estático.** El servidor no ejecuta código PHP del proyecto. Docara no incluye procesamiento de formularios, autenticación ni otras funciones de servidor.
- **HTML y scripts en las páginas.** Docara elimina el HTML sin procesar de Markdown. Las extensiones se incorporan como componentes validados con parámetros definidos.
- **Una versión de la documentación por compilación.** Cada versión del producto requiere una compilación independiente en su propio directorio. No hay un selector de versiones integrado.
- **Búsqueda sencilla.** La búsqueda se ejecuta en el navegador y encuentra palabras por su prefijo. No corrige erratas ni analiza variantes morfológicas. Las etiquetas de página permiten definir sinónimos.
- **Catálogo de componentes limitado.** Puedes usar los componentes del [catálogo](/es/components/). Para añadir uno nuevo, un desarrollador debe seguir el [procedimiento de validación](/es/development/smart-components/).
- **Idiomas de las plantillas.** La plantilla `showcase` solo está disponible en ruso. La plantilla `minimal` crea un sitio en inglés o en ruso.

## Requisitos

En el equipo o servidor donde compiles el sitio necesitas:

- PHP 8.2 o posterior con las extensiones `ctype`, `dom`, `intl`, `json`, `libxml` y `mbstring`.
- Composer.
- Node.js 20 o posterior, accesible mediante el comando `node`. Los comandos que no compilan el sitio pueden ejecutarse sin Node.js.

El paquete de Docara incluye la versión fijada de SIMAI Framework. No hace falta instalarla por separado. Una vez generado el sitio, basta con un servidor web que sirva archivos estáticos. El alojamiento no necesita PHP, Composer ni Node.js.

Para leer la documentación se necesita un navegador moderno. Docara y SIMAI Framework utilizan funciones compatibles con Chromium, Gecko y WebKit. Las funciones exclusivas de un motor son mejoras opcionales: el sitio sigue funcionando sin ellas.

## Comparación con otros generadores

Las cuatro herramientas generan sitios estáticos de documentación a partir de Markdown. Las principales diferencias están en el entorno de compilación y en la forma de añadir extensiones.

| | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| Entorno de compilación | PHP, Composer y Node.js | Node.js | Node.js | Python |
| Formato de las páginas | Markdown y configuración JSON | Markdown con componentes Vue | Markdown y MDX con componentes React | Markdown y configuración YAML |
| Interfaz | SIMAI Framework | Tema predeterminado en Vue | Tema predeterminado en React | Temas como Material for MkDocs |
| Extensiones | Componentes validados según sus parámetros | Componentes Vue y plugins de Vite | Plugins y componentes React | Plugins de Python |
| Versiones de la documentación | Una compilación por versión | Gestión manual | Compatibilidad integrada | Plugins de terceros |
| Búsqueda | Integrada, en el navegador | Integrada o mediante un servicio externo | Servicio externo o plugins | Integrada, en el navegador |

Docara encaja en proyectos que ya utilizan PHP y SIMAI Framework, o que valoran más la validación estricta durante la compilación que la posibilidad de escribir JavaScript propio en las páginas. Si tu equipo trabaja con Vue o React y quiere insertar sus propios componentes interactivos, VitePress o Docusaurus pueden encajar mejor. Si el lenguaje principal de tu equipo es Python, MkDocs puede resultar más práctico.

## Consulta también

- [Primeros pasos](/es/start/): desde la introducción hasta la primera compilación.
- [Inicio rápido](/es/start/quick-start/): crea tu primer sitio en cuatro pasos.
- [Archivos del proyecto](/es/start/project-files/): conoce la estructura del proyecto.
- [Cómo funcionan los componentes](/es/start/component-model/): combina Markdown y componentes.
