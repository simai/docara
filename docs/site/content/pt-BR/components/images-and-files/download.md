---
description: "Ofereça um arquivo para download e mostre o nome, o formato, o tamanho e a soma de verificação antes de o leitor baixá-lo."
---

# Download

O bloco apresenta o arquivo como uma ação de download. Antes de clicar, o leitor pode ver o nome, o formato, o tamanho e, se informada, a soma de verificação.

## Exemplo

:::example {label="Download"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB"}
[Baixar o símbolo do Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Sintaxe

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4,8 MB"}
[Baixar o arquivo compactado](../../../files/archive.zip)
:::
```

- Inclua exatamente um link Markdown para o arquivo. Sem ele, a compilação é interrompida.
- O texto do link vira o rótulo do botão. Indique a ação e o arquivo.
- Todos os parâmetros são opcionais. Sem eles, aparece apenas o botão de download.

## Variantes

### Informações do arquivo

`title`, `format`, `file_size` e `checksum` aparecem ao lado do botão.
Informe apenas valores que você verificou.

:::example {label="Com soma de verificação"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB" checksum="SHA-256: 061e…fa90"}
[Baixar e verificar](../../../assets/docara-mark.svg)
:::
```
:::

### Ação

`action=download` permite salvar o arquivo. `action=open` o abre no
navegador, uma opção útil para PDFs e imagens.

:::example {label="Abrir no navegador"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[Abrir o símbolo do Docara](../../../assets/docara-mark.svg)
:::
```
:::

## Acessibilidade

- O botão é um link. Use Tab para focá-lo e Enter para abri-lo.
- O texto do link é seu nome acessível. Use uma descrição como “Baixar o arquivo de documentação”.
- O formato e o tamanho aparecem como texto ao lado do botão, para que o leitor saiba o que vai baixar.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `title` | String | — | Nome do arquivo exibido ao leitor. O nome antigo `name` continua aceito com um aviso. |
| `format` | String | — | Formato do arquivo, por exemplo `PDF` ou `ZIP`. |
| `file_size` | String | — | Tamanho do arquivo, por exemplo `2 MB`. O nome antigo `size` continua aceito com um aviso. |
| `checksum` | String | — | Soma de verificação para conferir o arquivo. |
| `action` | `download`, `open` | `download` | `download` baixa o arquivo e `open` o abre no navegador. |

<!-- docara:component-parameters:end -->

## Veja também

- [Link com aparência de botão](../../inline/button/) para navegar sem exibir informações de um arquivo
- [Ilustração](../figure/)
- [Links e imagens](/pt-br/authoring/markdown/#links-e-imagens)
