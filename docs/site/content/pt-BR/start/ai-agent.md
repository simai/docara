---
description: Instale a habilidade do Docara no seu agente de IA para criar um site, migrar documentação, editar páginas, verificar a compilação e preparar a publicação.
tags: [ia, ai, agente, habilidade, skill, claude, codex]
---

# Trabalhar com um agente de IA

A habilidade do Docara ensina um agente de IA a criar um projeto de documentação, escrever páginas, integrar componentes, compilar e verificar o site. O agente trabalha na pasta do seu projeto e recebe instruções em linguagem natural. A habilidade é de código aberto, tem licença Apache 2.0 e depende apenas do Docara.

## Instalação

A habilidade vem incluída no pacote do Docara: depois de `composer require simai/docara`, ela fica na pasta `vendor/simai/docara/skills/docara` do seu projeto. Crie um link para ela a partir da raiz do projeto, e a habilidade será atualizada junto com o Docara a cada `composer update`:

```bash
# Claude Code, para todos os projetos
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code, apenas para este projeto
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

Você também pode usá-la com outros agentes compatíveis com o formato [Agent Skills](https://agentskills.io/specification). Consulte a documentação do agente para localizar a pasta de habilidades. A compilação requer as mesmas ferramentas usadas sem agente: [PHP, Composer e Node.js](/pt-br/start/templates/).

## Que tarefas delegar

O agente seleciona a habilidade se o projeto contém `docara.json` ou se você menciona o Docara. Experimente estes pedidos:

- “Crie um site de documentação da minha biblioteca em inglês e português.”
- “Migre a documentação da pasta `docs/` para o Docara e configure o menu.”
- “Adicione uma página de instalação com uma aba para cada sistema.”
- “Atualize o Docara para a versão mais recente e verifique se o site compila.”
- “A compilação falhou. Encontre a causa e corrija o erro.”

O agente consulta `docara capabilities --json` para conhecer os comandos disponíveis na versão instalada no projeto. Ao concluir, informa quais alterações fez e quais verificações executou.

## Publicação

O agente compila o site, executa `verify-static` e mostra o resultado em um endereço local. A pasta `build_production/` contém o site pronto para [qualquer hospedagem estática](/pt-br/build/publish/). As credenciais, o backup e a autorização para publicar no servidor de produção permanecem sob seu controle.

## O arquivo AGENTS.md

Ao criar o projeto, `init` adiciona um arquivo `AGENTS.md` com as convenções das páginas e os comandos de verificação. Qualquer agente pode usá-lo, mesmo sem a habilidade. A habilidade acrescenta instruções sobre configuração, componentes, atualizações e diagnóstico de erros.

## Veja também

- [Início rápido](/pt-br/start/quick-start/): os mesmos passos sem agente.
- [SDK para desenvolvedores](/pt-br/development/developer-sdk/): comandos com saída JSON e servidor MCP para o agente.
- [Qualidade da documentação](/pt-br/authoring/documentation-quality/): como revisar o conteúdo escrito pelo agente.
