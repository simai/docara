# Desarrollo de Docara

El [itinerario para desarrolladores y agentes de IA](/es/development/developer-sdk/#paso-a-paso) explica cómo encontrar una función, preparar un plan, previsualizar el resultado, probar el cambio sin escribir archivos (`dry-run`), aplicarlo mediante el hash del plan y verificarlo. Todos los pasos usan los mismos servicios internos de Docara.

Esta sección se dirige a quienes desarrollan el motor. Para crear un sitio convencional no hace falta modificar el tema: basta con PHP, Composer y Node.js 20+, como se explica en la [guía de inicio rápido](/es/start/quick-start/).

## Guías

- [Primeros pasos de desarrollo](/es/development/getting-started/)
- [Arquitectura](/es/development/architecture/)
- [Composición de la interfaz](/es/development/composition/), incluidos los diseños y bloques propios del proyecto
- [Componentes Smart](/es/development/smart-components/)
- [SDK para desarrolladores y agentes de IA](/es/development/developer-sdk/)
- [Pruebas](/es/development/testing/)
- [Ejemplos para desarrolladores](/es/development/examples/)

## Cómo desarrollar funciones

Empieza por Markdown estándar. Si resulta insuficiente, prueba primero un componente tipado de Docara y después un componente Smart de la versión fijada de SIMAI Framework. Si aún no existe un contrato ejecutable, registra la necesidad e indica una alternativa segura. Todo cambio debe respetar el esquema, el manifiesto del componente y la revisión exacta, e incluir pruebas de rechazo y comprobaciones en el navegador.

Elige la pieza más sencilla que resuelva el problema. La mera existencia de un componente Smart en Framework no justifica utilizarlo.

### 1. Prueba con Markdown estándar

Utiliza Markdown estándar si bastan un encabezado, texto, un enlace, una lista, una cita, un bloque de código, una imagen o una tabla pequeña.

Cuando amplíes el Markdown admitido, añade las pruebas de análisis y representación, la documentación y un caso de referencia. No habilites HTML sin procesar como atajo para una función que falte.

### 2. Añade un componente tipado de Docara

Un componente tipado sirve para un bloque semántico reutilizable que PHP representa siempre de la misma manera, como `card`, `steps`, `cta`, `features` o
`columns`.

1. Añade una definición a `resources/component-catalog/typed/`.
2. Registra un nuevo identificador de renderizador con número de versión.
3. Define una sintaxis acotada para los autores y documenta sus límites.
4. Añade un caso de referencia y pruebas del renderizador que acepten una invocación válida y
   rechacen una incorrecta.
5. Añade una página Markdown del componente y compruébala con el mismo
   PageBuilder.

El renderizador solo puede usar utilidades y componentes verificados de SIMAI Framework. No necesita crear un sistema de diseño independiente.

### 3. Admite un componente Smart

El proceso de admisión de Smart se utiliza cuando se necesita un componente concreto de SIMAI Framework y su comportamiento en el navegador.

1. Obtén del responsable el manifiesto del componente con sus parámetros, estados y
   revisión inmutable.
2. Fija en el archivo de bloqueo de Framework las revisiones del proveedor y del repositorio de origen,
   los recursos y sus SHA-256.
3. Añade únicamente metadatos de Docara que restrinjan el contrato.
4. Comprueba los parámetros, las restricciones, la integridad de las dependencias, los temas, el manejo
   con teclado, el diseño adaptable y la accesibilidad.
5. Añade una página Markdown independiente y un caso de referencia. Mantén el texto dirigido a los lectores
   fuera del manifiesto, la configuración y `lang.json`.

Los metadatos de Docara no pueden ampliar el manifiesto ni elevar por sí solos el grado de preparación del componente. Consulta los criterios en [Nuevo componente de SIMAI Framework](/es/development/smart-components/#incorporar-un-componente-de-simai-framework).

### 4. Registra la necesidad

Si el renderizador, el manifiesto, los recursos o la aceptación aún están pendientes, crea un registro no ejecutable en `resources/component-catalog/requirements/`.

El registro debe especificar:

- el responsable;
- el motivo por el que la función aún no está disponible;
- una alternativa segura;
- una condición de admisión que se pueda comprobar;
- el estado real: `admission_pending`, `framework_gap` o `deferred`.

El registro hace visible una función pendiente sin permitir que se invoque.

### Cómo declarar que una función está lista

Para pasar a `supported` hay que sustituir el registro de la necesidad:

1. Elimina el registro de la necesidad.
2. Añade el registro ejecutable al lugar que le corresponde: el conjunto de construcciones Markdown, las
   definiciones de componentes tipados o los metadatos del componente Smart admitido
   para la versión fijada.
3. Añade el renderizador, las pruebas, la documentación y un caso de referencia.
4. Comprueba la página Markdown y el catálogo legible por máquinas, verifica la compilación y prueba el resultado en
   los navegadores.
5. Declara el estado únicamente para esa función.

La aceptación de un registro individual no certifica la publicación de Docara ni la preparación de los demás componentes.
