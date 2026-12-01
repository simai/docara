---
description: "Incorpore um vídeo, um mapa ou outro recurso externo em um quadro adaptável que só carrega quando o leitor solicita."
---

# Conteúdo incorporado

Mostre um vídeo, um mapa ou outro recurso confiável em um quadro de proporção fixa. O site externo só recebe uma solicitação quando o leitor decide carregar o conteúdo.

## Exemplo

:::example {label="Vídeo incorporado"}
```markdown
:::embed {provider=video label="Demonstração externa"}
[Abrir o conteúdo incorporado](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## Sintaxe

```markdown
:::embed {provider=map ratio=4/3 label="Mapa interativo"}
[Abrir o mapa](https://www.openstreetmap.org/export/embed.html)
:::
```

- Inclua um link Markdown. O endereço identifica o recurso e o texto do link serve de rótulo para o botão que o carrega.
- O Docara verifica o endereço durante a compilação. Um endereço não aceito interrompe a compilação com `MARKDOWN_EMBED_ORIGIN_FORBIDDEN`.

## Variantes

### Provedor

`provider` determina os endereços aceitos:

| `provider` | Endereços aceitos |
| --- | --- |
| `generic` | Somente caminhos a partir da raiz deste site, por exemplo `/demo/widget/` |
| `video` | Somente `https`: `youtube.com`, `www.youtube.com`, `youtube-nocookie.com`, `www.youtube-nocookie.com` e `player.vimeo.com` |
| `map` | Somente `https`: `openstreetmap.org` e `www.openstreetmap.org` |
| `external` | Qualquer endereço `https`, exclusivamente com `consent=required` |

:::example {label="Mapas e widgets externos"}
```markdown
:::embed {provider=map ratio=4/3 label="Mapa interativo"}
[Abrir o mapa](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="Widget externo"}
[Abrir o widget externo](https://example.com/)
:::
```
:::

### Proporção

`ratio` define a proporção do quadro. A página reserva o espaço imediatamente
para evitar que o conteúdo mude de posição durante o carregamento.

## Estados

### Antes do consentimento

Com `consent=required`, aparece um botão no lugar do recurso. Um clique carrega o quadro no mesmo local.

### Carregamento imediato

`consent=none` carrega o conteúdo ao abrir a página. A opção só é permitida para
endereços do próprio site. Vídeos, mapas e widgets externos sempre aguardam a solicitação do leitor.

## Acessibilidade

- Antes do carregamento aparece um botão com o texto do link. Use Tab para focá-lo.
- `label` define um nome acessível para o quadro. Inclua-o mesmo quando o nome não aparecer na página.
- O quadro é isolado. O site incorporado não tem acesso à página de documentação.

## Parâmetros

<!-- docara:component-parameters:start -->

| Parâmetro | Valores | Padrão | Função |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | Recurso incorporado. `generic` para página, `video` para vídeo, `map` para mapa e `external` para serviço externo. |
| `id` | String | — | Âncora do bloco. Você pode criar um link para ela com `#id`. Use letras latinas, números, pontos, hífens e sublinhados. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | Proporção do quadro. |
| `label` | String | `Embedded content` | Nome acessível do recurso. O nome antigo `title` continua aceito com um aviso. |
| `consent` | `required`, `none` | `required` | `required` aguarda o consentimento do leitor para carregar o recurso. `none` carrega imediatamente. |

<!-- docara:component-parameters:end -->

## Veja também

- [HTML isolado](../../code-and-data/html/)
- [Ilustração](../figure/)
- [Segurança](/pt-br/reference/security-and-errors/)
