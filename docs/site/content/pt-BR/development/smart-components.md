---
description: "Entenda quem mantém os componentes Smart ui.*, docara.* e os componentes do projeto, como declará-los, validá-los e usá-los."
---

# Componentes Smart

Um componente Smart é um elemento de interface portátil. A compilação valida sua definição (`manifest.json`), as apresentações, o modelo e os arquivos de estilos e scripts. Todos os componentes seguem o mesmo caminho:

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

O registro de provedores identifica o responsável pelo namespace. O ponto de entrada compartilhado (`SmartComponentGateway`) valida a definição, a apresentação, a predefinição, os parâmetros, o modelo e os arquivos. O nome do componente não determina sua renderização no código do Docara. Valores desconhecidos ou inseguros interrompem a compilação.

## Quem mantém os componentes

| Namespace | Provedor | Finalidade |
| --- | --- | --- |
| `ui.*` | versão fixada do SIMAI Framework (`simai-framework.lock.json`) | Componentes Smart do SIMAI Framework |
| `docara.*` | pacote Docara (`docara.package`) | estrutura da página e navegação do Docara |
| namespace do projeto | `project.<namespace>` | componentes específicos do site |

`ui.alert`, `ui.button`, `docara.brand`, `docara.navigation`, `docara.toc` e `docara.preferences` usam o mesmo ponto de entrada. Os nomes antigos `docara.header` e `docara.outline` constam como aliases na definição do componente, fora do código.

## Componente do projeto

Declare um namespace em `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

Os componentes ficam exclusivamente no diretório `smart/`. Configurações e Markdown não podem indicar classes PHP, funções ou caminhos de modelos.

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json` segue o formato de componentes Smart do SIMAI Framework. O projeto inicial `docara init --template=showcase --lang=ru` traz exemplos prontos, incluindo `project.notice`. O projeto inicial comum não contém o diretório `smart/`. Consulte [“Primeiro componente do projeto”](/pt-br/start/first-component/) para criar um componente passo a passo. Para usá-lo em Markdown, escreva:

```markdown
:::project.notice
{"title":"Componente do projeto","text":"Compilado pelo fluxo comum."}
:::
```

Um novo componente `project.*` dispensa alterações no código do Docara. A compilação rejeita nomes duplicados, namespaces de terceiros, links simbólicos, caminhos que saem do diretório por `..` e apresentações, predefinições, parâmetros, modelos ou arquivos desconhecidos.

### Exemplos no projeto inicial

Depois de `docara init --template=showcase`, a página `/ru/project-demos/` mostra dois componentes do projeto:

- `project.install-builder` monta e copia o comando Composer a partir dos campos `ui.input` e `ui.checkbox`;
- `project.product-configurator` calcula o preço de demonstração no navegador. As opções da lista `ui.dropdown` no slot `options` são componentes filhos `ui.list-item` com `type=text`.

A apresentação `default` dos dois componentes está em inglês. `view/ru.json` contém o texto em russo. A página do projeto inicial os chama com `"view":"ru"`.

Os dois exemplos funcionam localmente: não enviam solicitações ao servidor, fazem pedidos, recebem pagamentos nem executam comandos. Os aliases com sublinhado `project.install_builder` e `project.product_configurator` também funcionam, mas os nomes principais usam hífen. Os quatro componentes do Framework seguem o mesmo registro e ponto de entrada dos demais. Antes da saída HTML, suas definições, modelos, arquivos e comportamento no navegador são conferidos com a versão fixada.

Aqui, `ui.list-item` funciona apenas como opção de texto em `ui.dropdown`. Ícones, avatares, etiquetas e um `ui.list-item` independente ficam fora desse suporte. As opções não podem ser substituídas por um array `items`, marcação própria ou uma cópia do componente do Framework.

### Apresentação selecionada

Para qualquer provedor, uma apresentação explícita (`view`) tem prioridade. Se estiver ausente, a predefinição escolhe a apresentação (`preset`). Na ausência das duas, vale `default`. Como a seleção vem dos dados do componente, incluir componentes ou variantes dispensa condições adicionais no código do Docara.

