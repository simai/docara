# Compilação e publicação

Para compilar, você precisa de PHP e Node.js 20 ou posterior. Não é necessário instalar Vite, pacotes npm ou outras ferramentas de compilação de interface. O comando lê Markdown e JSON, verifica o arquivo de bloqueio do Framework e gera um diretório estático pronto para publicar. O Node.js executa o código do SIMAI Framework que compõe as páginas.

## Processo de publicação

:::steps
1. Compile a versão `production`.
2. Verifique o resultado com `verify-static`.
3. Abra o mesmo diretório por HTTP com `serve --no-build`.
4. Antes de publicar, copie o diretório verificado para o ambiente de homologação.
5. Compare os hashes, faça um teste básico de funcionamento e só então direcione o tráfego ao novo site.
6. Em caso de erro, restaure o diretório salvo da versão anterior.

:::

```bash
php vendor/bin/docara build production php vendor/bin/docara verify-static build_production php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

A visualização ocupa o terminal até você pressionar `Ctrl+C`. Acesse o site por HTTP. Evite `file://`.

## Guias

- [Compilação do site](/pt-br/build/php-only/): comandos, diretório gerado e reprodutibilidade.
- [Visualização local](/pt-br/build/local-preview/)
- [Verificação da compilação](/pt-br/build/verify/)
- [Compilação em CI](/pt-br/build/ci/): comandos para qualquer sistema de integração contínua e um fluxo do GitHub Actions para o GitHub Pages.
- [Hospedagem do site](/pt-br/build/hosting/)
- [Publicação e reversão](/pt-br/build/publish/)
- [Compilação para um portal](/pt-br/build/portal/)
- [Atualização do Docara](/pt-br/build/update/), incluindo a migração da versão 2.x para a 3.0.

Uma verificação local bem-sucedida confirma o resultado no diretório gerado. A publicação de uma versão ou a implantação em produção exige autorização própria.
