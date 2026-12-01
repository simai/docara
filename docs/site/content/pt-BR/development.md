# Desenvolvimento do Docara

O [roteiro para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/#passo-a-passo) explica como encontrar um recurso, preparar um plano, visualizar o resultado, simular a mudança (`dry-run`), aplicá-la pelo hash do plano e verificá-la. Todas as etapas usam os mesmos serviços internos do Docara.

Esta seção é para quem desenvolve o motor. Para criar um site comum, você não precisa alterar o tema: basta usar PHP, Composer e Node.js 20+, como explica o [início rápido](/pt-br/start/quick-start/).

## Guias

- [Primeiros passos no desenvolvimento](/pt-br/development/getting-started/)
- [Arquitetura](/pt-br/development/architecture/)
- [Composição da interface](/pt-br/development/composition/), incluindo layouts e blocos próprios do projeto
- [Componentes Smart](/pt-br/development/smart-components/)
- [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/)
- [Testes](/pt-br/development/testing/)
- [Exemplos para desenvolvedores](/pt-br/development/examples/)

## Como desenvolver recursos

Comece com Markdown padrão. Se não bastar, tente um componente tipado do Docara e, em seguida, um componente Smart da versão fixada do SIMAI Framework. Se ainda não houver um contrato executável, registre a necessidade e indique uma alternativa segura. Cada mudança deve respeitar o esquema, o manifesto do componente e a revisão exata, além de incluir testes de rejeição e verificações no navegador.

Escolha a solução mais simples que atenda à necessidade. A mera existência de um componente Smart no Framework não justifica seu uso.

### 1. Experimente o Markdown padrão

Use Markdown padrão quando bastarem títulos, texto, links, listas, citações, blocos de código, imagens ou tabelas pequenas.

Ao ampliar o Markdown suportado, acrescente testes do analisador e da renderização, documentação e um caso de referência. Evite habilitar HTML bruto como atalho para suprir um recurso ausente.

### 2. Adicione um componente tipado do Docara

Use um componente tipado para blocos semânticos reutilizáveis que o PHP renderiza sempre da mesma maneira, como `card`, `steps`, `cta`, `features` ou
`columns`.

1. Adicione uma definição a `resources/component-catalog/typed/`.
2. Registre um novo identificador de renderizador com número de versão.
3. Defina uma sintaxe delimitada para os autores e documente os limites.
4. Inclua um caso de referência e testes do renderizador que aceitem uma chamada válida e
   rejeitem uma incorreta.
5. Adicione uma página Markdown para o componente e verifique-a com o mesmo
   PageBuilder.

O renderizador só pode usar utilitários e componentes verificados do SIMAI Framework. Não precisa criar um sistema de design separado.

### 3. Habilite um componente Smart

Use o processo de admissão de componentes Smart quando precisar de um componente específico do SIMAI Framework e de seu comportamento no navegador.

1. Obtenha com o responsável o manifesto do componente, com seus parâmetros, estados e
   revisão imutável.
2. Fixe no arquivo de bloqueio do Framework as revisões do provedor e do repositório de origem,
   os recursos e seus hashes SHA-256.
3. Adicione apenas metadados do Docara que restrinjam o contrato.
4. Verifique os parâmetros, as restrições, a integridade das dependências, os temas, o uso
   com teclado, o layout responsivo e a acessibilidade.
5. Adicione uma página Markdown própria e um caso de referência. Mantenha o texto destinado aos leitores
   fora do manifesto, da configuração e de `lang.json`.

Os metadados do Docara não podem ampliar o manifesto nem elevar por conta própria o grau de prontidão do componente. Consulte os critérios em [Novo componente do SIMAI Framework](/pt-br/development/smart-components/#novo-componente-do-simai-framework).

### 4. Registre a necessidade

Se o renderizador, o manifesto, os recursos ou o aceite estiverem pendentes, crie um registro não executável em `resources/component-catalog/requirements/`.

O registro deve indicar:

- o responsável;
- o motivo pelo qual o recurso ainda está indisponível;
- uma alternativa segura;
- uma condição de admissão verificável;
- o estado real: `admission_pending`, `framework_gap` ou `deferred`.

O registro dá visibilidade ao recurso pendente sem permitir que ele seja invocado.

### Como declarar que um recurso está pronto

Para passar a `supported`, substitua o registro da necessidade:

1. Remova o registro da necessidade.
2. Adicione o registro executável à seção apropriada: o conjunto de recursos Markdown, as
   definições dos componentes tipados ou os metadados do componente Smart admitido
   na versão fixada.
3. Adicione o renderizador, os testes, a documentação e um caso de referência.
4. Verifique a página Markdown, o catálogo legível por máquina e a compilação. Teste o resultado nos
   navegadores.
5. Declare o estado apenas para esse recurso.

O aceite de um registro individual não certifica uma versão do Docara nem a prontidão dos demais componentes.
