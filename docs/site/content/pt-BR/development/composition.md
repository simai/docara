---
description: "Entenda a composição da interface do Docara: o layout define regiões, as seções organizam os blocos, e os componentes Smart renderizam os elementos."
tags: [composição, design, layout, seção, bloco, atlas, prévia]
---

# Composição da interface

O Docara monta a interface em três níveis. O layout define as regiões da página, a seção preenche uma região com blocos e um componente Smart ou uma apresentação renderiza o elemento final. A composição usa configurações validadas nos registros e dispensa um segundo mecanismo de modelos.

## Três níveis

1. **Layout (layout)** define a geometria da página e os nomes das regiões.
2. **Seção (section)** ocupa uma região compatível e distribui os blocos pelos slots.
3. **Bloco (block)**, um componente Smart ou uma apresentação (view) recebe dados validados e gera o HTML final usando os registros compartilhados e `SmartComponentGateway`.

O Markdown é analisado separadamente e convertido em um documento tipado na memória (Document IR). A quantidade de caracteres na cerca `:::` não altera o nível da composição.

As configurações validadas e o Markdown analisado formam uma Composition Recipe. O compilador padrão do SIMAI Framework produz um Composition Document com a árvore final da página. O Docara reconstrói a partir dessa árvore a entrada dos renderizadores e gera o HTML, preservando os arquivos de autoria.

## Do arquivo à página

Cada etapa tem sua definição em um arquivo registrado:

| Etapa | Arquivo ou local | Responsabilidade |
| --- | --- | --- |
| Layout | `resources/layouts/docara.docs.json` | regiões, obrigatoriedade e largura do contêiner |
| Árvore do layout | `resources/views/layout.docara.docs.json` | elementos e posições de região permitidos |
| Região | `header`, `sidebar`, `main`, `outline` e `footer` da definição do layout | ponto de inserção que dispensa uma ramificação por identificador de componente |
| Seção | `resources/sections/docara.article.json`, `docara.header.json`, `docara.navigation.json`, `docara.outline.json`, `docara.shell.json` | regiões compatíveis e blocos permitidos |
| Árvore da seção | `resources/views/section.docara.article.json`, `section.docara.header.json`, `section.docara.shell.json` | slots permitidos |
| Bloco | `resources/blocks/content.document.json`, `content.markdown.json`, `content.smart.json`, `shell.element.json`, `shell.smart.json` | esquema de dados do bloco e sua capacidade |
| Componente Smart | do pacote Docara, do SIMAI Framework ou do projeto | parâmetros, apresentações, predefinições, slots, recursos e ativação no navegador |
| Apresentação | apresentação, predefinição ou modelo registrado | HTML final, recursos e proveniência |
| Aparência compartilhada | `src/PortableSite/SurfacePresentation.php` | estrutura visual externa comum a Surface, Hero, Showcase e Promo |

Uma página de documentação comum segue este percurso:

```text
Markdown owner
  -> typed Document IR
  -> Layout docara.docs
  -> region main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> generated Composition Recipe
  -> Framework resolveRecipe
  -> Composition Document
  -> Docara renderer projection
  -> SmartComponentGateway when a Smart leaf is present
  -> registered View
  -> DeclarativePageRenderer: regions into the layout View Tree
  -> PageBuilder result
```

## Quem verifica a compatibilidade

Para cada contêiner, o Atlas mostra as regras de aninhamento `allowed_children`, `slots`, `min_children`, `max_children`, `order`, `max_depth` e `depth_semantics`. Com `relative_subtree_root_level_1`, cada contêiner se considera o nível 1.

Antes mesmo de registrar uma View Tree, o registro rejeita tipos de nó, tags, atributos, utilitários, regiões ou slots desconhecidos. A configuração do projeto só pode selecionar identificadores admitidos. Ela não pode indicar classes, callbacks, código PHP nem caminhos para modelos.

### A aparência compartilhada preserva os responsáveis

Surface é um contêiner para conteúdo de autoria. Hero, Showcase e Promo são blocos tipados com finalidades específicas. Suas definições fornecem responsável, estados, parâmetros e origem. Os quatro compartilham o mesmo tratamento imutável do Surface para a estrutura externa, incluindo largura, contêiner e fundo. Hero, Showcase e Promo não podem ser aninhados em Surface. O aplicativo mantém a página inteira e `<head>`, e `DeclarativePageRenderer` posiciona as regiões na árvore do layout.

## Atlas do projeto

O Atlas lista os layouts, seções, blocos, apresentações, vinculações e predefinições disponíveis para a página. `docara atlas --json` o exibe a partir dos registros admitidos `DesignRegistry`, `SmartRegistry` e `BindingRegistry`. A compilação guarda sua impressão digital no comprovante. Como ele é derivado dos registros, alterações devem ser feitas nas fontes. Abaixo está seu conteúdo atual, gerado sem uma lista manual:

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## Partes da estrutura da página

