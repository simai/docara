---
description: "Cómo compilar y abrir el sitio en tu equipo con el comando serve y qué comprobar en el navegador."
---

# Vista previa local

El comando `serve` compila el entorno elegido y después inicia el servidor integrado de PHP.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Si el sitio ya está compilado, añade `--no-build`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

En ServBay u otro servidor web local, apunta la raíz de documentos al contenido de `build_local` o `build_production`. No la dirijas a las fuentes Markdown y JSON.

Después de iniciar el servidor, comprueba la página principal, una ruta anidada, los temas claro y oscuro y las pestañas Red y Consola del navegador.

En una página con varios encabezados H2/H3, comprueba además:

- En escritorio, el índice permanece fijo a la derecha y la ruta de navegación y los enlaces anterior/siguiente llevan a las páginas previstas.
- Hasta 1152 px de anchura, se accede al índice a través del elemento details nativo que aparece encima del artículo.
- Hasta 704 px, los enlaces anterior/siguiente se disponen en una columna sin desbordamiento horizontal.
- Tab muestra un foco visible, Intro abre los enlaces y al seguir un `#fragment` el encabezado correspondiente queda a la vista.
- Los tres elementos de navegación conservan un contraste adecuado tanto con el tema claro como con el oscuro.

## Véase también

- [Verificar la compilación](/es/build/verify/)
- [Compilar el sitio](/es/build/php-only/)
- [Comando serve](/es/reference/cli/)
