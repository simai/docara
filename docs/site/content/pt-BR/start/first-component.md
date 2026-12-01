---
description: Crie um componente de projeto com scaffold, aplique as classes do SIMAI Framework e insira-o em uma página em 20 minutos.
tags: [tutorial, componente-de-projeto, smart, scaffold]
profile: tutorial
---

# Tutorial: seu primeiro componente de projeto

Quando os blocos disponíveis não bastarem, você pode criar um componente para o projeto. Em cerca de 20 minutos, você vai criar um cartão de aviso com título e texto, aplicar estilos com classes do SIMAI Framework e adicioná-lo à página inicial.

O tutorial tem seis passos:

1. Declare o namespace dos componentes do projeto.
2. Gere o plano de criação do componente.
3. Aplique o plano.
4. Estilize o modelo.
5. Insira o componente na página.
6. Compile o site e confira o resultado.

Você precisa do projeto do [início rápido](/pt-br/start/quick-start/). Use `php vendor/bin/docara init . --lang=en` para criá-lo.

## 1. Declare o namespace

Os componentes do projeto compartilham um prefixo que os distingue dos integrados. Adicione o campo `smart` a `docara.json`:

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

Mantenha os demais campos do arquivo. Os nomes `ui` e `docara` são reservados aos componentes integrados.

## 2. Gere o plano

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

O comando mostra os arquivos que serão criados, sem gravá-los, e retorna o identificador do plano no campo `plan_id`:

```text
"plan_id": "3fe97af5…"
```

## 3. Aplique o plano

Forneça o identificador completo:

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

São criados três arquivos:

```text
smart/project.notice-card/
  manifest.json          descrição, parâmetros, finalidade e acessibilidade
  view/default.json      visualização padrão
  template/default.php   modelo que gera o HTML
```

O arquivo `manifest.json` já declara dois parâmetros obrigatórios, `title` e `text`. Verifique o componente gerado:

```bash
php vendor/bin/docara validate smart project.notice-card
```

Todas as verificações devem indicar `PASS`.

## 4. Estilize o modelo

O modelo recebe os parâmetros em `$props` e gera HTML. Substitua o conteúdo de `smart/project.notice-card/template/default.php` por:

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` escapa o texto e impede que os parâmetros injetem marcação. Mantenha essa função.
- As classes `flex`, `p-2`, `radius-surface`, `border` e `bg-surface-page` são utilitários do SIMAI Framework. O Docara carrega os estilos e adapta as cores ao tema claro ou escuro.

## 5. Insira o componente na página

Adicione estas linhas no final de `content/en/index.md`:

```markdown
:::project.notice-card
{"title":"Nova versão","text":"Atualizamos o serviço: agora a busca está mais rápida."}
:::
```

Escreva os parâmetros em JSON entre as linhas `:::`.

## 6. Compile e verifique

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Abra `http://127.0.0.1:8000/` e role até o fim da página inicial. Você verá um cartão com borda, o título “Nova versão” e o texto abaixo. Pressione `Ctrl+C` para encerrar a visualização.

Agora verifique a validação de parâmetros. Remova `"text"` da chamada e compile novamente. A compilação será interrompida:

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

A mensagem informa o parâmetro e a linha da página. Restaure `"text"`.

## Solução de problemas

| Mensagem | O que fazer |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | O nome do componente deve começar com o namespace definido em `docara.json`. Revise o passo 1 e use `project.<nombre>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | O valor passado a `--apply` está incompleto. Copie o `plan_id` inteiro. |
| `SCAFFOLD_TARGET_EXISTS` | O componente já existe. Escolha outro nome. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | Confira a grafia do nome na página. O componente indicado não existe em `smart/`. |

Consulte os demais códigos em [Erros das ferramentas de desenvolvimento](/pt-br/reference/errors/developer/) e [Erros de estilos e extensões](/pt-br/reference/errors/extend/#componentes-do-projeto).

## Próximos passos

- [Componentes Smart](/pt-br/development/smart-components/) explica como organizar estilos e scripts em `assets/`, as visualizações e as predefinições de um componente do projeto.
- O [SDK para desenvolvedores e agentes de IA](/pt-br/development/developer-sdk/) descreve o fluxo completo da geração do plano até a verificação do resultado.
- Você pode inserir o componente em uma [faixa de conteúdo estilizada](/pt-br/components/layout/surface/) se declarar que ele aceita incorporação.
