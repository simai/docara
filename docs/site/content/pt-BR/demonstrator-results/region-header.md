---
noindex: true
---

# Receba seu primeiro pagamento

Crie um pagamento, encaminhe o comprador à página de pagamento e aguarde a notificação com o resultado. Use uma chave de teste para experimentar sem efetuar cobranças.

## 1. Crie um pagamento

```bash {title="Solicitação"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

A resposta contém o endereço da página de pagamento em `confirmation_url`. Envie esse endereço ao comprador.

## 2. Aguarde o resultado

| Status | Significado |
| --- | --- |
| `pending` | O comprador ainda não pagou |
| `succeeded` | Pagamento recebido |
| `canceled` | O comprador desistiu ou o prazo expirou |

:::alert {type=info}
#### Evite consultas repetidas à API

O status chega ao endereço configurado para notificações.
:::
