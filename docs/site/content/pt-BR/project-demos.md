---
noindex: true
---

# Componentes de exemplo do projeto

Estes exemplos ficam no diretório `smart/` do próprio site e são carregados sem alterar o motor do Docara. Esta página está oculta no menu e pode ser aberta pelo exemplo [Componente próprio do projeto](/pt-br/examples/extensions/).

## Comando de instalação

Escolha o sistema operacional, o método de instalação, o pacote, a versão e as opções. O componente gera o comando e permite copiá-lo, sem baixar arquivos nem executá-lo.

:::project.install-builder
{"view":"pt-br","title":"Monte o comando de instalação","package":"simai/docara","version":"^3.0"}
:::

## Configurador de produto

A lista altera o plano básico e as caixas de seleção adicionam opções. O navegador recalcula o total. O exemplo não envia dados nem cria pedidos.

:::project.product-configurator
{"view":"pt-br","title":"Configure o produto de exemplo","base_price":2500,"team_price":4500,"business_price":8000,"currency":"R$"}
:::
