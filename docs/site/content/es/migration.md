# Migrar un sitio existente

Para migrar un sitio creado con otro generador, crea un directorio nuevo, traslada el contenido compatible y compara los resultados antes de cambiar la publicación. Docara no convierte el sitio automáticamente.

Si el proyecto ya se compila con Docara 2.x, puedes conservar su directorio. Sigue los pasos para [migrar de 2.x a 3.0](/es/build/update/#migración-de-2-x-a-3-0).

## Pasos de migración

1. Registra la revisión de origen, guarda una compilación funcional y conserva la lista de URL públicas.
2. Crea un proyecto con `docara init` en un directorio vacío.
3. Traslada el Markdown y los recursos del proyecto. Define la configuración en
   `docara.json`, `section.json` y `<page>.page.json`.
4. Registra las URL públicas anteriores en `redirects.json`.
5. Ejecuta `build production` y `verify-static build_production`.
6. Compara por HTTP el contenido, las rutas, la búsqueda, los temas y el diseño en distintos tamaños de pantalla.
7. Guarda una copia del directorio publicado y comprueba que puedes restaurarla.

Puedes dejar atrás el código, las plantillas y las herramientas de compilación de la interfaz anterior. Los componentes registrados y SIMAI Framework generan la nueva interfaz.

:::ui.alert
{"type":"info","variant":"default","title":"La migración es explícita","supporting-text":"El comando init crea un proyecto nuevo. No convierte un directorio existente.","closable":false,"aria-label":"La migración se realiza en un directorio nuevo"}

:::
