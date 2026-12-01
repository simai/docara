---
title: "Componentes ui.* do SIMAI Framework"
description: "Componentes Smart ui.* do SIMAI Framework. Veja como habilitar botões, avisos, distintivos, etiquetas, dicas, avatares, barras de progresso, cartões com link e botões de cópia no arquivo de bloqueio e usá-los em Markdown."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# Componentes ui.* do SIMAI Framework

Os componentes Smart `ui.*` são elementos de interface prontos do SIMAI Framework, como botões, avisos e campos de entrada. Em Markdown, insira um bloco
`:::ui.nome` com parâmetros em JSON. Durante a compilação, o Docara confere os parâmetros com a descrição
do componente. No navegador, ele funciona como em outros produtos que usam o SIMAI Framework.

Os componentes do Docara e os componentes Smart atendem a necessidades diferentes:

- Um componente do Docara, como o [aviso](/pt-br/components/blocks/alert/) `:::alert`, é escrito em Markdown e atende à maioria das páginas.
- Um componente Smart recebe os parâmetros definidos pelo Framework. Use-o quando precisar do elemento do próprio Framework, como um botão com estado de carregamento ou um aviso com título e texto explicativo.

## Como o site habilita os componentes

O site só pode usar os componentes Smart listados no arquivo
`simai-framework.lock.json` ao lado de `docara.json`, na seção `manifests`. Para
cada componente, o arquivo fixa o fornecedor, a versão exata, a soma de verificação da descrição e as restrições para sites estáticos:

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init` cria o arquivo. Atualizar o Docara não o altera. Durante a compilação, o Docara compara as somas de verificação com as descrições dos componentes incluídos. Se faltar um componente no arquivo de bloqueio ou a descrição for diferente, a compilação para. O arquivo deste site permite
`ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`,
`ui.progress-bar`, `ui.reference-link` e `ui.button-copy`,
os mesmos componentes disponíveis em um projeto novo. Consulte a [referência do arquivo de bloqueio do Framework](/pt-br/reference/framework-lock/) para saber mais sobre os campos.

## Botão ui.button

```markdown
:::ui.button
{"preset":"primary","text":"Continuar","aria-label":"Continuar a configuração"}
:::
```

Resultado:

:::ui.button
{"preset":"primary","text":"Continuar","aria-label":"Continuar a configuração"}
:::

`preset` seleciona um estilo predefinido entre `primary`, `secondary`, `tonal_on_surface`,
`outline`, `outline_on_surface`, `link`, `link_on_surface` e `on_surface`.
Outros parâmetros:

| Parâmetro | Valor |
| --- | --- |
| `text` | Texto do botão, até 120 caracteres |
| `aria-label` | Rótulo para leitores de tela, até 120 caracteres |
| `size` | `1/3`, `1/2`, `1`, `2` ou `3` |
| `loading` | `true` mostra que o botão está carregando |
| `disabled` | `true` desabilita o botão |
| `native-type` | `button`, `submit` ou `reset` |

:::ui.button
{"preset":"outline","text":"Salvando","loading":true,"disabled":true,"native-type":"button","aria-label":"Salvando as alterações"}
:::

`ui.button` é um botão de ação da interface. Para levar o leitor
a outra página, use um [link com aparência de botão](/pt-br/components/inline/button/)
`:button[...]` ou um bloco [cta](/pt-br/components/layout/landing-blocks/#cta-botão-de-ação).

## Aviso ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"A compilação verifica os parâmetros","supporting-text":"Um parâmetro ou valor desconhecido interrompe a compilação antes da publicação.","closable":false,"aria-label":"A compilação verifica os parâmetros"}
:::
```

Resultado:

:::ui.alert
{"type":"info","variant":"default","title":"A compilação verifica os parâmetros","supporting-text":"Um parâmetro ou valor desconhecido interrompe a compilação antes da publicação.","closable":false,"aria-label":"A compilação verifica os parâmetros"}
:::

| Parâmetro | Valor |
| --- | --- |
| `type` | `clear`, `info`, `warning` ou `danger` |
| `variant` | `default`, `flat` ou `outlined` |
| `title` | Título, até 160 caracteres |
| `supporting-text` | Texto explicativo, até 500 caracteres |
| `closable` | Somente `false`. O leitor não pode fechar o aviso em um site estático |
| `aria-label` | Rótulo para leitores de tela |

