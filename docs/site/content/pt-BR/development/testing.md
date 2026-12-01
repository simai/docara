---
description: "Testes para alterações no Docara: quais conjuntos executar antes da entrega e o que verificar na documentação compilada."
---

# Testes

Antes de entregar a alteração, comece pelos testes específicos e avance até a suíte completa.

## Compilação de sites

Testes de processamento do Markdown, menu, sumário, catálogo de componentes e compilação do site:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## Repositório inteiro

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

Verifique as referências geradas com os comandos próprios e a opção `--check`:

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

Confira também a leitura do JSON, a criação e compilação de um projeto do zero, a equivalência de duas compilações, os links nas fontes e páginas geradas, a ausência de versões variáveis (`main`, `latest`) e a aparência no navegador. Teste documentação e landing pages nos temas claro e escuro, em telas largas e estreitas.

Execute um conjunto de testes longos por vez. Alguns testes antigos compartilham um diretório temporário.

## Documentação

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

A documentação compilada deve apresentar:

- um único título H1 por página de autoria;
- exatamente um arquivo Markdown para cada endereço público, sem páginas geradas fora desses arquivos;
- nenhum link local quebrado;
- `main_source=pagebuilder_document_ir` em todos os registros do comprovante de compilação e HTML idêntico na compilação completa e na de uma única página.

O catálogo de componentes legível por máquina é gerado pela compilação e não cria páginas públicas.

### Peso e carregamento das páginas

O comprovante `build_production.docara/performance.json` indica os estilos, fontes e scripts carregados inicialmente por página, o número de solicitações, o volume transferido e os maiores arquivos compartilhados. `verify-static` recalcula esses dados e rejeita tamanhos e hashes desatualizados. Defina os limites de peso em `verify-page-weight.php`, conforme [Peso das páginas](/pt-br/build/verify/#peso-das-páginas). Use medições do seu projeto, pois referências, landing pages e sites simples têm perfis diferentes.

### Navegação de leitura

Inclua testes negativos para profundidades de título 1 e 7, valores `id` duplicados no HTML, links para âncoras inexistentes e endereços com codificação incorreta. No navegador, confira o sumário à direita em uma tela larga, o sumário expansível em tablets e celulares, os links comuns, o contorno visível do foco e os botões “Anterior” e “Próxima” sem rolagem horizontal.

## Veja também

- [Primeiros passos no desenvolvimento](/pt-br/development/getting-started/)
- [Arquitetura](/pt-br/development/architecture/)
- [Verificação da compilação](/pt-br/build/verify/)
