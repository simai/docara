---
description: "Como são numeradas as versões do Docara, o que muda em major, minor e patch, onde consultar o histórico, como identificar nomes obsoletos e como atualizar."
tags: [versões, histórico-de-alterações, changelog, atualização, obsolescência]
---

# Versões e alterações

O Docara segue o [versionamento semântico](https://semver.org/lang/pt-BR/), no formato `major.minor.patch`, por exemplo, `3.10.0`.

| Parte do número | O que muda | É preciso alterar o projeto? |
| --- | --- | --- |
| patch: `3.10.0` → `3.10.1` | Correções de erros | Não |
| minor: `3.9` → `3.10` | Novos componentes, parâmetros e comandos. Os nomes antigos continuam funcionando com um aviso. | Não. Convém resolver os avisos antes da próxima versão minor. |
| major: `2.x` → `3.0` | Alterações incompatíveis com projetos anteriores | Sim, conforme as instruções de migração. |

Os códigos de erro permanecem estáveis entre versões. Uma solução encontrada pelo código continua válida após uma atualização.

## Histórico de alterações

O arquivo [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) no repositório do Docara registra, em inglês, as mudanças de cada versão nas seções «Added» (adições), «Changed» (alterações), «Fixed» (correções) e «Deprecated» (itens obsoletos). O mesmo texto é publicado na descrição da versão em [Releases](https://github.com/simai/docara/releases). A seção «Unreleased», no início do histórico, reúne as mudanças previstas para a próxima versão.

Veja a versão instalada no seu projeto em `composer.lock` ou execute:

```bash
composer show simai/docara
```

## Nomes obsoletos

Quando o nome de um parâmetro ou seu valor muda, o anterior continua funcionando até a próxima versão minor. A compilação prossegue e informa em uma linha quantos nomes antigos ainda existem. O comando `docara validate page <caminho>` mostra cada ocorrência e a substituição, com o código `MARKDOWN_PARAMETER_DEPRECATED`. Consulte [Nomes de parâmetros obsoletos](/pt-br/start/component-model/#nomes-de-parâmetros-obsoletos).

Antes de atualizar para uma nova versão minor, verifique se não restaram avisos:

```bash
php vendor/bin/docara build production
```

## Como atualizar

Dentro de uma mesma versão major, o comando `docara upgrade` seleciona a nova versão, compila e verifica o site em uma cópia do projeto e altera os arquivos somente depois da verificação bem-sucedida. A migração para outra versão major é manual. Consulte os dois procedimentos em [Atualização do Docara](/pt-br/build/update/).

## Veja também

- [Atualização do Docara](/pt-br/build/update/)
- [Códigos de erro](/pt-br/reference/errors/)
- [Comandos](/pt-br/reference/cli/)
