---
noindex: true
---

# Cancelamento de um pagamento

Um pagamento com status `pending` pode ser cancelado enquanto o comprador ainda não tiver pago. Se o pagamento já tiver sido efetuado, solicite um reembolso.

## Solicitação

```bash {title="Solicitação"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## Resposta

O pagamento passa ao status `canceled` e a página de pagamento deixa de abrir.

## Limites

É possível cancelar um pagamento em até 24 horas após sua criação. Depois desse prazo, ele é cancelado automaticamente.
