---
description: "Atualidade da documentação: comparação opcional de páginas e exemplos com o contrato público do projeto."
title: "Atualidade da documentação"
profile: reference
---

# Atualidade da documentação

O Docara pode mostrar quais páginas de referência e exemplos correspondem à API pública atual do projeto. O recurso é opcional. Sem `documentation_tracking`, o site funciona como antes.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Fontes

O provedor integrado `simai_framework` obtém Core, utilitários, componentes comuns e Smart a partir do contrato vinculado por hash à versão fixada do runtime do Framework. Para um runtime antigo sem essa referência, usa o adaptador de compatibilidade `rule.json` e emite um aviso de precisão limitada. Para outro projeto, use `provider: "contract_json"` e um arquivo no esquema `docara.documentation_source.v1`. O contrato inclui apenas chaves estáveis e comportamento público. Mudanças de formatação interna do código-fonte não alteram sua assinatura.

## Arquivos que a página descreve

O provedor `page_sources` serve para qualquer código em qualquer linguagem: a página lista os arquivos que descreve, e o Docara registra o SHA-256 do conteúdo deles quando a página é aceita. Quando qualquer um desses arquivos muda, a página recebe o estado `changed`, e o relatório mostra quais arquivos mudaram.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots`: nomes para pastas de código, relativos à pasta do site (`../ui-source`) ou absolutos. Um caminho `raiz:caminho` começa nessa pasta; um caminho sem nome de raiz começa na pasta do site.
- `routes`: seções sem o prefixo de idioma. Uma página do idioma de origem dentro delas sem `sources` recebe o estado `unbound`. Sem `routes`, todas as páginas do idioma de origem são acompanhadas.
- Somente a página de `source_locale` declara `sources`; as traduções a acompanham pelo [monitoramento de traduções](/pt-br/authoring/multilingual-site/).
- `*` e `?` são permitidos apenas no último segmento do caminho: `src/view/*.scss`. Um padrão que não corresponde a nenhum arquivo e um arquivo ausente dão o estado `missing`.
- Os caminhos são apenas relativos: um caminho absoluto, `..`, `\` e um link simbólico que leva para fora da raiz interrompem a verificação com erro.
- Os bytes dos arquivos são usados no hash como estão: um comentário ou uma formatação editados também tornam a página `changed`. Liste os arquivos mais específicos.

O aceite usa o mesmo plano; a chave da página é o seu endereço:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Exclua uma página sem código informando o motivo:
`--key=/ru/guide/overview/ --exclude-reason="Uma visão geral sem código" --dry-run`.

### Seções estritas

`strict_sections` lista seções sem o prefixo de idioma. Uma página com o estado `changed` ou `missing` em uma dessas seções interrompe a compilação com `DOCUMENTATION_STRICT_SECTION_BLOCKED`, e `docara documentation status` termina com código diferente de zero. Os estados `new`, `unverified` e `unbound` e as páginas fora das seções estritas ficam no relatório e não interrompem a compilação. Sem `strict_sections`, tudo é apenas relatório.

## Estados

- `current`: o original, o Markdown e os exemplos obrigatórios foram aceitos;
- `new` e `changed`: a entidade foi criada ou seu contrato público mudou;
- `missing` e `missing_example`: a página ou um exemplo obrigatório está ausente;
- `unverified`: o Markdown ou exemplo já aceito foi editado;
- `orphan`: a entidade original deixou de existir;
- `excluded`: a documentação foi dispensada de propósito e o motivo foi registrado;
- `unbound`: uma página em uma seção de `page_sources` não declara `sources`.

Para `page_sources`, `changed` significa que pelo menos um arquivo declarado mudou (listado em `changed_sources`), e `missing` significa que um caminho não corresponde a nenhum arquivo (listado em `missing_sources`).

Conflitos de chaves e vínculos ambíguos são relatados como diagnósticos técnicos e continuam visíveis independentemente do estado editorial.

## Comparação com uma versão do Framework

O bloco opcional `linkage` de uma fonte em `documentation_tracking.sources` vincula as páginas ao histórico de alterações de uma versão do SIMAI Framework conforme o padrão `simai.linkage`. Os campos são `inventory`, `since`, `changes`, `journal`, `usage` e `brought_up_on`. O comando `docara documentation linkage` mostra quais páginas documentam componentes alterados desde a versão `since` e inclui o trecho correspondente do histórico. A compilação grava os mesmos resultados em `build_<environment>.docara/framework-linkage.json` e prossegue. Consulte os parâmetros na [referência de comandos](/pt-br/reference/cli/).

## Fluxo de trabalho seguro para o agente

O agente começa lendo `documentation status` e a saída exata de `inspect source`. Em seguida, edita o Markdown e os exemplos compartilhados, executa `validate project`, compila o site e executa `verify-static`. O aceite é uma operação separada com `documentation accept --dry-run`. Qualquer mudança nas entradas invalida o plano preparado. O Docara não chama serviços de IA, não acessa a rede nem edita a documentação por conta própria.

## Veja também

- [Perfis de página](/pt-br/authoring/page-profiles/): outra verificação opcional de páginas
- [Site multilíngue](/pt-br/authoring/multilingual-site/): atualidade das traduções
- [Comandos da CLI](/pt-br/reference/cli/): comandos `documentation`
