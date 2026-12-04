---
description: Cómo verificar un paquete de publicación, publicar solo el directorio que ha superado verify-static y volver a un directorio aceptado sin recompilar.
tags: [despliegue, publicación, deploy]
---

# Publicar y revertir una versión

Publica solo el directorio que haya superado `verify-static`. Este procedimiento sirve para cualquier alojamiento: utiliza los comandos de copia y cambio de versión propios de tu infraestructura.

## Preparar un paquete verificable

Un paquete listo para publicar todavía no se ha publicado. Desde una copia limpia de la revisión exacta, crea el ZIP con `scripts/build-release-package.php` y verifica su `release-manifest.json` con `scripts/verify-release-package.php`. Dos copias independientes con la misma revisión, versión y etiqueta prevista deben producir archivos ZIP, manifiestos y sumas de comprobación idénticos byte a byte.

El manifiesto registra la revisión de las fuentes, el SHA-256 del archivo comprimido y de cada archivo, la versión fijada de SIMAI Framework, la asignación de archivos a sus responsables y la lista de materiales de software (SBOM). El ZIP excluye Git, CI, pruebas, informes internos, cachés locales y credenciales. Mantén `published=false` hasta que se decida publicar.

Antes de actualizar, guarda el proyecto y su `composer.lock`. Instala el ZIP exacto, ejecuta `update --verify` y `update --dry-run` y, tras revisar las operaciones, ejecuta `update --apply`. El proyecto conserva sus textos, recursos, `docara.json`, ajustes de secciones y páginas y los `lang.json` de cada idioma. En caso de error, ejecuta `update --rollback=<id>` y comprueba los hashes restaurados de los archivos del motor y el archivo de bloqueo.

Detén la publicación si:

- La revisión o algún hash no coincide.
- La asignación de archivos no se respeta o es desconocida.
- El plan ha quedado obsoleto o el paquete de reversión está dañado.
- Alguna dependencia carece de una versión fijada con exactitud.
- La compilación contiene un enlace roto.
- No se han superado las pruebas de navegador o de seguridad.
- El ZIP no se reproduce en una segunda copia de trabajo limpia.

## 1. Definir la dirección del sitio

Antes de compilar, configura `base_url` en `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "base_url": "/docs/"
}
```

Usa `"/"` para la raíz del dominio y `"/docs/"` para un subdirectorio. No corrijas manualmente los enlaces tras la compilación.

## 2. Compilar y verificar

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Si el comando devuelve un código distinto de cero, detén la publicación.

## 3. Registrar la huella del directorio

Genera una lista de los archivos del directorio verificado y sus hashes. Por ejemplo, si dispones de `shasum`:

```bash
(
  cd build_production
  find . -type f -exec shasum -a 256 {} \; | LC_ALL=C sort
) > build_production.manifest.sha256
shasum -a 256 build_production.manifest.sha256
```

Guarda la lista con los registros de despliegue, fuera del directorio que se va a publicar. Usa el mismo comando para calcular los hashes del directorio de origen y del de preproducción.

## 4. Copiar a un directorio de preproducción nuevo

Crea un directorio nuevo cuyo nombre identifique la versión para evitar sobrescribir el que está en servicio. Por ejemplo:

```text
releases/2026-07-19T120000Z/
```

Copia únicamente el contenido de `build_production`. Utiliza el mecanismo de acceso de tu infraestructura para proporcionar las credenciales. No las guardes en las fuentes de Docara, el historial de comandos, Markdown ni el sitio compilado.

Después de copiar, genera la misma lista de archivos para el directorio de preproducción y compárala con la de origen. Si no coinciden, detén el cambio de versión.

## 5. Comprobar las funciones principales

Antes del cambio, verifica lo siguiente mediante una dirección de preproducción o una asignación local:

1. La página principal devuelve un código HTTP de éxito.
2. Una página anidada se abre desde su propia dirección.
3. El CSS, los recursos de Framework, el logotipo y el icono del sitio se cargan sin errores 404.
4. La búsqueda encuentra una página conocida.
5. Un enlace `#…` a un encabezado desplaza la página hasta él.
6. Los temas claro, oscuro y del sistema son legibles.
7. Ninguna redirección sale de `base_url`.

Haz las pruebas sobre los archivos del directorio de preproducción cuya huella ya has comparado.

## 6. Cambiar de versión en un solo paso

Si el alojamiento admite directorios por versión, actualiza un único enlace para que apunte al nuevo directorio. En caso contrario, utiliza el despliegue atómico de la plataforma. Conserva la última versión funcional hasta terminar las comprobaciones posteriores.

Repite enseguida la prueba básica desde la dirección pública.

## 7. Revertir el cambio

Si aparecen errores 404, faltan recursos, deja de funcionar la búsqueda, cambia incorrectamente el prefijo de las direcciones o se produce otro fallo:

1. Detén los demás cambios.
2. Vuelve a apuntar el enlace a la versión anterior verificada.
3. Comprueba otra vez la página principal, una página anidada, los recursos y la búsqueda.
4. Anota la huella de la versión fallida y el síntoma.
5. Corrige las fuentes y repite el flujo: compilación, verificación y copia al directorio de preproducción.

La reversión recupera el directorio inmutable que ya había pasado las pruebas, sin recompilar la versión anterior.

## Alcance del procedimiento

Las comprobaciones locales y de preproducción deben complementarse con los requisitos del sitio en producción sobre seguridad, accesibilidad, licencias, permisos y ventanas de cambio. El flujo anterior basado en Node y Yarn tampoco certifica que un despliegue portátil esté listo.

## Véase también

- [Verificar la compilación](/es/build/verify/)
- [Alojar el sitio](/es/build/hosting/)
- [Actualizar Docara](/es/build/update/)
- [SEO y GEO](/es/settings/seo-and-geo/): cómo encuentran el sitio publicado los buscadores y los asistentes de IA.
