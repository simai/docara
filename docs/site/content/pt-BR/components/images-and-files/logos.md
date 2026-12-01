---
description: "Apresente produtos, parceiros ou participantes em uma grade de textos, links e logotipos."
---

# Logotipos e participantes

Mostre uma fileira compacta de produtos, parceiros ou participantes. Cada item pode ser um texto, um link ou uma imagem.

## Exemplo

:::example {label="Logotipos"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## Sintaxe

```markdown
:::logos
- Primeiro participante
- [Segundo participante](https://example.com/)
- ![Terceiro participante](../../../assets/logo.svg)
:::
```

- Inclua uma única lista com marcadores, sem listas aninhadas nem texto adicional.
- São permitidos de dois a doze itens. Cada um deve ser um parágrafo curto de texto, um link ou uma imagem.
- Consulte os erros desse bloco na [referência de erros das páginas](/pt-br/reference/errors/content/).

## Variantes

### Tom

`tone=muted` suaviza os logotipos para dar prioridade ao conteúdo
principal. Os rótulos continuam visíveis.

:::example {label="Fileira atenuada"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [Documentação](../../)
:::
```
:::

### Colunas

O número de colunas se ajusta automaticamente. São duas no celular, três no tablet e seis em telas grandes.

## Acessibilidade

- A fileira é uma lista. Os leitores de tela anunciam a quantidade de itens.
- Informe o nome do produto ou participante no texto alternativo, como em `![SIMAI](…)`. Assim, quem usa um leitor de tela consegue identificar o logotipo.
- Use um logotipo por item. Coloque descrições longas no texto ao redor.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted` suaviza os logotipos para dar prioridade ao conteúdo principal. |

<!-- docara:component-parameters:end -->

## Veja também

- [Blocos de landing page](../../layout/landing-blocks/)
- [Área de destaque](../../layout/hero/)
- [Ilustração](../figure/)
