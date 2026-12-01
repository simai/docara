---
noindex: true
---

# Códigos de erro da API

Se a solicitação falhar, a API retornará um código HTTP e um objeto `error` com um código legível por máquina e uma explicação.

| Código | HTTP | O que fazer |
| --- | --- | --- |
| `invalid_amount` | 400 | Envie o valor como string com duas casas decimais após o ponto |
| `invalid_key` | 401 | Confira a chave e o ambiente, de teste ou de produção |
| `payment_not_found` | 404 | Confira o identificador do pagamento |
| `rate_limited` | 429 | Repita a solicitação após o intervalo indicado no cabeçalho `Retry-After` |
