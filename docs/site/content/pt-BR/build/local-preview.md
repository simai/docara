---
description: "Como compilar e abrir o site no computador com o comando serve e o que verificar no navegador."
---

# Visualização local

O comando `serve` compila o ambiente escolhido e inicia o servidor integrado do PHP.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

Se o site já estiver compilado, adicione `--no-build`:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

No ServBay ou em outro servidor web local, aponte a raiz de documentos para o conteúdo de `build_local` ou `build_production`. Não aponte para os arquivos Markdown e JSON de origem.

Após iniciar o servidor, confira a página inicial, uma rota aninhada, os temas claro e escuro e as abas Rede e Console do navegador.

Em uma página com vários títulos H2/H3, verifique também:

- No computador, o sumário fica fixo à direita e o caminho de navegação e os links de página anterior e próxima levam aos destinos esperados.
- Em larguras de até 1152 px, o sumário é acessível pelo elemento details nativo acima do artigo.
- Em larguras de até 704 px, os links de página anterior e próxima ficam em uma coluna, sem transbordamento horizontal.
- A tecla Tab mostra um indicador de foco visível, Enter abre os links e, ao seguir um `#fragment`, o título correspondente fica visível.
- Os três elementos de navegação mantêm contraste adequado nos temas claro e escuro.

## Veja também

- [Verificação da compilação](/pt-br/build/verify/)
- [Compilação do site](/pt-br/build/php-only/)
- [Comando serve](/pt-br/reference/cli/)
