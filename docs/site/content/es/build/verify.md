---
description: verify-static verifica el sitio generado leyendo sus archivos estáticos. Informa de los incumplimientos del contrato sin ejecutar el PHP del proyecto ni modificar el resultado.
---

# Verificar la compilación

`verify-static` comprueba la salida portátil ya compilada. Lee los archivos estáticos, sin ejecutar la configuración PHP del proyecto ni corregir los archivos. Si no puede confirmar que se cumple el contrato, la verificación falla.

## Especificar el directorio

```bash
php vendor/bin/docara verify-static build_production
```

## Directorio predeterminado

```bash
php vendor/bin/docara verify-static
```

Sin argumentos, se comprueba `build_production`.

## Registros de compilación

El verificador lee los registros del directorio contiguo `build_production.docara/`. En las compilaciones de Docara 3.0.0 también admite la ubicación anterior, `.docara/` dentro del resultado. Si ya has copiado el sitio al alojamiento sin los registros, indica explícitamente su directorio:

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

Si los registros están fuera pero el directorio verificado aún contiene `.docara/`, la comprobación falla con `@build-receipts-in-output`. Los archivos internos de compilación no deben publicarse.

## Qué se verifica

- El manifiesto `resolved-page-plans.json` de los registros de compilación.
- La correspondencia entre las páginas declaradas y los archivos generados.
- Las rutas, los enlaces y los fragmentos locales.
- Los ID de HTML duplicados y la codificación de los fragmentos.
- Los recursos que se publican con el contenido.
- El índice de búsqueda y la versión fijada del motor de búsqueda.
- El registro de redirecciones, las páginas estáticas de redirección y sus destinos.
- El catálogo efectivo de componentes y los archivos Markdown que definen sus páginas.
- La correspondencia exacta de los recursos de SIMAI Framework y los archivos compartidos `docara-shell.<sha256>.css`. Cada archivo debe contener los bytes exactos de sus fuentes CSS. La página debe cargarlos en el orden indicado por el registro, contener exactamente el CSS que necesita y conservar el orden de la cascada.
- Que no falte ni sobre ningún elemento de los contemplados por el manifiesto.

Un código de salida satisfactorio confirma que el directorio verificado es coherente. La publicación y el despliegue en producción requieren una autorización independiente.

## Ciclo recomendado

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abre `http://127.0.0.1:8000`. Comprueba la raíz, una página anidada, la búsqueda y un enlace con fragmento. Pulsa `Ctrl+C`.

Con `--no-build`, la vista previa sirve exactamente el directorio que acaba de superar la verificación. No uses `file://`.

## Si falla la verificación

1. Detén la publicación del directorio.
2. Localiza el primer marcador de diagnóstico o archivo en la salida.
3. Corrige el Markdown o JSON de origen, o el archivo de entrada del componente responsable.
4. Evita editar `build_production` a mano.
5. Repite la compilación y la verificación en el mismo orden.

Marcadores frecuentes para enlaces y fragmentos:

- `@missing-fragment`;
- `@duplicate-html-id`;
- `@unsafe-fragment-encoding`.

La [referencia de verificación de compilaciones](/es/reference/errors/verify-static/) explica cada marcador, su causa y su solución. La [referencia de códigos de error](/es/reference/errors/) recoge los errores de compilación. Si la causa sigue sin estar clara, conserva el comando, su código de salida, la salida completa, la revisión exacta de las fuentes y la ruta del directorio verificado.

## Peso de las páginas

`verify-static` no limita el tamaño de las páginas. Ejecuta una comprobación independiente sobre el directorio generado para detectar imágenes pesadas o fuentes innecesarias antes de publicar:

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

El script suma el HTML de cada página y los archivos que obliga a cargar: hojas de estilo y sus `@import`, scripts, precargas, icono del sitio, imágenes (la variante mayor de `srcset`), fuentes y fondos CSS. Solo cuenta una fuente de `@font-face` o una `url()` de una regla si la página tiene todas las clases del selector. Para fuentes con `unicode-range`, el texto debe incluir un carácter del intervalo. De las variantes de una familia se cuenta la más cercana al peso normal (400); el navegador solo carga las demás si las utiliza un texto o un icono. Cada archivo se cuenta una vez por página. El análisis estático no detecta las cargas posteriores de los scripts, que en el sitio de documentación suman unos 0,8 MB por página.

La comprobación falla si:

- La página supera `max_page_bytes` (3 MB de forma predeterminada).
- Una imagen supera `max_image_bytes` (1 MB de forma predeterminada).
- Una página carga la fuente Material Symbols completa sin utilizar variantes de iconos ni iconos ajenos al subconjunto de la interfaz.
- Las dimensiones de la imagen de mapa de bits de un `<img>` con `width` o `height` superan la medida indicada por un factor mayor que `image_oversize_ratio` (2,5 de forma predeterminada).

Define los límites en un archivo JSON. Para establecerlos por página, usa `pages`:

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/ru/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

Los parámetros `--max-page-bytes`, `--max-image-bytes`, `--image-oversize-ratio` y `--base-url` prevalecen sobre el archivo. `--json` genera un informe legible por máquinas. Se excluyen las páginas de redirección.

## Comprobar la reproducibilidad

Para verificar una versión candidata, compila dos veces a partir del mismo árbol inmutable de fuentes en dos destinos vacíos y compara el resumen canónico de ambos árboles. Un árbol de trabajo mutable o un antiguo `build_*` ignorado por Git no sirven como evidencia exacta.

[Por qué la salida debe ser determinista](/es/build/php-only/#reproducibilidad).
