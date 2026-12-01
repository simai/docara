---
noindex: true
---

# Início rápido

Receba seu primeiro pagamento de teste em dez minutos: obtenha uma chave, crie um pagamento e confira a notificação.

## 1. Obtenha uma chave de teste

No painel, abra a seção “Chaves” e selecione “Criar chave de teste”. A chave de teste começa com `test_`.

## 2. Crie um pagamento

```bash {title="Solicitação"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. Pague com um cartão de teste

Abra o endereço `confirmation_url` retornado na resposta e informe o cartão `4111 1111 1111 1111` com uma data de validade futura.
