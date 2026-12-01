---
description: "Comece a desenvolver o mecanismo do Docara: prepare uma cópia de trabalho, execute as verificações e compile a documentação."
---

# Primeiros passos no desenvolvimento

Este roteiro atende a quem mantém e altera o mecanismo do Docara. Para criar um site comum, consulte [início rápido](/pt-br/start/quick-start/).

## Prepare a cópia de trabalho

1. Obtenha o repositório e acesse seu diretório raiz.
2. Verifique se está usando PHP 8.2 ou superior.
3. Instale as versões exatas das dependências do arquivo de lock.

```bash
composer install
composer validate --strict --no-check-publish
```

As verificações de compilação exigem Node.js 20 ou superior. A cópia de trabalho inclui a distribuição fixada do SIMAI Framework, dispensando outra cópia do Framework. Se o Node.js estiver fora de `PATH`, defina `DOCARA_NODE_BINARY`. A variável opcional `DOCARA_SIMAI_UI_ROOT` permite usar outra distribuição que implemente a mesma especificação Recipe. O site dispensa instalação separada de dependências npm.

## Execute verificações específicas

Escolha os testes do responsável pelo contrato alterado. Para Markdown portátil, componentes e saída estática, execute:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

Após os testes específicos, execute a suíte completa em sequência:

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## Compile a documentação

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

Abra o site por HTTP e teste a tarefa alterada com o teclado, nas larguras de 1440, 768 e 390 px e nos temas claro e escuro. Encerre a visualização com `Ctrl+C`.

## Prepare a alteração para aceitação

- mantenha a correção separada do lançamento, da publicação e de gravações no repositório que mantém o Framework;
- acrescente testes positivos e negativos antes de promover o estágio de maturidade;
- preserve o JSON canônico ao corrigir o HTML gerado;
- execute duas compilações limpas e confira se o resultado é determinístico;
- informe o SHA exato do commit e os limites do resultado verificado.

Um teste aprovado isoladamente não estabelece prontidão para produção, lançamento público ou prontidão de todos os componentes.