A mesma estrutura do site atende aos tipos de página `docs`, `site` e `landing`. As variantes alteram a apresentação registrada e usam o mesmo caminho de renderização.

| Parte da interface | Responsável | Recurso ou aparência | O projeto pode substituir |
| --- | --- | --- | --- |
| Logotipo e nome | `docara.brand` pela vinculação `docara.branding` | `full`, `compact`, `logo`, `text` | por meio do recurso de marca permitido |
| Menu do cabeçalho | `docara.navigation` | `header` | sim |
| Árvore de seções na coluna lateral | `docara.navigation` | `tree` | sim |
| Menu compacto para celular | `docara.navigation` | `compact` | sim |
| Sumário da página | `docara.toc` | vinculação `docara.outline` | sim |
| Busca | componente Smart de busca registrado | recurso de busca na estrutura da página | sim |
| Navegação estrutural | componente Smart registrado | contexto de leitura | sim |
| Links para a página anterior e a próxima | componente Smart registrado | contexto de leitura | sim |
| Configurações de leitura | `docara.preferences` | painel lateral | sim |
| Rodapé | Componente Smart do pacote ou do projeto | capacidade de rodapé | sim |
| Documento completo: `<head>`, endereço canônico, metadados e lista de recursos | `PageBuilder` e o aplicativo | pertence ao aplicativo | não |

`header`, `tree` e `compact` são três apresentações de `docara.navigation`. `BindingRegistry` seleciona uma delas conforme a capacidade e a definição do provedor. `SmartComponentGateway`, o renderizador, `DeclarativePageRenderer` e `PageBuilder` permanecem os mesmos. Na ausência de `view`, o comportamento padrão anterior é preservado.

Uma contribuição do projeto não pode substituir o endereço canônico, os metadados de idioma, o comprovante de compilação, a origem da busca e do menu nem um fragmento arbitrário de `<head>`. Essas partes pertencem ao aplicativo. Assim, `verify-static` pode verificar o site, e as compilações completa e de página única produzem o mesmo resultado.

## Vinculações de dados da estrutura da página

No campo `bind`, o bloco `shell.smart` só pode escolher uma vinculação registrada. A vinculação conecta os dados da página a um componente Smart já registrado, sem aceitar funções PHP nem caminhos de modelos. O registro integrado contém três vinculações:

| ID | Recursos | Componente Smart |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`, `shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

Use estes comandos para consultar a definição e a origem da vinculação:

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

A região do layout e a seção declaram as capacidades compatíveis. Antes da renderização, a compilação rejeita vinculações desconhecidas, capacidades incompatíveis, parâmetros pertencentes à vinculação e tentativas de substituir o identificador do pacote. O JSON do projeto não pode definir classes, funções ou caminhos para arquivos PHP, modelos ou outros arquivos.

## Layouts e blocos próprios do projeto

O projeto pode adicionar layouts, seções, blocos e árvores de marcação seguras ao diretório `design/`. O mesmo fluxo funciona sem alterações no mecanismo:

```text
Layout → Region → Section → Slot → Block → Smart ou elemento seguro
```

