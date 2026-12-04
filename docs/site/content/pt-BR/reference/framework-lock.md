---
description: "Referência do simai-framework.lock.json: revisões exatas de Core e Smart, manifestos, política do consumidor, hashes e recursos fixados pelo arquivo de bloqueio."
---

# Arquivo de bloqueio do SIMAI Framework

O arquivo `simai-framework.lock.json` (Framework lock) relaciona as revisões exatas de Core e Smart, a identidade do registro, os manifestos, a política do consumidor, os hashes e os recursos a distribuir. Além dos artefatos Smart e da tipografia, fixa o pacote local de execução do Core: JavaScript de inicialização, fragmentos necessários de webpack e de idioma, Material Symbols, recursos de componentes admitidos e utilitários usados pelo Docara.

## Por que o arquivo de bloqueio é separado

O JSON de apresentação define a aparência da página. A admissão de componentes Smart depende de uma entrada imutável e separada, que define o que está disponível em tempo de execução. É possível verificá-la e compará-la entre compilações.

Referências móveis como `main`, `master` e `latest` são proibidas. Antes de publicar, o Docara verifica por SHA-256 o conteúdo local dos arquivos a distribuir. O manifesto do pacote de execução registra cada caminho relativo à distribuição e o inventário completo em ordem de caminho. Os caminhos permanecem relativos a `distr` porque o Core resolve os fragmentos de carregamento sob demanda e os utilitários a partir de `window.sfPath`.

## O que verificar

1. O esquema do arquivo é `docara.framework_lock.v1`.
2. Cada revisão é imutável.
3. O manifesto fornecido e a revisão do provedor coincidem com o arquivo de bloqueio.
4. O plano de recursos contém apenas dependências permitidas e os contratos que autorizam omissões.
5. A compilação e `verify-static` são concluídos com exatamente as mesmas entradas.

A compilação do Docara dispensa jsDelivr, Google Fonts ou outros servidores externos de recursos. O Docara publica Inter, Material Symbols, Core, utilitários e os recursos Smart admitidos em `_docara/vendor` e `_docara/framework`. Os links externos inseridos no conteúdo continuam sendo links comuns e não se tornam dependências de execução.

A admissão de um componente exige um contrato de autoria completo, manifesto, dependências, renderizador no ambiente hospedeiro, acessibilidade, testes e política de uso do consumidor. A presença do nome do componente ou de um arquivo de execução, por si só, não comprova a admissão.

Consulte a identidade exata do site em `simai-framework.lock.json`, `build_<environment>.docara/resolved-page-plans.json` e `_docara/component-catalog.json`. Esses arquivos gerados refletem cada compilação. Evite duplicar manualmente commits, identificadores de pares e listas de componentes.

O SIMAI Framework mantém os componentes Smart e os componentes de comportamento do Core. Por exemplo, `sf-scrollbar` fornece os modos `overlay`, `persistent`, `standard` e `hidden`. O Docara escolhe a predefinição em `layout.scrollbar.preset`, sem copiar a implementação da barra de rolagem.

## Campos do arquivo

O comando `docara init` cria o arquivo junto com o projeto. Normalmente ele não requer edição manual: a compilação verifica os hashes dos arquivos fixados. As tabelas mostram o que foi fixado.

### Versão e compilação do SIMAI Framework

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### Arquivos e recursos

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### Ícones e fontes

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### Descrições dos componentes

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Verificação de componentes Smart

Consulte o suporte efetivo com `docara atlas --json` e `docara inspect smart <id> --json`. A identidade neutra é `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`. O alias de compatibilidade de armazenamento, o adaptador do provedor e a ABI do modelo são apresentados separadamente.

O grupo admitido de controles de formulário inclui `ui.input`, `ui.dropdown` e `ui.checkbox`. Um menu suspenso preenchido depende da versão exata fixada de `ui.list-item`, que admite apenas texto. A admissão não abrange ícones, avatares ou tags associados.

Antes de publicar cada componente Smart, são verificados o esquema, o responsável pela distribuição, o namespace, o modelo, os recursos, a hidratação e os hashes.

## Armazenamento alternativo no navegador

Se a versão fixada do Core usar o armazenamento do navegador, a camada de integração poderá oferecer uma alternativa limitada em memória para a página atual. Os dados não persistem e isso não cria uma implementação separada do SIMAI Framework.

## Limites

O arquivo de bloqueio comprova o contrato de uso limitado de uma compilação específica. A presença de um arquivo no pacote local não permite usar qualquer componente do SIMAI Framework diretamente. Também não comprova a prontidão de todo o ecossistema para produção ou lançamento público, nem concede o direito de redistribuir outros arquivos de origem.

## Veja também

- [Esquemas JSON](/pt-br/reference/schemas/)
- [Atualização do Docara](/pt-br/build/update/): como muda a versão fixada.
- [Componentes Smart](/pt-br/development/smart-components/): admissão de componentes por meio do arquivo de bloqueio.