:::ui.alert
{"type":"warning","variant":"outlined","title":"Verifique o endereço do catálogo","supporting-text":"Fixe os endereços externos em um commit específico, em vez de apontar para uma branch.","closable":false,"aria-label":"Verifique o endereço do catálogo"}
:::

O arquivo de bloqueio deste site proíbe `type=success` e `closable=true` porque um site estático
não oferece suporte a esses valores. A chamada interrompe a compilação com
`FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`. O próprio Docara define o identificador `id`
automaticamente.

## Distintivo ui.badge

Rótulo curto para indicar um estado, tipo ou número.

```markdown
:::ui.badge
{"text":"Pago","status":"success"}
:::
```

Resultado:

:::ui.badge
{"text":"Pago","status":"success"}
:::

| Parâmetro | Valor |
| --- | --- |
| `text` | Texto, até 80 caracteres |
| `status` | `info`, `success`, `warning` ou `error`, conforme o que o distintivo comunica |
| `appearance` | `tonal` (padrão), `outline` ou `main`. `main` serve apenas para um contador com estado `error` |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary` ou `on-surface` |
| `size` | `1/3` (padrão), `1/2` ou `1` |
| `line` | `1/2`, `1`, `2` ou `text` define a altura da linha para o distintivo não alterar a altura do texto ou de uma linha da tabela |
| `activity` | Andamento do trabalho. Escolha `running`, `waiting`, `done`, `stopped`, `failed`, `paused` ou `queued`. O distintivo insere o ícone e a palavra no idioma da página |
| `icon`, `icon-position` | Nome e posição do ícone, `start` ou `end` |
| `icon-only` | `true` exibe apenas o ícone e preserva o texto para os leitores de tela |
| `tight` | `true` reduz o espaçamento em áreas compactas |
| `aria-label` | Rótulo para leitores de tela, até 120 caracteres |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

Para incluir o distintivo em uma linha de texto, use o [distintivo do Docara](/pt-br/components/inline/badge/) `:badge[...]`.

## Etiqueta ui.tag

Uma etiqueta identifica o conteúdo com uma palavra curta. A variante `checkbox` funciona como filtro. Clique nela para marcar ou desmarcar.

```markdown
:::ui.tag
{"text":"Componentes","kind":"checkbox","count":"12"}
:::
```

Resultado:

:::ui.tag
{"text":"Componentes","kind":"checkbox","count":"12"}
:::

| Parâmetro | Valor |
| --- | --- |
| `text` | Texto, até 80 caracteres |
| `kind` | `default` (padrão) exibe apenas um rótulo. `checkbox` permite marcar ou desmarcar a etiqueta |
| `status` | `info`, `success`, `warning` ou `error` |
| `appearance` | `default`, `outline` ou `ghost` |
| `size` | `1/3`, `1/2` (padrão), `1`, `2` ou `3` |
| `height` | `low`, `default`, `high` ou `highest` |
| `inline` | `true` insere a etiqueta na linha de outro elemento |
| `count` | Número após o rótulo, por exemplo `12` ou `99+` |
| `disabled` | `true` desabilita a etiqueta |
| `aria-label` | Rótulo para leitores de tela |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

O Docara não aceita aqui etiquetas que possam ser removidas com um botão ou que abram menus, pois o site estático não tem como tratar essas ações.

## Dica ui.tooltip

O balão de dica do Framework pode conter um texto breve, uma segunda linha e um atalho de teclado. Aqui, o balão aparece sozinho, sem o elemento sobre o qual costuma ser exibido.

```markdown
:::ui.tooltip
{"text":"Copiar endereço","shortcut":"mod+c","arrow":"top-center"}
:::
```

Resultado:

:::ui.tooltip
{"text":"Copiar endereço","shortcut":"mod+c","arrow":"top-center"}
:::

| Parâmetro | Valor |
| --- | --- |
| `text` | Texto principal, até 160 caracteres |
| `supporting-text` | Segunda linha, até 300 caracteres |
| `shortcut` | Atalho de teclado, por exemplo `mod+c` ou `shift+/` |
| `appearance` | `dark` (padrão) ou `light` |
| `arrow` | Posição da ponta, `none` (padrão), `top-center`, `bottom-center`, `inline-start`, `inline-end`, `bottom-inline-start` ou `bottom-inline-end` |

Todas as dicas do SIMAI Framework têm o mesmo tamanho. A compilação rejeita o parâmetro `size` e para com
`FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"Rascunho","supporting-text":"Só você pode ver esta página.","appearance":"light","arrow":"inline-start"}
:::

