---
description: "Como redirecionar uma URL antiga quando a rota muda. As regras são declaradas em redirects.json, sem páginas provisórias em Markdown nem código PHP."
---

# Redirecionamentos

Use um redirecionamento (`redirect`) quando uma rota publicada mudar e os links antigos precisarem levar a uma página com conteúdo equivalente. No Docara portátil, a regra é uma entrada declarativa da compilação. Dispensa páginas provisórias em Markdown e código PHP do projeto.

## Integração

Indique o arquivo no nível do site:

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

Crie `redirects.json`:

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

Escreva `from` e `to` como identificadores de rota, sem `/` inicial ou final. Um `to` vazio representa a página inicial do `base_url` atual. Um `from` vazio fica reservado ao redirecionamento de idioma do sistema e é proibido no arquivo do usuário. O compilador aplica `base_url` automaticamente.

### Link para uma seção da página

Se a antiga página virou uma seção de outra, acrescente a `to` a âncora da seção com `#`, exatamente como aparece no endereço:

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#nó-da-árvore" }
```

O leitor irá diretamente ao título “Nó da árvore”. A âncora pode estar em qualquer idioma. Na URL publicada, o compilador a codifica (`%D1%83…`), e o navegador localiza o título pelo texto original. `verify-static` verifica se há um elemento com esse `id` na página e falha se o elemento não existir.

No roteamento simétrico por idioma, um publicador separado gera `/` → `/<default_locale>/`. Se `legacy_unprefixed_redirects` estiver ativo, gera também uma regra para cada página que antes não tinha prefixo de idioma. As regras ficam em `build_<environment>.docara/locale-routes.json`. Não é preciso duplicá-las em `redirects.json`.

## O que a compilação gera

Para a rota de origem, é gerado um `index.html` estático com:

- `canonical` apontando para o destino, sem âncora de seção;
- `robots: noindex`;
- meta refresh;
- um link visível comum para o mesmo destino.

`build_<environment>.docara/redirects.json` registra também o SHA-256 da origem normalizada de forma canônica, o idioma, `documentation_version`, `base_url`, o arquivo de saída e as URLs finais. Esse registro é usado por `verify-static` e na publicação. A formatação do JSON e a ordem das entradas não alteram o hash.

Uma página estática de redirecionamento não garante o código HTTP `301` ou `308`. O código depende da hospedagem. Se for obrigatório na migração de URLs públicas para fins de SEO, gere uma regra de servidor a partir da mesma lista verificada e valide-a separadamente.

## Condições que interrompem o processo

A compilação para antes de limpar a saída anterior se:

- o destino não corresponder a uma página gerada existente;
- a origem coincidir com uma página, diretório, recurso ou rota interna;
- a origem e o destino são iguais;
- o destino for a origem de outro redirecionamento, formando uma cadeia ou ciclo;
- houver uma URL externa, parâmetros de consulta, travessia de diretório ou codificação insegura;
- a âncora da seção estiver vazia ou contiver espaço ou um segundo `#`;
- o arquivo cruzar um limite de link simbólico ou físico ou não corresponder ao esquema.

A ordem das entradas no array não altera o resultado: o registro e a saída são ordenados de forma canônica.

## Idiomas

O redirecionamento não garante que as duas páginas tenham conteúdo equivalente. Evite enviar o leitor a outro idioma apenas para impedir um erro 404. Preserve a referência antiga ou prepare uma página no mesmo idioma em uma variante separada do site.

Após a alteração, execute:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

Teste por HTTP a URL de origem e o destino normal a partir da mesma compilação.

## Veja também

- [Menu e seções](/pt-br/authoring/navigation/): o que fazer ao mudar o endereço da página
- [Site multilíngue](/pt-br/authoring/multilingual-site/): redirecionamento de endereços sem prefixo de idioma
- [Códigos de erro de redirecionamento](/pt-br/reference/errors/site/#redirecionamentos)