## Modelo e arquivos do componente

O modelo é um arquivo PHP comum. O Docara fornece variáveis no formato dos componentes Smart do SIMAI Framework 5, dispensando uma linguagem de modelos própria.

| Variável | Conteúdo |
| --- | --- |
| `$id` | identificador do nó (string) |
| `$smart` | nome completo do componente |
| `$manifest` | definição validada do componente (array) |
| `$view` | apresentação selecionada (array) |
| `$preset` | predefinição selecionada ou array vazio |
| `$props` | parâmetros validados da chamada (array) |
| `$childrenHtml` | HTML renderizado dos componentes filhos (string) |
| `$slot` | nome do slot ou string vazia |

Escape os parâmetros ao exibi-los, por exemplo com `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`. O objeto `$view` e `SmartTemplateContext` pertencem apenas a modelos antigos dentro do pacote Docara. Modelos novos não os usam.

O modelo do projeto é código confiável do desenvolvedor. Seu caminho vem exclusivamente do diretório do componente e dos registros em `manifest.json` e na apresentação. Os estilos e scripts também são listados em `manifest.json`, conferidos com os arquivos e vinculados às páginas junto aos demais recursos da compilação.

Os textos da interface do site vêm de `content/<idioma>/lang.json`, e o conteúdo das páginas vem do Markdown. A definição do componente e as configurações do projeto não fornecem o texto da documentação.

### Formato do componente

O formato do componente se chama `sf.smart_artifact_abi`, versão `1.0.0`, com o identificador de compatibilidade `sf-smart-artifact-abi-v1`. O SIMAI Framework mantém esse formato. O nome antigo `sf5.smart.artifact.v1` indica a localização anterior dos arquivos. A revisão fixada `b3cdff87563ff78e7eddf044048a4b298fc69036` transmite a apresentação, a predefinição, o slot e as regras de ativação da mesma maneira no SIMAI Framework 5 e no Docara.

`docara schema smart --json` retorna o esquema `smart.manifest.schema.json` do SIMAI Framework sem alterações. O arquivo `manifest.json` do projeto inicial pode ser validado diretamente por ele. O Docara valida seus requisitos adicionais com as regras `docara.smart_admission.v1`, mantendo um único esquema. `inspect smart ... --json` informa o mesmo formato para `ui.*`, `docara.*` e componentes do projeto. Os campos `provider_adapter` e `template_abi` identificam como o provedor integrou o componente.

## Verificação

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

Para criar um componente, comece com o plano: `docara scaffold smart project.name --dry-run`, seguido de `docara scaffold --apply=<plan_id>`. Veja os detalhes em [“SDK para desenvolvedores e agentes de IA”](/pt-br/development/developer-sdk/).

A compilação completa e a de uma página (`--page`) usam o mesmo construtor. Mudanças de endereço exigem a compilação completa. O texto de uma página existente pode ser recompilado isoladamente.

## Novo componente do SIMAI Framework

Esta seção se destina a quem desenvolve o próprio Docara. Alterar o analisador de Markdown, o esquema ou o catálogo não habilita uma nova chamada `:::ui.*`. A admissão depende do arquivo de lock exato `simai-framework.lock.json`.

