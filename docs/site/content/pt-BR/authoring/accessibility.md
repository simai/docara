---
description: "O que o Docara oferece para acessibilidade, quais cuidados cabem ao autor com imagens, links, títulos e tabelas e como verificar o resultado."
tags: [acessibilidade, accessibility, a11y, leitor-de-tela, teclado]
---

# Acessibilidade

Um site Docara deve atender também a quem usa apenas o teclado, depende de leitor de tela, aumenta a fonte ou desativa animações. O Docara já oferece grande parte desse suporte. O restante depende de como o autor escreve o conteúdo.

## O que o Docara faz automaticamente

- **Estrutura da página.** O cabeçalho, o menu, o conteúdo principal, o sumário e o rodapé usam os elementos `header`, `nav`, `main`, `aside` e `footer`. Cada menu recebe um nome próprio. Esses pontos de referência permitem saltar entre as regiões com um leitor de tela.
- **Ir para o conteúdo.** O primeiro link da página, “Pular para o conteúdo”, aparece ao pressionar Tab e move o foco diretamente para o texto, sem passar pelo cabeçalho e pelo menu.
- **Página atual.** O item de menu e o último elemento do caminho de navegação identificam a página atual para leitores de tela (`aria-current`).
- **Idioma.** A página informa o idioma e a direção da escrita (`lang`, `dir`), para que o leitor de tela escolha a pronúncia adequada.
- **Teclado.** Os menus, as abas, os blocos expansíveis, as preferências de leitura e os botões de cópia funcionam com teclado e exibem um indicador de foco. A sequência de teclas está na seção “Acessibilidade” de cada componente.
- **Redução de movimento.** Quando a preferência de movimento reduzido está ativa no sistema, o Docara desativa a rolagem suave e as animações e exibe um quadro estático no fundo da área de destaque.
- **Tamanho da fonte e tema.** O leitor pode aumentar a fonte e escolher o tema claro ou escuro em [preferências de leitura](/pt-br/settings/reader-preferences/). O tamanho é ajustado em porcentagem e respeita também a preferência do navegador.

## O que cabe ao autor

| O quê | Forma correta |
| --- | --- |
| Descrição da imagem | Descreva entre colchetes o que aparece na imagem e por que ela está ali: `![Etapas da compilação: Markdown, verificação e site pronto](scheme.webp)`. Em imagens decorativas, deixe a descrição vazia: `![](…)`. |
| Texto do link | Escreva o destino do link, por exemplo, “Abrir o início rápido”. Evite expressões genéricas como “aqui” ou “saiba mais”. |
| Títulos | Use um único título `#` por página e depois `##`, `###`, sem pular níveis. Os leitores de tela usam essa hierarquia para navegar pelo conteúdo. |
| Tabelas | Use a primeira linha para os títulos das colunas. Evite usar tabelas para distribuir texto em colunas. |
| Cor | Evite transmitir informações apenas pela cor. “Botão vermelho” não ajuda quem não distingue as cores. Acrescente uma palavra ou um ícone. |
| Vídeo e áudio | Forneça legendas ou uma transcrição junto ao conteúdo. |
| Rótulos de componentes | Preencha `label` nos exemplos e conteúdos incorporados e `title` nos diagramas. É o nome do quadro anunciado pelo leitor de tela. |

## Como verificar

**Relatório de qualidade.** `docara qa report` verifica o que pode ser identificado no texto automaticamente: imagens sem descrição, links como “aqui”, ordem dos títulos, tabelas sem cabeçalho e idioma da página. Consulte os códigos na seção [Acessibilidade](/pt-br/reference/errors/quality/#acessibilidade) da referência de erros.

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
```

**Manualmente.** Abra a página e percorra-a apenas com o teclado: Tab, Shift+Tab, Enter, espaço e as setas em abas e menus. Verifique se o foco está sempre visível e se todas as partes são acessíveis. Ative um leitor de tela, como VoiceOver no macOS ou iOS, NVDA no Windows ou TalkBack no Android, e ouça o início da página. Confira a página com os temas claro e escuro e com a fonte ampliada.

A verificação automática complementa a manual. Ela não avalia se a descrição de uma imagem é compreensível nem se a ordem de leitura faz sentido.

## Veja também

- [Qualidade da documentação](/pt-br/authoring/documentation-quality/)
- [Preferências de leitura](/pt-br/settings/reader-preferences/)
- [Figura](/pt-br/components/images-and-files/figure/): descrição e legenda da imagem
- [Códigos do relatório de qualidade](/pt-br/reference/errors/quality/)