## Avatar ui.avatar

O avatar representa uma pessoa ou organização por meio de iniciais ou de um ícone e um indicador no canto.

```markdown
:::ui.avatar
{"heading":"Ana Silva","hue":"auto","status":"online"}
:::
```

Resultado:

:::ui.avatar
{"heading":"Ana Silva","hue":"auto","status":"online"}
:::

| Parâmetro | Valor |
| --- | --- |
| `heading` | Nome usado para gerar as iniciais e o rótulo para leitores de tela |
| `text` | Iniciais personalizadas em vez das extraídas do nome, até 8 caracteres |
| `icon` | Ícone no lugar das iniciais, por exemplo, para um bot ou serviço |
| `size` | `1/4`, `1/3`, `1/2`, `1` (padrão), `2` ou `3` |
| `shape` | `circle` (padrão) para uma pessoa, `square` para uma organização, um projeto ou um grupo |
| `hue` | Cor das iniciais. `auto` escolhe com base no nome. Você também pode indicar uma cor, como `red`, `teal` ou `indigo` |
| `status` | Indicador no canto. Aceita `online`, `away`, `offline`, `company`, `verified` ou `none` |
| `badge-count`, `badge-dot` | Contador ou ponto sobre o avatar |
| `line` | `1/2`, `1` ou `2` define a altura da linha quando o avatar fica ao lado do texto |
| `aria-label` | Rótulo para leitores de tela |

:::ui.avatar
{"heading":"Equipe de documentação","shape":"square","hue":"indigo","status":"verified"}
:::

## Barra de progresso ui.progress-bar

A barra de progresso indica quanto de uma tarefa foi concluído ou quanto de uma capacidade conhecida foi utilizado, como o espaço em disco.

```markdown
:::ui.progress-bar
{"value":40,"label":"Carregamento","text-position":"top"}
:::
```

Resultado:

:::ui.progress-bar
{"value":40,"label":"Carregamento","text-position":"top"}
:::

| Parâmetro | Valor |
| --- | --- |
| `value` | Porcentagem concluída, de 0 a 100 |
| `label` | Rótulo que descreve a tarefa |
| `value-text` | Texto alternativo para o valor, lido pelos leitores de tela, por exemplo “3 de 8 arquivos” |
| `text-position` | Posição da porcentagem. `none` é o padrão, `top` a coloca acima da barra e `inline-end` no fim da linha |
| `status` | Cor. Em branco, usa a cor primária do tema. Também aceita `neutral`, `info`, `success`, `warning` ou `error` |
| `warning-at`, `error-at` | Limites em porcentagem a partir dos quais a barra passa a indicar um alerta ou erro |
| `indeterminate` | O trabalho está em andamento e o total ainda é desconhecido. Um segmento percorre a barra |
| `paused` | O trabalho está pausado |
| `meter` | Mede o uso de uma capacidade, como uma cota ou o espaço em disco |
| `inline` | Barra curta no fim da linha, por exemplo, em uma célula de tabela. Use com `meter` |
| `size` | `1/3`, `1/2`, `1` (padrão), `2` ou `3` |
| `aria-label` | Rótulo para leitores de tela |

