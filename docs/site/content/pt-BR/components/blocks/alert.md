---
description: Destaque uma dica, um alerta ou uma mensagem de erro para que o leitor não passe por ela sem perceber.
---

# Aviso

Um aviso destaca uma informação importante no texto, como uma dica, um resultado, um alerta ou um erro.

## Exemplo

:::example {label="Aviso"}
```markdown
:::alert {type=info}
#### Informação útil

Continue normalmente.
:::
```
:::

## Sintaxe

```markdown
:::alert {type=warning}
#### Título breve que descreva a situação

Explique o que aconteceu e o que fazer em seguida.
:::
```

- A primeira linha é um título de nível `##` a `#####` que resume a situação.
- Depois do título, explique a situação ou indique a próxima ação. Um aviso sem explicação interrompe a compilação.
- Para uma mensagem de uma ou duas linhas, você pode omitir o título. Isso é útil para avisos que se aplicam à página inteira.

O aviso usa o componente `sf-alert` do SIMAI Framework.

## Variantes

### Tipo

`type` indica o sentido da mensagem e determina a cor e o ícone.

:::example {label="Tipos de aviso"}
```markdown
:::alert {type=clear}
#### Para sua informação

Esta mensagem não exige nenhuma ação.
:::

:::alert {type=info}
#### Informação útil

Continue normalmente.
:::

:::alert {type=success}
#### Concluído

A compilação passou na verificação.
:::

:::alert {type=warning}
#### Atenção

Verifique os parâmetros antes de publicar.
:::

:::alert {type=danger}
#### É preciso corrigir um erro

A configuração não passou na verificação.
:::
```
:::

### Sem título

Para um aviso breve sobre toda a página, como a versão da documentação, uma data de validade ou uma mudança importante, omita o título e coloque a mensagem no início.

:::example {label="Aviso sem título"}
```markdown
:::alert {type=warning variant=flat}
Esta versão não recebe mais correções de segurança.
:::
```
:::

O bloco `:::banner` era usado para essa finalidade. Ele continua funcionando, mas `docara validate page` recomenda usar um aviso sem título (`MARKDOWN_PARAMETER_DEPRECATED`).

### Aparência

`variant` altera o destaque visual sem mudar o sentido da mensagem.

:::example {label="Aparência do aviso"}
```markdown
:::alert {type=info variant=default}
#### Com preenchimento

Adequado para a maioria dos avisos.
:::

:::alert {type=info variant=flat}
#### Sem sombra

Para uma mensagem discreta.
:::

:::alert {type=info variant=outlined}
#### Com borda

Para dar destaque com menos peso visual.
:::
```
:::

## Acessibilidade

- O aviso é uma região `status` cujo nome vem do título. Os leitores de tela o anunciam como um bloco independente. Um aviso do tipo `danger` sem título usa uma região `alert` e é anunciado imediatamente.
- O ícone e o título também comunicam o significado da cor. Descreva a situação em palavras, como “Atenção” ou “É preciso corrigir um erro”.
- Evite colocar vários avisos em sequência. O leitor pode deixar de percebê-los.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | Sentido da mensagem. `clear` indica uma nota neutra, `info` uma informação, `success` sucesso, `warning` um alerta e `danger` perigo ou erro. |
| `variant` | `default`, `flat`, `outlined` | `default` | Aparência. `default` usa preenchimento, `flat` remove a sombra e `outlined` adiciona uma borda. |

<!-- docara:component-parameters:end -->

## Veja também

- [Bloco expansível](../details/) para informações complementares
- [Componentes ui.* do SIMAI Framework](../../simai-framework/smart-ui/) para o aviso `ui.alert`