Primeiro confira se Markdown comum ou um bloco integrado do Docara já atende à necessidade. Consulte [visão geral da seção](/pt-br/development/#como-desenvolver-recursos). Em seguida:

1. acrescente a definição do componente de acordo com o esquema público `sf.smart_artifact_abi` / `smart.manifest.schema.json`, incluindo parâmetros, modo de renderização e uma revisão imutável da origem;
2. acrescente a definição ao lock do SIMAI Framework com a revisão do provedor e o SHA-256;
3. liste todos os arquivos exigidos pelo componente, incluindo dependências transitivas;
4. registre em `resources/component-catalog/smart/` as regras específicas de uso no Docara, respeitando os limites da definição;
5. acrescente testes para parâmetros válidos e inválidos, limites, dependências e fixação da versão;
6. teste no navegador o comportamento, o teclado, os temas, as larguras de tela e a acessibilidade;
7. acrescente uma página Markdown de documentação e um exemplo de teste separado. O texto da página é mantido no Markdown, fora da definição do componente e de `lang.json`.

Cada arquivo obrigatório da definição deve constar no plano de recursos ou ter sua exclusão justificada por uma regra do Docara. `verify-static` confere o caminho, o tipo, o SHA-256 e o conjunto completo de arquivos publicados do Framework em relação ao lock. Antes de limpar a saída, a compilação verifica o conteúdo de cada arquivo fixado e a correspondência do conjunto com todas as dependências dos componentes admitidos.

O núcleo e os utilitários do Framework são publicados separadamente com os mesmos caminhos do diretório original `distr`. Assim, o núcleo encontra suas partes sem requisições de rede. A presença de um arquivo nesse diretório não basta para admitir um componente: ele precisa de definição aceita e regras do Docara. Manipuladores de servidor, vinculação de dados e execução de ações dos pacotes comerciais SIMAI não são permitidos no Docara. Essa restrição aparece no catálogo legível por máquina.

### Como ler o catálogo de componentes

`authoring.parameters` descreve o que o autor escreve. Os parâmetros finais do modelo são determinados depois. `required: false` indica apenas que o parâmetro pode ser omitido. `default` existe quando o valor exato está definido em `atlas.example_props`. Caso contrário, o parâmetro permanece ausente até que seja definido explicitamente ou por uma predefinição. `preset` é um parâmetro opcional separado. `validation` transporta as regras de strings e números, e `mirrors` identifica a propriedade relacionada preenchida automaticamente, como o nome acessível. `authoring.constraints` preserva integralmente `allowed_combinations` e `requires` da definição para que desenvolvedores e agentes de IA possam evitar combinações incompatíveis.

Os dados do catálogo devem corresponder exatamente às definições admitidas pelo lock. Um arquivo de metadados extra, definição ausente, hash divergente ou revisão mutável interrompe a compilação. O esquema `docara.component_call.v1` valida apenas o formato de uma chamada `ui.*`. A admissão é determinada separadamente.

Os metadados do Docara não podem aumentar o grau de prontidão nem ampliar o nome, a categoria ou os estados declarados do componente. Um componente compatível deve estar marcado com `safe_to_suggest` e `safe_to_render`. Os estados devem corresponder aos da definição, na mesma ordem, exceto os listados em `consumer_policy.excluded_states`. Cada exceção corresponde a um par proibido de propriedade e valor, também validado pelo esquema. A descrição do comportamento vem das regras do Docara, sem copiar o contrato mais amplo do Framework.

Consulte [referência de componentes](/pt-br/components/) para ver chamadas, parâmetros e exemplos efetivamente compatíveis.

### Como registrar uma necessidade ainda não atendida

Quando o modo de renderização ou os dados exigidos para admissão ainda não estiverem prontos, acrescente um registro não executável a `resources/component-catalog/requirements/` com o estado `admission_pending`, `framework_gap` ou `deferred`. Informe o responsável, o motivo, a alternativa temporária e a condição de admissão. O registro documenta a lacuna sem ativar a chamada.

Esse registro nunca é promovido para `supported` no próprio local. Quando o recurso estiver pronto, remova o registro. A funcionalidade passa a vir da fonte correspondente: perfil Markdown, definição de bloco Docara ou dados de um componente Smart com admissão exata pelo lock. Todo recurso funcional precisa de renderização, testes, documentação e um exemplo de teste. O arquivo `_docara/component-catalog.json` da compilação é derivado e não estabelece prontidão para lançamento nem substitui o registro principal do SIMAI Framework. O esquema antigo v1 aparece somente em arquivos internos do pacote para compatibilidade. Ele não é público nem define um segundo formato.
