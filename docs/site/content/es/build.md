# Compilación y publicación

Para compilar necesitas PHP y Node.js 20 o posterior. No hace falta instalar Vite, paquetes npm ni otras herramientas de compilación de interfaces. El comando lee Markdown y JSON, comprueba el archivo de bloqueo de Framework y genera un directorio estático listo para publicar. Node.js ejecuta el código de composición de páginas de SIMAI Framework.

## Proceso de publicación

:::steps
1. Genera la versión de `production`.
2. Verifícala con `verify-static`.
3. Abre el mismo resultado por HTTP con `serve --no-build`.
4. Antes de publicarlo, copia el directorio verificado al entorno de preproducción.
5. Compara las sumas de comprobación, prueba las funciones básicas y solo entonces dirige el tráfico al nuevo sitio.
6. En caso de error, restaura el directorio guardado de la versión anterior.

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

La vista previa ocupa el terminal hasta que pulses `Ctrl+C`. Utiliza HTTP en lugar de `file://`.

## Guías

- [Compilar el sitio](/es/build/php-only/): comandos, directorio resultante y reproducibilidad.
- [Vista previa local](/es/build/local-preview/)
- [Verificar la compilación](/es/build/verify/)
- [Compilar en CI](/es/build/ci/): comandos para cualquier sistema de integración continua y un flujo de GitHub Actions para GitHub Pages.
- [Alojar el sitio](/es/build/hosting/)
- [Publicar y revertir una versión](/es/build/publish/)
- [Compilar para un portal](/es/build/portal/)
- [Actualizar Docara](/es/build/update/), incluida la migración de 2.x a 3.0.

Una verificación local satisfactoria comprueba el directorio generado. La publicación de una versión o el despliegue en producción requieren su propia autorización.
