---
description: "Adicione um componente interativo ao site com a descrição, o modelo, o script e os estilos no diretório smart/ do projeto."
---

# Componente próprio do projeto

Quando os blocos integrados não bastam, o projeto pode acrescentar componentes próprios. Aqui há três: um gerador do comando de instalação, uma calculadora de preços e links no rodapé. Eles ficam no diretório `smart/` do próprio site e dispensam alterações no Docara.

::::example {src="/pt-br/project-demos/" label="Resultado"}
### Markdown da página

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

Escolha outro sistema ou versão na janela do exemplo. O comando de instalação muda imediatamente. Use “Copiar” para copiá-lo.

## Como funciona

1. Cada componente ocupa um diretório em `smart/` com um nome no formato `project.nome`.
2. `manifest.json` descreve o componente, seus parâmetros (`props`), os pontos para elementos aninhados (`slots`) e os arquivos de estilos e scripts.
3. `view/default.json` monta o componente com elementos do SIMAI Framework: seletores `ui.dropdown`, campos `ui.input` e caixas de seleção `ui.checkbox`. Os rótulos em português ficam ao lado, em `view/pt-br.json`. A página em português seleciona esse arquivo com `"view":"pt-br"`.
4. `template/default.php` contém a marcação gerada na compilação. O script em `assets/` ativa o comportamento interativo no navegador.

Na página, use a mesma sintaxe dos componentes do SIMAI Framework:

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## O que você pode alterar

| Arquivo | O que pode ser alterado |
| --- | --- |
| `manifest.json` | Parâmetros do componente e elementos aninhados permitidos |
| `view/default.json` | Elementos internos e seus rótulos |
| `template/default.php` | Marcação em torno dos elementos |
| `assets/*.css`, `assets/*.js` | Aparência e comportamento no navegador |

Os componentes do exemplo funcionam sem enviar dados pela rede. O gerador apenas monta o comando, e a calculadora calcula o total no navegador.

## Veja também

- [Componentes do SIMAI Framework](/pt-br/components/simai-framework/smart-ui/)
- [Rodapé da página](../region-footer/)
