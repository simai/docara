# Redação de páginas

No Docara, os arquivos do projeto são a fonte de referência. O Markdown define o texto e a estrutura das páginas. Os arquivos JSON configuram o site, as seções e cada página. A compilação gera a partir deles o HTML, o índice de busca e os registros de verificação.

:::card
## Uma regra simples

Comece com Markdown comum. Use JSON para configurar a apresentação e a navegação. Quando o Markdown não for suficiente, escolha um componente e copie a chamada exata que aparece na página dele.

:::

## Roteiro para autores

1. [Escreva uma página em Markdown](/pt-br/authoring/markdown/) com títulos,
   listas, links, tabelas, código e metadados.
2. [Organize as páginas no menu](/pt-br/authoring/navigation/): seções, ordem,
   páginas ocultas e menu superior.
3. Para publicar em vários idiomas, crie
   [um site multilíngue](/pt-br/authoring/multilingual-site/).
4. Ao alterar o endereço de uma página,
   [declare um redirecionamento](/pt-br/authoring/redirects/).
5. Se quiser, ative a verificação dos
   [perfis de página](/pt-br/authoring/page-profiles/) e da
   [atualidade da documentação](/pt-br/authoring/documentation-tracking/).
6. Se o Markdown não bastar, [procure um componente](/pt-br/components/).
7. Verifique se as páginas estão [acessíveis a todos os leitores](/pt-br/authoring/accessibility/).
8. Ajuste a aparência em [Configurações do site](/pt-br/settings/) e
   [compile e verifique o resultado](/pt-br/build/verify/).

## Edite os arquivos de origem

O diretório `build_*`, os registros em `build_*.docara/` (`resolved-page-plans.json`,
`redirects.json` e outros) e `_docara/component-catalog.json` são gerados novamente
a cada compilação. Se o resultado estiver incorreto, ajuste o Markdown ou o JSON de origem e compile outra vez.

## Documentação e landing pages

As páginas de documentação (`docs`) e as landing pages (`landing`) usam o mesmo formato de conteúdo, a mesma versão do SIMAI Framework e as mesmas regras de segurança. A apresentação muda: a documentação inclui menu e sumário, e a landing page concentra a atenção no conteúdo. Consulte [Regiões do layout](/pt-br/settings/layout-and-regions/).