:::ui.progress-bar
{"value":83,"label":"Disco","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"Preparando","indeterminate":true}
:::

## Cartão com link ui.reference-link

O cartão leva a outra página e exibe um nome, uma anotação breve e um ícone de tipo. Use-o para dar mais destaque a um link.

```markdown
:::ui.reference-link
{"label":"Modelo de componentes","href":"/pt-br/start/component-model/","text":"Primeiros passos"}
:::
```

Resultado:

:::ui.reference-link
{"label":"Modelo de componentes","href":"/pt-br/start/component-model/","text":"Primeiros passos"}
:::

| Parâmetro | Valor |
| --- | --- |
| `label` | Nome do link |
| `href` | Destino do link. Pode ser um endereço do site (`/…`, `./…`, `#…`) ou um endereço externo `https://…` |
| `text` | Anotação ao lado do nome, como a seção, a fonte ou o número |
| `appearance` | `card` (padrão) mostra um cartão independente, `inline` insere um link no texto e `plain` coloca o link em uma linha própria |
| `icon` | Ícone antes do nome. Sem esse parâmetro, o cartão mostra uma seta |
| `target` | `_self` (padrão) ou `_blank` para abrir em uma nova aba |
| `state` | Estado de uma página indisponível. `missing` indica que foi excluída e `forbidden` que o acesso é restrito. O link fica inativo |
| `disabled` | Desabilita o link |
| `size`, `line` | `1/2`, `1` ou `2` define o tamanho do campo de formulário ou a altura da linha, por exemplo, em uma célula de tabela |
| `aria-label` | Rótulo para leitores de tela |

:::ui.reference-link
{"label":"Página antiga","state":"missing"}
:::

## Botão de cópia ui.button-copy

O botão copia um valor ou o texto de um elemento da página, mostra por um instante uma marca de confirmação e anuncia o resultado aos leitores de tela.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"Copiar comando"}
:::
```

Resultado:

:::ui.button-copy
{"value":"composer require simai/docara","label":"Copiar comando"}
:::

| Parâmetro | Valor |
| --- | --- |
| `value` | Texto a copiar |
| `target` | Alternativa a `value`. Informe o `#id` do elemento de onde vem o texto ou o valor do campo. Não use com `value` |
| `text` | Rótulo visível. Se omitido, o botão exibe apenas um ícone |
| `label` | Descrição do que será copiado, para leitores de tela, por exemplo “Copiar comando”. O padrão é “Copiar” |
| `size` | `1/3`, `1/2`, `1` (padrão), `2` ou `3` |
| `appearance` | `ghost` (padrão), `outline`, `tonal` ou `plain` para mostrar só o ícone sem fundo |
| `icon`, `success-icon` | Ícone antes da ação (`content_copy`) e após a cópia bem-sucedida (`check`) |
| `success-text`, `error-text` | Mensagens personalizadas de sucesso e de erro |
| `duration` | Tempo de exibição do resultado, em milissegundos. O padrão é 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"Copiar link","icon":"link","appearance":"tonal"}
:::

## Outros componentes

- O Docara também inclui `ui.input`, `ui.checkbox`, `ui.dropdown` e `ui.list-item` (somente a variante de texto dentro de `ui.dropdown`). Os componentes próprios do site os usam, por exemplo, no gerador de comandos de instalação. Consulte os [exemplos de extensões](/pt-br/examples/extensions/). Para usá-los diretamente em Markdown, o arquivo de bloqueio do site precisa permitir a chamada.
- As abas do Framework (`sf-tabs`) são inseridas por meio das [abas do Docara](/pt-br/components/blocks/tabs/). A chamada direta de `ui.tabs` ainda não é aceita. `ui.dataview` também não é aceito. Use uma [tabela do Docara](/pt-br/authoring/markdown/#tabelas).

Para ver os componentes disponíveis para o seu site, execute
`php vendor/bin/docara atlas --json`. Para consultar os detalhes de um componente, use
`php vendor/bin/docara inspect smart ui.button --json`. Saiba como os componentes Smart
funcionam e como criar os seus em [Componentes Smart do Docara](/pt-br/development/smart-components/).

## Erros

Uma chamada incorreta interrompe a compilação. Estes são os erros mais comuns:

| Código | Causa |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | Os parâmetros não são JSON válido |
| `FRAMEWORK_PROP_UNKNOWN` | O componente não tem esse parâmetro |
| `FRAMEWORK_PROP_ENUM_INVALID` | O valor não está na lista de valores aceitos |
| `FRAMEWORK_PROP_MANAGED` | O próprio Docara define o parâmetro, por exemplo `id` |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | O arquivo de bloqueio proíbe o valor em sites estáticos |

Consulte as causas e soluções de todos os códigos na [referência de erros das páginas](/pt-br/reference/errors/content/).
