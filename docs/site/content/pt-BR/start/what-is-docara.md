---
description: O que é o Docara, quando usá-lo, quais são seus limites, o que é necessário para compilar um site e como se compara ao VitePress, Docusaurus e MkDocs.
tags: [docara, introdução, comparação, vitepress, docusaurus, mkdocs, requisitos]
---

# O que é o Docara

O Docara gera sites estáticos de documentação. Você escreve as páginas em Markdown e configura o site com poucos arquivos JSON. O Docara cria menus, busca, sumários, links entre páginas anteriores e seguintes, exemplos interativos e uma interface consistente com os componentes do [SIMAI Framework](https://github.com/simai/ui). O resultado são arquivos HTML, CSS e JavaScript que você pode publicar em qualquer hospedagem web.

O Docara é distribuído como o pacote de código aberto `simai/docara` para Composer, sob a licença Apache 2.0. Com os mesmos arquivos de origem, você também pode criar landing pages. Há dois layouts predefinidos: documentação (`docs`) e landing page (`landing`).

## Quando escolher o Docara

- Sua equipe usa PHP e Composer e quer evitar a manutenção de um processo de compilação separado para o frontend ou de um tema próprio.
- Você quer gerar o site a partir dos arquivos do repositório e publicá-lo como diretório estático, sem banco de dados ou código no servidor.
- Você precisa de validação rigorosa: um campo de configuração desconhecido ou parâmetro inválido de componente interrompe a compilação. Antes da publicação, [`verify-static`](/pt-br/build/verify/) identifica links quebrados, âncoras inexistentes e arquivos ausentes na saída gerada.
- O site tem vários idiomas, inclusive com escrita da direita para a esquerda. Cada idioma tem suas próprias páginas, mensagens de interface e URLs.
- Você quer manter a interface consistente com outros produtos que usam SIMAI Framework.

## Limitações

- **Site estático.** O servidor não executa código PHP do projeto. O Docara não inclui processamento de formulários, autenticação ou outros recursos de servidor.
- **HTML e scripts nas páginas.** O Docara remove HTML bruto do Markdown. Extensões entram como componentes validados com parâmetros definidos.
- **Uma versão da documentação por compilação.** Cada versão do produto requer uma compilação independente em seu próprio diretório. Não há seletor de versões integrado.
- **Busca simples.** A busca roda no navegador e encontra palavras pelo prefixo. Não corrige erros de digitação nem analisa variações morfológicas. As tags de página permitem definir sinônimos.
- **Catálogo de componentes limitado.** Você pode usar os componentes do [catálogo](/pt-br/components/). Para adicionar outro, um desenvolvedor precisa seguir o [procedimento de admissão](/pt-br/development/smart-components/).
- **Idiomas dos modelos.** O modelo `showcase` está disponível apenas em russo. O modelo `minimal` cria um site em inglês ou russo.

## Requisitos

No computador ou servidor em que você compila o site, são necessários:

- PHP 8.2 ou posterior com as extensões `ctype`, `dom`, `intl`, `json`, `libxml` e `mbstring`.
- Composer.
- Node.js 20 ou posterior, acessível pelo comando `node`. Comandos que não compilam o site funcionam sem Node.js.

O pacote do Docara inclui a versão fixada do SIMAI Framework. Não é necessário instalá-la à parte. Para servir o site gerado, basta um servidor web para arquivos estáticos. A hospedagem dispensa PHP, Composer e Node.js.

Para ler a documentação, use um navegador moderno. O Docara e o SIMAI Framework utilizam recursos compatíveis com Chromium, Gecko e WebKit. Recursos exclusivos de um motor são melhorias opcionais e o site continua funcionando sem eles.

## Comparação com outros geradores

As quatro ferramentas geram sites estáticos de documentação a partir de Markdown. As principais diferenças estão no ambiente de compilação e na forma de adicionar extensões.

| | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| Ambiente de compilação | PHP, Composer e Node.js | Node.js | Node.js | Python |
| Formato das páginas | Markdown e configuração JSON | Markdown com componentes Vue | Markdown e MDX com componentes React | Markdown e configuração YAML |
| Interface | SIMAI Framework | Tema padrão em Vue | Tema padrão em React | Temas como Material for MkDocs |
| Extensões | Componentes com parâmetros validados | Componentes Vue e plugins do Vite | Plugins e componentes React | Plugins em Python |
| Versões da documentação | Uma compilação por versão | Gestão manual | Suporte integrado | Plugins de terceiros |
| Busca | Integrada, no navegador | Integrada ou por serviço externo | Serviço externo ou plugins | Integrada, no navegador |

O Docara atende a projetos que já usam PHP e SIMAI Framework ou que valorizam a validação rigorosa na compilação mais que a possibilidade de escrever JavaScript próprio nas páginas. Se sua equipe usa Vue ou React e quer inserir os próprios componentes interativos, VitePress ou Docusaurus podem ser mais adequados. Para equipes que trabalham principalmente com Python, o MkDocs pode ser mais prático.

## Veja também

- [Primeiros passos](/pt-br/start/): da introdução à primeira compilação.
- [Início rápido](/pt-br/start/quick-start/): crie seu primeiro site em quatro passos.
- [Arquivos do projeto](/pt-br/start/project-files/): conheça a estrutura do projeto.
- [Como os componentes funcionam](/pt-br/start/component-model/): combine Markdown e componentes.
