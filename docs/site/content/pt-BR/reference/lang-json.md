---
description: "Textos de interface em content/<locale>/lang.json para busca, sumário, cópia de código, navegação e acessibilidade. Consulte todas as chaves e os valores de referência."
tags: [lang-json, textos, tradução, interface, i18n]
---

# Textos da interface em lang.json

Cada idioma mantém os textos recorrentes da interface em `content/<locale>/lang.json`. Esse arquivo contém os textos da busca, do sumário, do botão de copiar, da navegação e dos leitores de tela. O texto das páginas e as descrições dos componentes ficam no Markdown.

## Crie o arquivo `lang.json`

Exemplo de `content/pt-BR/lang.json`:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "Pesquisar na documentação"
  },
  "code": {
    "copy": "Copiar",
    "copied": "Copiado"
  }
}
```

O esquema `resources/schemas/lang.schema.json` permite os seguintes grupos na raiz: `accessibility`, `atlas`, `blocks`, `code`, `common`, `copy`, `effects`, `error`, `examples`, `language`, `navigation`, `reader`, `redirect`, `reference`, `search`, `shell`, `toc` e `transitions`. O grupo `examples` contém os rótulos da interface dos exemplos, como o botão de visualização responsiva. Os grupos `blocks` e `atlas` contêm os rótulos de blocos e da lista do Design Atlas que o Docara gera na compilação. O grupo `reference` contém os textos da [referência do componente](/pt-br/components/code-and-data/component-reference/). Os grupos `pages`, `components` e `catalog` são proibidos: o texto das páginas e as descrições dos componentes pertencem ao Markdown.

## Declare o idioma

Informe o diretório do conteúdo, o prefixo da URL, a direção de escrita e os idiomas alternativos explícitos (`fallbacks`) em `docara.json`:

```json
{
  "label": "Português (Brasil)",
  "direction": "ltr",
  "content_root": "content/pt-BR",
  "public_prefix": "pt-br",
  "fallbacks": ["en"]
}
```

Esse objeto corresponde à entrada `locales.pt-BR` dentro de `docara.json`. Se faltar um rótulo compartilhado no `lang.json` em português, o Docara poderá buscá-lo em `content/en/lang.json`, já que o inglês foi declarado como alternativa. Esse mecanismo nunca substitui páginas Markdown.

## Verifique o site

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

A compilação valida o esquema do `lang.json`, as tags BCP 47, as cadeias de idiomas alternativos e a presença dos textos realmente usados. Alguns erros frequentes:

- `LOCALE_FALLBACK_NOT_CONFIGURED`: o idioma alternativo não foi declarado em `locales`.
- `LOCALE_FALLBACK_CYCLE`: a cadeia de idiomas alternativos contém um ciclo.
- `MESSAGE_NOT_FOUND`: falta um texto compartilhado tanto no idioma da página quanto nos alternativos.

O Docara não utiliza um pacote de idioma separado, um campo `language_pack` nem um diretório `languages/`.

## Todos os textos da interface

As tabelas reúnem todos os textos de interface reconhecidos pelo Docara. Em `lang.json`, as chaves são objetos aninhados: `search.placeholder` corresponde a `{"search": {"placeholder": "..."}}`. O Docara substitui os marcadores entre chaves, como `{count}`, pelos respectivos valores. Preserve-os na tradução.

O comando `php scripts/capture-lang-reference.php` extrai as chaves e os valores de referência do código do Docara. A coluna em português apresenta exemplos de tradução. No grupo de textos fixos, ela serve apenas para explicar o significado.

<!-- docara:lang-reference:start -->

### Textos obrigatórios

Defina esses textos no `lang.json` de cada idioma ou no de um idioma alternativo declarado em `fallbacks`. Se faltar um deles, a compilação será interrompida com `MESSAGE_NOT_FOUND`. Esses textos não têm valor integrado: `docara init` grava os textos iniciais em inglês ou russo.

| Chave e uso | Inglês | Exemplo em português |
| --- | --- | --- |
| `shell.skip_to_content` — Link no início da página para pular ao conteúdo pelo teclado | Skip to content | Pular para o conteúdo |
| `navigation.open` — Botão que abre o menu no celular | Open navigation | Abrir navegação |
| `navigation.mobile_title` — Título do menu no celular | Navigation | Navegação |
| `navigation.primary` — Nome do menu superior para leitores de tela | Primary | Principal |
| `navigation.sections` — Nome do menu de seções à esquerda | Documentation | Documentação |
| `navigation.title` — Título da lista de seções | Sections | Seções |
| `navigation.close` — Botão que fecha o menu no celular | Close navigation | Fechar navegação |
| `navigation.breadcrumbs` — Nome do caminho de navegação para leitores de tela | Breadcrumbs | Caminho de navegação |
| `navigation.breadcrumbs_expand` — Botão que mostra níveis ocultos no caminho de navegação | Show hidden breadcrumb levels | Mostrar níveis ocultos do caminho de navegação |
| `navigation.outline` — Título do sumário da página | Contents | Sumário |
| `navigation.outline_close` — Botão que fecha o sumário no celular | Close page outline | Fechar o sumário da página |
| `navigation.previous_next` — Nome do grupo de links para as páginas anterior e seguinte | Page navigation | Navegação entre páginas |
| `navigation.previous` — Link para a página anterior | Previous | Anterior |
| `navigation.next` — Link para a página seguinte | Next | Próxima |
| `navigation.expand` — Início do rótulo do botão que expande uma seção do menu | «Expand: » | «Expandir: » |
| `navigation.collapse` — Início do rótulo do botão que recolhe uma seção do menu | «Collapse: » | «Recolher: » |
| `navigation.contains_current` — Texto acrescentado ao nome da seção que contém a página atual | , contains the current page | , contém a página atual |
| `language.label` — Rótulo do seletor de idiomas | Language | Idioma |
| `search.open` — Botão que abre a busca | Open documentation search | Abrir busca na documentação |
| `search.label` — Rótulo do botão de busca | Search | Buscar |
| `search.title` — Título da janela de busca | Search documentation | Buscar na documentação |
| `search.close` — Botão que fecha a janela de busca | Close search | Fechar busca |
| `search.query` — Rótulo do campo de consulta | Query | Consulta |
| `search.placeholder` — Sugestão exibida no campo de busca vazio | For example, inheritance | Por exemplo, herança |
| `search.idle` — Mensagem exibida antes de inserir uma consulta | Enter at least 2 characters | Digite pelo menos 2 caracteres |
| `search.loading` — Mensagem exibida enquanto o índice é carregado | Loading search… | Carregando a busca… |
| `search.found` — Número de resultados; `{count}` representa a quantidade | Found: {count} | Resultados: {count} |
| `search.empty` — Mensagem quando a busca não encontra resultados | No results found | Nenhum resultado encontrado |
| `search.error` — Mensagem quando não é possível carregar a busca | Search is temporarily unavailable. Reload the page and try again. | A busca está temporariamente indisponível. Recarregue a página e tente novamente. |
| `search.navigate` — Dica de teclado para percorrer os resultados | navigate | navegar |
| `search.open_result` — Dica de teclado para abrir o resultado | open | abrir |
| `search.dismiss` — Dica de teclado para fechar a busca | close | fechar |
| `reader.open` — Botão que abre o painel de configurações de leitura | Open reading settings | Abrir preferências de leitura |
| `reader.close` — Botão que fecha o painel de configurações | Close reading settings | Fechar preferências de leitura |
| `reader.theme_title` — Nome da configuração de tema | Theme | Tema |
| `reader.theme_description` — Descrição da configuração de tema | Choose a light or dark appearance. | Escolha um tema claro ou escuro. |
| `reader.theme_system` — Opção que acompanha o tema do sistema | Use system setting | Usar o tema do sistema |
| `reader.theme_light` — Opção de tema claro | Light | Claro |
| `reader.theme_dark` — Opção de tema escuro | Dark | Escuro |
| `reader.saved` — Confirmação de que a configuração foi salva; `{setting}` é a configuração e `{value}` é o valor | Saved: {setting} — {value}. | Preferência salva: {setting} — {value}. |
| `reader.applied_not_saved` — Mensagem quando o navegador impede que a configuração seja salva | The setting was applied. The browser did not allow the choice to be saved. | Preferência aplicada, mas o navegador não permitiu salvá-la. |
| `reader.restored` — Mensagem após a restauração das configurações | The site settings have been restored. | As preferências do site foram restauradas. |
| `redirect.title` — Título da página de redirecionamento | Page moved | Página movida |
| `redirect.message` — Texto da página de redirecionamento | The page address has changed. | O endereço desta página mudou. |
| `redirect.link` — Link para o novo endereço na página de redirecionamento | Open the current page | Ir para a página atual |

### Textos opcionais

Quando falta um texto em `lang.json`, o Docara usa o texto integrado em russo para o idioma russo e em inglês para os demais.

| Chave e uso | Inglês | Exemplo em português |
| --- | --- | --- |
| `code.copy` — Botão para copiar o código | Copy | Copiar |
| `code.copied` — Confirmação de que o código foi copiado | Copied | Copiado |
| `code.plain` — Rótulo de um bloco de código sem linguagem especificada | Code | Código |
| `code.wrap` — Botão que ativa a quebra das linhas longas de código | Wrap source lines | Quebrar linhas longas |
| `code.unwrap` — Botão que desativa a quebra das linhas longas de código | Keep original source lines | Desativar quebra de linha |
| `code.added` — Palavra anunciada pelo leitor de tela antes de uma linha adicionada | added | Adicionado |
| `code.removed` — Palavra anunciada pelo leitor de tela antes de uma linha removida | removed | Removido |
| `navigation.repository` — Rótulo do ícone do repositório no cabeçalho | Source repository | Repositório do código-fonte |
| `effects.pause` — Botão que pausa a animação de fundo do hero | Pause background animation | Pausar a animação de fundo |
| `effects.play` — Botão que inicia a animação de fundo do hero | Play background animation | Reproduzir a animação de fundo |
| `effects.skip` — Link para pular a cena do hero com `layout=stage` pelo teclado | Skip the scene | Pular a cena |
| `examples.example` — Rótulo do exemplo interativo | Example | Exemplo |
| `examples.viewer` — Botão para testar o exemplo em diferentes larguras | Check responsive preview | Testar o layout responsivo |
| `examples.viewer_exit` — Botão para sair da visualização de teste | Exit responsive preview | Sair da visualização |
| `examples.viewer_dialog` — Nome da janela de teste de largura | Responsive example preview | Visualização responsiva do exemplo |
| `examples.desktop_scroll` — Rótulo acima do exemplo de desktop com rolagem horizontal | 1280 · 100 % · scroll | 1280 · 100% · rolagem |
| `examples.desktop_scroll_label` — Nome da área de rolagem do exemplo de desktop | Example 1280 px wide, scrolls sideways | Exemplo com 1280 pixels de largura e rolagem horizontal |
| `examples.tablet_scroll` — Rótulo acima do exemplo de tablet com rolagem horizontal | 768 · 100 % · scroll | 768 · 100% · rolagem |
| `examples.tablet_scroll_label` — Nome da área de rolagem do exemplo de tablet | Example 768 px wide, scrolls sideways | Exemplo com 768 pixels de largura e rolagem horizontal |
| `examples.viewport_group` — Rótulo do seletor de largura | Preview width | Largura do exemplo |
| `examples.viewport_desktop` — Opção de largura para desktop | Desktop | Computador |
| `examples.viewport_tablet` — Opção de largura para tablet | Tablet | Tablet |
| `examples.viewport_mobile` — Opção de largura para celular | Mobile | Celular |
| `examples.log_title` — Rótulo do registro abaixo do exemplo | Example log | Registro do exemplo |
| `examples.log_events` — Aba de eventos no registro do exemplo | Events | Eventos |
| `examples.log_console` — Aba de console no registro do exemplo | Console | Console |
| `examples.log_clear` — Botão para limpar o registro | Clear the log | Limpar registro |
| `examples.log_collapse` — Botão para recolher o registro | Collapse the log | Recolher registro |
| `examples.log_expand` — Botão para expandir o registro | Expand the log | Expandir registro |
| `examples.log_events_empty` — Texto da aba de eventos vazia | The example's events appear here | Os eventos do exemplo aparecerão aqui |
| `examples.log_console_empty` — Texto da aba de console vazia | The console is empty | O console está vazio |
| `reader.font_size_title` — Nome da configuração de tamanho da fonte | Font size | Tamanho da fonte |
| `reader.font_size_description` — Descrição da configuração de tamanho da fonte | Changes the size of the whole documentation interface. | Altere o tamanho de toda a interface da documentação. |
| `reader.font_size_small` — Opção de fonte pequena | Small | Pequeno |
| `reader.font_size_normal` — Opção de fonte normal | Normal | Normal |
| `reader.font_size_large` — Opção de fonte grande | Large | Grande |
| `reader.content_width_title` — Nome da configuração de largura da página | Page width | Largura da página |
| `reader.content_width_description` — Descrição da configuração de largura da página | Wide uses the full window and does not limit line length. | O formato amplo ocupa toda a janela sem limitar o comprimento das linhas. |
| `reader.content_width_normal` — Opção de largura normal | Normal | Normal |
| `reader.content_width_wide` — Opção de página larga | Wide | Ampla |
| `reader.density_title` — Nome da configuração de densidade da interface | Density | Densidade |
| `reader.density_description` — Descrição da configuração de densidade | Compact makes every element one size smaller, so more fits on the screen. | No modo compacto, os elementos ficam um nível menores para exibir mais conteúdo na tela. |
| `reader.density_normal` — Opção de densidade normal | Normal | Normal |
| `reader.density_compact` — Opção de interface compacta | Compact | Compacta |
| `reader.color_title` — Nome da configuração de cor do site | Colour | Cor |
| `reader.color_description` — Descrição da configuração de cor | The main colour of the site design. | Cor principal do site. |
| `reader.color_site` — Opção de usar a cor do próprio site | Site colour | Cor do site |
| `reader.outline_hide` — Botão para ocultar o sumário da página | Hide page contents | Ocultar sumário da página |
| `reader.outline_show` — Botão para voltar a exibir o sumário | Show page contents | Mostrar o sumário da página |
| `reader.focus_mode` — Botão para ativar o modo de leitura | Reading mode | Modo de leitura |
| `reader.focus_mode_exit` — Botão para sair do modo de leitura | Exit reading mode (Esc) | Sair do modo de leitura (Esc) |
| `reader.reset_all` — Botão para restaurar todas as configurações de leitura | Reset settings | Redefinir preferências |
| `reader.panel_title` — Título do painel de configurações | Settings | Preferências |
| `navigation.backlinks_heading` — Título do bloco de links recebidos `:::backlinks` | Referenced by | Páginas que apontam para cá |
| `navigation.backlinks_empty` — Mensagem quando o bloco de links recebidos está vazio | No backlinks yet. | Ainda não há links para esta página. |

### Textos gerados na compilação

Você também pode definir esses textos em `lang.json`, em grupos como `error`, `language`, `blocks`, `atlas` e `examples`. Na ausência deles, o Docara usa os textos integrados em russo para o idioma russo e em inglês para os demais.

| Chave e uso | Inglês | Exemplo em português |
| --- | --- | --- |
| `error.not_found.title` — Título da página 404 | Page not found | Página não encontrada |
| `error.not_found.message` — Texto da página 404 | There is no page at this address. It may have moved, or the address has a typo. | Não há uma página neste endereço. Ela pode ter mudado de lugar, ou o endereço pode conter um erro de digitação. |
| `error.not_found.home` — Link para a página inicial a partir da página 404 | Go to the home page | Ir para a página inicial |
| `error.not_found.search` — Botão de busca da página 404 | Search the documentation | Buscar na documentação |
| `language.fallback_notice` — Aviso de tradução pendente; `{source}` é o link para o original | This page is being translated; the original is shown ({source}). | Esta página está sendo traduzida. Você está lendo o original ({source}). |
| `examples.preview_title` — Rótulo do quadro com o resultado do exemplo | Example result | Resultado do exemplo |
| `blocks.diagram` — Rótulo do diagrama sem `title` próprio | Diagram | Diagrama |
| `blocks.math` — Nome da fórmula para leitores de tela quando não há `label` próprio | Mathematical formula | Fórmula matemática |
| `blocks.html` — Nome do quadro do exemplo HTML | HTML example | Exemplo de HTML |
| `atlas.empty` — Mensagem de lista vazia do Design Atlas | The accepted Atlas has no entries for this filter. | O Atlas aceito não contém entradas que correspondam a este filtro. |
| `atlas.owner` — Rótulo do proprietário no Design Atlas | Owner | Responsável |
| `atlas.namespace` — Rótulo do namespace no Design Atlas | namespace | Namespace |
| `atlas.origin` — Rótulo da origem no Design Atlas | origin | Origem |
| `atlas.provider` — Rótulo do provedor no Design Atlas | provider | Provedor |
| `atlas.authoring` — Rótulo do método de incorporação no Design Atlas | authoring | Modo de autoria |
| `atlas.capabilities` — Rótulo dos recursos disponíveis no Design Atlas | Capabilities | Recursos |
| `atlas.container` — Rótulo das regras de aninhamento do contêiner no Design Atlas | Container | Contêiner |
| `set.version` — Nome e versão do conjunto de componentes no rodapé (`shell.set-passport`) | {title} {version} | {title} {version} |
| `set.build` — Nome do conjunto e identificador curto da compilação enquanto não houver número de versão | {title}, build {revision} | {title}, compilação {revision} |
| `set.framework_from` — Versão do SIMAI Framework exigida quando há um limite inferior | For SIMAI Framework {version} and later | Para SIMAI Framework {version} e posteriores |
| `set.framework` — Versões do SIMAI Framework exigidas para qualquer outro intervalo | For SIMAI Framework {range} | Para SIMAI Framework {range} |
| `set.licence` — Licença do conjunto no rodapé | Licence: {licence} | Licença: {licence} |
| `set.source` — Link para o código-fonte do conjunto no rodapé | Source code | Código-fonte |
| `set.history` — Link para o histórico de versões no rodapé | Version history | Histórico de versões |
| `reference.tag` — Nome da coluna que contém a tag do componente em `:::component_reference` | Tag | Tag |
| `reference.summary` — Rótulo da finalidade do componente em `:::component_reference` | Purpose | Finalidade |
| `reference.contract` — Rótulo do contrato com identificador e versão do manifesto em `:::component_reference` | Contract | Contrato |
| `reference.contract_version` — Identificador do contrato e versão do manifesto em `:::component_reference` | {id}, version {version} | {id}, versão {version} |
| `reference.lifecycle` — Rótulo do ciclo de vida do componente em `:::component_reference` | Lifecycle | Ciclo de vida |
| `reference.lifecycle_experimental` — Descrição do estado `experimental` em `:::component_reference` | experimental: the API may change between releases | Experimental: a API pode mudar entre versões |
| `reference.lifecycle_stable` — Descrição do estado `stable` em `:::component_reference` | stable | Estável |
| `reference.section_attributes` — Título da seção de atributos em `:::component_reference` | Attributes | Atributos |
| `reference.section_events` — Título da seção de eventos em `:::component_reference` | Events | Eventos |
| `reference.section_methods` — Título da seção de métodos em `:::component_reference` | Methods | Métodos |
| `reference.section_css` — Título da seção de variáveis CSS em `:::component_reference` | CSS variables | Variáveis CSS |
| `reference.section_accessibility` — Título da seção de acessibilidade em `:::component_reference` | Accessibility | Acessibilidade |
| `reference.attribute` — Coluna de atributos em `:::component_reference` | Attribute | Atributo |
| `reference.values` — Coluna de valores do atributo em `:::component_reference` | Values | Valores |
| `reference.default` — Coluna do valor padrão em `:::component_reference` | Default | Padrão |
| `reference.description` — Coluna de descrição em `:::component_reference` | Description | Descrição |
| `reference.required` — Indicação de atributo obrigatório em `:::component_reference` | required | Obrigatório |
| `reference.empty` — String vazia como valor em `:::component_reference` | empty | Vazio |
| `reference.event` — Coluna de eventos em `:::component_reference` | Event | Evento |
| `reference.detail` — Coluna dos dados do evento em `:::component_reference` | Data in detail | Dados em detail |
| `reference.former_events` — Texto que introduz os nomes anteriores dos eventos em `:::component_reference` | Former names, still sent after the current event with the same detail: | Nomes anteriores que ainda são emitidos após o evento atual com o mesmo valor de detail: |
| `reference.method` — Coluna de métodos em `:::component_reference` | Method | Método |
| `reference.returns` — Coluna do valor retornado pelo método em `:::component_reference` | Returns | Valor de retorno |
| `reference.variable` — Coluna da variável CSS em `:::component_reference` | Variable | Variável |
| `reference.type` — Coluna do tipo da variável CSS em `:::component_reference` | Type | Tipo |
| `reference.role` — Rótulo da função de acessibilidade em `:::component_reference` | Role | Papel |
| `reference.accessible_name` — Rótulo do nome acessível em `:::component_reference` | Accessible name | Nome acessível |
| `reference.name_required` — Indicação de nome acessível obrigatório (`required`) em `:::component_reference` | required | Obrigatório |
| `reference.name_optional` — Indicação de nome acessível opcional (`optional`) em `:::component_reference` | optional | Opcional |
| `reference.keyboard` — Rótulo das teclas em `:::component_reference` | Keyboard | Teclado |
| `reference.focus` — Rótulo do comportamento do foco em `:::component_reference` | Focus | Foco |
| `reference.none` — Mensagem quando o manifesto não define uma parte da referência em `:::component_reference` | Not declared in the manifest. | Não declarado no manifesto. |

### Textos integrados que não podem ser alterados

O Docara inclui esses textos em inglês e russo. Os rótulos das tabelas de esquema (`schema.*`) e o crédito `branding.credit` também estão disponíveis em chinês, espanhol, português, japonês, alemão, francês, italiano, coreano e árabe. Esses rótulos aparecem na última coluna como são exibidos em português do Brasil. Não é possível alterá-los em `lang.json`: a chave `schema` identifica o esquema do próprio arquivo, e o crédito do Docara faz parte da verificação de marca.

| Chave e uso | Inglês | Exemplo em português |
| --- | --- | --- |
| `examples.result_label` — Rótulo do resultado em um exemplo gerado por `docara scaffold` | Result | Resultado |
| `schema.field` — Cabeçalho da coluna de campos da referência de configuração | Field | Campo |
| `schema.description` — Cabeçalho da coluna de descrição | What it does | Descrição |
| `schema.default` — Rótulo do valor padrão abaixo da descrição do campo | Default | Valor padrão |
| `schema.required` — Indicação de campo obrigatório | required | Obrigatório |
| `schema.details` — Rótulo dos detalhes técnicos expansíveis do campo | Technical details | Detalhes técnicos |
| `schema.type` — Rótulo do tipo de campo | Type | Tipo |
| `schema.scope` — Rótulo do nível de configuração | Level | Escopo |
| `schema.validation` — Rótulo da regra de validação | Validation | Validação |
| `schema.provenance` — Rótulo da localização no esquema | Schema | Definição do esquema |
| `schema.description_missing` — Mensagem quando o campo não tem descrição | No description yet. | Sem descrição. |
| `schema.inherited` — Indicação de valor herdado | inherited | Herdado |
| `schema.default_inherited` — Valor herdado ou, na sua ausência, valor integrado (`{value}`) | inherited; otherwise {value} | Usa o valor herdado ou, na ausência dele, {value} |
| `schema.path` — Rótulo do caminho exato do campo | Path | Caminho |
| `schema.key_region` — Nome da região no caminho do campo | region | Região |
| `schema.key_locale` — Código do idioma no caminho do campo | locale | Localidade |
| `schema.key_any` — Chave arbitrária no caminho do campo | key | Chave |
| `branding.credit` — Crédito do Docara; `{docara}` representa o link | Made with {docara} | Feito com {docara} |

### Chaves sem uso

Os modelos de `docara init` gravam `reader.appearance`, `reader.appearance_description` e `reader.help`, mas a interface do Docara 3.x atualmente não exibe esses textos.

<!-- docara:lang-reference:end -->

## Veja também

- [Site multilíngue](/pt-br/authoring/multilingual-site/): idiomas e idiomas alternativos.
- [Códigos de erro de lang.json](/pt-br/reference/errors/site/#textos-da-interface-lang-json).
- [Efeitos de fundo](/pt-br/components/layout/effects/): rótulos do botão de pausa.
