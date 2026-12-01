---
description: "Destaque um link importante com a aparência de um botão. Escolha o estilo, a cor, o tamanho e o ícone para apontar para uma página ou um arquivo."
---

# Link com aparência de botão

Este componente destaca um link importante para um passo, uma página ou um arquivo. É um link comum com a aparência de um botão e funciona mesmo sem scripts.

## Exemplo

:::example {label="Link com aparência de botão"}
```markdown
:button[Ver componentes]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## Sintaxe

```markdown
:button[Abrir o guia]{href=/pt-br/start/}
```

- Escreva o texto do botão entre colchetes e os parâmetros entre chaves. `href` é obrigatório. Sem endereço, a compilação é interrompida.
- O endereço pode ser um caminho do site, uma âncora ou uma URL `https://`. A compilação rejeita endereços inseguros.

O componente usa o botão `sf-button` do SIMAI Framework.

## Variantes

### Aparência

`variant` controla o destaque visual, da ação principal com preenchimento até um botão com aparência
de link.

:::example {label="Estilos de botão"}
```markdown
:button[Com preenchimento]{href=../../../ variant=default}
:button[Fundo suave]{href=../../../ variant=tonal}
:button[Com borda]{href=../../ variant=outline}
:button[Como link]{href=../../../ variant=link}
```
:::

### Cor

`scheme` seleciona a cor primária, a secundária ou a cor do texto da página.

:::example {label="Cores do botão"}
```markdown
:button[Primária]{href=../../../ scheme=primary}
:button[Secundária]{href=../../../ scheme=secondary}
:button[Cor do texto]{href=../../../ variant=outline scheme=on-surface}
```
:::

### Tamanho e ícone

`size` define o tamanho e `icon` adiciona um ícone do Material Symbols pelo
nome.

:::example {label="Tamanhos e ícone"}
```markdown
:button[Compacto]{href=../../../ size=1/2}
:button[Normal]{href=../../../ size=1 icon=arrow_forward}
:button[Grande]{href=../../../ size=2}
```
:::

## Acessibilidade

- O botão é um link `<a>`. Use Tab para focá-lo e Enter para abri-lo.
- O texto visível é o nome acessível do link. Descreva a ação, por exemplo, “Baixar arquivo”. O ícone é decorativo e o leitor de tela o ignora.
- Destaque uma única ação principal com preenchimento. Para as demais, use uma borda ou a aparência de link.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `href` (obligatorio) | Cadeia | — | Destino do botão. Pode ser um caminho do site, uma âncora ou um endereço `https://`. |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | Aparência. `default` aplica preenchimento, `tonal` usa fundo suave, `outline` adiciona uma borda e `link` mostra um link. O nome antigo `type` continua aceito com um aviso. |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | Cor do botão, que pode ser primária, secundária ou a cor do texto da página. |
| `size` | `1/2`, `1`, `2` | `1` | Nível de tamanho do botão. |
| `icon` | Cadeia | — | Nome do ícone do Material Symbols exibido após o texto do botão. |

<!-- docara:component-parameters:end -->

## Veja também

- [Distintivo](../badge/) para mostrar um rótulo estático
- [Componentes ui.* do SIMAI Framework](../../simai-framework/smart-ui/) para o botão `ui.button`
- [Links e imagens](/pt-br/authoring/markdown/#links-e-imagens)