Um único `DesignRegistry` lê todas as definições. Os identificadores integrados pertencem ao pacote. Os do projeto pertencem ao namespace definido em `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

O identificador do projeto deve começar com `project.` e não pode substituir `docara.*`, `content.*`, `shell.*` ou `ui.*`. Duplicatas, links simbólicos, caminhos que saem da raiz e definições desconhecidas interrompem a compilação.

### Arquivos

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

O layout define a árvore de marcação segura, as regiões, seus padrões e a posição do documento:

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

A seção declara as regiões, slots e blocos compatíveis. O bloco escolhe um dos tipos de renderizador seguro já registrados. O JSON rejeita PHP, caminhos de modelos, funções, HTML e CSS arbitrários.

Para selecionar um layout do projeto, redefina o grupo herdado:

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## Contribuições do projeto à estrutura da página

O projeto pode contribuir para a estrutura da página com arquivos de dados no diretório permitido, `design/` ou `smart/`, e uma referência a um identificador de vinculação admitido. O `src/` do mecanismo permanece inalterado. Siga esta ordem:

1. Escolha o namespace do projeto em `docara.json`.
2. Crie os arquivos com `docara scaffold`: primeiro `--dry-run` e depois `--apply` com o hash do plano.
3. Verifique a definição, o esquema, o namespace e as capacidades.
4. Use `docara atlas --json` para conferir se o elemento tem `owner=project` e `support=project`.
5. Examine o resultado em uma prévia isolada com uma página real.
6. Só então compile o site inteiro.

A compilação é interrompida se:

- um identificador do projeto coincidir com um identificador do pacote ou do SIMAI Framework;
- a configuração tentar substituir parâmetros pertencentes à vinculação;
- uma capacidade, região ou slot entrar em conflito com um já ocupado;
- um caminho sair da raiz, passar por um link simbólico ou físico, coincidir com outro ao ignorar maiúsculas e minúsculas ou apontar para um arquivo arbitrário;
- a contribuição à estrutura da página tentar alterar a página inteira ou `<head>`.

O projeto inicial inclui um pequeno exemplo de rodapé. A seção e o bloco do projeto permitem na região `footer` apenas o componente registrado `project.footer-links`. Configurações e Markdown não selecionam o caminho de um arquivo PHP ou modelo. O provedor normal de componentes Smart do projeto localiza o componente, sua apresentação e seus recursos.

O rodapé faz parte da estrutura externa. `project.install-builder` e `project.product-configurator` fazem parte do conteúdo. Os três passam pelos mesmos registros e pelo mesmo `SmartComponentGateway`. Estes são os elementos do projeto neste site:

:::atlas_index {support=project}
:::

## Prévia

A prévia usa o renderizador normal. `PreviewKernel` executa o `PortableSiteBuilder` comum com a mesma análise de Markdown, `DesignRegistry`, `SmartComponentGateway`, renderizador, gerador de recursos, `DeclarativePageRenderer` e `PageBuilder`. Depois extrai da página pronta a parte escolhida.

### Composição completa

:::internal_preview {size=tall title="Composição das regiões"}
[Abrir resultado](/pt-br/demonstrator-results/regions-composed/)
:::

### Tipo docs

:::internal_preview {size=tall title="Tipo docs"}
[Abrir resultado](/pt-br/demonstrator-results/preset-docs/)
:::

### Tipo landing

:::internal_preview {size=tall title="Tipo landing"}
[Abrir resultado](/pt-br/demonstrator-results/preset-landing/)
:::

### Comandos

O comando `docara preview smart|region|layout|page` compila a parte escolhida em `.docara-preview/output/<target>/`:

```bash
docara preview page --page=/pt-br/components/blocks/alert/
docara preview layout --page=/pt-br/components/blocks/alert/
docara preview region --page=/pt-br/components/blocks/alert/ --selector=main
docara preview smart --page=/pt-br/components/blocks/alert/ --selector=ui.alert
```

Para automação, acrescente `--json`. Com `--watch`, o comando monitora todas as dependências da página selecionada. Entre elas estão os textos de interface no idioma da página e os layouts, seções, blocos, componentes Smart, modelos e recursos do pacote ou do projeto realmente usados:

```bash
docara preview region --page=/pt-br/components/blocks/alert/ --selector=main --watch
```

O diretório de saída contém três arquivos:

- `artifact.html` é exatamente o fragmento selecionado;
- `index.html` contém a mesma página da compilação normal para revisão no navegador;
- `preview.json` contém recursos, origens, dependências e hashes.

Os arquivos locais necessários de CSS, JS e SIMAI Framework e os recursos da página são publicados ao lado da prévia. Abra `index.html` por HTTP a partir de `.docara-preview/output/<target>/`. O comprovante da compilação normal e as outras páginas ficam fora desse diretório. A prévia preserva os diretórios normais `build_*`.

Alterar um componente Smart do projeto que a página não usa não aciona a recompilação. Alterar, criar ou remover um arquivo em um elemento realmente usado do projeto ou pacote aciona uma recompilação da página. O indicador `target_only=true` deriva desse comportamento e do resultado da recompilação.

### Por que a prévia fica fora do site

A saída de prévia fica isolada em `.docara-preview/` e não serve como compilação de publicação. O comprovante registra `build.purpose=preview`, por isso `verify-static` termina com `PREVIEW_BUILD_PURPOSE_FORBIDDEN`. O próprio comprovante impõe essa proteção, dispensando um marcador separado. Para publicar, execute uma compilação completa normal.

## Verificação

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

Mantenha os identificadores do projeto fora do código PHP do mecanismo e das enumerações dos esquemas. Um novo renderizador executável ou uma nova API exige uma extensão da plataforma e não pode ser definido no JSON do projeto.

## Veja também

- [Regiões do layout](/pt-br/settings/layout-and-regions/) — configuração das regiões pelo autor do site
- [Componentes Smart](/pt-br/development/smart-components/) — definição do componente, provedores e gateway
- [Arquitetura](/pt-br/development/architecture/) — compilação de Markdown a HTML
- [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/) — comandos `inspect`, `schema`, `scaffold` e `preview`
- [Glossário](/pt-br/reference/glossary/)
- [Exemplos para desenvolvedores](/pt-br/development/examples/)
