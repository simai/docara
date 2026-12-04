# Migração de um site existente

O Docara não converte automaticamente sites de outros geradores. Crie um diretório, transfira o conteúdo compatível e compare os resultados antes de mudar a publicação.

Se o projeto já usa o Docara 2.x, você pode manter o diretório existente. Siga as instruções para [migrar da versão 2.x para a 3.0](/pt-br/build/update/#migração-da-versão-2-x-para-a-3-0).

## Etapas da migração

1. Registre a revisão original, preserve uma compilação funcional e guarde a lista de URLs públicas.
2. Crie um projeto com `docara init` em um diretório vazio.
3. Transfira os arquivos Markdown e os recursos do projeto. Defina as configurações em
   `docara.json`, `section.json` e `<page>.page.json`.
4. Registre as URLs públicas antigas em `redirects.json`.
5. Execute `build production` e `verify-static build_production`.
6. Compare o conteúdo, as rotas, a busca, os temas e o comportamento responsivo por HTTP.
7. Faça uma cópia do diretório publicado e verifique se consegue restaurá-la.

Você pode deixar para trás o código, os modelos e a compilação de interface do site anterior. Os componentes registrados e o SIMAI Framework geram a nova interface.

:::ui.alert
{"type":"info","variant":"default","title":"A migração é explícita","supporting-text":"O comando init cria um novo projeto. Ele não converte um diretório existente.","closable":false,"aria-label":"A migração ocorre em um novo diretório"}

:::
