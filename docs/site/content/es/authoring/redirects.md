---
description: Cómo redirigir una dirección antigua cuando cambia una ruta. Declara las redirecciones en redirects.json, sin crear páginas Markdown auxiliares ni escribir PHP.
---

# Redirecciones

Cuando cambia una ruta publicada, una redirección permite que los enlaces existentes sigan llevando al mismo contenido. En Docara portátil se declara como entrada de compilación, sin páginas Markdown auxiliares ni código PHP en el proyecto.

## Activación

Indica el nombre del archivo en la configuración del sitio:

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

Crea `redirects.json`:

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

`from` y `to` son rutas sin `/` inicial ni final. Un `to` vacío apunta a la portada de la `base_url` actual. El valor vacío de `from` se reserva para la redirección de idioma del sistema y no se permite en tu archivo. El compilador aplica `base_url` automáticamente.

### Ir directamente a una sección

Si una página antigua se ha convertido en una sección de otra página, añade a `to` el ancla de esa sección después de `#`, tal como figura en la dirección:

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#élément" }
```

El lector llega directamente al encabezado “Élément”. Se admiten anclas en cualquier idioma: la compilación utiliza codificación porcentual en la URL publicada (`%C3%A9l%C3%A9ment`) y el navegador busca el texto original del encabezado. `verify-static` falla si la página no contiene un elemento con ese `id`.

Con rutas simétricas para los idiomas, un paso de publicación independiente crea `/` → `/<default_locale>/`. Si se activa `legacy_unprefixed_redirects`, genera también redirecciones para las antiguas páginas sin prefijo. Se registran en `build_<environment>.docara/locale-routes.json`; no las dupliques en `redirects.json`.

## Resultado de la compilación

El directorio de la ruta antigua recibe un `index.html` estático con:

- Un enlace `canonical` al destino sin el ancla de la sección.
- La directiva `robots: noindex`.
- Una redirección mediante meta refresh.
- Un enlace visible normal al mismo destino.

`build_<environment>.docara/redirects.json` registra también el SHA-256 de la fuente normalizada de forma canónica, el idioma, `documentation_version`, `base_url`, la salida y las URL finales. Este registro permite verificar y publicar el resultado. El formato del JSON y el orden de las entradas no alteran el hash.

La página estática de respaldo no garantiza un código HTTP `301` o `308`; depende del alojamiento. Si necesitas uno para la migración pública de URL y su posicionamiento, genera la regla del servidor a partir de la misma lista validada y apruébala por separado.

## Errores que detienen la compilación

La compilación se detiene antes de limpiar la salida anterior cuando:

- El destino no corresponde a una página generada.
- El origen coincide con una página, carpeta, archivo o ruta de servicio.
- El origen y el destino son iguales.
- El destino es el origen de otra redirección y forman una cadena o un ciclo.
- Hay una URL externa, una consulta, un intento de salir del directorio o una codificación insegura.
- El ancla está vacía o contiene un espacio o un segundo carácter `#`.
- El archivo atraviesa un enlace simbólico o duro o no cumple el esquema.

El orden de los elementos en el arreglo de entrada no afecta al resultado: el registro y la salida se ordenan de forma canónica.

## Idiomas

Una redirección no demuestra que los contenidos sean equivalentes. Evita enviar al lector a otro idioma solo para eludir un 404. Conserva la referencia antigua o prepara una página en el mismo idioma en una variante independiente del sitio.

Tras cualquier cambio, ejecuta:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Comprueba por HTTP la URL de origen y un destino normal de la misma compilación.

## Véase también

- [Menú y secciones](/es/authoring/navigation/): cambios en la dirección de una página
- [Sitio multilingüe](/es/authoring/multilingual-site/): redirecciones de las antiguas rutas sin prefijo
- [Códigos de error de las redirecciones](/es/reference/errors/site/#redirecciones)
