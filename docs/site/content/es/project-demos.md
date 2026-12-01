---
noindex: true
---

# Componentes de ejemplo del proyecto

Estos ejemplos se encuentran en el directorio `smart/` del sitio y se cargan sin modificar el motor de Docara. Puedes abrir esta página desde el ejemplo [Componente personalizado del proyecto](/es/examples/extensions/). Está oculta en el menú.

## Comando de instalación

Elige el sistema operativo, el método de instalación, el paquete, la versión y las opciones. El componente genera el comando y permite copiarlo, sin descargar archivos ni ejecutarlo.

:::project.install-builder
{"view":"es","title":"Genera el comando de instalación","package":"simai/docara","version":"^3.0"}
:::

## Configurador de producto

La lista cambia el plan base y las casillas añaden opciones. El navegador recalcula el total. La demostración no envía datos ni crea pedidos.

:::project.product-configurator
{"view":"es","title":"Configura el producto de ejemplo","base_price":2500,"team_price":4500,"business_price":8000,"currency":"₽"}
:::
