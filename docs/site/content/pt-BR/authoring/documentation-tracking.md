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

## Estados

- `current`: o original, o Markdown e os exemplos obrigatórios foram aceitos;
- `new` e `changed`: a entidade foi criada ou seu contrato público mudou;
- `missing` e `missing_example`: a página ou um exemplo obrigatório está ausente;
- `unverified`: o Markdown ou exemplo já aceito foi editado;
- `orphan`: a entidade original deixou de existir;
- `excluded`: a documentação foi dispensada de propósito e o motivo foi registrado.

Conflitos de chaves e vínculos ambíguos são relatados como diagnósticos técnicos e continuam visíveis independentemente do estado editorial.

## Comparação com uma versão do Framework

O bloco opcional `linkage` de uma fonte em `documentation_tracking.sources` vincula as páginas ao histórico de alterações de uma versão do SIMAI Framework conforme o padrão `simai.linkage`. Os campos são `inventory`, `since`, `changes`, `journal`, `usage` e `brought_up_on`. O comando `docara documentation linkage` mostra quais páginas documentam componentes alterados desde a versão `since` e inclui o trecho correspondente do histórico. A compilação grava os mesmos resultados em `build_<environment>.docara/framework-linkage.json` e prossegue. Consulte os parâmetros na [referência de comandos](/pt-br/reference/cli/).

## Fluxo de trabalho seguro para o agente

O agente começa lendo `documentation status` e a saída exata de `inspect source`. Em seguida, edita o Markdown e os exemplos compartilhados, executa `validate project`, compila o site e executa `verify-static`. O aceite é uma operação separada com `documentation accept --dry-run`. Qualquer mudança nas entradas invalida o plano preparado. O Docara não chama serviços de IA, não acessa a rede nem edita a documentação por conta própria.

## Veja também

- [Perfis de página](/pt-br/authoring/page-profiles/): outra verificação opcional de páginas
- [Site multilíngue](/pt-br/authoring/multilingual-site/): atualidade das traduções
- [Comandos da CLI](/pt-br/reference/cli/): comandos `documentation`
