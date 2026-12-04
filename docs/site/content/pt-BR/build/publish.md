---
description: Como verificar o pacote de uma versão, publicar somente o diretório aprovado por verify-static e restaurar uma versão aceita sem recompilar.
tags: [implantação, publicação, deploy]
---

# Publicação e reversão

Publique apenas o diretório aprovado por `verify-static`. O procedimento vale para qualquer hospedagem. Use os comandos de cópia e de troca de versão da sua infraestrutura.

## Prepare um pacote verificável

Um pacote pronto para publicação ainda não foi publicado. Em uma cópia limpa da revisão exata, gere o ZIP com `scripts/build-release-package.php` e verifique seu `release-manifest.json` com `scripts/verify-release-package.php`. Duas cópias independentes com a mesma revisão, versão e tag prevista devem produzir arquivos ZIP, manifestos e somas de verificação idênticos byte a byte.

O manifesto registra a revisão do código-fonte, o SHA-256 do arquivo compactado e de cada arquivo, a versão fixada do SIMAI Framework, a responsabilidade pelos arquivos e a lista de materiais de software (SBOM). O ZIP exclui Git, CI, testes, relatórios internos, caches locais e credenciais. Mantenha `published=false` até a decisão de publicar.

Antes de atualizar, salve o projeto e seu `composer.lock`. Instale o ZIP exato, execute `update --verify` e `update --dry-run` e, após revisar as operações, execute `update --apply`. O projeto preserva os textos, os recursos, `docara.json`, as configurações de seções e páginas e os arquivos `lang.json` de cada idioma. Em caso de erro, execute `update --rollback=<id>` e verifique os hashes restaurados dos arquivos do motor e do arquivo de bloqueio.

Interrompa a publicação se:

- A revisão ou algum hash não corresponder ao esperado.
- A responsabilidade pelos arquivos for desconhecida ou não for respeitada.
- O plano estiver desatualizado ou o pacote de reversão estiver danificado.
- Uma dependência não tiver versão exata fixada.
- A compilação contiver um link quebrado.
- Algum teste de navegador ou segurança falhar.
- Uma segunda cópia de trabalho limpa não reproduzir o mesmo ZIP.

## 1. Defina o endereço do site

Antes de compilar, configure `base_url` em `docara.json`:

```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "base_url": "/docs/"
}
```

Use `"/"` para a raiz do domínio e `"/docs/"` para um subdiretório. Evite corrigir os links manualmente após a compilação.

## 2. Compile e verifique

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Se o comando retornar um código diferente de zero, interrompa a publicação.

## 3. Registre os hashes do diretório

Gere uma lista dos arquivos do diretório verificado e de seus hashes. Por exemplo, se `shasum` estiver disponível:

```bash
(
  cd build_production
  find . -type f -exec shasum -a 256 {} \; | LC_ALL=C sort
) > build_production.manifest.sha256
shasum -a 256 build_production.manifest.sha256
```

Guarde a lista junto aos registros de implantação, fora do diretório que será publicado. Use o mesmo comando para calcular os hashes na origem e no diretório de homologação.

## 4. Copie para um novo diretório de homologação

Crie um diretório cujo nome identifique a versão para evitar sobrescrever a que está em serviço. Por exemplo:

```text
releases/2026-07-19T120000Z/
```

Copie apenas o conteúdo de `build_production`. Forneça as credenciais pelo mecanismo de acesso da sua infraestrutura. Mantenha-as fora das fontes do Docara, do histórico de comandos, do Markdown e do site compilado.

Após copiar, gere a mesma lista de arquivos no diretório de homologação e compare-a com a original. Se houver diferenças, interrompa a troca de versão.

## 5. Verifique as funções principais

Antes da troca, verifique os itens abaixo por um endereço de homologação ou um mapeamento local:

1. A página inicial retorna um código HTTP de sucesso.
2. Uma página aninhada abre pelo próprio endereço.
3. CSS, recursos do Framework, logotipo e favicon carregam sem erro 404.
4. A busca encontra uma página conhecida.
5. Um link `#…` para um título leva ao trecho correspondente.
6. Os temas claro, escuro e do sistema são legíveis.
7. Nenhum redirecionamento sai de `base_url`.

Execute os testes nos arquivos do diretório de homologação cujos hashes você já comparou.

## 6. Troque a versão em uma única operação

Se a hospedagem aceitar diretórios por versão, atualize um único link para apontar ao novo diretório. Caso contrário, use a implantação atômica da plataforma. Mantenha a última versão funcional até terminar as verificações posteriores.

Repita imediatamente o teste básico pelo endereço público.

## 7. Reverta a mudança

Se surgirem erros 404, faltarem recursos, a busca parar de funcionar, o prefixo das URLs mudar indevidamente ou houver outra falha:

1. Interrompa as demais mudanças.
2. Aponte o link para a versão anterior verificada.
3. Confira novamente a página inicial, uma página aninhada, os recursos e a busca.
4. Registre o hash da versão com falha e o sintoma.
5. Corrija as fontes e repita a compilação, a verificação e a cópia para homologação.

A reversão recupera o diretório imutável que já passou nos testes, sem recompilar a versão anterior.

## Abrangência do procedimento

Complemente as verificações locais e de homologação com os requisitos do site em produção para segurança, acessibilidade, licenças, permissões e janelas de mudança. O fluxo anterior baseado em Node e Yarn também não certifica que uma implantação portátil esteja pronta.

## Veja também

- [Verificação da compilação](/pt-br/build/verify/)
- [Hospedagem do site](/pt-br/build/hosting/)
- [Atualização do Docara](/pt-br/build/update/)
- [SEO e GEO](/pt-br/settings/seo-and-geo/): como mecanismos de busca e assistentes de IA encontram o site publicado.
